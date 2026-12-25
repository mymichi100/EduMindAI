<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\MailConfiguration;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'Email kamu sudah terverifikasi.');
        }

        return view('auth.verify-email', [
            'email' => $user->email,
            'mailConfigured' => MailConfiguration::isDeliveryConfigured(),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'Email kamu sudah terverifikasi.');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'verification' => 'Email verifikasi gagal dikirim. Periksa konfigurasi SMTP server lalu coba lagi.',
            ]);
        }

        if (! MailConfiguration::isDeliveryConfigured()) {
            return back()->with('status', MailConfiguration::unavailableMessage());
        }

        return back()->with('status', MailConfiguration::sentMessage());
    }

    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = $request->user();

        if ((string) $user->getKey() !== $id || ! hash_equals($hash, sha1($user->getEmailForVerification()))) {
            abort(403);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'Email berhasil diverifikasi.');
    }
}
