<?php

namespace App\Services\WhatsApp;

use App\Exceptions\WhatsAppApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Klien tipis WhatsApp Cloud API (Meta Graph API). Token dan nomor hanya
 * dibaca dari konfigurasi; tidak pernah dikembalikan ke pemanggil.
 */
class WhatsAppClient
{
    private const HEALTH_CACHE_SECONDS = 300;

    private const HEALTH_ERROR_CACHE_SECONDS = 60;

    public function isConfigured(): bool
    {
        return filled(config('services.whatsapp.token'))
            && filled(config('services.whatsapp.phone_number_id'));
    }

    /**
     * Pemeriksaan ringan ke Graph API untuk memastikan token masih berlaku.
     *
     * Hasilnya di-cache sebentar agar tidak memanggil Meta pada setiap balasan
     * admin atau setiap halaman inbox dimuat. `blocking` bernilai true hanya
     * ketika pengiriman dipastikan gagal karena kredensial (token kedaluwarsa
     * atau konfigurasi kosong), sehingga gangguan jaringan sementara tidak
     * menghalangi admin mengantrekan pesan.
     *
     * @return array{
     *     state: string,
     *     ok: bool,
     *     blocking: bool,
     *     error_code: string|null,
     *     message: string|null,
     *     display_phone_number: string|null,
     *     verified_name: string|null,
     *     checked_at: string
     * }
     */
    public function connectionStatus(bool $refresh = false): array
    {
        if (! $this->isConfigured()) {
            return $this->healthResult('not_configured', false, true, 'not_configured', 'Konfigurasi WhatsApp belum lengkap (token/nomor pengirim kosong).');
        }

        // Pemeriksaan dimatikan secara eksplisit (mis. di test suite) agar
        // tidak ada panggilan jaringan nyata saat pengujian.
        if (! config('services.whatsapp.health_check', true)) {
            return $this->healthResult('unknown', true, false);
        }

        $cacheKey = 'whatsapp:health:'.sha1((string) config('services.whatsapp.phone_number_id').'|'.(string) config('services.whatsapp.token'));

        if (! $refresh) {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return $cached;
            }
        }

        try {
            $response = $this->request(8)->get($this->phoneEndpoint(), [
                'fields' => 'id,display_phone_number,verified_name',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return $this->cacheHealth($cacheKey, $this->healthResult(
                'unreachable',
                true,
                false,
                'network_error',
                'Meta tidak dapat dihubungi. Pesan tetap diantrekan dan akan dicoba ulang.',
            ));
        }

        if ($response->failed()) {
            $errorCode = (string) data_get($response->json(), 'error.code', $response->status());
            $errorMessage = (string) data_get($response->json(), 'error.message', 'WhatsApp menolak kredensial.');
            $blocking = $response->status() >= 400
                && $response->status() < 500
                && $response->status() !== 429;
            $auth = $response->status() === 401 || $this->isAuthErrorCode($errorCode);

            Log::warning('Pemeriksaan kredensial WhatsApp gagal.', [
                'http_status' => $response->status(),
                'error_code' => $errorCode,
            ]);

            return $this->cacheHealth($cacheKey, $this->healthResult(
                $auth ? 'auth_error' : 'error',
                false,
                $blocking,
                $errorCode,
                mb_substr($errorMessage, 0, 300),
            ));
        }

        return $this->cacheHealth($cacheKey, $this->healthResult(
            'ok',
            true,
            false,
            null,
            null,
            (string) data_get($response->json(), 'display_phone_number', '') ?: null,
            (string) data_get($response->json(), 'verified_name', '') ?: null,
        ));
    }

    public function forgetConnectionStatus(): void
    {
        Cache::forget('whatsapp:health:'.sha1((string) config('services.whatsapp.phone_number_id').'|'.(string) config('services.whatsapp.token')));
    }

    /**
     * Kirim pesan teks biasa.
     *
     * @return array{wamid: string, response: array<string, mixed>}
     */
    public function sendText(string $to, string $body): array
    {
        if (! $this->isConfigured()) {
            throw new WhatsAppApiException(
                'Konfigurasi WhatsApp belum lengkap (token/nomor pengirim kosong).',
                'not_configured',
            );
        }

        $response = $this->request()->post($this->endpoint(), [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'text',
            'text' => [
                'preview_url' => false,
                'body' => $body,
            ],
        ]);

        if ($response->failed()) {
            $errorCode = (string) data_get($response->json(), 'error.code', $response->status());
            $errorMessage = (string) data_get($response->json(), 'error.message', 'WhatsApp API menolak pesan.');

            Log::warning('WhatsApp API gagal mengirim pesan.', [
                'http_status' => $response->status(),
                'error_code' => $errorCode,
                'error_type' => (string) data_get($response->json(), 'error.type', ''),
                'error_subcode' => (string) data_get($response->json(), 'error.error_subcode', ''),
                'error_message' => mb_substr($errorMessage, 0, 300),
                'to_suffix' => substr($to, -4),
            ]);

            throw new WhatsAppApiException(
                mb_substr($errorMessage, 0, 200),
                $errorCode,
                $response->status(),
            );
        }

        $wamid = (string) data_get($response->json(), 'messages.0.id', '');

        if ($wamid === '') {
            throw new WhatsAppApiException('WhatsApp API tidak mengembalikan ID pesan.', 'missing_wamid');
        }

        return [
            'wamid' => $wamid,
            'response' => (array) $response->json(),
        ];
    }

    /**
     * Tandai pesan masuk sudah dibaca (centang biru). Kegagalan tidak fatal.
     */
    public function markAsRead(string $wamid): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        try {
            return $this->request()->post($this->endpoint(), [
                'messaging_product' => 'whatsapp',
                'status' => 'read',
                'message_id' => $wamid,
            ])->successful();
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }

    /**
     * @return PendingRequest
     */
    private function request(?int $timeoutSeconds = null)
    {
        $timeout = $timeoutSeconds ?? max(5, (int) config('services.whatsapp.timeout', 20));

        return Http::timeout($timeout)
            ->connectTimeout(min(5, $timeout))
            ->acceptJson()
            ->withToken((string) config('services.whatsapp.token'));
    }

    private function endpoint(): string
    {
        return $this->phoneEndpoint().'/messages';
    }

    private function phoneEndpoint(): string
    {
        $base = rtrim((string) config('services.whatsapp.base_url', 'https://graph.facebook.com'), '/');
        $version = trim((string) config('services.whatsapp.graph_version', 'v26.0'), '/');
        $phoneNumberId = (string) config('services.whatsapp.phone_number_id');

        return $base.'/'.$version.'/'.$phoneNumberId;
    }

    private function isAuthErrorCode(string $errorCode): bool
    {
        // 190: token tidak valid/kedaluwarsa, 102: sesi tidak valid,
        // 463: token kedaluwarsa, 467: token tidak valid.
        return in_array($errorCode, ['190', '102', '463', '467'], true);
    }

    /**
     * @return array{
     *     state: string,
     *     ok: bool,
     *     blocking: bool,
     *     error_code: string|null,
     *     message: string|null,
     *     display_phone_number: string|null,
     *     verified_name: string|null,
     *     checked_at: string
     * }
     */
    private function healthResult(
        string $state,
        bool $ok,
        bool $blocking,
        ?string $errorCode = null,
        ?string $message = null,
        ?string $displayPhoneNumber = null,
        ?string $verifiedName = null,
    ): array {
        return [
            'state' => $state,
            'ok' => $ok,
            'blocking' => $blocking,
            'error_code' => $errorCode,
            'message' => $message,
            'display_phone_number' => $displayPhoneNumber,
            'verified_name' => $verifiedName,
            'checked_at' => now()->toIso8601String(),
        ];
    }

    /**
     * @param  array<string, mixed>  $result
     * @return array<string, mixed>
     */
    private function cacheHealth(string $cacheKey, array $result): array
    {
        $ttl = $result['ok'] === true
            ? self::HEALTH_CACHE_SECONDS
            : self::HEALTH_ERROR_CACHE_SECONDS;

        Cache::put($cacheKey, $result, now()->addSeconds($ttl));

        return $result;
    }
}
