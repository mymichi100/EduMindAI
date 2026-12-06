<?php

namespace Tests\Feature;

use App\Jobs\SendWhatsAppMessage;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppClient;
use App\Services\WhatsApp\WhatsAppFormatter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppSendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.whatsapp.token' => 'test-wa-token',
            'services.whatsapp.phone_number_id' => '123456789',
            'services.whatsapp.base_url' => 'https://graph.facebook.com',
            'services.whatsapp.graph_version' => 'v26.0',
        ]);
    }

    public function test_outbound_message_is_sent_with_bearer_token_and_marked_sent(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.out.77']]]),
        ]);

        $message = $this->outboundMessage();

        (new SendWhatsAppMessage($message->id))->handle(app(WhatsAppClient::class));

        $message->refresh();

        $this->assertSame(WhatsappMessage::STATUS_SENT, $message->status);
        $this->assertSame('wamid.out.77', $message->wamid);
        $this->assertNotNull($message->sent_at);

        Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-wa-token')
            && str_contains($request->url(), 'https://graph.facebook.com/v26.0/123456789/messages')
            && $request['messaging_product'] === 'whatsapp'
            && $request['to'] === '6281234567890'
            && $request['text']['body'] === 'Halo dari EduMindAI');
    }

    public function test_permanent_api_error_is_recorded_without_infinite_retry(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'error' => ['code' => 131026, 'message' => 'Message undeliverable'],
            ], 400),
        ]);

        $message = $this->outboundMessage();

        (new SendWhatsAppMessage($message->id))->handle(app(WhatsAppClient::class));

        $message->refresh();

        $this->assertSame(WhatsappMessage::STATUS_FAILED, $message->status);
        $this->assertSame('131026', $message->error_code);
    }

    public function test_unconfigured_service_marks_the_message_failed_without_http_call(): void
    {
        Http::fake();
        config(['services.whatsapp.token' => '']);

        $message = $this->outboundMessage();

        (new SendWhatsAppMessage($message->id))->handle(app(WhatsAppClient::class));

        $message->refresh();

        $this->assertSame(WhatsappMessage::STATUS_FAILED, $message->status);
        $this->assertSame('not_configured', $message->error_code);
        Http::assertNothingSent();
    }

    public function test_connection_status_reports_expired_access_token(): void
    {
        config(['services.whatsapp.health_check' => true]);

        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'error' => ['message' => 'Session has expired', 'code' => 190],
            ], 401),
        ]);

        $status = app(WhatsAppClient::class)->connectionStatus(true);

        $this->assertSame('auth_error', $status['state']);
        $this->assertTrue($status['blocking']);
        $this->assertSame('190', $status['error_code']);
    }

    public function test_formatter_converts_markdown_and_splits_long_messages(): void
    {
        $formatter = app(WhatsAppFormatter::class);

        $this->assertSame("*Halo*\n_baru_", $formatter->format('**Halo**'."\n".'__baru__'));

        $chunks = $formatter->split(str_repeat('a', 10000), 4096);

        $this->assertCount(3, $chunks);

        foreach ($chunks as $chunk) {
            $this->assertLessThanOrEqual(4096, mb_strlen($chunk));
        }

        $this->assertSame(10000, array_sum(array_map('mb_strlen', $chunks)));
    }

    private function outboundMessage(): WhatsappMessage
    {
        $contact = WhatsappContact::query()->create([
            'wa_id' => '6281234567890',
            'profile_name' => 'Rina',
        ]);

        $conversation = WhatsappConversation::query()->create([
            'contact_id' => $contact->id,
            'status' => WhatsappConversation::STATUS_BOT,
            'last_message_at' => now(),
        ]);

        return $conversation->messages()->create([
            'direction' => WhatsappMessage::DIRECTION_OUT,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'type' => 'text',
            'body' => 'Halo dari EduMindAI',
            'status' => WhatsappMessage::STATUS_QUEUED,
        ]);
    }
}
