<?php

namespace Tests\Feature;

use App\Models\AiKnowledgeCategory;
use App\Models\AiKnowledgeEntry;
use App\Models\AiSetting;
use App\Models\Message;
use App\Models\User;
use App\Services\KnowledgeBaseService;
use App\Support\AiAssistantSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAiAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Cache statis AiSetting bisa terbawa antar test dalam satu proses.
        AiSetting::flushCache();
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function entry(array $attributes = []): AiKnowledgeEntry
    {
        return AiKnowledgeEntry::query()->create(array_merge([
            'title' => 'Cara Reset Password',
            'slug' => 'cara-reset-password',
            'keywords' => 'lupa password, reset akun',
            'content' => 'Buka halaman Lupa Password, masukkan email terdaftar, lalu ikuti tautan reset yang dikirim ke email.',
            'priority' => 10,
            'is_active' => true,
        ], $attributes));
    }

    public function test_only_admins_can_open_the_ai_assistant_pages(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->get(route('admin.ai-assistant.knowledge.index'))->assertRedirect(route('login'));

        foreach ([
            'admin.ai-assistant.knowledge.index',
            'admin.ai-assistant.knowledge.create',
            'admin.ai-assistant.settings.edit',
            'admin.ai-assistant.conversations.index',
        ] as $route) {
            $this->actingAs($user)->get(route($route))->assertForbidden();
        }
    }

    public function test_admin_can_open_knowledge_base_and_settings_pages(): void
    {
        $this->entry();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.ai-assistant.knowledge.index'))
            ->assertOk()
            ->assertSee('Knowledge Base AI')
            ->assertSee('Cara Reset Password');

        $this->actingAs($admin)
            ->get(route('admin.ai-assistant.knowledge.create'))
            ->assertOk()
            ->assertSee('Tambah Pengetahuan');

        $this->actingAs($admin)
            ->get(route('admin.ai-assistant.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan AI Assistant')
            ->assertSee('Admin EduMindAI');
    }

    public function test_admin_can_create_update_and_delete_a_knowledge_entry(): void
    {
        $admin = $this->admin();
        $category = AiKnowledgeCategory::query()->create([
            'name' => 'Akun',
            'slug' => 'akun',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.ai-assistant.knowledge.store'), [
            'title' => 'Cara Mengubah Email Akun',
            'category_id' => $category->id,
            'keywords' => 'ganti email, ubah email',
            'content' => 'Buka halaman profil, pilih Ubah Email, lalu verifikasi alamat email baru melalui tautan yang dikirim.',
            'priority' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('admin.ai-assistant.knowledge.index'));

        $entry = AiKnowledgeEntry::where('title', 'Cara Mengubah Email Akun')->firstOrFail();

        $this->assertSame('cara-mengubah-email-akun', $entry->slug);
        $this->assertSame($category->id, $entry->category_id);
        $this->assertSame($admin->id, $entry->created_by);
        $this->assertDatabaseHas('activity_logs', ['action' => 'ai.knowledge.created']);

        $this->actingAs($admin)->get(route('admin.ai-assistant.knowledge.edit', $entry))
            ->assertOk()
            ->assertSee('Cara Mengubah Email Akun');

        $this->actingAs($admin)->put(route('admin.ai-assistant.knowledge.update', $entry), [
            'title' => 'Cara Mengubah Email Akun (Diperbarui)',
            'category_id' => $category->id,
            'keywords' => 'ganti email',
            'content' => 'Langkah diperbarui: buka profil, pilih Ubah Email, lalu konfirmasi lewat email.',
            'priority' => 9,
            'is_active' => '0',
        ])->assertRedirect(route('admin.ai-assistant.knowledge.index'));

        $entry->refresh();
        $this->assertSame('Cara Mengubah Email Akun (Diperbarui)', $entry->title);
        $this->assertFalse($entry->is_active);
        $this->assertSame($admin->id, $entry->updated_by);

        $this->actingAs($admin)->delete(route('admin.ai-assistant.knowledge.destroy', $entry))
            ->assertRedirect(route('admin.ai-assistant.knowledge.index'));

        $this->assertDatabaseMissing('ai_knowledge_entries', ['id' => $entry->id]);
    }

    public function test_knowledge_entry_needs_a_long_enough_title_and_content(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.ai-assistant.knowledge.store'), [
                'title' => 'Aku',
                'content' => 'Terlalu pendek.',
            ])
            ->assertSessionHasErrors(['title', 'content']);

        $this->assertDatabaseCount('ai_knowledge_entries', 0);
    }

    public function test_admin_can_save_ai_settings_that_drive_the_assistant(): void
    {
        $this->actingAs($this->admin())->put(route('admin.ai-assistant.settings.update'), [
            'admin_name' => 'Sari EduMindAI',
            'admin_whatsapp' => '0812-3456-7890',
            'handoff_message' => 'Silakan hubungi {admin_name} di WhatsApp {admin_whatsapp} untuk bantuan lanjutan.',
            'min_confidence' => 75,
        ])->assertRedirect(route('admin.ai-assistant.settings.edit'));

        $this->assertDatabaseHas('ai_settings', ['key' => AiAssistantSettings::ADMIN_NAME, 'value' => 'Sari EduMindAI']);

        // Checkbox tidak dikirim berarti AI dinonaktifkan.
        $this->assertFalse(AiAssistantSettings::enabled());
        $this->assertSame(75, AiAssistantSettings::minConfidence());
        $this->assertSame('+6281234567890', AiAssistantSettings::adminWhatsappLabel());
        $this->assertSame(
            'Silakan hubungi Sari EduMindAI di WhatsApp +6281234567890 untuk bantuan lanjutan.',
            AiAssistantSettings::handoffMessage(),
        );
    }

    public function test_ai_settings_reject_an_invalid_whatsapp_number(): void
    {
        $this->actingAs($this->admin())->put(route('admin.ai-assistant.settings.update'), [
            'admin_name' => 'Admin',
            'admin_whatsapp' => 'bukan nomor',
            'handoff_message' => 'Silakan hubungi admin untuk bantuan lebih lanjut.',
            'min_confidence' => 60,
        ])->assertSessionHasErrors('admin_whatsapp');

        $this->assertDatabaseMissing('ai_settings', ['key' => AiAssistantSettings::ADMIN_NAME]);
    }

    public function test_conversation_history_lists_and_filters_escalated_conversations(): void
    {
        $user = User::factory()->create(['name' => 'Rani Siswa']);
        $admin = $this->admin();

        $normal = $user->conversations()->create(['title' => 'Belajar Fotosintesis']);
        $normal->messages()->create(['role' => Message::ROLE_USER, 'content' => 'Apa itu fotosintesis?']);
        $normal->messages()->create(['role' => Message::ROLE_ASSISTANT, 'content' => 'Fotosintesis adalah proses tumbuhan membuat makanan.']);

        $escalated = $user->conversations()->create([
            'title' => 'Masalah Pembayaran',
            'escalated_at' => now(),
            'escalation_reason' => 'Pengguna meminta bantuan admin.',
        ]);
        $escalated->messages()->create(['role' => Message::ROLE_USER, 'content' => 'Saya mau bicara dengan admin.']);

        $this->actingAs($admin)
            ->get(route('admin.ai-assistant.conversations.index'))
            ->assertOk()
            ->assertSee('Riwayat AI Assistant')
            ->assertSee('Belajar Fotosintesis')
            ->assertSee('Masalah Pembayaran')
            ->assertSee('Rani Siswa');

        $this->actingAs($admin)
            ->get(route('admin.ai-assistant.conversations.index', ['status' => 'eskalasi']))
            ->assertOk()
            ->assertSee('Masalah Pembayaran')
            ->assertDontSee('Belajar Fotosintesis');

        $this->actingAs($admin)
            ->get(route('admin.ai-assistant.conversations.show', $escalated))
            ->assertOk()
            ->assertSee('Saya mau bicara dengan admin.')
            ->assertSee('Rani Siswa');
    }

    public function test_knowledge_base_search_finds_matching_entries_and_respects_the_toggle(): void
    {
        $this->entry();

        $service = app(KnowledgeBaseService::class);

        $result = $service->search('Bagaimana cara reset password?');
        $this->assertCount(1, $result['entries']);
        $this->assertSame('Cara Reset Password', $result['entries']->first()->title);
        $this->assertSame(100, $result['confidence']);
        $this->assertStringContainsString('Lupa Password', $service->context($result['entries']));

        // Entri nonaktif tidak boleh dipakai sebagai konteks jawaban.
        AiKnowledgeEntry::query()->update(['is_active' => false]);
        $this->assertSame(0, $service->search('reset password')['confidence']);
        $this->assertFalse($service->hasEntries());

        AiKnowledgeEntry::query()->update(['is_active' => true]);

        // Toggle Knowledge Base dari panel admin langsung memengaruhi pencarian.
        AiAssistantSettings::update([AiAssistantSettings::KNOWLEDGE_BASE_ENABLED => false]);
        $this->assertSame(0, $service->search('reset password')['confidence']);
    }
}
