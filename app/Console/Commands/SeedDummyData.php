<?php

namespace App\Console\Commands;

use App\Services\DummyDataService;
use Illuminate\Console\Command;
use Throwable;

class SeedDummyData extends Command
{
    protected $signature = 'dummy:seed';

    protected $description = 'Buat data dummy lengkap untuk pengujian Admin Panel (khusus development/testing)';

    public function handle(DummyDataService $dummy): int
    {
        try {
            $counts = $dummy->seed();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Data dummy berhasil dibuat tanpa mengubah data asli.');
        $this->table(
            ['Jenis Data', 'Jumlah'],
            collect($counts)->map(fn (int $value, string $label): array => [$label, $value])->values()->all(),
        );
        $this->line('Ulangi kapan pun dengan aman (tidak membuat duplikasi).');
        $this->line('Bersihkan hanya data dummy dengan: php artisan dummy:clear');

        return self::SUCCESS;
    }
}
