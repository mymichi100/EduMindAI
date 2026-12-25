<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserNotification;
use App\Models\UserPreference;
use App\Services\StudyReminderService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StudyReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function preferenceFor(User $user, array $overrides = []): UserPreference
    {
        return UserPreference::create(array_merge([
            'user_id' => $user->id,
            'theme' => 'dark',
            'learning_difficulty' => 'sedang',
            'reminder_enabled' => true,
            'reminder_time' => '20:00:00',
            'reminder_days' => [1],
            'reminder_timezone' => 'Asia/Jakarta',
        ], $overrides));
    }

    public function test_settings_validation_requires_time_days_and_valid_timezone_when_reminder_enabled(): void
    {
        $user = User::factory()->create();

        $base = [
            'theme' => 'dark',
            'learning_difficulty' => 'sedang',
            'reminder_enabled' => '1',
            'reminder_timezone' => 'Asia/Jakarta',
        ];

        $this->actingAs($user)->put(route('settings.update'), $base)
            ->assertSessionHasErrors(['reminder_time', 'reminder_days']);

        $this->actingAs($user)->put(route('settings.update'), array_merge($base, [
            'reminder_time' => '25:99',
            'reminder_days' => [8, 'x'],
            'reminder_timezone' => 'Mars/Olympus',
        ]))->assertSessionHasErrors(['reminder_time', 'reminder_days.0', 'reminder_days.1', 'reminder_timezone']);

        $this->assertSame(0, UserPreference::count());
    }

    public function test_due_reminder_sends_real_in_app_notification_once_per_day(): void
    {
        Notification::fake();

        $user = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $preference = $this->preferenceFor($user, [
            'reminder_time' => '20:00:00',
            'reminder_days' => [1],
            'reminder_timezone' => 'Asia/Jakarta',
        ]);

        // Senin, 28 Desember 2026 20:00 WIB = 13:00 UTC.
        $now = Carbon::parse('2026-12-28 13:00:00', 'UTC');
        $service = app(StudyReminderService::class);

        $notification = $service->dispatchFor($user, $now);

        $this->assertNotNull($notification);
        $this->assertSame(UserNotification::TYPE_REMINDER, $notification->type);
        $this->assertSame($user->id, $notification->user_id);
        $this->assertSame('2026-12-28', $preference->refresh()->reminder_last_sent_on->toDateString());
        $this->assertSame(1, UserNotification::where('user_id', $user->id)->count());

        // Panggilan kedua pada hari yang sama tidak membuat notifikasi ganda.
        $this->assertNull($service->dispatchFor($user, $now->copy()->addMinutes(5)));
        $this->assertSame(1, UserNotification::where('user_id', $user->id)->count());

        Notification::assertNothingSent();
    }

    public function test_reminder_is_not_sent_on_wrong_day_or_outside_time_window(): void
    {
        $user = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($user, ['reminder_time' => '20:00:00', 'reminder_days' => [1]]);
        $service = app(StudyReminderService::class);

        // Selasa 20:00 WIB (hari tidak dipilih).
        $this->assertNull($service->dispatchFor($user, Carbon::parse('2026-12-29 13:00:00', 'UTC')));

        // Senin 18:00 WIB (terlalu awal).
        $this->assertNull($service->dispatchFor($user, Carbon::parse('2026-12-28 11:00:00', 'UTC')));

        // Senin 21:01 WIB (lewat jendela 60 menit).
        $this->assertNull($service->dispatchFor($user, Carbon::parse('2026-12-28 14:01:00', 'UTC')));

        $this->assertSame(0, UserNotification::count());
        $this->assertNull($user->preference()->first()->reminder_last_sent_on);
    }

    public function test_reminder_respects_users_timezone_and_local_day(): void
    {
        $user = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($user, [
            'reminder_time' => '00:30:00',
            'reminder_days' => [1],
            'reminder_timezone' => 'Asia/Jakarta',
        ]);

        $service = app(StudyReminderService::class);

        // Minggu 17:30 UTC = Senin 00:30 WIB. Hari lokal Senin, jadi terkirim.
        $notification = $service->dispatchFor($user, Carbon::parse('2026-12-27 17:30:00', 'UTC'));
        $this->assertNotNull($notification);

        $other = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($other, [
            'reminder_time' => '20:00:00',
            'reminder_days' => [1],
            'reminder_timezone' => 'Asia/Jayapura',
        ]);

        // Senin 20:00 WIT = 11:00 UTC, terkirim untuk pengguna zona WIT.
        $this->assertNotNull($service->dispatchFor($other, Carbon::parse('2026-12-28 11:00:00', 'UTC')));
        $this->assertSame(1, UserNotification::where('user_id', $other->id)->count());
    }

    public function test_disabled_reminder_and_inactive_user_receive_nothing(): void
    {
        $disabled = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($disabled, ['reminder_enabled' => false]);

        $inactive = User::factory()->create(['status' => User::STATUS_INACTIVE]);
        $this->preferenceFor($inactive);

        $service = app(StudyReminderService::class);
        $now = Carbon::parse('2026-12-28 13:00:00', 'UTC');

        $this->assertNull($service->dispatchFor($disabled, $now));
        $this->assertNull($service->dispatchFor($inactive, $now));
        $this->assertSame(0, UserNotification::count());
    }

    public function test_artisan_command_dispatches_due_reminders_only(): void
    {
        $due = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($due, [
            'reminder_time' => '20:00:00',
            'reminder_days' => [1],
            'reminder_timezone' => 'Asia/Jakarta',
        ]);

        $notDue = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($notDue, [
            'reminder_time' => '08:00:00',
            'reminder_days' => [2],
            'reminder_timezone' => 'Asia/Jakarta',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-12-28 13:00:00', 'UTC'));

        $this->artisan('study-reminders:dispatch')
            ->expectsOutput('Pengingat belajar terkirim: 1')
            ->assertSuccessful();

        $this->assertSame(1, UserNotification::where('user_id', $due->id)->where('type', UserNotification::TYPE_REMINDER)->count());
        $this->assertSame(0, UserNotification::where('user_id', $notDue->id)->count());
    }

    public function test_dashboard_dispatches_due_reminder_and_shows_banner(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-28 13:00:00', 'UTC'));

        $user = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->preferenceFor($user, [
            'reminder_time' => '20:00:00',
            'reminder_days' => [1],
            'reminder_timezone' => 'Asia/Jakarta',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengingat belajar')
            ->assertSee('20:00');

        $this->assertSame(1, UserNotification::where('user_id', $user->id)->where('type', UserNotification::TYPE_REMINDER)->count());

        // Kunjungan berikutnya di hari yang sama tidak membuat notifikasi ganda.
        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->assertSame(1, UserNotification::where('user_id', $user->id)->count());
    }

    public function test_dashboard_without_reminder_has_no_reminder_banner(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-28 13:00:00', 'UTC'));

        $user = User::factory()->create(['status' => User::STATUS_ACTIVE]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pengingat belajar');

        $this->assertSame(0, UserNotification::count());
    }
}
