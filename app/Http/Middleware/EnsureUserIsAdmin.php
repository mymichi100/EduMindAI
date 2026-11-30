<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Tolak akses Admin Panel kecuali pengguna berstatus admin dan aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && $user->isAdmin() && $user->isActive(), 403, 'Akses Admin Panel hanya untuk admin aktif.');

        return $next($request);
    }
}
