<?php

namespace App\Console\Commands;

use App\Services\LibraryContentImporter;
use App\Support\LibraryContentRepository;
use Illuminate\Console\Command;

class ImportLibraryContent extends Command
{
    protected $signature = 'library:import {--subject= : Slug mata pelajaran yang ingin diimpor saja}';

    protected $description = 'Impor konten perpustakaan materi dari database/content/perpustakaan secara aman dan idempoten';

    public function handle(LibraryContentRepository $repository, LibraryContentImporter $importer): int
    {
        $slug = $this->option('subject');
        $subjects = $repository->all();

        if (is_string($slug) && $slug !== '') {
            $subjects = array_values(array_filter(
                $subjects,
                fn (array $subject): bool => ($subject['slug'] ?? null) === $slug,
            ));

            if ($subjects === []) {
                $this->error('Mata pelajaran "'.$slug.'" tidak ditemukan di file konten.');

                return self::FAILURE;
            }
        }

        if ($subjects === []) {
            $this->warn('Belum ada file konten di database/content/perpustakaan.');

            return self::SUCCESS;
        }

        $stats = $importer->importAll($subjects);

        $this->table(
            ['Jenis', 'Dibuat', 'Diperbarui', 'Dilewati'],
            [
                ['Mata pelajaran', $stats['subjects_created'], $stats['subjects_updated'], $stats['subjects_skipped']],
                ['Bab', $stats['chapters_created'], $stats['chapters_updated'], $stats['chapters_skipped']],
                ['Materi', $stats['materials_created'], $stats['materials_updated'], $stats['materials_skipped']],
                ['Soal', $stats['questions_created'], 0, $stats['questions_skipped']],
            ],
        );

        $this->info('Impor selesai. Jalankan perintah ini lagi kapan pun; materi tidak akan diduplikasi.');

        return self::SUCCESS;
    }
}
