<?php

namespace Database\Seeders;

use App\Services\DummyDataService;
use Illuminate\Database\Seeder;

/**
 * Seeder data dummy pengujian Admin Panel dan Dashboard Siswa.
 *
 * Jalankan di development/testing saja:
 *   php artisan dummy:seed
 * atau:
 *   php artisan db:seed --class=DummyDataSeeder
 *
 * Seeder ini tidak dipanggil otomatis oleh DatabaseSeeder dan menolak
 * berjalan di lingkungan production. Semua baris diberi penanda is_dummy.
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $counts = app(DummyDataService::class)->seed();

        $this->command?->info('Data dummy dibuat ('.($counts['total_baris_dummy'] ?? 0).' baris).');
        $this->command?->line('Bersihkan dengan: php artisan dummy:clear');
    }
}
