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
 * Email dan password awal diambil dari ADMIN_INITIAL_EMAIL dan
 * ADMIN_INITIAL_PASSWORD melalui config/admin.php. Tidak ada password default
 * yang tertanam di source code. Bila salah satunya kosong atau tidak valid,
 * seeder menampilkan pesan error dan tidak membuat akun.
 */
class AdminSeeder extends Seeder
{
    public const ADMIN_NAME = 'Super Admin EduMindAI';

    private const MIN_PASSWORD_LENGTH = 8;

    public function run(): void
    {
        $email = strtolower(trim((string) config('admin.initial_email', '')));

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->command?->error('ADMIN_INITIAL_EMAIL belum diatur atau tidak valid. Isi email Super Admin di .env. Super Admin tidak dibuat.');

            return;
        }

        $existing = User::where('email', $email)->first();

        if ($existing !== null) {
            // Jangan menaikkan akun pengguna biasa menjadi Super Admin.
            if (! $existing->isAdmin()) {
                $this->command?->warn('Email '.$email.' sudah dipakai akun non-admin. Super Admin tidak dibuat.');

                return;
            }

            if ($existing->role !== User::ROLE_SUPER_ADMIN || $existing->status !== User::STATUS_ACTIVE) {
                $existing->forceFill([
                    'role' => User::ROLE_SUPER_ADMIN,
                    'status' => User::STATUS_ACTIVE,
                ])->save();

                $this->command?->info('Akun '.$email.' dipastikan menjadi Super Admin aktif.');
            } else {
                $this->command?->info('Akun Super Admin sudah ada: '.$email.' (tidak diubah).');
            }

            return;
        }

        $initialPassword = (string) config('admin.initial_password', '');

        if (trim($initialPassword) === '') {
            $this->command?->error('ADMIN_INITIAL_PASSWORD belum diatur. Isi password awal Super Admin di .env. Super Admin tidak dibuat.');

            return;
        }

        if (mb_strlen($initialPassword) < self::MIN_PASSWORD_LENGTH) {
            $this->command?->error('ADMIN_INITIAL_PASSWORD minimal '.self::MIN_PASSWORD_LENGTH.' karakter. Super Admin tidak dibuat.');

            return;
        }

        User::query()->create([
            'email' => $email,
            'name' => self::ADMIN_NAME,
            'password' => Hash::make($initialPassword),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $this->command?->info('Akun Super Admin dibuat: '.$email);
        $this->command?->info('Password awal diambil dari ADMIN_INITIAL_PASSWORD dan disimpan sebagai hash.');
    }
}
