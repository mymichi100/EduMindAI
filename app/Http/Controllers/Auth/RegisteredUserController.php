<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\NotificationService;
use App\Support\MailConfiguration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterRequest $request, NotificationService $notifications): RedirectResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        Auth::login($user);

        $request->session()->regenerate();

        // Kirim tautan verifikasi email melalui konfigurasi mail aplikasi.
        $mailFailed = false;

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);
            $mailFailed = true;
        }

        $notifications->sendTo(
            $user,
            UserNotification::TYPE_INFO,
            'Selamat datang di EduMindAI',
            'Akun berhasil dibuat. Mulai belajar dari materi yang tersedia dan pantau progres belajarmu.',
            route('library.index', [], false),
        );

        $status = match (true) {
            $mailFailed => 'Akun berhasil dibuat. Email verifikasi gagal dikirim; buka halaman verifikasi untuk mencoba lagi.',
            ! MailConfiguration::isDeliveryConfigured() => 'Akun berhasil dibuat. Pengiriman email belum dikonfigurasi di server, jadi tautan verifikasi belum dikirim ke kotak masuk. Buka halaman verifikasi untuk detail.',
            default => 'Akun berhasil dibuat. Tautan verifikasi email sudah dikirim. Selamat datang, '.$user->name.'!',
        };

        return redirect()
            ->route('dashboard')
            ->with('status', $status);
    }
}
