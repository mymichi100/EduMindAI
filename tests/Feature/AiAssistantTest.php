<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Support\AiAssistantSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
    }

    private function fakeGemini(string $answer = 'Fotosintesis adalah proses tumbuhan membuat makanan dari cahaya matahari.'): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => $answer]]],
                    'finishReason' => 'STOP',
                ]],
            ]),
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/ai-assistant')->assertRedirect('/login');
        $this->postJson('/ai-assistant/messages', ['message' => 'Halo'])->assertUnauthorized();
    }

    public function test_the_chat_page_lists_the_users_conversations(): void
    {
        $user = User::factory()->create();
        $conversation = $user->conversations()->create(['title' => 'Belajar Fotosintesis']);

        $response = $this->actingAs($user)->withoutVite()->get('/ai-assistant');

        $response->assertOk();
        $response->assertSee('AI Assistant');
        $response->assertSee('Belajar Fotosintesis');
    }

    public function test_sending_the_first_message_creates_a_titled_conversation_and_stores_the_answer(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/ai-assistant/messages', [
            'message' => '  Apa itu fotosintesis?  ',
        ]);

        $response->assertOk();
        $response->assertJsonPath('conversation.title', 'Apa itu fotosintesis?');
        $response->assertJsonPath('user_message.content', 'Apa itu fotosintesis?');
        $response->assertJsonPath('assistant_message.role', Message::ROLE_ASSISTANT);

        $conversation = Conversation::query()->sole();

        $this->assertSame($user->id, $conversation->user_id);
        $this->assertSame(
            [Message::ROLE_USER, Message::ROLE_ASSISTANT],
            $conversation->messages()->orderBy('id')->pluck('role')->all(),
        );
    }

    public function test_follow_up_messages_send_previous_turns_as_context(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $first = $this->actingAs($user)->postJson('/ai-assistant/messages', [
            'message' => 'Apa itu fotosintesis?',
        ]);

        $conversationId = $first->json('conversation.id');

        $this->actingAs($user)->postJson('/ai-assistant/messages', [
            'conversation_id' => $conversationId,
            'message' => 'Lalu mengapa daun berwarna hijau?',
        ])->assertOk();

        Http::assertSent(function (Request $request): bool {
            $contents = $request['contents'] ?? [];

            return collect($contents)->pluck('role')->all() === ['user', 'model', 'user']
                && $contents[0]['parts'][0]['text'] === 'Apa itu fotosintesis?'
                && $contents[2]['parts'][0]['text'] === 'Lalu mengapa daun berwarna hijau?'
                && ($request['systemInstruction']['parts'][0]['text'] ?? '') !== ''
                && ! str_contains($request->url(), 'key=');
        });
    }

    public function test_api_failure_returns_a_clear_error_without_faking_an_answer(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'down']], 500),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/ai-assistant/messages', [
            'message' => 'Jelaskan hukum Newton.',
        ]);

        $response->assertStatus(503);
        $response->assertJsonPath('retryable', true);
        $response->assertJsonMissingPath('assistant_message');

        $this->assertDatabaseCount('messages', 1);
        $this->assertDatabaseHas('messages', ['role' => Message::ROLE_USER]);
    }

    public function test_users_cannot_open_regenerate_or_delete_another_users_conversation(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $conversation = $owner->conversations()->create(['title' => 'Percakapan pribadi']);
        $conversation->messages()->create(['role' => Message::ROLE_USER, 'content' => 'Rahasia']);

        $this->actingAs($intruder)
            ->getJson('/ai-assistant/conversations/'.$conversation->id)
            ->assertNotFound();

        $this->actingAs($intruder)
            ->postJson('/ai-assistant/conversations/'.$conversation->id.'/regenerate')
            ->assertNotFound();

        $this->actingAs($intruder)
            ->deleteJson('/ai-assistant/conversations/'.$conversation->id)
            ->assertNotFound();

        $this->assertDatabaseHas('conversations', ['id' => $conversation->id]);
    }

    public function test_regenerating_replaces_the_last_answer_without_duplicating_the_question(): void
    {
        $this->fakeGemini('Jawaban baru yang lebih jelas.');
        $user = User::factory()->create();
        $conversation = $user->conversations()->create(['title' => 'Latihan']);
        $conversation->messages()->create(['role' => Message::ROLE_USER, 'content' => 'Jelaskan gaya gesek.']);
        $oldAnswer = $conversation->messages()->create(['role' => Message::ROLE_ASSISTANT, 'content' => 'Jawaban lama.']);

        $response = $this->actingAs($user)
            ->postJson('/ai-assistant/conversations/'.$conversation->id.'/regenerate');

        $response->assertOk();
        $response->assertJsonPath('assistant_message.content', 'Jawaban baru yang lebih jelas.');

        $this->assertDatabaseMissing('messages', ['id' => $oldAnswer->id]);
        $this->assertSame(2, $conversation->messages()->count());
        $this->assertSame('Jawaban baru yang lebih jelas.', $conversation->messages()->latest('id')->value('content'));

        // Konteks yang dikirim tidak berisi jawaban lama.
        Http::assertSent(fn (Request $request): bool => collect($request['contents'])->pluck('role')->all() === ['user']);
    }

    public function test_regenerate_is_rejected_when_the_admin_disabled_the_ai(): void
    {
        $this->fakeGemini();
        AiAssistantSettings::update([AiAssistantSettings::AI_ENABLED => false]);

        $user = User::factory()->create();
        $conversation = $user->conversations()->create(['title' => 'Latihan']);
        $conversation->messages()->create(['role' => Message::ROLE_USER, 'content' => 'Jelaskan gaya gesek.']);
        $conversation->messages()->create(['role' => Message::ROLE_ASSISTANT, 'content' => 'Jawaban lama.']);

        $this->actingAs($user)
            ->postJson('/ai-assistant/conversations/'.$conversation->id.'/regenerate')
            ->assertStatus(503)
            ->assertJsonPath('retryable', false);

        Http::assertNothingSent();
        $this->assertSame('Jawaban lama.', $conversation->messages()->latest('id')->value('content'));
    }

    public function test_an_answer_with_only_internal_markers_is_reported_as_a_failure(): void
    {
        $this->fakeGemini('[[keyakinan:90]]');
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/ai-assistant/messages', [
            'message' => 'Apa itu gaya gesek?',
        ])
            ->assertStatus(503)
            ->assertJsonMissingPath('assistant_message');

        $this->assertDatabaseCount('messages', 1);
        $this->assertDatabaseHas('messages', ['role' => Message::ROLE_USER]);
    }

    public function test_deleting_a_conversation_removes_its_messages(): void
    {
        $user = User::factory()->create();
        $conversation = $user->conversations()->create(['title' => 'Hapus aku']);
        $conversation->messages()->create(['role' => Message::ROLE_USER, 'content' => 'Halo']);
        $conversation->messages()->create(['role' => Message::ROLE_ASSISTANT, 'content' => 'Hai']);

        $this->actingAs($user)
            ->deleteJson('/ai-assistant/conversations/'.$conversation->id)
            ->assertOk();

        $this->assertDatabaseCount('conversations', 0);
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_message_length_and_empty_messages_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/ai-assistant/messages', ['message' => str_repeat('a', 4001)])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');

        $this->actingAs($user)
            ->postJson('/ai-assistant/messages', ['message' => '   '])
            ->assertStatus(422);

        $this->assertDatabaseCount('conversations', 0);
    }
}
