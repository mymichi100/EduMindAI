<?php

namespace App\Http\Controllers;

use App\Support\AppVersion;
use App\Support\ReleaseNotes;
use Illuminate\Http\JsonResponse;

/**
 * Dipakai aplikasi Android (APK) untuk memeriksa versi terbaru secara otomatis.
 */
class AppVersionController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $info = AppVersion::info();

        return response()->json([
            'version' => $info['version'],
            'build' => $info['build'],
            'commit' => $info['commit'],
            'released_at' => $info['released_at'],
            'download_url' => config('app.apk_url'),
            'notes' => ReleaseNotes::all(),
        ])->header('Cache-Control', 'no-cache, max-age=0');
    }
}
