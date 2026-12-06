<?php

namespace Tests\Feature;

use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Models\WhatsappWebhookEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class WhatsAppWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const APP_SECRET = 'test-app-secret';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.whatsapp.token' => 'test-wa-token',
            'services.whatsapp.phone_number_id' => '123456789',
            'services.whatsapp.verify_token' => 'test-verify-token',
            'services.whatsapp.app_secret' => self::APP_SECRET,
            'services.whatsapp.graph_version' => 'v26.0',
            'services.whatsapp.ai_enabled' => true,
            'services.gemini.key' => 'test-gemini-key',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $wamid = 'wamid.in.1', string $body = 'Halo, apa itu EduMindAI?'): array
    {
        return [
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => 'waba-1',
                'changes' => [[
                    'field' => 'messages',
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '628000000000',
                            'phone_number_id' => '123456789',
                        ],
                        'contacts' => [[
                            'profile' => ['name' => 'Rina'],
                            'wa_id' => '6281234567890',
                        ]],
                        'messages' => [[
                            'from' => '6281234567890',
                            'id' => $wamid,
                            'timestamp' => (string) now()->timestamp,
                            'type' => 'text',
                            'text' => ['body' => $body],
                        ]],
                    ],
                ]],
            ]],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postWebhook(array $payload, ?string $signature = null): TestResponse
    {
        $body = json_encode($payload);
        $signature ??= 'sha256='.hash_hmac('sha256', $body, self::APP_SECRET);

        return $this->call('POST', '/api/webhooks/whatsapp', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ], $body);
    }

    private function fakeAiAndGraph(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'messages' => [['id' => 'wamid.out.1']],
            ]),
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Halo Rina! EduMindAI adalah platform belajar berbasis AI.']]],
                ]],
            ]),
        ]);
    }

    public function test_verification_returns_the_challenge_as_plain_text(): void
    {
        $response = $this->get('/api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=test-verify-token&hub.challenge=challenge-123');

        $response->assertOk();
        $response->assertSeeText('challenge-123');
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
    }

    public function test_verification_rejects_a_wrong_token(): void
    {
        $this->get('/api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=salah&hub.challenge=x')
            ->assertForbidden();
    }

    public function test_a_post_without_a_valid_signature_is_rejected(): void
    {
        $this->postWebhook($this->payload(), 'sha256=deadbeef')->assertForbidden();

        $this->postWebhook($this->payload(), '')->assertForbidden();

        $this->assertDatabaseCount('whatsapp_webhook_events', 0);
    }

    public function test_a_valid_event_is_stored_and_dispatched_once(): void
    {
        Queue::fake();

        $this->postWebhook($this->payload())->assertOk()->assertJsonPath('status', 'ok');

        $this->assertDatabaseHas('whatsapp_webhook_events', ['event_key' => 'wamid.in.1']);
        Queue::assertPushed(ProcessIncomingWhatsAppMessage::class, 1);
    }

    public function test_events_for_another_phone_number_are_ignored(): void
    {
        Queue::fake();

        $payload = $this->payload();
        $payload['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'] = '999999';

        $this->postWebhook($payload)->assertOk();

        $this->assertDatabaseCount('whatsapp_webhook_events', 0);
        Queue::assertNothingPushed();
    }

    public function test_duplicate_delivery_does_not_create_a_second_conversation_message(): void
    {
        $this->fakeAiAndGraph();

        $this->postWebhook($this->payload())->assertOk();
        $this->postWebhook($this->payload())->assertOk();

        $this->assertSame(1, WhatsappMessage::query()->where('direction', 'in')->count());
        $this->assertSame(1, WhatsappConversation::query()->count());
        $this->assertSame(1, WhatsappMessage::query()->where('sender_type', 'bot')->count());

        $this->assertDatabaseCount('whatsapp_webhook_events', 1);
        $this->assertNotNull(WhatsappWebhookEvent::query()->sole()->processed_at);

        // Balasan yang dikirim ke Graph API memakai nomor pelanggan.
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), '/v26.0/123456789/messages')
            && $request['to'] === '6281234567890'
            && $request['type'] === 'text');
    }

    public function test_status_updates_are_applied_to_the_outbound_message(): void
    {
        $conversation = $this->conversationWithContact();
        $message = $conversation->messages()->create([
            'wamid' => 'wamid.out.9',
            'direction' => WhatsappMessage::DIRECTION_OUT,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'type' => 'text',
            'body' => 'Halo',
            'status' => WhatsappMessage::STATUS_SENT,
            'sent_at' => now(),
        ]);

        $payload = [
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => 'waba-1',
                'changes' => [[
                    'field' => 'messages',
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => ['phone_number_id' => '123456789'],
                        'statuses' => [[
                            'id' => 'wamid.out.9',
                            'status' => 'delivered',
                            'timestamp' => (string) now()->timestamp,
                            'recipient_id' => '6281234567890',
                        ]],
                    ],
                ]],
            ]],
        ];

        $this->postWebhook($payload)->assertOk();

        $message->refresh();

        $this->assertSame(WhatsappMessage::STATUS_DELIVERED, $message->status);
        $this->assertNotNull($message->delivered_at);
        $this->assertDatabaseHas('whatsapp_webhook_events', ['event_key' => 'status:wamid.out.9:delivered']);
    }

    public function test_payloads_that_are_not_whatsapp_events_are_acknowledged_and_ignored(): void
    {
        $this->postWebhook(['object' => 'page', 'entry' => []])
            ->assertOk()
            ->assertJsonPath('status', 'ignored');
    }

    private function conversationWithContact(): WhatsappConversation
    {
        $contact = WhatsappContact::query()->create([
            'wa_id' => '6281234567890',
            'profile_name' => 'Rina',
        ]);

        return WhatsappConversation::query()->create([
            'contact_id' => $contact->id,
            'status' => WhatsappConversation::STATUS_BOT,
            'last_message_at' => now(),
        ]);
    }
}
