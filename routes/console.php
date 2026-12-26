<?php

use Illuminate\Support\Facades\Schedule;

// Kirim pengingat belajar dalam aplikasi sesuai waktu dan zona waktu pengguna.
// Jalankan scheduler lewat cron hosting: * * * * * php artisan schedule:run
Schedule::command('study-reminders:dispatch')->everyMinute()->withoutOverlapping(5);
