<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SecurityController extends Controller
{
    public function index(Request $request): View
    {
        $since = now()->subDay();

        $failedAttempts = LoginAttempt::query()
            ->where('successful', false)
            ->where('created_at', '>=', $since);

        $suspicious = LoginAttempt::query()
            ->where('successful', false)
            ->where('created_at', '>=', $since)
            ->whereNotNull('ip_address')
            ->selectRaw('ip_address, COUNT(*) as attempts, MAX(created_at) as last_attempt')
            ->groupBy('ip_address')
            // PostgreSQL tidak mengizinkan alias kolom di HAVING; pakai ekspresi.
            ->havingRaw('COUNT(*) >= ?', [5])
            ->orderByDesc('attempts')
            ->limit(5)
            ->get();

        $checks = $this->checks($request);
        $warnings = collect($checks)->where('status', 'warning')->count();
        $dangers = collect($checks)->where('status', 'danger')->count();

        $sessionsByUser = DB::table('sessions')
            ->join('users', 'users.id', '=', 'sessions.user_id')
            ->whereNotNull('sessions.user_id')
            ->select([
                'sessions.user_id',
                'sessions.ip_address',
                'sessions.last_activity',
                'users.name',
                'users.email',
                'users.role',
            ])
            ->orderByDesc('sessions.last_activity')
            ->get()
            ->groupBy('user_id');

        return view('admin.security.index', [
            'securityState' => $dangers > 0 ? 'danger' : ($warnings > 0 ? 'warning' : 'ok'),
            'warnings' => $warnings,
            'dangers' => $dangers,
            'checks' => $checks,
            'failedCount' => (clone $failedAttempts)->count(),
            'failedLastHour' => LoginAttempt::where('successful', false)->where('created_at', '>=', now()->subHour())->count(),
            'suspicious' => $suspicious,
            'recentFailures' => LoginAttempt::where('successful', false)->latest('created_at')->limit(8)->get(),
            'adminLogins' => LoginAttempt::with('user')
                ->where('successful', true)
                ->whereHas('user', fn ($query) => $query->whereIn('role', User::ADMIN_ROLES))
                ->latest('created_at')
                ->limit(8)
                ->get(),
            'changes' => ActivityLog::with('user')
                ->where('action', '!=', 'login')
                ->latest('created_at')
                ->limit(10)
                ->get(),
            'sessionsByUser' => $sessionsByUser,
            'currentSessionId' => $request->session()->getId(),
            'activeSessionCount' => DB::table('sessions')->where('last_activity', '>=', now()->subMinutes(30)->getTimestamp())->count(),
        ]);
    }

    public function destroySessions(Request $request, User $user): RedirectResponse
    {
        $deleted = DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        ActivityLog::record('session.revoked', 'Mengakhiri '.$deleted.' sesi milik '.$user->email, $user);

        return back()->with('status', $deleted > 0
            ? $deleted.' sesi milik '.$user->name.' telah diakhiri.'
            : 'Tidak ada sesi lain yang aktif untuk pengguna ini.');
    }

    /**
     * Pemeriksaan konfigurasi nyata, bukan indikator dekoratif.
     *
     * @return list<array{label: string, status: string, detail: string}>
     */
    private function checks(Request $request): array
    {
        $sessionDriver = (string) config('session.driver');
        $mailer = (string) config('mail.default');
        $uploadsDisk = (string) config('filesystems.uploads_disk', 'public');
        $uploadsDriver = (string) config('filesystems.disks.'.$uploadsDisk.'.driver', 'local');
        $localUploadStorage = $uploadsDriver === 'local';
        $storageLinkReady = is_link(public_path('storage'));
        // Shared hosting tanpa symlink (InfinityFree) memetakan /storage lewat
        // .htaccess root; tandai aktif dengan PUBLIC_STORAGE_REWRITE=true.
        $storageRewriteReady = (bool) config('filesystems.public_storage_rewrite', false);
        $localStorageReady = $storageLinkReady || $storageRewriteReady;

        return [
            [
                'label' => 'Mode debug aplikasi',
                'status' => config('app.debug') ? 'warning' : 'ok',
                'detail' => config('app.debug')
                    ? 'APP_DEBUG aktif. Matikan saat aplikasi dipakai publik agar detail error tidak terbuka.'
                    : 'APP_DEBUG nonaktif; detail error tidak ditampilkan ke pengunjung.',
            ],
            [
                'label' => 'Environment aplikasi',
                'status' => config('app.env') === 'production' ? 'ok' : 'warning',
                'detail' => 'APP_ENV saat ini: '.config('app.env').'. Gunakan production untuk rilis publik.',
            ],
            [
                'label' => 'Koneksi HTTPS',
                'status' => $request->isSecure() ? 'ok' : 'warning',
                'detail' => $request->isSecure()
                    ? 'Permintaan saat ini melalui HTTPS.'
                    : 'Permintaan saat ini belum melalui HTTPS (normal untuk pengembangan lokal).',
            ],
            [
                'label' => 'Rate limiting login',
                'status' => 'ok',
                'detail' => 'LoginRequest membatasi 5 percobaan per email + IP sebelum dikunci sementara.',
            ],
            [
                'label' => 'Penyimpanan sesi',
                'status' => $sessionDriver === 'database' ? 'ok' : 'warning',
                'detail' => 'Driver sesi: '.$sessionDriver.($sessionDriver === 'database' ? ' — sesi dapat dicabut dari server.' : '. Sesi berbasis file tidak dapat dicabut terpusat.'),
            ],
            [
                'label' => 'Cookie sesi HTTPS',
                'status' => config('session.secure') ? 'ok' : 'warning',
                'detail' => config('session.secure')
                    ? 'Cookie sesi hanya dikirim melalui HTTPS.'
                    : 'SESSION_SECURE_COOKIE belum aktif. Aktifkan setelah aplikasi memakai HTTPS.',
            ],
            [
                'label' => 'Hash password',
                'status' => in_array(config('hashing.driver'), ['bcrypt', 'argon2id', 'argon2'], true) ? 'ok' : 'warning',
                'detail' => 'Driver hashing: '.config('hashing.driver').'. Password tidak pernah disimpan sebagai teks biasa.',
            ],
            [
                'label' => 'Pengiriman email',
                'status' => in_array($mailer, ['smtp', 'ses', 'postmark', 'resend', 'mailgun'], true) ? 'ok' : 'warning',
                'detail' => 'Mailer: '.$mailer.($mailer === 'log' ? ' — email hanya ditulis ke log, tidak terkirim.' : '.'),
            ],
            [
                'label' => 'Penyimpanan dokumen materi',
                'status' => ! $localUploadStorage || $localStorageReady ? 'ok' : 'warning',
                'detail' => match (true) {
                    ! $localUploadStorage => 'Upload memakai disk "'.$uploadsDisk.'" (driver '.$uploadsDriver.'), tidak membutuhkan symlink storage lokal.',
                    $storageLinkReady => 'Symlink storage publik tersedia untuk mengunduh dokumen materi.',
                    $storageRewriteReady => 'Folder storage/app/public dipetakan ke URL /storage melalui aturan rewrite (.htaccess). Dokumen materi dapat diunduh tanpa symlink.',
                    default => 'Jalankan php artisan storage:link, atau petakan /storage ke storage/app/public lewat .htaccess root lalu set PUBLIC_STORAGE_REWRITE=true agar dokumen materi dapat diunduh.',
                },
            ],
        ];
    }
}
