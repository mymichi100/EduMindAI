<?php

namespace Database\Seeders;

use App\Services\TargetAccountDummyService;
use Illuminate\Database\Seeder;

/**
 * Seeder data dummy khusus akun MyMichi (mymichi2007@gmail.com).
 *
 * Jalankan di development/testing saja:
 *   php artisan mymichi:seed-dummy
 * atau:
 *   php artisan db:seed --class=MyMichiDummySeeder
 *
 * Seeder ini idempoten dan tidak dipanggil otomatis oleh DatabaseSeeder.
 */
class MyMichiDummySeeder extends Seeder
{
    public function run(): void
    {
        $counts = app(TargetAccountDummyService::class)->seed();

        $this->command?->info('Data dummy MyMichi dibuat ('.array_sum($counts).' baris).');
        $this->command?->line('Bersihkan dengan: php artisan mymichi:seed-dummy --clear');
    }
}
