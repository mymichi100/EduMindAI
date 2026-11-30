<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Klien tipis untuk Gemini API. Kunci dibaca dari config/env, tidak pernah
 * ditulis di source code maupun di respons.
 */
class GeminiClient
{
    public function isConfigured(): bool
    {
        return filled(config('services.gemini.key'));
    }

    public function generateText(string $prompt, ?string $system = null): string
    {
        return $this->request($prompt, $system, []);
    }

    /**
     * @param  array<string, mixed>|null  $schema  Skema respons Gemini (opsional).
     * @return array<string, mixed>
     */
    public function generateJson(string $prompt, ?array $schema = null, ?string $system = null): array
    {
        $config = ['responseMimeType' => 'application/json'];

        if ($schema !== null && $schema !== []) {
            $config['responseSchema'] = $schema;
        }

        $text = $this->request($prompt, $system, $config);

        $data = $this->decode($text);

        if (! is_array($data)) {
            throw new AiServiceException('AI mengembalikan format yang tidak dikenali. Silakan coba lagi.');
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $generationConfig
     */
    private function request(string $prompt, ?string $system, array $generationConfig): string
    {
        $key = config('services.gemini.key');

        if (! filled($key)) {
            throw new AiServiceException('Fitur AI belum dikonfigurasi. Admin perlu mengisi GEMINI_API_KEY terlebih dahulu.');
        }

        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');
        $timeout = max(10, (int) config('services.gemini.timeout', 45));

        $payload = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => array_merge([
                'temperature' => 0.4,
                'maxOutputTokens' => 4096,
            ], $generationConfig),
        ];

        if (filled($system)) {
            $payload['systemInstruction'] = ['parts' => [['text' => $system]]];
        }

        try {
            $response = Http::timeout($timeout)
                ->connectTimeout(10)
                ->acceptJson()
                ->withHeaders(['x-goog-api-key' => $key])
                ->post($baseUrl.'/v1beta/models/'.$model.':generateContent', $payload);
        } catch (ConnectionException $exception) {
            report($exception);

            throw new AiServiceException('Layanan AI tidak merespons (timeout). Periksa koneksi internet lalu coba lagi.');
        } catch (Throwable $exception) {
            report($exception);

            throw new AiServiceException('Layanan AI gagal dihubungi. Silakan coba lagi beberapa saat lagi.');
        }

        if ($response->failed()) {
            report(new \RuntimeException('Gemini API gagal: HTTP '.$response->status()));

            throw new AiServiceException(match (true) {
                in_array($response->status(), [401, 403], true) => 'Kunci API AI ditolak. Hubungi admin untuk memeriksa konfigurasi.',
                $response->status() === 429 => 'Kuota AI sedang penuh. Coba lagi beberapa saat lagi.',
                default => 'Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.',
            });
        }

        $parts = data_get($response->json(), 'candidates.0.content.parts', []);
        $text = collect(is_array($parts) ? $parts : [])
            ->pluck('text')
            ->filter(fn ($part) => is_string($part) && trim($part) !== '')
            ->implode('');

        if (trim($text) === '') {
            throw new AiServiceException('AI tidak memberikan jawaban. Coba ubah pertanyaan atau topikmu.');
        }

        return trim($text);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decode(string $text): ?array
    {
        $clean = trim($text);

        if (preg_match('/```(?:json)?\s*(.+?)```/is', $clean, $matches)) {
            $clean = trim($matches[1]);
        }

        $decoded = json_decode($clean, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($clean, '{');
        $end = strrpos($clean, '}');

        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $decoded = json_decode(substr($clean, $start, $end - $start + 1), true);

        return is_array($decoded) ? $decoded : null;
    }
}
