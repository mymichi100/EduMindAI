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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Akun admin utama (idempoten, tidak menimpa akun yang sudah ada).
        $this->call(AdminUserSeeder::class);

        // Bank soal Latihan Soal.
        $this->call(QuizSeeder::class);

        // Kategori Materi Belajar + contoh materi resmi.
        $this->call(MaterialSeeder::class);
    }
}
