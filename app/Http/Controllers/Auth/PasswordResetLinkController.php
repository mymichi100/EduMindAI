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

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'status',
                'Tautan reset password telah dikirim ke emailmu. Silakan periksa kotak masuk.'
            );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email tersebut tidak terdaftar dalam sistem kami.']);
    }
}
