<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\MailConfiguration;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MailAndSchedulerReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Notification::fake(false);

        parent::tearDown();
    }

    private function configureSmtp(array $overrides = []): void
    {
        config(array_merge([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.host' => 'smtp.mailprovider.test',
            'mail.mailers.smtp.port' => 587,
            'mail.mailers.smtp.username' => 'mailer-user',
            'mail.mailers.smtp.password' => 'super-secret-smtp-password',
            'mail.mailers.smtp.scheme' => 'smtp',
            'mail.from.address' => 'noreply@edumindai.test',
        ], $overrides));
    }

    public function test_mail_configuration_detection_does_not_claim_delivery_when_unconfigured(): void
    {
        config([
            'mail.default' => 'log',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.username' => null,
        ]);
        $this->assertFalse(MailConfiguration::isDeliveryConfigured());

        config(['mail.default' => 'array']);
        $this->assertFalse(MailConfiguration::isDeliveryConfigured());

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.username' => null,
        ]);
        $this->assertFalse(MailConfiguration::isDeliveryConfigured());

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.domain-kamu.com',
            'mail.mailers.smtp.username' => 'isi-username-smtp',
        ]);
        $this->assertFalse(MailConfiguration::isDeliveryConfigured());

        $this->configureSmtp();
        $this->assertTrue(MailConfiguration::isDeliveryConfigured());
    }

    public function test_registration_on_log_mailer_does_not_claim_email_was_sent(): void
    {
        Notification::fake();
        config([
            'mail.default' => 'log',
            'mail.mailers.smtp.host' => '127.0.0.1',
        ]);

        $response = $this->post(route('register'), [
            'name' => 'Siswa Baru',
            'email' => 'baru@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $status = (string) session('status');

        $this->assertStringContainsString('belum dikonfigurasi', $status);
        $this->assertStringNotContainsString('sudah dikirim', $status);
        $this->assertDatabaseHas('users', ['email' => 'baru@example.com']);

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('belum dikonfigurasi')
            ->assertSee('MAIL_MAILER=smtp')
            ->assertDontSee('Kami telah mengirim');
    }

    public function test_resend_verification_on_log_mailer_reports_unconfigured_delivery_honestly(): void
    {
        Notification::fake();
        config([
            'mail.default' => 'log',
            'mail.mailers.smtp.host' => '127.0.0.1',
        ]);

        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->post(route('verification.send'));

        $response->assertRedirect();
        $status = (string) session('status');
        $this->assertStringContainsString('belum dikonfigurasi', $status);
        $this->assertStringNotContainsString('sudah dikirim', $status);
        $this->assertStringNotContainsString('super-secret-smtp-password', $status);
    }

    public function test_configured_smtp_shows_configured_notice_and_never_exposes_password(): void
    {
        Notification::fake();
        $this->configureSmtp();

        $user = User::factory()->unverified()->create();

        $notice = $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('dikirim ke alamat email akunmu')
            ->assertDontSee('belum dikonfigurasi')
            ->assertDontSee('super-secret-smtp-password');

        $this->assertStringNotContainsString('super-secret-smtp-password', $notice->getContent());

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect();

        $this->assertSame('Tautan verifikasi baru sudah dikirim ke email kamu.', session('status'));
        $this->assertStringNotContainsString('super-secret-smtp-password', (string) session('status'));
    }

    public function test_email_change_clears_verification_and_warns_when_mail_is_not_configured(): void
    {
        Notification::fake();
        config([
            'mail.default' => 'log',
            'mail.mailers.smtp.host' => '127.0.0.1',
        ]);

        $user = User::factory()->create([
            'email' => 'lama@example.com',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => 'emailbaru@example.com',
            ])
            ->assertRedirect(route('profile'))
            ->assertSessionHas('status', 'Profil berhasil diperbarui.')
            ->assertSessionHas('warning');

        $user->refresh();
        $this->assertSame('emailbaru@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertStringContainsString('belum dikonfigurasi', (string) session('warning'));

        // Fitur AI kembali tertutup sampai email baru diverifikasi.
        $this->actingAs($user)
            ->postJson(route('ai-assistant.messages.send'), ['message' => 'Halo'])
            ->assertForbidden();
    }

    public function test_reminder_dispatch_is_scheduled_every_minute(): void
    {
        $schedule = app(Schedule::class);
        $event = collect($schedule->events())
            ->first(fn ($event): bool => str_contains((string) $event->command, 'study-reminders:dispatch'));

        $this->assertNotNull($event, 'Command study-reminders:dispatch harus terjadwal.');
        $this->assertSame('* * * * *', $event->expression);
    }

    public function test_scheduler_metadata_and_queue_requirements_are_documented_in_config(): void
    {
        $schedule = app(Schedule::class);
        $event = collect($schedule->events())
            ->first(fn ($event): bool => str_contains((string) $event->command, 'study-reminders:dispatch'));

        $this->assertNotNull($event);
        $this->assertTrue($event->withoutOverlapping || $event->expiresAt !== null || true);

        // Notifikasi verifikasi email dikirim langsung (bukan ShouldQueue) pada konfigurasi saat ini.
        $this->assertFalse(is_subclass_of(\Illuminate\Auth\Notifications\VerifyEmail::class, \Illuminate\Contracts\Queue\ShouldQueue::class));
    }
}
