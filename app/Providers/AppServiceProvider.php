<?php

namespace App\Providers;

use App\Models\UserNotification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Chatbot publik di halaman Login/Register: batasi per IP agar kuota AI aman.
        RateLimiter::for('guest-assistant', fn (Request $request) => Limit::perMinute(20)
            ->by($request->ip())
            ->response(fn () => response()->json([
                'message' => 'Terlalu banyak pertanyaan dalam waktu singkat. Tunggu sebentar lalu coba lagi.',
            ], 429)));

        // Fitur AI yang memanggil Gemini: batasi per pengguna agar kuota aman.
        RateLimiter::for('ai-generate', fn (Request $request) => Limit::perMinute(6)->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('ai-assist', fn (Request $request) => Limit::perMinute(20)->by($request->user()?->id ?: $request->ip()));

        ResetPassword::toMailUsing(
            fn ($notifiable, string $token): MailMessage => (new ResetPasswordNotification($token))->toMail($notifiable)
        );

        View::composer('layouts.app', function ($view): void {
            $user = auth()->user();

            if ($user === null) {
                $view->with([
                    'navbarNotifications' => collect(),
                    'unreadNotificationsCount' => 0,
                ]);

                return;
            }

            $view->with([
                'navbarNotifications' => UserNotification::query()
                    ->where('user_id', $user->id)
                    ->latest()
                    ->latest('id')
                    ->limit(8)
                    ->get(),
                'unreadNotificationsCount' => UserNotification::query()
                    ->where('user_id', $user->id)
                    ->whereNull('read_at')
                    ->count(),
            ]);
        });
    }
}
