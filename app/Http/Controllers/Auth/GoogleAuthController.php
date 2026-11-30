<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirect(): RedirectResponse
    {
        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login dengan Google belum dikonfigurasi. Hubungi admin EduMindAI.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback coming back from Google.
     */
    public function callback(): RedirectResponse
    {
        try {
            /** @var GoogleUser $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            // Termasuk saat pengguna menekan "Batal" di halaman Google.
            report($e);

            return redirect()->route('login')->withErrors([
                'email' => 'Masuk dengan Google dibatalkan atau gagal. Silakan coba lagi.',
            ]);
        }

        $email = Str::lower(trim((string) $googleUser->getEmail()));

        if ($email === '' || ! $this->emailIsVerified($googleUser)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Email akun Google belum terverifikasi, sehingga belum bisa dipakai untuk masuk.',
            ]);
        }

        $googleId = (string) $googleUser->getId();

        if ($googleId === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google tidak mengirimkan identitas yang valid. Silakan coba lagi.',
            ]);
        }

        $user = User::where('google_id', $googleId)->first()
            ?? User::where('email', $email)->first();

        // Email sudah dipakai akun yang terhubung ke akun Google lain: jangan ambil alih.
        if ($user !== null && $user->google_id !== null && $user->google_id !== $googleId) {
            LoginAttempt::record($email, $user->id, false);

            return redirect()->route('login')->withErrors([
                'email' => 'Email ini sudah terhubung ke akun Google lain. Masuk dengan akun Google tersebut atau hubungi admin.',
            ]);
        }

        // Akun nonaktif ditolak sebelum pengaitan, agar akun Google tidak ikut tertaut.
        if ($user !== null && ! $user->isActive()) {
            LoginAttempt::record($email, $user->id, false);

            return redirect()->route('login')->withErrors([
                'email' => 'Akun ini sedang dinonaktifkan. Hubungi admin EduMindAI.',
            ]);
        }

        $isNewUser = $user === null;

        if ($isNewUser) {
            $user = User::create([
                'name' => $this->displayName($googleUser, $email),
                'email' => $email,
                'google_id' => $googleId,
                // Akun Google tidak memakai password; simpan nilai acak yang tidak diketahui siapa pun.
                'password' => Str::random(64),
                'role' => User::ROLE_USER,
                'status' => User::STATUS_ACTIVE,
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();
        } elseif ($user->google_id === null) {
            // Email telah diverifikasi Google, jadi aman dikaitkan ke akun lama.
            $user->forceFill(['google_id' => $googleId])->save();
        }

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();

        LoginAttempt::record($email, $user->id, true);
        ActivityLog::record('login', 'Masuk dengan Google', $user, $user->id);

        $message = $isNewUser
            ? 'Akun berhasil dibuat dengan Google. Selamat datang, '.$user->name.'!'
            : 'Berhasil masuk dengan Google. Selamat datang kembali, '.$user->name.'!';

        return redirect()
            ->intended(route('dashboard', absolute: false))
            ->with('status', $message);
    }

    /**
     * Google hanya boleh dipakai jika email pada identitasnya sudah terverifikasi.
     */
    private function emailIsVerified(GoogleUser $googleUser): bool
    {
        $verified = $googleUser->user['email_verified'] ?? false;

        return filter_var($verified, FILTER_VALIDATE_BOOLEAN);
    }

    private function displayName(GoogleUser $googleUser, string $email): string
    {
        $name = trim((string) $googleUser->getName());

        if ($name !== '') {
            return $name;
        }

        $fallback = Str::before($email, '@');

        return $fallback !== '' ? Str::headline($fallback) : 'Pengguna Google';
    }
}
