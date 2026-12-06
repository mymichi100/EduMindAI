<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Simpan pilihan bahasa antarmuka di sesi dan cookie perangkat.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', SetLocale::SUPPORTED)],
        ]);

        $request->session()->put('locale', $data['locale']);
        app()->setLocale($data['locale']);

        return redirect()
            ->back()
            ->withCookie(cookie()->forever('edumind_locale', $data['locale']));
    }
}
