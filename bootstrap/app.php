<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsSuperAdmin;
use App\Http\Middleware\RequireVerifiedEmail;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // InfinityFree (tanpa reverse proxy di depan) menerima request langsung
        // di Apache. Tidak ada proxy yang dipercaya, sehingga header
        // X-Forwarded-* dari klien tidak dipakai untuk IP atau skema HTTPS.
        // Jangan menambah trustProxies('*'). Bila nanti memakai Cloudflare,
        // percayai hanya rentang IP resmi Cloudflare.

        $middleware->web(append: [
            SetLocale::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'super_admin' => EnsureUserIsSuperAdmin::class,
            'active' => EnsureUserIsActive::class,
            'email.verified' => RequireVerifiedEmail::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

// Pilih file environment berdasarkan host, bukan dengan mengubah .env.
// - localhost / 127.0.0.1 / [::1], atau perintah CLI di komputer lokal,
//   memakai .env.local bila ada (konfigurasi XAMPP / development).
// - Domain hosting (mis. InfinityFree) selalu memakai .env produksi,
//   walaupun .env.local ikut terunggah secara tidak sengaja.
// File .env produksi tidak pernah diubah oleh mekanisme ini.
$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$host = preg_replace('/:\d+$/', '', $host);
$isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true);
$isCli = PHP_SAPI === 'cli';

if (($isLocalHost || $isCli) && is_file(dirname(__DIR__).'/.env.local')) {
    $app->loadEnvironmentFrom('.env.local');
}

return $app;
