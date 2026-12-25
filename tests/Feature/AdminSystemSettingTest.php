<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\User;
use App\Services\AppSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSystemSettingTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function student(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_guest_and_student_cannot_access_or_change_system_settings(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
        $this->put(route('admin.settings.update'), ['announcement_enabled' => '1'])->assertRedirect(route('login'));

        $student = $this->student();

        $this->actingAs($student)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($student)->put(route('admin.settings.update'), [
            'announcement_enabled' => '1',
            'announcement_title' => 'Curang',
        ])->assertForbidden();

        $this->assertDatabaseCount('app_settings', 0);
    }

    public function test_admin_can_open_system_settings_page_without_secrets(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Sistem')
            ->assertSee('Pengumuman Siswa')
            ->assertSee('Pengaturan aplikasi yang aman disimpan di database');
    }

    public function test_admin_can_save_allowed_settings(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'announcement_enabled' => '1',
            'announcement_title' => 'Ujian Semester',
            'announcement_message' => 'Latihan soal tersedia di perpustakaan.',
            'support_email' => 'bantuan@edumindai.test',
        ])->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status', 'Pengaturan sistem berhasil disimpan.');

        $settings = app(AppSettings::class)->all();

        $this->assertTrue($settings['announcement_enabled']);
        $this->assertSame('Ujian Semester', $settings['announcement_title']);
        $this->assertSame('Latihan soal tersedia di perpustakaan.', $settings['announcement_message']);
        $this->assertSame('bantuan@edumindai.test', $settings['support_email']);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertSee('Ujian Semester')
            ->assertSee('bantuan@edumindai.test');
    }

    public function test_settings_defaults_are_safe_when_database_empty(): void
    {
        $settings = app(AppSettings::class)->all();

        $this->assertFalse($settings['announcement_enabled']);
        $this->assertSame('', $settings['announcement_title']);
        $this->assertSame('', $settings['announcement_message']);
        $this->assertSame('', $settings['support_email']);

        $this->actingAs($this->student())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pengumuman');
    }

    public function test_validation_rejects_invalid_support_email_and_long_fields(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'announcement_title' => str_repeat('a', 121),
            'announcement_message' => str_repeat('b', 1001),
            'support_email' => 'bukan-email',
        ])->assertSessionHasErrors(['announcement_title', 'announcement_message', 'support_email']);

        $this->assertDatabaseCount('app_settings', 0);
    }

    public function test_secret_keys_are_never_stored_in_database(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'announcement_enabled' => '1',
            'announcement_title' => 'Aman',
            'announcement_message' => 'Hanya pengumuman.',
            'support_email' => 'bantuan@edumindai.test',
            'gemini_api_key' => 'fake-gemini-secret',
            'whatsapp_token' => 'fake-whatsapp-secret',
            'google_client_secret' => 'fake-google-secret',
            'app_key' => 'base64:fake',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseMissing('app_settings', ['key' => 'gemini_api_key']);
        $this->assertDatabaseMissing('app_settings', ['key' => 'whatsapp_token']);
        $this->assertDatabaseMissing('app_settings', ['key' => 'google_client_secret']);
        $this->assertDatabaseMissing('app_settings', ['key' => 'app_key']);

        $stored = AppSetting::pluck('key')->all();
        sort($stored);

        $this->assertSame([
            'announcement_enabled',
            'announcement_message',
            'announcement_title',
            'support_email',
        ], $stored);

        $this->assertDatabaseMissing('app_settings', ['value' => 'fake-gemini-secret']);
        $this->assertDatabaseMissing('app_settings', ['value' => 'fake-whatsapp-secret']);
        $this->assertDatabaseMissing('app_settings', ['value' => 'fake-google-secret']);
    }

    public function test_posting_secret_like_keys_only_never_stores_secrets(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'gemini_api_key' => 'fake-gemini-secret',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseMissing('app_settings', ['key' => 'gemini_api_key']);
        $this->assertDatabaseMissing('app_settings', ['value' => 'fake-gemini-secret']);

        $stored = AppSetting::pluck('key')->all();
        sort($stored);

        $this->assertSame([
            'announcement_enabled',
            'announcement_message',
            'announcement_title',
            'support_email',
        ], $stored);
    }

    public function test_announcement_only_shows_to_students_when_enabled(): void
    {
        $student = $this->student();
        $settings = app(AppSettings::class);

        $settings->setMany([
            'announcement_enabled' => false,
            'announcement_title' => 'Judul Tersembunyi',
            'announcement_message' => 'Pesan yang tidak boleh tampil.',
        ]);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Judul Tersembunyi')
            ->assertDontSee('Pesan yang tidak boleh tampil.');

        $settings->setMany([
            'announcement_enabled' => true,
            'announcement_title' => 'Ujian Semester',
            'announcement_message' => 'Latihan soal tersedia di perpustakaan.',
        ]);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ujian Semester')
            ->assertSee('Latihan soal tersedia di perpustakaan.');
    }
}
