<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Support\AiAssistantSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAssistantStreamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        config([
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
            'services.gemini.fallback_model' => 'gemini-3.1-flash-lite',
        ]);
    }

    /**
     * @param  array<int, string>  $chunks
     */
    private function sse(array $chunks): string
    {
        $body = '';

        foreach ($chunks as $chunk) {
            $body .= 'data: '.json_encode([
                'candidates' => [[
                    'content' => ['parts' => [['text' => $chunk]]],
                    'finishReason' => 'STOP',
                ]],
                'usageMetadata' => ['promptTokenCount' => 10, 'candidatesTokenCount' => 5],
            ], JSON_UNESCAPED_UNICODE)."\n\n";
        }

        return $body;
    }

    /**
     * @param  array<int, string>  $chunks
     */
    private function fakeStream(array $chunks): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->sse($chunks), 200, [
                'Content-Type' => 'text/event-stream',
            ]),
        ]);
    }

    /**
     * @return array<int, array{name: string, data: array<string, mixed>}>
     */
    private function events(string $body): array
    {
        $events = [];

        foreach (preg_split('/\r?\n\r?\n/', trim($body)) ?: [] as $frame) {
            if (trim($frame) === '') {
                continue;
            }

            $name = 'message';
            $data = '';

            foreach (preg_split('/\r?\n/', $frame) ?: [] as $line) {
                if (str_starts_with($line, 'event:')) {
                    $name = trim(substr($line, 6));
                } elseif (str_starts_with($line, 'data:')) {
                    $data .= trim(substr($line, 5));
                }
            }

            $events[] = [
                'name' => $name,
                'data' => is_array(json_decode($data, true)) ? json_decode($data, true) : [],
            ];
        }

        return $events;
    }

    /**
     * @param  array<int, array{name: string, data: array<string, mixed>}>  $events
     */
    private function deltaText(array $events): string
    {
        return collect($events)
            ->where('name', 'delta')
            ->map(fn (array $event): string => (string) ($event['data']['text'] ?? ''))
            ->implode('');
    }

    public function test_stream_sends_meta_deltas_and_done_and_persists_the_final_answer(): void
    {
        $this->fakeStream([
            'Fotosintesis adalah ',
            'proses tumbuhan membuat makanan. ',
            '[[keyakinan:95]]',
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Apa itu fotosintesis?'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertOk();
        $this->assertStringContainsString('text/event-stream', (string) $response->headers->get('Content-Type'));

        $events = $this->events($response->streamedContent());
        $names = array_column($events, 'name');

        $this->assertSame('meta', $names[0]);
        $this->assertSame('done', end($names));
        $this->assertGreaterThanOrEqual(2, count(array_keys($names, 'delta', true)));

        $meta = $events[0]['data'];
        $this->assertSame('Apa itu fotosintesis?', $meta['conversation']['title']);
        $this->assertSame('Apa itu fotosintesis?', $meta['user_message']['content']);

        $this->assertSame(
            'Fotosintesis adalah proses tumbuhan membuat makanan. ',
            $this->deltaText($events),
        );
        $this->assertStringNotContainsString('[[', $this->deltaText($events));
        $this->assertStringNotContainsString('keyakinan', $this->deltaText($events));

        $done = end($events)['data'];
        $this->assertSame(
            'Fotosintesis adalah proses tumbuhan membuat makanan.',
            $done['assistant_message']['content'],
        );
        $this->assertNull($done['escalation']);

        $conversation = Conversation::query()->sole();
        $this->assertSame($user->id, $conversation->user_id);
        $this->assertSame(
            [Message::ROLE_USER, Message::ROLE_ASSISTANT],
            $conversation->messages()->orderBy('id')->pluck('role')->all(),
        );
        $this->assertSame(
            'Fotosintesis adalah proses tumbuhan membuat makanan.',
            $conversation->messages()->where('role', Message::ROLE_ASSISTANT)->value('content'),
        );

        Http::assertSentCount(1);
        Http::assertSent(function (Request $request): bool {
            return str_contains($request->url(), 'gemini-3.5-flash-lite:streamGenerateContent')
                && str_contains($request->url(), 'alt=sse')
                && ! str_contains($request->url(), 'key=')
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key');
        });
    }

    public function test_marker_split_across_chunks_is_never_shown_to_the_user(): void
    {
        $this->fakeStream([
            'Jawaban benar. ',
            '[',
            '[keyak',
            'inan:',
            '90]]',
            ' Selesai.',
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Jelaskan pecahan senilai.'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertOk();

        $events = $this->events($response->streamedContent());
        $visible = $this->deltaText($events);

        $this->assertStringNotContainsString('[', $visible);
        $this->assertStringNotContainsString('keyakinan', $visible);
        $this->assertStringContainsString('Jawaban benar.', $visible);
        $this->assertStringContainsString('Selesai.', $visible);

        $done = collect($events)->firstWhere('name', 'done')['data'];
        $this->assertSame('Jawaban benar.  Selesai.', $done['assistant_message']['content']);
    }

    public function test_stream_emits_error_event_and_keeps_only_the_user_message_when_provider_fails(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'busy']], 503),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Jelaskan hukum Newton.'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertOk();

        $events = $this->events($response->streamedContent());
        $names = array_column($events, 'name');

        $this->assertSame(['meta', 'error'], $names);

        $error = collect($events)->firstWhere('name', 'error')['data'];
        $this->assertTrue($error['retryable']);
        $this->assertNotEmpty($error['message']);
        $this->assertSame('Jelaskan hukum Newton.', $error['user_message']['content']);
        $this->assertArrayNotHasKey('assistant_message', $error);

        $this->assertDatabaseCount('messages', 1);
        $this->assertDatabaseHas('messages', ['role' => Message::ROLE_USER]);
        Http::assertSentCount(2); // model utama lalu model cadangan
    }

    public function test_stream_falls_back_to_secondary_model_before_first_token(): void
    {
        $requests = [];

        Http::fake(function (Request $request) use (&$requests) {
            $requests[] = $request->url();

            if (str_contains($request->url(), 'gemini-3.5-flash-lite:streamGenerateContent')) {
                return Http::response(['error' => ['message' => 'high demand']], 503);
            }

            return Http::response($this->sse(['Jawaban dari model cadangan. ', '[[keyakinan:92]]']), 200, [
                'Content-Type' => 'text/event-stream',
            ]);
        });

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Apa itu gaya gravitasi?'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertOk();

        $events = $this->events($response->streamedContent());
        $this->assertSame('Jawaban dari model cadangan. ', $this->deltaText($events));

        $done = collect($events)->firstWhere('name', 'done')['data'];
        $this->assertSame('Jawaban dari model cadangan.', $done['assistant_message']['content']);
        $this->assertCount(2, $requests);
        $this->assertStringContainsString('gemini-3.5-flash-lite:streamGenerateContent', $requests[0]);
        $this->assertStringContainsString('gemini-3.1-flash-lite:streamGenerateContent', $requests[1]);
    }

    public function test_stream_replaces_answer_with_handoff_message_when_ai_is_not_confident(): void
    {
        $this->fakeStream([
            'Maaf, saya belum yakin. ',
            '[[eskalasi]]',
            '[[keyakinan:40]]',
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Berapa saldo akunku?'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertOk();

        $events = $this->events($response->streamedContent());
        $this->assertStringNotContainsString('eskalasi', $this->deltaText($events));
        $this->assertStringNotContainsString('[[', $this->deltaText($events));

        $done = collect($events)->firstWhere('name', 'done')['data'];
        $this->assertNotNull($done['escalation']);
        $this->assertSame(AiAssistantSettings::handoffMessage(), $done['assistant_message']['content']);

        $conversation = Conversation::query()->sole();
        $this->assertNotNull($conversation->escalated_at);
        $this->assertSame(
            AiAssistantSettings::handoffMessage(),
            $conversation->messages()->where('role', Message::ROLE_ASSISTANT)->value('content'),
        );
    }

    public function test_stream_short_circuits_human_handoff_without_calling_gemini(): void
    {
        Http::fake();

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Aku mau bicara dengan admin.'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertOk();

        $events = $this->events($response->streamedContent());
        $names = array_column($events, 'name');

        $this->assertSame(['meta', 'done'], $names);

        $done = $events[1]['data'];
        $this->assertNotNull($done['escalation']);
        $this->assertSame(AiAssistantSettings::handoffMessage(), $done['assistant_message']['content']);

        Http::assertNothingSent();
    }

    public function test_stream_rejects_another_users_conversation(): void
    {
        Http::fake();

        $owner = User::factory()->create();
        $conversation = $owner->conversations()->create(['title' => 'Milik pemilik']);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->post(
                '/ai-assistant/messages/stream',
                ['conversation_id' => $conversation->id, 'message' => 'Halo'],
                ['Accept' => 'application/json, text/event-stream'],
            )
            ->assertNotFound();

        Http::assertNothingSent();
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_stream_returns_503_json_when_ai_is_disabled(): void
    {
        Http::fake();
        AiAssistantSettings::update([AiAssistantSettings::AI_ENABLED => '0']);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Apa itu fotosintesis?'],
            ['Accept' => 'application/json, text/event-stream'],
        );

        $response->assertStatus(503);
        $response->assertJsonPath('retryable', false);
        $response->assertJsonMissingPath('assistant_message');
        $this->assertDatabaseCount('messages', 1);

        Http::assertNothingSent();
    }

    public function test_guests_cannot_use_the_stream_endpoint(): void
    {
        Http::fake();

        $this->post(
            '/ai-assistant/messages/stream',
            ['message' => 'Halo'],
            ['Accept' => 'application/json, text/event-stream'],
        )->assertUnauthorized();

        Http::assertNothingSent();
    }
}
