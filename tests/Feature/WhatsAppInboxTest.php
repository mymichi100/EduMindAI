<?php

namespace Tests\Feature;

use App\Jobs\SendWhatsAppMessage;
use App\Models\User;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WhatsAppInboxTest extends TestCase
{
    use RefreshDatabase;

    private static int $contactSequence = 0;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.whatsapp.token' => 'test-wa-token',
            'services.whatsapp.phone_number_id' => '123456789',
            'services.whatsapp.verify_token' => 'test-verify-token',
            'services.whatsapp.app_secret' => 'test-app-secret',
            'services.gemini.key' => 'test-gemini-key',
        ]);
    }

    public function test_guests_and_non_admins_cannot_read_the_inbox(): void
    {
        $this->getJson('/admin/whatsapp/api/stats')->assertUnauthorized();

        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)->getJson('/admin/whatsapp/api/conversations')->assertForbidden();
        $this->actingAs($user)->getJson('/admin/whatsapp/api/settings')->assertForbidden();
    }

    public function test_admin_can_read_stats_and_settings_without_secrets(): void
    {
        $admin = $this->admin();
        $this->conversation();

        $this->actingAs($admin)->getJson('/admin/whatsapp/api/stats')
            ->assertOk()
            ->assertJsonPath('data.total', 1)
            ->assertJsonPath('data.waiting', 1)
            ->assertJsonStructure(['data' => ['total_contacts', 'ai_active', 'unread_total']]);

        $this->actingAs($admin)->getJson('/admin/whatsapp/api/settings')
            ->assertOk()
            ->assertJsonPath('data.configured', true)
            ->assertJsonPath('data.ai_configured', true)
            ->assertJsonMissingPath('data.token')
            ->assertJsonMissingPath('data.app_secret');
    }

    public function test_conversation_list_supports_status_filter_and_search(): void
    {
        $admin = $this->admin();
        $conversation = $this->conversation();

        $this->actingAs($admin)->getJson('/admin/whatsapp/api/conversations')
            ->assertOk()
            ->assertJsonPath('data.0.id', $conversation->id)
            ->assertJsonPath('data.0.contact.name', 'Rina')
            ->assertJsonPath('data.0.unread', 2)
            ->assertJsonPath('data.0.last_from', 'contact');

        $this->actingAs($admin)->getJson('/admin/whatsapp/api/conversations?status=bot')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->actingAs($admin)->getJson('/admin/whatsapp/api/conversations?search=628123')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_opening_a_conversation_clears_the_unread_badge(): void
    {
        $admin = $this->admin();
        $conversation = $this->conversation();

        $this->actingAs($admin)->getJson('/admin/whatsapp/api/conversations/'.$conversation->id)
            ->assertOk()
            ->assertJsonPath('data.id', $conversation->id)
            ->assertJsonPath('data.unread', 0)
            ->assertJsonPath('meta.messages_count', 1);

        $this->assertSame(0, $conversation->fresh()->unread_for_admin);
    }

    public function test_message_history_can_be_polled_incrementally(): void
    {
        $admin = $this->admin();
        $conversation = $this->conversation();
        $first = $conversation->messages()->latest('id')->first();

        $second = $conversation->messages()->create([
            'direction' => WhatsappMessage::DIRECTION_OUT,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'type' => 'text',
            'body' => 'Halo, ada yang bisa dibantu?',
            'status' => WhatsappMessage::STATUS_SENT,
        ]);

        $this->actingAs($admin)
            ->getJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/messages?after_id='.$first->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $second->id)
            ->assertJsonPath('data.0.from', 'bot')
            ->assertJsonPath('meta.last_id', $second->id);
    }

    public function test_admin_reply_takes_over_the_conversation_and_queues_delivery(): void
    {
        Queue::fake();

        $admin = $this->admin();
        $conversation = $this->conversation();

        $this->actingAs($admin)
            ->postJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/messages', [
                'body' => 'Halo Rina, saya admin EduMindAI. Ada yang bisa dibantu?',
            ])
            ->assertCreated()
            ->assertJsonPath('data.0.sender_type', 'admin')
            ->assertJsonPath('conversation.status', 'ditangani')
            ->assertJsonPath('conversation.assigned_admin.id', $admin->id);

        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => WhatsappMessage::SENDER_ADMIN,
            'admin_id' => $admin->id,
            'body' => 'Halo Rina, saya admin EduMindAI. Ada yang bisa dibantu?',
        ]);

        Queue::assertPushed(SendWhatsAppMessage::class);
        $this->assertDatabaseHas('activity_logs', ['action' => 'whatsapp.replied']);
    }

    public function test_reply_is_blocked_when_meta_rejects_the_access_token(): void
    {
        Queue::fake();

        config(['services.whatsapp.health_check' => true]);

        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'error' => [
                    'message' => 'Error validating access token: Session has expired.',
                    'type' => 'OAuthException',
                    'code' => 190,
                    'error_subcode' => 463,
                ],
            ], 401),
        ]);

        $admin = $this->admin();
        $conversation = $this->conversation();

        $this->actingAs($admin)
            ->postJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/messages', ['body' => 'Halo Rina'])
            ->assertStatus(422)
            ->assertJsonPath('code', 'whatsapp_unavailable')
            ->assertJsonPath('whatsapp.state', 'auth_error')
            ->assertJsonPath('whatsapp.error_code', '190');

        Queue::assertNothingPushed();
        $this->assertDatabaseMissing('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'body' => 'Halo Rina',
        ]);
    }

    public function test_reply_is_blocked_outside_the_service_window_and_when_closed(): void
    {
        Queue::fake();

        $admin = $this->admin();

        $expired = $this->conversation(['window_expires_at' => now()->subMinute()]);

        $this->actingAs($admin)
            ->postJson('/admin/whatsapp/api/conversations/'.$expired->id.'/messages', ['body' => 'Halo'])
            ->assertStatus(422)
            ->assertJsonPath('code', 'window_expired');

        $closed = $this->conversation(['status' => WhatsappConversation::STATUS_CLOSED]);

        $this->actingAs($admin)
            ->postJson('/admin/whatsapp/api/conversations/'.$closed->id.'/messages', ['body' => 'Halo'])
            ->assertStatus(422)
            ->assertJsonPath('code', 'conversation_closed');

        Queue::assertNothingPushed();
    }

    public function test_reply_body_is_validated(): void
    {
        $admin = $this->admin();
        $conversation = $this->conversation();

        $this->actingAs($admin)
            ->postJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/messages', ['body' => '   '])
            ->assertStatus(422)
            ->assertJsonValidationErrors('body');

        $this->actingAs($admin)
            ->postJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/messages', [
                'body' => str_repeat('a', 4097),
            ])
            ->assertStatus(422);
    }

    public function test_admin_can_switch_mode_and_status(): void
    {
        $admin = $this->admin();
        $conversation = $this->conversation();

        $this->actingAs($admin)
            ->patchJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/mode', ['mode' => 'admin'])
            ->assertOk()
            ->assertJsonPath('data.status', 'ditangani')
            ->assertJsonPath('data.assigned_admin.id', $admin->id);

        $this->actingAs($admin)
            ->patchJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/mode', ['mode' => 'ai'])
            ->assertOk()
            ->assertJsonPath('data.status', 'bot')
            ->assertJsonPath('data.assigned_admin', null);

        $this->actingAs($admin)
            ->patchJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/status', ['status' => 'selesai'])
            ->assertOk()
            ->assertJsonPath('data.status', 'selesai');

        $this->actingAs($admin)
            ->patchJson('/admin/whatsapp/api/conversations/'.$conversation->id.'/status', ['status' => 'ngawur'])
            ->assertStatus(422);
    }

    public function test_reply_to_a_missing_conversation_returns_404(): void
    {
        $this->actingAs($this->admin())
            ->postJson('/admin/whatsapp/api/conversations/999999/messages', ['body' => 'Halo'])
            ->assertNotFound();
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function conversation(array $attributes = []): WhatsappConversation
    {
        $contact = WhatsappContact::query()->create([
            'wa_id' => '628123'.str_pad((string) ++self::$contactSequence, 6, '0', STR_PAD_LEFT),
            'profile_name' => 'Rina',
            'last_inbound_at' => now(),
            'opted_in_at' => now(),
        ]);

        $conversation = WhatsappConversation::query()->create(array_merge([
            'contact_id' => $contact->id,
            'status' => WhatsappConversation::STATUS_WAITING,
            'last_message_at' => now(),
            'window_expires_at' => now()->addHours(20),
            'last_message_preview' => 'Halo, saya butuh bantuan',
            'unread_for_admin' => 2,
        ], $attributes));

        $conversation->messages()->create([
            'direction' => WhatsappMessage::DIRECTION_IN,
            'sender_type' => WhatsappMessage::SENDER_CONTACT,
            'type' => 'text',
            'body' => 'Halo, saya butuh bantuan',
            'status' => WhatsappMessage::STATUS_RECEIVED,
        ]);

        return $conversation;
    }
}
