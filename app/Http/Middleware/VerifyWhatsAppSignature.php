<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memvalidasi header X-Hub-Signature-256 dari Meta memakai App Secret.
 * Perbandingan dilakukan atas raw body agar tidak terpengaruh re-encode JSON.
 */
class VerifyWhatsAppSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('services.whatsapp.app_secret');
        $signature = (string) $request->header('X-Hub-Signature-256', '');

        if ($secret === '') {
            Log::warning('WhatsApp webhook ditolak: WHATSAPP_APP_SECRET belum diisi.', [
                'ip' => $request->ip(),
            ]);

            abort(403, 'Webhook signature is not configured.');
        }

        if ($signature === '') {
            Log::warning('WhatsApp webhook ditolak: header X-Hub-Signature-256 tidak ada.', [
                'ip' => $request->ip(),
                'body_bytes' => strlen($request->getContent()),
            ]);

            abort(403, 'Missing webhook signature.');
        }

        $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);

        if (! hash_equals($expected, $signature)) {
            Log::warning('WhatsApp webhook ditolak: signature tidak cocok. Periksa WHATSAPP_APP_SECRET dengan App Secret di Meta.', [
                'ip' => $request->ip(),
                'body_bytes' => strlen($request->getContent()),
            ]);

            abort(403, 'Invalid webhook signature.');
        }

        return $next($request);
    }
}
