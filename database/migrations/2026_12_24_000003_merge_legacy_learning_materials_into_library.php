<?php

use App\Services\LegacyMaterialImporter;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menyalin materi lama dari tabel learning_materials ke tabel perpustakaan
     * agar satu sumber data "Materi Belajar" dipakai admin dan siswa.
     * Data lama tidak diubah atau dihapus.
     */
    public function up(): void
    {
        app(LegacyMaterialImporter::class)->importAll();
    }

    public function down(): void
    {
        // Sengaja tidak menghapus apa pun: data materi hasil salinan tetap aman.
    }
};
