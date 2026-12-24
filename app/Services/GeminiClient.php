<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Klien tipis untuk Gemini API. Kunci dibaca dari config/env, tidak pernah
 * ditulis di source code maupun di respons.
 *
 * Model utama bisa jatuh ke model cadangan ketika provider sibuk (429/5xx/timeout),
 * dan model yang sibuk dilewati sementara (cooldown) agar permintaan berikutnya
 * tidak menunggu kegagalan yang sama.
 */
class GeminiClient
{
    private const TRANSIENT_STATUSES = [429, 500, 502, 503, 504];

    private const COOLDOWN_PREFIX = 'gemini:model:cooldown:';

    private const DEFAULT_MODEL = 'gemini-3.5-flash-lite';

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

        $baseUrl = $this->baseUrl();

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

        $configured = (string) config('services.gemini.model', self::DEFAULT_MODEL);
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
     * Versi streaming dari chat(): setiap potongan teks baru dikirim ke $onText
     * begitu tiba, dan teks lengkap dikembalikan setelah stream selesai.
     *
     * @param  array<int, array{role: string, content: string}>  $turns
     * @param  callable(string): void  $onText
     */
    public function streamChat(array $turns, ?string $system, callable $onText, ?string $model = null, ?int $timeout = null): string
    {
        return $this->streamContents($this->normalizeTurns($turns), $system, $onText, $model, $timeout);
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
        $key = $this->apiKey();
        $candidates = $this->candidateModels($model);
        $baseUrl = $this->baseUrl();
        $timeout = $this->timeout($timeout);
        $payload = $this->buildPayload($contents, $system, $generationConfig);
        $lastException = null;

        foreach ($candidates as $index => $candidate) {
            $hasFallback = isset($candidates[$index + 1]);
            $startedAt = microtime(true);

            Log::info('Gemini request dikirim.', [
                'model' => $candidate,
                'streamed' => false,
                'fallback' => $index > 0,
                'contents' => count($contents),
                'system_chars' => mb_strlen((string) $system),
                'max_output_tokens' => (int) ($payload['generationConfig']['maxOutputTokens'] ?? 0),
            ]);

            try {
                $response = Http::timeout($timeout)
                    ->connectTimeout(10)
                    ->acceptJson()
                    ->withHeaders(['x-goog-api-key' => $key])
                    ->post($baseUrl.'/v1beta/models/'.$candidate.':generateContent', $payload);
            } catch (ConnectionException $exception) {
                Log::warning('Gemini request gagal: koneksi/timeout.', [
                    'model' => $candidate,
                    'timeout_seconds' => $timeout,
                    'latency_ms' => $this->elapsedMs($startedAt),
                    'error' => $exception->getMessage(),
                ]);

                report($exception);
                $this->markModelBusy($candidate, force: true);

                $lastException = new AiServiceException('Layanan AI tidak merespons (timeout). Periksa koneksi internet lalu coba lagi.');

                if ($hasFallback) {
                    continue;
                }

                throw $lastException;
            } catch (Throwable $exception) {
                Log::error('Gemini request gagal: exception.', [
                    'model' => $candidate,
                    'latency_ms' => $this->elapsedMs($startedAt),
                    'error' => $exception->getMessage(),
                ]);

                report($exception);
                $this->markModelBusy($candidate, force: true);

                $lastException = new AiServiceException('Layanan AI gagal dihubungi. Silakan coba lagi beberapa saat lagi.');

                if ($hasFallback) {
                    continue;
                }

                throw $lastException;
            }

            if ($response->failed()) {
                $status = $response->status();
                $errorMessage = (string) data_get($response->json(), 'error.message', 'Gemini API menolak permintaan.');

                Log::error('Gemini API gagal.', [
                    'model' => $candidate,
                    'fallback' => $index > 0,
                    'http_status' => $status,
                    'error_code' => data_get($response->json(), 'error.code'),
                    'error_status' => data_get($response->json(), 'error.status'),
                    'error_message' => mb_substr($errorMessage, 0, 500),
                    'latency_ms' => $this->elapsedMs($startedAt),
                ]);

                report(new \RuntimeException('Gemini API gagal: HTTP '.$status));

                $this->markModelBusy($candidate, status: $status);
                $lastException = new AiServiceException($this->failureMessageForStatus($status), $status);

                if ($hasFallback && in_array($status, self::TRANSIENT_STATUSES, true)) {
                    continue;
                }

                throw $lastException;
            }

            $text = $this->extractText((array) $response->json());
            $finishReason = (string) data_get($response->json(), 'candidates.0.finishReason', '');
            $usage = (array) $response->json('usageMetadata', []);

            if (trim($text) === '') {
                Log::warning('Gemini tidak menghasilkan teks yang bisa dikirim.', [
                    'model' => $candidate,
                    'fallback' => $index > 0,
                    'finish_reason' => $finishReason,
                    'usage' => $usage,
                ]);

                $lastException = new AiServiceException('AI tidak memberikan jawaban. Coba ubah pertanyaan atau topikmu.');

                if ($hasFallback) {
                    continue;
                }

                throw $lastException;
            }

            Log::info('Gemini membalas.', [
                'model' => $candidate,
                'streamed' => false,
                'fallback' => $index > 0,
                'finish_reason' => $finishReason,
                'text_chars' => mb_strlen(trim($text)),
                'prompt_tokens' => (int) ($usage['promptTokenCount'] ?? 0),
                'candidate_tokens' => (int) ($usage['candidatesTokenCount'] ?? 0),
                'thought_tokens' => (int) ($usage['thoughtsTokenCount'] ?? 0),
                'latency_ms' => $this->elapsedMs($startedAt),
            ]);

            return trim($text);
        }

        throw $lastException ?? new AiServiceException('Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.');
    }

    /**
     * @param  array<int, array{role: string, parts: array<int, array{text: string}>}>  $contents
     * @param  callable(string): void  $onText
     */
    private function streamContents(array $contents, ?string $system, callable $onText, ?string $model = null, ?int $timeout = null): string
    {
        $key = $this->apiKey();
        $candidates = $this->candidateModels($model);
        $baseUrl = $this->baseUrl();
        $timeout = $this->timeout($timeout);
        $payload = $this->buildPayload($contents, $system, []);
        $lastException = null;

        foreach ($candidates as $index => $candidate) {
            $hasFallback = isset($candidates[$index + 1]);
            $startedAt = microtime(true);
            $emitted = false;
            $firstTokenAt = null;

            Log::info('Gemini request dikirim.', [
                'model' => $candidate,
                'streamed' => true,
                'fallback' => $index > 0,
                'contents' => count($contents),
                'system_chars' => mb_strlen((string) $system),
                'max_output_tokens' => (int) ($payload['generationConfig']['maxOutputTokens'] ?? 0),
            ]);

            try {
                $response = Http::timeout($timeout)
                    ->connectTimeout(10)
                    ->accept('text/event-stream')
                    ->withHeaders(['x-goog-api-key' => $key])
                    ->withOptions(['stream' => true])
                    ->post($baseUrl.'/v1beta/models/'.$candidate.':streamGenerateContent?alt=sse', $payload);
            } catch (ConnectionException $exception) {
                Log::warning('Gemini request gagal: koneksi/timeout.', [
                    'model' => $candidate,
                    'streamed' => true,
                    'timeout_seconds' => $timeout,
                    'latency_ms' => $this->elapsedMs($startedAt),
                    'error' => $exception->getMessage(),
                ]);

                report($exception);
                $this->markModelBusy($candidate, force: true);

                $lastException = new AiServiceException('Layanan AI tidak merespons (timeout). Periksa koneksi internet lalu coba lagi.');

                if ($hasFallback) {
                    continue;
                }

                throw $lastException;
            } catch (Throwable $exception) {
                Log::error('Gemini request gagal: exception.', [
                    'model' => $candidate,
                    'streamed' => true,
                    'latency_ms' => $this->elapsedMs($startedAt),
                    'error' => $exception->getMessage(),
                ]);

                report($exception);
                $this->markModelBusy($candidate, force: true);

                $lastException = new AiServiceException('Layanan AI gagal dihubungi. Silakan coba lagi beberapa saat lagi.');

                if ($hasFallback) {
                    continue;
                }

                throw $lastException;
            }

            if ($response->failed()) {
                $status = $response->status();
                $errorMessage = (string) data_get($response->json(), 'error.message', 'Gemini API menolak permintaan.');

                Log::error('Gemini API gagal.', [
                    'model' => $candidate,
                    'streamed' => true,
                    'fallback' => $index > 0,
                    'http_status' => $status,
                    'error_code' => data_get($response->json(), 'error.code'),
                    'error_status' => data_get($response->json(), 'error.status'),
                    'error_message' => mb_substr($errorMessage, 0, 500),
                    'latency_ms' => $this->elapsedMs($startedAt),
                ]);

                report(new \RuntimeException('Gemini API gagal: HTTP '.$status));

                $this->markModelBusy($candidate, status: $status);
                $lastException = new AiServiceException($this->failureMessageForStatus($status), $status);

                if ($hasFallback && in_array($status, self::TRANSIENT_STATUSES, true)) {
                    continue;
                }

                throw $lastException;
            }

            $body = $response->toPsrResponse()->getBody();
            $buffer = '';
            $text = '';
            $usage = [];
            $finishReason = '';
            $streamError = null;

            $processLine = function (string $line) use (&$usage, &$finishReason, &$streamError, &$emitted, &$firstTokenAt, &$text, $onText): void {
                if (! str_starts_with($line, 'data:')) {
                    return;
                }

                $data = json_decode(trim(substr($line, 5)), true);

                if (! is_array($data)) {
                    return;
                }

                if (isset($data['error'])) {
                    $streamError = mb_substr((string) data_get($data, 'error.message', 'Gemini API menolak permintaan.'), 0, 300);

                    return;
                }

                $usage = (array) ($data['usageMetadata'] ?? $usage);
                $finishReason = (string) (data_get($data, 'candidates.0.finishReason') ?? $finishReason);
                $delta = $this->extractText($data);

                if ($delta === '') {
                    return;
                }

                if (! $emitted) {
                    $emitted = true;
                    $firstTokenAt = microtime(true);
                }

                $text .= $delta;
                $onText($delta);
            };

            try {
                while (! $body->eof()) {
                    $chunk = $body->read(4096);

                    if ($chunk === '') {
                        continue;
                    }

                    $buffer .= $chunk;

                    while (($position = strpos($buffer, "\n")) !== false) {
                        $line = rtrim(substr($buffer, 0, $position), "\r");
                        $buffer = substr($buffer, $position + 1);
                        $processLine($line);
                    }
                }

                // Baris terakhir tanpa newline penutup.
                if (trim($buffer) !== '') {
                    foreach (preg_split('/\r?\n/', $buffer) ?: [] as $line) {
                        $processLine(rtrim($line, "\r"));
                    }
                }
            } catch (Throwable $exception) {
                Log::warning('Gemini stream terputus.', [
                    'model' => $candidate,
                    'streamed' => true,
                    'emitted_chars' => mb_strlen($text),
                    'latency_ms' => $this->elapsedMs($startedAt),
                    'error' => $exception->getMessage(),
                ]);

                report($exception);

                throw new AiServiceException('Layanan AI terputus di tengah jawaban. Coba lagi beberapa saat lagi.');
            }

            if ($streamError !== null) {
                Log::error('Gemini stream mengembalikan error.', [
                    'model' => $candidate,
                    'streamed' => true,
                    'fallback' => $index > 0,
                    'emitted_chars' => mb_strlen($text),
                    'error_message' => $streamError,
                    'latency_ms' => $this->elapsedMs($startedAt),
                ]);

                $lastException = new AiServiceException('Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.');

                if ($hasFallback && ! $emitted) {
                    continue;
                }

                throw $lastException;
            }

            if (trim($text) === '') {
                Log::warning('Gemini tidak menghasilkan teks yang bisa dikirim.', [
                    'model' => $candidate,
                    'streamed' => true,
                    'fallback' => $index > 0,
                    'finish_reason' => $finishReason,
                    'usage' => $usage,
                ]);

                $lastException = new AiServiceException('AI tidak memberikan jawaban. Coba ubah pertanyaan atau topikmu.');

                if ($hasFallback && ! $emitted) {
                    continue;
                }

                throw $lastException;
            }

            Log::info('Gemini membalas.', [
                'model' => $candidate,
                'streamed' => true,
                'fallback' => $index > 0,
                'finish_reason' => $finishReason,
                'text_chars' => mb_strlen(trim($text)),
                'ttft_ms' => $firstTokenAt !== null ? $this->elapsedMs($startedAt, $firstTokenAt) : null,
                'prompt_tokens' => (int) ($usage['promptTokenCount'] ?? 0),
                'candidate_tokens' => (int) ($usage['candidatesTokenCount'] ?? 0),
                'thought_tokens' => (int) ($usage['thoughtsTokenCount'] ?? 0),
                'latency_ms' => $this->elapsedMs($startedAt),
            ]);

            return trim($text);
        }

        throw $lastException ?? new AiServiceException('Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.');
    }

    private function apiKey(): string
    {
        $key = (string) config('services.gemini.key');

        if ($key === '') {
            throw new AiServiceException('Fitur AI belum dikonfigurasi. Admin perlu mengisi GEMINI_API_KEY terlebih dahulu.');
        }

        return $key;
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');
    }

    private function timeout(?int $timeout): int
    {
        return max(10, $timeout ?? (int) config('services.gemini.timeout', 45));
    }

    /**
     * @param  array<int, array{role: string, parts: array<int, array{text: string}>}>  $contents
     * @param  array<string, mixed>  $generationConfig
     * @return array<string, mixed>
     */
    private function buildPayload(array $contents, ?string $system, array $generationConfig): array
    {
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

        return $payload;
    }

    /**
     * Urutan model yang dicoba. Bila pemanggil meminta model tertentu (mis.
     * chatbot publik dengan guest_model), hanya model itu yang dipakai agar
     * perilaku pemanggil tidak berubah. Untuk model utama, model cadangan
     * ditambahkan dan model yang sedang cooldown dilewati.
     *
     * @return list<string>
     */
    private function candidateModels(?string $requestedModel): array
    {
        if (filled($requestedModel)) {
            return [(string) $requestedModel];
        }

        $primary = (string) config('services.gemini.model', self::DEFAULT_MODEL);
        $fallback = (string) config('services.gemini.fallback_model', '');

        $candidates = array_values(array_unique(array_filter(
            [$primary, $fallback],
            fn (string $model): bool => $model !== '',
        )));

        if (count($candidates) > 1) {
            $healthy = array_values(array_filter(
                $candidates,
                fn (string $model): bool => ! Cache::has($this->cooldownKey($model)),
            ));

            if ($healthy !== []) {
                return $healthy;
            }
        }

        return $candidates;
    }

    private function cooldownKey(string $model): string
    {
        return self::COOLDOWN_PREFIX.sha1($model);
    }

    private function markModelBusy(string $model, bool $force = false, ?int $status = null): void
    {
        if (! $force && ! in_array($status, self::TRANSIENT_STATUSES, true)) {
            return;
        }

        $seconds = max(10, (int) config('services.gemini.cooldown', 120));
        Cache::put($this->cooldownKey($model), true, now()->addSeconds($seconds));
    }

    private function failureMessageForStatus(int $status): string
    {
        return match (true) {
            in_array($status, [401, 403], true) => 'Kunci API AI ditolak. Hubungi admin untuk memeriksa konfigurasi.',
            $status === 429 => 'Kuota AI sedang penuh. Coba lagi beberapa saat lagi.',
            default => 'Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.',
        };
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function extractText(array $data): string
    {
        $parts = data_get($data, 'candidates.0.content.parts', []);

        return collect(is_array($parts) ? $parts : [])
            // Gemini 3 dapat mengembalikan part "thought" (proses berpikir).
            // Jangan pernah meneruskan bagian itu ke pelanggan.
            ->reject(fn ($part) => is_array($part) && ($part['thought'] ?? false) === true)
            ->pluck('text')
            ->filter(fn ($part) => is_string($part) && $part !== '')
            ->implode('');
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

    private function elapsedMs(float $startedAt, ?float $endedAt = null): int
    {
        return (int) round((($endedAt ?? microtime(true)) - $startedAt) * 1000);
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
