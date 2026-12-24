<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PasswordResetLinkRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(PasswordResetLinkRequest $request): RedirectResponse
    {
        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            // Jangan tampilkan halaman 500 mentah jika server email sedang bermasalah.
            report($e);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan reset password gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        // Pesan yang sama untuk email terdaftar maupun tidak, agar halaman ini
        // tidak dapat dipakai untuk menebak email yang terdaftar.
        return back()
            ->withInput($request->only('email'))
            ->with(
                'status',
                'Jika email tersebut terdaftar, tautan reset password telah dikirim. Silakan periksa kotak masuk dan folder spam.'
            );
    }
}
