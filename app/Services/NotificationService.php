<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pembuat notifikasi dalam aplikasi (lonceng navbar).
 *
 * URL disimpan sebagai path relatif agar aman saat pengalihan dan tidak
 * bergantung pada domain aplikasi.
 */
class NotificationService
{
    public function sendTo(
        User $user,
        string $type,
        string $title,
        string $message,
        ?string $url = null,
    ): ?UserNotification {
        if (! $user->isActive()) {
            return null;
        }

        return UserNotification::query()->create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => Str::limit($title, 147),
            'message' => Str::limit($message, 1000),
            'url' => $this->safePath($url),
            'is_dummy' => false,
        ]);
    }

    /**
     * Kirim notifikasi yang sama ke seluruh siswa aktif.
     *
     * @return int jumlah siswa yang menerima notifikasi
     */
    public function sendToActiveStudents(
        string $type,
        string $title,
        string $message,
        ?string $url = null,
    ): int {
        $path = $this->safePath($url);
        $now = now();
        $sent = 0;

        User::query()
            ->where('role', User::ROLE_USER)
            ->where('status', User::STATUS_ACTIVE)
            ->select('id')
            ->orderBy('id')
            ->chunk(200, function (EloquentCollection $users) use ($type, $title, $message, $path, $now, &$sent): void {
                $rows = [];

                foreach ($users as $user) {
                    $rows[] = [
                        'user_id' => $user->id,
                        'type' => $type,
                        'title' => Str::limit($title, 147),
                        'message' => Str::limit($message, 1000),
                        'url' => $path,
                        'read_at' => null,
                        'is_dummy' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ($rows !== []) {
                    DB::table('user_notifications')->insert($rows);
                    $sent += count($rows);
                }
            });

        return $sent;
    }

    private function safePath(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        if (! Str::startsWith($url, '/') || Str::startsWith($url, '//')) {
            return null;
        }

        return Str::limit($url, 252);
    }
}
