<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppCsInboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.whatsapp.token' => 'test-wa-token',
            'services.whatsapp.phone_number_id' => '123456789',
            'services.whatsapp.verify_token' => 'verify-token',
            'services.whatsapp.app_secret' => 'app-secret',
            'services.whatsapp.base_url' => 'https://graph.facebook.com',
            'services.whatsapp.graph_version' => 'v26.0',
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function conversation(array $attributes = []): WhatsappConversation
    {
        $contact = WhatsappContact::create([
            'wa_id' => '6281234567890',
            'profile_name' => 'Rina Kartika',
        ]);

        $conversation = WhatsappConversation::create(array_merge([
            'contact_id' => $contact->id,
            'status' => WhatsappConversation::STATUS_WAITING,
            'last_message_at' => now()->subMinutes(5),
            'window_expires_at' => now()->addHours(20),
            'last_message_preview' => 'Tolong hubungkan dengan admin ya.',
            'unread_for_admin' => 2,
        ], $attributes));

        $conversation->messages()->create([
            'wamid' => 'wamid.in.1',
            'direction' => WhatsappMessage::DIRECTION_IN,
            'sender_type' => WhatsappMessage::SENDER_CONTACT,
            'type' => 'text',
            'body' => 'Halo, akun saya tidak bisa login.',
            'status' => WhatsappMessage::STATUS_RECEIVED,
        ]);

        $conversation->messages()->create([
            'wamid' => 'wamid.out.1',
            'direction' => WhatsappMessage::DIRECTION_OUT,
            'sender_type' => WhatsappMessage::SENDER_BOT,
            'type' => 'text',
            'body' => 'Baik, permintaanmu sudah saya teruskan ke admin.',
            'status' => WhatsappMessage::STATUS_SENT,
        ]);

        return $conversation;
    }

    public function test_dashboard_and_inbox_render_real_conversation_data(): void
    {
        $this->conversation();

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.whatsapp.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Customer Service')
            ->assertSee('Rina Kartika')
            ->assertSee('Antrean Menunggu Admin');

        $this->actingAs($admin)
            ->get(route('admin.whatsapp.inbox'))
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertSee('+62 812-3456-7890')
            ->assertSee('Tolong hubungkan dengan admin ya.');
    }

    public function test_inbox_status_filter_only_shows_matching_conversations(): void
    {
        $this->conversation();

        $contact = WhatsappContact::create([
            'wa_id' => '6289999999999',
            'profile_name' => 'Bagus Setiawan',
        ]);

        WhatsappConversation::create([
            'contact_id' => $contact->id,
            'status' => WhatsappConversation::STATUS_BOT,
            'last_message_at' => now(),
            'window_expires_at' => now()->addHours(24),
            'last_message_preview' => 'Terima kasih infonya.',
            'unread_for_admin' => 0,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.whatsapp.inbox', ['status' => WhatsappConversation::STATUS_WAITING]))
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertDontSee('Bagus Setiawan');
    }

    public function test_only_admins_can_open_whatsapp_cs_pages(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($user)
            ->get(route('admin.whatsapp.inbox'))
            ->assertForbidden();

        auth()->guard('web')->logout();
        $this->app['auth']->forgetGuards();

        $this->get(route('admin.whatsapp.inbox'))
            ->assertRedirect(route('login'));
    }

    public function test_chat_panel_shows_bubbles_and_marks_messages_as_read(): void
    {
        $conversation = $this->conversation();

        $this->actingAs($this->admin())
            ->get(route('admin.whatsapp.conversation', $conversation))
            ->assertOk()
            ->assertSee('Halo, akun saya tidak bisa login.')
            ->assertSee('Baik, permintaanmu sudah saya teruskan ke admin.')
            ->assertSee('Ambil alih')
            ->assertSee('Kirim pesan');

        $this->assertSame(0, $conversation->fresh()->unread_for_admin);
    }

    public function test_admin_reply_api_sends_message_and_takes_over_conversation(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.reply.1']]]),
        ]);

        $conversation = $this->conversation();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson(route('admin.whatsapp.api.conversations.reply', $conversation), [
                'body' => 'Halo Rina, saya Sari dari tim EduMindAI.',
            ])
            ->assertCreated();

        $conversation->refresh();

        $this->assertSame(WhatsappConversation::STATUS_HANDLED, $conversation->status);
        $this->assertSame($admin->id, $conversation->assigned_admin_id);

        $this->assertDatabaseHas('whatsapp_messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => WhatsappMessage::SENDER_ADMIN,
            'admin_id' => $admin->id,
            'body' => 'Halo Rina, saya Sari dari tim EduMindAI.',
        ]);
    }

    public function test_mode_and_status_endpoints_update_the_conversation(): void
    {
        $conversation = $this->conversation();

        $admin = $this->admin();

        $this->actingAs($admin)
            ->patchJson(route('admin.whatsapp.api.conversations.mode', $conversation), ['mode' => 'ai'])
            ->assertOk();

        $this->assertSame(WhatsappConversation::STATUS_BOT, $conversation->fresh()->status);

        $this->actingAs($admin)
            ->patchJson(route('admin.whatsapp.api.conversations.mode', $conversation), ['mode' => 'admin'])
            ->assertOk();

        $this->assertSame(WhatsappConversation::STATUS_HANDLED, $conversation->fresh()->status);

        $this->actingAs($admin)
            ->patchJson(route('admin.whatsapp.api.conversations.status', $conversation), ['status' => 'selesai'])
            ->assertOk();

        $this->assertSame(WhatsappConversation::STATUS_CLOSED, $conversation->fresh()->status);
    }

    public function test_settings_page_warns_when_meta_rejects_the_token(): void
    {
        config(['services.whatsapp.health_check' => true]);

        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'error' => ['code' => 190, 'message' => 'Session has expired'],
            ], 401),
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.whatsapp.settings'))
            ->assertOk()
            ->assertSee('Kredensial ditolak')
            ->assertSee('Balasan admin tidak dapat dikirim ke WhatsApp')
            ->assertSee('php artisan config:clear')
            ->assertDontSee('test-wa-token');
    }

    public function test_settings_page_shows_connection_state_without_secrets(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.whatsapp.settings'))
            ->assertOk()
            ->assertSee('Pengaturan WhatsApp')
            ->assertSee('Tersimpan')
            ->assertDontSee('test-wa-token')
            ->assertDontSee('app-secret');
    }
}
