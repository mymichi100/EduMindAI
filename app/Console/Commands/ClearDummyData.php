<?php

namespace App\Console\Commands;

use App\Services\DummyDataService;
use Illuminate\Console\Command;
use Throwable;

class ClearDummyData extends Command
{
    protected $signature = 'dummy:clear';

    protected $description = 'Hapus hanya data dummy (is_dummy = true) tanpa menyentuh data asli';

    public function handle(DummyDataService $dummy): int
    {
        try {
            $deleted = $dummy->clear();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $rows = collect($deleted)
            ->filter(fn (int $count): bool => $count > 0)
            ->map(fn (int $count, string $table): array => [$table, $count])
            ->values()
            ->all();

        if ($rows === []) {
            $this->info('Tidak ada data dummy yang perlu dihapus.');

            return self::SUCCESS;
        }

        $total = array_sum($deleted);
        $this->info('Data dummy berhasil dihapus. Data asli tidak disentuh.');
        $this->table(['Tabel', 'Baris dihapus'], $rows);
        $this->line('Total baris dummy dihapus: '.$total);

        return self::SUCCESS;
    }
}
