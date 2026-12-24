<?php

namespace Database\Seeders;

use App\Services\LegacyMaterialImporter;
use App\Services\LibraryContentImporter;
use App\Support\LibraryContentRepository;
use Illuminate\Database\Seeder;

/**
 * Memasukkan seluruh konten perpustakaan dari database/content/perpustakaan.
 * Idempoten: aman dijalankan berulang dan tidak menimpa editan admin.
 */
class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        app(LibraryContentImporter::class)->importAll(
            app(LibraryContentRepository::class)->all(),
        );

        // Materi resmi dari sistem Materi Belajar lama ikut digabung ke satu sumber data.
        app(LegacyMaterialImporter::class)->importAll();
    }
}
