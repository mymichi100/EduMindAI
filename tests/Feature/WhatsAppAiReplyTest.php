<?php

namespace Tests\Feature;

use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Jobs\SendWhatsAppMessage;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Models\WhatsappWebhookEvent;
use App\Services\WhatsApp\CustomerServiceResponder;
use App\Services\WhatsApp\WhatsAppFormatter;
use App\Services\WhatsApp\WhatsAppMessenger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WhatsAppAiReplyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.whatsapp.ai_enabled' => true,
            'services.whatsapp.ai_daily_limit' => 100,
            'services.whatsapp.ai_hourly_limit_per_contact' => 20,
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);

        Queue::fake();
    }

    public function test_bot_replies_with_gemini_and_stores_the_answer(): void
    {
        $this->fakeGemini('Halo Rina! EduMindAI punya AI Tutor, Latihan Soal, dan Study Planner.');

        $conversation = $this->conversation();
        $event = $this->event('wamid.in.10');

        $this->runJob('wamid.in.10', 'Halo, apa saja fitur EduMindAI?', $event);

        $conversation->refresh();

        $this->assertSame(WhatsappConversation::STATUS_BOT, $conversation->status);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'direction' => WhatsappMessage::DIRECTION_OUT,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'body' => 'Halo Rina! EduMindAI punya AI Tutor, Latihan Soal, dan Study Planner.',
        ]);
        $this->assertNotNull($conversation->window_expires_at);
        $this->assertNotNull($event->fresh()->processed_at);
        Queue::assertPushed(SendWhatsAppMessage::class);
    }

    public function test_ai_does_not_reply_after_admin_takes_over(): void
    {
        Http::fake();

        $conversation = $this->conversation(WhatsappConversation::STATUS_HANDLED);
        $event = $this->event('wamid.in.11');

        $this->runJob('wamid.in.11', 'Halo, masih ada?', $event);

        $this->assertSame(1, $conversation->messages()->count());
        $this->assertDatabaseMissing('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => WhatsappMessage::SENDER_BOT,
        ]);
        Http::assertNothingSent();
        Queue::assertNothingPushed();
        $this->assertNotNull($event->fresh()->processed_at);
    }

    public function test_keyword_handoff_escalates_and_stops_ai(): void
    {
        Http::fake();

        $conversation = $this->conversation();
        $event = $this->event('wamid.in.12');

        $this->runJob('wamid.in.12', 'Saya mau bicara dengan admin, ada komplain.', $event);

        $conversation->refresh();

        $this->assertSame(WhatsappConversation::STATUS_WAITING, $conversation->status);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'body' => CustomerServiceResponder::HANDOFF_MESSAGE,
        ]);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => WhatsappMessage::SENDER_SYSTEM,
        ]);
        Http::assertNothingSent();
        Queue::assertPushed(SendWhatsAppMessage::class);
    }

    public function test_quota_exhaustion_falls_back_to_admin_without_calling_gemini(): void
    {
        Http::fake();
        config(['services.whatsapp.ai_daily_limit' => 1]);
        Cache::put('whatsapp:ai:daily:'.now()->toDateString(), 1, now()->endOfDay());

        $conversation = $this->conversation();
        $event = $this->event('wamid.in.13');

        $this->runJob('wamid.in.13', 'Jelaskan fitur Study Planner.', $event);

        $conversation->refresh();

        $this->assertSame(WhatsappConversation::STATUS_WAITING, $conversation->status);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'body' => CustomerServiceResponder::FALLBACK_MESSAGE,
        ]);
        Http::assertNothingSent();
    }

    public function test_ai_failure_escalates_instead_of_throwing(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'down']], 500),
        ]);

        $conversation = $this->conversation();
        $event = $this->event('wamid.in.14');

        $this->runJob('wamid.in.14', 'Halo?', $event);

        $conversation->refresh();

        $this->assertSame(WhatsappConversation::STATUS_WAITING, $conversation->status);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'body' => CustomerServiceResponder::FALLBACK_MESSAGE,
        ]);
        $this->assertNotNull($event->fresh()->processed_at);
    }

    public function test_non_text_message_is_stored_and_escalated(): void
    {
        Http::fake();

        $conversation = $this->conversation();
        $event = $this->event('wamid.in.15');

        $this->runJob('wamid.in.15', '', $event, 'image');

        $conversation->refresh();

        $this->assertSame(WhatsappConversation::STATUS_WAITING, $conversation->status);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'type' => 'image',
            'direction' => WhatsappMessage::DIRECTION_IN,
        ]);
        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'body' => CustomerServiceResponder::MEDIA_MESSAGE,
        ]);
    }

    public function test_a_closed_conversation_reopens_when_the_customer_writes_again(): void
    {
        $this->fakeGemini('Halo lagi!');

        $conversation = $this->conversation(WhatsappConversation::STATUS_CLOSED);
        $event = $this->event('wamid.in.16');

        $this->runJob('wamid.in.16', 'Halo, saya kembali.', $event);

        $this->assertSame(WhatsappConversation::STATUS_BOT, $conversation->fresh()->status);
    }

    private function runJob(string $wamid, string $body, WhatsappWebhookEvent $event, string $type = 'text'): void
    {
        $message = [
            'wamid' => $wamid,
            'from' => '6281234567890',
            'type' => $type,
            'body' => $body,
            'profile_name' => 'Rina',
            'phone_number_id' => '123456789',
            'timestamp' => now()->timestamp,
            'raw' => ['id' => $wamid, 'from' => '6281234567890', 'type' => $type],
        ];

        (new ProcessIncomingWhatsAppMessage($message, $event->id))->handle(
            app(WhatsAppFormatter::class),
            app(WhatsAppMessenger::class),
            app(CustomerServiceResponder::class),
        );
    }

    private function conversation(string $status = WhatsappConversation::STATUS_BOT): WhatsappConversation
    {
        $contact = WhatsappContact::query()->create([
            'wa_id' => '6281234567890',
            'profile_name' => 'Rina',
            'last_inbound_at' => now(),
            'opted_in_at' => now(),
        ]);

        return WhatsappConversation::query()->create([
            'contact_id' => $contact->id,
            'status' => $status,
            'last_message_at' => now()->subMinutes(5),
            'window_expires_at' => now()->addHours(20),
        ]);
    }

    private function event(string $wamid): WhatsappWebhookEvent
    {
        return WhatsappWebhookEvent::query()->create([
            'event_key' => $wamid,
            'field' => 'messages',
            'payload' => ['id' => $wamid],
        ]);
    }

    private function fakeGemini(string $answer): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => $answer]]],
                ]],
            ]),
        ]);
    }
}
