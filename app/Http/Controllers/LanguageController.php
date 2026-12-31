<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Bahasa Indonesia adalah satu-satunya bahasa antarmuka yang tersedia.
     * Preferensi lama seperti "en" diarahkan ke "id".
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', SetLocale::SUPPORTED)],
        ], [
            'locale.in' => 'Hanya Bahasa Indonesia yang tersedia.',
        ]);

        $request->session()->put('locale', SetLocale::DEFAULT_LOCALE);
        app()->setLocale(SetLocale::DEFAULT_LOCALE);

        return redirect()
            ->back()
            ->withCookie(cookie()->forever('edumind_locale', SetLocale::DEFAULT_LOCALE));
    }
}
