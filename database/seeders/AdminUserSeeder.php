<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun admin utama EduMindAI.
 *
 * Aman dijalankan berulang: bila akun dengan email yang sama sudah ada,
 * seeder tidak mengubah apa pun (termasuk password yang sudah diganti admin).
 * Password awal dapat diatur lewat ADMIN_INITIAL_PASSWORD pada .env.
 */
class AdminUserSeeder extends Seeder
{
    public const ADMIN_NAME = 'Administrator EduMindAI';

    public const ADMIN_EMAIL = 'admin@gmail.com';

    public const DEFAULT_PASSWORD = 'AdminEduMind2026!';

    public function run(): void
    {
        $existing = User::where('email', self::ADMIN_EMAIL)->first();

        if ($existing) {
            $this->command?->info('Akun admin sudah ada: '.self::ADMIN_EMAIL.' (tidak diubah).');

            return;
        }

        $initialPassword = (string) env('ADMIN_INITIAL_PASSWORD', '');
        $usingDefault = trim($initialPassword) === '';

        User::create([
            'name' => self::ADMIN_NAME,
            'email' => self::ADMIN_EMAIL,
            'password' => Hash::make($usingDefault ? self::DEFAULT_PASSWORD : $initialPassword),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $this->command?->info('Akun admin dibuat: '.self::ADMIN_EMAIL);

        if ($usingDefault) {
            $this->command?->warn('Password admin awal masih default. Segera ganti password setelah login pertama.');
        }
    }
}
