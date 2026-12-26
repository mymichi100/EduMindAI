<?php

namespace App\Console\Commands;

use App\Services\TargetAccountDummyService;
use Illuminate\Console\Command;
use Throwable;

class SeedMyMichiDummyData extends Command
{
    protected $signature = 'mymichi:seed-dummy {--clear : Hapus hanya data dummy milik akun MyMichi}';

    protected $description = 'Isi atau hapus data dummy khusus akun MyMichi (email mymichi2007@gmail.com) tanpa menyentuh akun lain';

    public function handle(TargetAccountDummyService $service): int
    {
        try {
            if ($this->option('clear')) {
                $deleted = $service->clear();
                $rows = array_filter($deleted, fn (int $count): bool => $count > 0);

                if ($rows === []) {
                    $this->info('Tidak ada data dummy MyMichi yang perlu dihapus.');

                    return self::SUCCESS;
                }

                $this->info('Data dummy MyMichi berhasil dihapus. Data asli tidak disentuh.');
                $this->table(
                    ['Tabel', 'Baris dihapus'],
                    collect($rows)->map(fn (int $count, string $table): array => [$table, $count])->values()->all()
                );
                $this->line('Total baris dummy dihapus: '.array_sum($rows));

                return self::SUCCESS;
            }

            $counts = $service->seed();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Data dummy khusus akun MyMichi ('.TargetAccountDummyService::TARGET_EMAIL.') berhasil dibuat.');
        $this->table(
            ['Tabel', 'Baris dummy'],
            collect($counts)->map(fn (int $count, string $table): array => [$table, $count])->values()->all()
        );
        $this->line('Total baris dummy: '.array_sum($counts));
        $this->line('Bersihkan dengan: php artisan mymichi:seed-dummy --clear');

        return self::SUCCESS;
    }
}
