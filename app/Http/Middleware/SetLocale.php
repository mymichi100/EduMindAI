<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Bahasa antarmuka yang didukung aplikasi.
     *
     * @var list<string>
     */
    public const SUPPORTED = ['id', 'en'];

    /**
     * Terapkan bahasa pilihan pengguna sebelum request diproses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('edumind_locale');

        if (! is_string($locale) || ! in_array($locale, self::SUPPORTED, true)) {
            $locale = $request->session()->get('locale', 'id');
        }

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'id';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
