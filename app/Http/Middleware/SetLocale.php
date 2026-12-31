<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Bahasa antarmuka yang didukung aplikasi. EduMindAI hanya memakai
     * Bahasa Indonesia; opsi English sudah dihapus.
     *
     * @var list<string>
     */
    public const SUPPORTED = ['id'];

    public const DEFAULT_LOCALE = 'id';

    /**
     * Terapkan Bahasa Indonesia sebelum request diproses. Preferensi lama
     * (misalnya "en") di sesi atau cookie diarahkan aman ke "id".
     */
    public function handle(Request $request, Closure $next): Response
    {
        $stored = $request->cookie('edumind_locale');

        if (! is_string($stored) || $stored === '') {
            $stored = $request->session()->get('locale');
        }

        $needsMigration = is_string($stored) && $stored !== '' && ! in_array($stored, self::SUPPORTED, true);

        if ($needsMigration) {
            $request->session()->put('locale', self::DEFAULT_LOCALE);
        }

        app()->setLocale(self::DEFAULT_LOCALE);

        $response = $next($request);

        if ($needsMigration) {
            $response->headers->setCookie(cookie()->forever('edumind_locale', self::DEFAULT_LOCALE));
        }

        return $response;
    }
}
