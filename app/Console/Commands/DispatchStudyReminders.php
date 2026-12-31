<?php

namespace App\Console\Commands;

use App\Services\StudyReminderService;
use Illuminate\Console\Command;

class DispatchStudyReminders extends Command
{
    protected $signature = 'study-reminders:dispatch';

    protected $description = 'Kirim pengingat belajar dalam aplikasi sesuai preferensi waktu dan zona waktu pengguna';

    public function handle(StudyReminderService $reminders): int
    {
        $sent = $reminders->dispatchDue();

        $this->info('Pengingat belajar terkirim: '.$sent);

        return self::SUCCESS;
    }
}
