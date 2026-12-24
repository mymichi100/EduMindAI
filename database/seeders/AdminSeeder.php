<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun Super Admin utama EduMindAI.
 *
 * Aman dijalankan berulang: akun dicocokkan lewat email sehingga tidak pernah
 * duplikat. Bila akun sudah ada, password dan data lain tidak ditimpa; hanya
 * role dan status yang dipastikan tetap Super Admin aktif.
 *
 * Password awal dapat diatur lewat ADMIN_INITIAL_PASSWORD pada .env.
 */
class AdminSeeder extends Seeder
{
    public const ADMIN_NAME = 'Super Admin EduMindAI';

    public const ADMIN_EMAIL = 'admin@gmail.com';

    public const DEFAULT_PASSWORD = 'admin12345#';

    public function run(): void
    {
        $existing = User::where('email', self::ADMIN_EMAIL)->first();

        if ($existing !== null) {
            // Jangan menaikkan akun pengguna biasa menjadi Super Admin.
            if (! $existing->isAdmin()) {
                $this->command?->warn('Email '.self::ADMIN_EMAIL.' sudah dipakai akun non-admin. Super Admin tidak dibuat.');

                return;
            }

            if ($existing->role !== User::ROLE_SUPER_ADMIN || $existing->status !== User::STATUS_ACTIVE) {
                $existing->forceFill([
                    'role' => User::ROLE_SUPER_ADMIN,
                    'status' => User::STATUS_ACTIVE,
                ])->save();

                $this->command?->info('Akun '.self::ADMIN_EMAIL.' dipastikan menjadi Super Admin aktif.');
            } else {
                $this->command?->info('Akun Super Admin sudah ada: '.self::ADMIN_EMAIL.' (tidak diubah).');
            }

            return;
        }

        $initialPassword = trim((string) env('ADMIN_INITIAL_PASSWORD', ''));
        $usingDefault = $initialPassword === '';

        User::updateOrCreate(
            ['email' => self::ADMIN_EMAIL],
            [
                'name' => self::ADMIN_NAME,
                'password' => Hash::make($usingDefault ? self::DEFAULT_PASSWORD : $initialPassword),
                'role' => User::ROLE_SUPER_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info('Akun Super Admin dibuat: '.self::ADMIN_EMAIL);

        if ($usingDefault) {
            $this->command?->warn('Password Super Admin masih default. Segera ganti password setelah login pertama.');
        }
    }
}
