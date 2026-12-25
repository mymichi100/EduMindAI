<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;
use App\Models\UserPreference;
use DateTimeZone;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Mengirim pengingat belajar dalam aplikasi (lonceng notifikasi) sesuai
 * waktu, hari, dan zona waktu yang disimpan masing-masing pengguna.
 */
class StudyReminderService
{
    public const WINDOW_MINUTES = 60;

    public function __construct(private readonly NotificationService $notifications) {}

    public function dispatchFor(User $user, ?\Carbon\CarbonInterface $now = null): ?UserNotification
    {
        if (! $user->isActive()) {
            return null;
        }

        $preference = $user->preference()->first();

        if (! $this->isConfigured($preference)) {
            return null;
        }

        $localNow = $this->localNow($preference, $now);
        $scheduled = $localNow->copy()->setTimeFromTimeString((string) $preference->reminder_time);
        $windowEnd = $scheduled->copy()->addMinutes(self::WINDOW_MINUTES);

        if ($localNow->lt($scheduled) || $localNow->gte($windowEnd)) {
            return null;
        }

        $days = array_map('intval', (array) ($preference->reminder_days ?? []));

        if (! in_array($localNow->dayOfWeekIso, $days, true)) {
            return null;
        }

        $today = $localNow->toDateString();

        if ($preference->reminder_last_sent_on?->toDateString() === $today) {
            return null;
        }

        $notification = $this->notifications->sendTo(
            $user,
            UserNotification::TYPE_REMINDER,
            'Pengingat belajar',
            'Waktunya belajar sekarang. Lanjutkan materi atau jadwal belajarmu di EduMindAI.',
            '/perpustakaan',
        );

        $preference->forceFill(['reminder_last_sent_on' => $today])->save();

        return $notification;
    }

    /**
     * Data pengingat hari ini untuk ditampilkan di halaman siswa.
     *
     * @return array{title: string, message: string, time: string}|null
     */
    public function today(User $user, ?\Carbon\CarbonInterface $now = null): ?array
    {
        $preference = $user->preference()->first();

        if (! $this->isConfigured($preference)) {
            return null;
        }

        $localNow = $this->localNow($preference, $now);
        $days = array_map('intval', (array) ($preference->reminder_days ?? []));

        if ($preference->reminder_last_sent_on?->toDateString() !== $localNow->toDateString()
            || ! in_array($localNow->dayOfWeekIso, $days, true)) {
            return null;
        }

        return [
            'title' => 'Pengingat belajar',
            'message' => 'Pengingat belajar hari ini sudah dikirim. Waktunya belajar sekarang.',
            'time' => substr((string) $preference->reminder_time, 0, 5),
        ];
    }

    public function dispatchDue(?\Carbon\CarbonInterface $now = null): int
    {
        $sent = 0;

        User::query()
            ->where('status', User::STATUS_ACTIVE)
            ->whereHas('preference', fn ($query) => $query->where('reminder_enabled', true))
            ->chunkById(100, function ($users) use ($now, &$sent): void {
                foreach ($users as $user) {
                    if ($this->dispatchFor($user, $now) !== null) {
                        $sent++;
                    }
                }
            });

        return $sent;
    }

    private function isConfigured(?UserPreference $preference): bool
    {
        return $preference !== null
            && $preference->reminder_enabled
            && filled($preference->reminder_time)
            && in_array($preference->reminder_timezone, DateTimeZone::listIdentifiers(), true)
            && is_array($preference->reminder_days)
            && $preference->reminder_days !== [];
    }

    private function localNow(UserPreference $preference, ?\Carbon\CarbonInterface $now): \Carbon\CarbonInterface
    {
        $timezone = $preference->reminder_timezone ?: 'Asia/Jakarta';

        try {
            return $now !== null
                ? $now->copy()->setTimezone($timezone)
                : now($timezone);
        } catch (Throwable) {
            return now();
        }
    }
}
