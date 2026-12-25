<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Membuat akun Super Admin utama EduMindAI.
 *
 * Aman dijalankan berulang: akun dicocokkan lewat email sehingga tidak pernah
 * duplikat. Bila akun sudah ada, password dan data lain tidak ditimpa; hanya
 * role dan status yang dipastikan tetap Super Admin aktif.
 *
 * Password awal diambil dari ADMIN_INITIAL_PASSWORD melalui config/admin.php.
 * Tidak ada password default yang tertanam di source code. Bila variabel
 * lingkungan kosong, seeder membuat password acak dan menampilkannya satu kali
 * di terminal.
 */
class AdminSeeder extends Seeder
{
    public const ADMIN_NAME = 'Super Admin EduMindAI';

    public const ADMIN_EMAIL = 'admin@gmail.com';

    private const MIN_PASSWORD_LENGTH = 8;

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

        $initialPassword = trim((string) config('admin.initial_password', ''));
        $generated = $initialPassword === '';

        if ($generated) {
            $initialPassword = Str::password(24);
        } elseif (mb_strlen($initialPassword) < self::MIN_PASSWORD_LENGTH) {
            $this->command?->error('ADMIN_INITIAL_PASSWORD minimal '.self::MIN_PASSWORD_LENGTH.' karakter. Super Admin tidak dibuat.');

            return;
        }

        User::query()->create([
            'email' => self::ADMIN_EMAIL,
            'name' => self::ADMIN_NAME,
            'password' => Hash::make($initialPassword),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $this->command?->info('Akun Super Admin dibuat: '.self::ADMIN_EMAIL);

        if ($generated) {
            $this->command?->warn('ADMIN_INITIAL_PASSWORD belum diatur. Password acak dibuat dan hanya ditampilkan sekali di terminal: '.$initialPassword);
            $this->command?->warn('Simpan password ini, lalu segera ganti setelah login pertama.');
        } else {
            $this->command?->info('Password awal diambil dari ADMIN_INITIAL_PASSWORD.');
        }
    }
}
