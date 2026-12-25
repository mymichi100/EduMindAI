<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun demo pengujian hanya untuk lokal/testing, bukan production.
        // Password bawaan factory tidak boleh dipakai di server produksi.
        if (! app()->environment('production') && ! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Akun Super Admin utama (idempoten, tidak menimpa akun yang sudah ada).
        $this->call(AdminSeeder::class);

        // Bank soal Latihan Soal.
        $this->call(QuizSeeder::class);

        // Kategori Materi Belajar + contoh materi resmi.
        $this->call(MaterialSeeder::class);

        // Perpustakaan materi pembelajaran permanen (idempoten, berversi).
        $this->call(LibrarySeeder::class);
    }
}
