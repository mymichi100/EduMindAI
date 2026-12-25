<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi fitur sensitif (terutama fitur yang memakai kuota API AI) agar
 * hanya bisa dipakai akun dengan email terverifikasi. Fitur belajar inti
 * seperti dashboard, membaca materi, dan latihan soal tetap dapat diakses.
 */
class RequireVerifiedEmail
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! method_exists($user, 'hasVerifiedEmail') || $user->hasVerifiedEmail()) {
            return $next($request);
        }

        $message = 'Verifikasi email kamu terlebih dahulu untuk memakai fitur AI. Buka halaman verifikasi untuk mengirim ulang tautan verifikasi.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'verification_required' => true,
                'verify_url' => route('verification.notice'),
            ], 403);
        }

        return redirect()
            ->route('verification.notice')
            ->with('warning', $message);
    }
}
