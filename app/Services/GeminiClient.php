<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

    /**
     * Pemeriksaan ringan kunci + ketersediaan model tanpa menghasilkan konten.
     * Dipakai `php artisan whatsapp:diagnose` agar tidak hanya mengecek env.
     *
     * @return array{ok: bool, status: int|null, message: string|null, models: array<int, string>}
     */
    public function healthCheck(): array
    {
        $key = (string) config('services.gemini.key');

        if ($key === '') {
            return ['ok' => false, 'status' => null, 'message' => 'GEMINI_API_KEY kosong.', 'models' => []];
        }

        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');

        try {
            $response = Http::timeout(10)
                ->connectTimeout(5)
                ->acceptJson()
                ->withHeaders(['x-goog-api-key' => $key])
                ->get($baseUrl.'/v1beta/models');
        } catch (Throwable $exception) {
            return [
                'ok' => false,
                'status' => null,
                'message' => 'Tidak dapat menghubungi Gemini: '.$exception->getMessage(),
                'models' => [],
            ];
        }

        if ($response->failed()) {
            Log::warning('Pemeriksaan kredensial Gemini gagal.', [
                'http_status' => $response->status(),
                'error_message' => mb_substr((string) data_get($response->json(), 'error.message', 'Gemini menolak kredensial.'), 0, 300),
            ]);

            return [
                'ok' => false,
                'status' => $response->status(),
                'message' => mb_substr((string) data_get($response->json(), 'error.message', 'Gemini menolak kredensial.'), 0, 300),
                'models' => [],
            ];
        }

        $models = collect((array) $response->json('models', []))
            ->pluck('name')
            ->filter()
            ->map(fn ($name) => str_replace('models/', '', (string) $name))
            ->values()
            ->all();

        $configured = (string) config('services.gemini.model', 'gemini-3.5-flash');
        $available = in_array($configured, $models, true);

        return [
            'ok' => $available,
            'status' => $response->status(),
            'message' => $available ? null : 'Model '.$configured.' tidak tersedia untuk kunci ini.',
            'models' => $models,
        ];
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
     * Percakapan multi-giliran (riwayat chat) agar AI memahami konteks.
     *
     * Model dan timeout opsional dipakai fitur yang butuh respons lebih cepat
     * (mis. chatbot publik), tanpa mengubah perilaku pemanggil lain.
     *
     * @param  array<int, array{role: string, content: string}>  $turns  role: user|assistant
     */
    public function chat(array $turns, ?string $system = null, ?string $model = null, ?int $timeout = null): string
    {
        return $this->requestContents($this->normalizeTurns($turns), $system, [], $model, $timeout);
    }

    /**
     * @param  array<string, mixed>  $generationConfig
     */
    private function request(string $prompt, ?string $system, array $generationConfig): string
    {
        return $this->requestContents([
            ['role' => 'user', 'parts' => [['text' => $prompt]]],
        ], $system, $generationConfig);
    }

    /**
     * @param  array<int, array{role: string, parts: array<int, array{text: string}>}>  $contents
     * @param  array<string, mixed>  $generationConfig
     */
    private function requestContents(array $contents, ?string $system, array $generationConfig, ?string $model = null, ?int $timeout = null): string
    {
        $key = config('services.gemini.key');

        if (! filled($key)) {
            throw new AiServiceException('Fitur AI belum dikonfigurasi. Admin perlu mengisi GEMINI_API_KEY terlebih dahulu.');
        }

        $model = filled($model) ? (string) $model : (string) config('services.gemini.model', 'gemini-3.5-flash');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');
        $timeout = max(10, $timeout ?? (int) config('services.gemini.timeout', 45));

        $payload = [
            'contents' => $contents,
            'generationConfig' => array_merge([
                'temperature' => 0.4,
                'maxOutputTokens' => 4096,
            ], $generationConfig),
        ];

        if (filled($system)) {
            $payload['systemInstruction'] = ['parts' => [['text' => $system]]];
        }

        $startedAt = microtime(true);

        Log::info('Gemini request dikirim.', [
            'model' => $model,
            'contents' => count($contents),
            'system_chars' => mb_strlen((string) $system),
            'max_output_tokens' => (int) ($payload['generationConfig']['maxOutputTokens'] ?? 0),
        ]);

        try {
            $response = Http::timeout($timeout)
                ->connectTimeout(10)
                ->acceptJson()
                ->withHeaders(['x-goog-api-key' => $key])
                ->post($baseUrl.'/v1beta/models/'.$model.':generateContent', $payload);
        } catch (ConnectionException $exception) {
            Log::warning('Gemini request gagal: koneksi/timeout.', [
                'model' => $model,
                'timeout_seconds' => $timeout,
                'latency_ms' => $this->elapsedMs($startedAt),
                'error' => $exception->getMessage(),
            ]);

            report($exception);

            throw new AiServiceException('Layanan AI tidak merespons (timeout). Periksa koneksi internet lalu coba lagi.');
        } catch (Throwable $exception) {
            Log::error('Gemini request gagal: exception.', [
                'model' => $model,
                'latency_ms' => $this->elapsedMs($startedAt),
                'error' => $exception->getMessage(),
            ]);

            report($exception);

            throw new AiServiceException('Layanan AI gagal dihubungi. Silakan coba lagi beberapa saat lagi.');
        }

        if ($response->failed()) {
            $errorMessage = (string) data_get($response->json(), 'error.message', 'Gemini API menolak permintaan.');

            Log::error('Gemini API gagal.', [
                'model' => $model,
                'http_status' => $response->status(),
                'error_code' => data_get($response->json(), 'error.code'),
                'error_status' => data_get($response->json(), 'error.status'),
                'error_message' => mb_substr($errorMessage, 0, 500),
                'latency_ms' => $this->elapsedMs($startedAt),
            ]);

            report(new \RuntimeException('Gemini API gagal: HTTP '.$response->status()));

            throw new AiServiceException(match (true) {
                in_array($response->status(), [401, 403], true) => 'Kunci API AI ditolak. Hubungi admin untuk memeriksa konfigurasi.',
                $response->status() === 429 => 'Kuota AI sedang penuh. Coba lagi beberapa saat lagi.',
                default => 'Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.',
            }, $response->status());
        }

        $parts = data_get($response->json(), 'candidates.0.content.parts', []);
        $text = collect(is_array($parts) ? $parts : [])
            // Gemini 3 dapat mengembalikan part "thought" (proses berpikir).
            // Jangan pernah meneruskan bagian itu ke pelanggan.
            ->reject(fn ($part) => is_array($part) && ($part['thought'] ?? false) === true)
            ->pluck('text')
            ->filter(fn ($part) => is_string($part) && trim($part) !== '')
            ->implode('');

        $finishReason = (string) data_get($response->json(), 'candidates.0.finishReason', '');
        $usage = (array) $response->json('usageMetadata', []);

        Log::info('Gemini membalas.', [
            'model' => $model,
            'finish_reason' => $finishReason,
            'text_chars' => mb_strlen(trim($text)),
            'prompt_tokens' => (int) ($usage['promptTokenCount'] ?? 0),
            'candidate_tokens' => (int) ($usage['candidatesTokenCount'] ?? 0),
            'thought_tokens' => (int) ($usage['thoughtsTokenCount'] ?? 0),
            'latency_ms' => $this->elapsedMs($startedAt),
        ]);

        if (trim($text) === '') {
            Log::warning('Gemini tidak menghasilkan teks yang bisa dikirim.', [
                'model' => $model,
                'finish_reason' => $finishReason,
                'usage' => $usage,
            ]);

            throw new AiServiceException('AI tidak memberikan jawaban. Coba ubah pertanyaan atau topikmu.');
        }

        return trim($text);
    }

    /**
     * Gemini memakai role "model" untuk balasan AI dan lebih stabil bila
     * giliran user/model berselang-seling, jadi giliran yang berurutan digabung.
     *
     * @param  array<int, array{role: string, content: string}>  $turns
     * @return array<int, array{role: string, parts: array<int, array{text: string}>}>
     */
    private function normalizeTurns(array $turns): array
    {
        $contents = [];

        foreach ($turns as $turn) {
            $content = trim((string) ($turn['content'] ?? ''));

            if ($content === '') {
                continue;
            }

            $role = ($turn['role'] ?? 'user') === 'assistant' ? 'model' : 'user';
            $last = array_key_last($contents);

            if ($last !== null && $contents[$last]['role'] === $role) {
                $contents[$last]['parts'][0]['text'] .= "\n\n".$content;

                continue;
            }

            $contents[] = ['role' => $role, 'parts' => [['text' => $content]]];
        }

        return $contents;
    }

    private function elapsedMs(float $startedAt): int
    {
        return (int) round((microtime(true) - $startedAt) * 1000);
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
