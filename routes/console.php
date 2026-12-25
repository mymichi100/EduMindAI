<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Kirim pengingat belajar dalam aplikasi sesuai waktu dan zona waktu pengguna.
// Jalankan scheduler lewat cron hosting: * * * * * php artisan schedule:run
Schedule::command('study-reminders:dispatch')->everyMinute()->withoutOverlapping();
