<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Pengelolaan Perpustakaan Materi hanya untuk Super Admin aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && $user->isSuperAdmin() && $user->isActive(), 403, 'Pengelolaan perpustakaan hanya untuk Super Admin aktif.');

        return $next($request);
    }
}
