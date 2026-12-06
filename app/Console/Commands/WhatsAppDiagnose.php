<?php

namespace App\Console\Commands;

use App\Models\WhatsappMessage;
use App\Models\WhatsappWebhookEvent;
use App\Services\GeminiClient;
use App\Services\WhatsApp\WhatsAppClient;
use Illuminate\Console\Command;

/**
 * Pemeriksaan cepat integrasi WhatsApp Cloud API + Gemini tanpa membocorkan
 * token. Dipakai saat pelanggan mengeluh "tidak ada balasan AI".
 */
class WhatsAppDiagnose extends Command
{
    protected $signature = 'whatsapp:diagnose {--url= : URL webhook publik yang terdaftar di Meta}';

    protected $description = 'Periksa konfigurasi, token Meta, nomor pengirim, webhook, Gemini, antrean, dan kegagalan kirim WhatsApp.';

    public function handle(GeminiClient $gemini, WhatsAppClient $client): int
    {
        $this->components->info('Diagnosa WhatsApp AI Customer Service');

        $token = (string) config('services.whatsapp.token');
        $phoneNumberId = (string) config('services.whatsapp.phone_number_id');
        $verifyToken = (string) config('services.whatsapp.verify_token');
        $appSecret = (string) config('services.whatsapp.app_secret');
        $businessId = (string) config('services.whatsapp.business_id');
        $csNumber = preg_replace('/\D+/', '', (string) config('services.whatsapp.cs_number'));

        $this->line('Token Meta        : '.($token !== '' ? 'terisi' : 'KOSONG'));
        $this->line('Phone Number ID   : '.($phoneNumberId !== '' ? $this->mask($phoneNumberId) : 'KOSONG'));
        $this->line('WABA ID           : '.($businessId !== '' ? $this->mask($businessId) : 'KOSONG (opsional untuk diagnosa)'));
        $this->line('Verify token      : '.($verifyToken !== '' ? 'terisi' : 'KOSONG'));
        $this->line('App secret        : '.($appSecret !== '' ? 'terisi' : 'KOSONG'));
        $this->line('Nomor tombol CS   : '.($csNumber !== '' ? $this->mask($csNumber) : 'KOSONG'));
        $this->line('AI diaktifkan     : '.(config('services.whatsapp.ai_enabled') ? 'ya' : 'tidak'));
        $this->line('Gemini terpasang  : '.($gemini->isConfigured() ? 'ya' : 'TIDAK'));
        $this->line('Model Gemini      : '.(string) config('services.gemini.model'));

        /** @var array<int, string> $issues */
        $issues = [];

        if ($token === '' || $phoneNumberId === '') {
            $this->components->error('Token / Phone Number ID kosong. Isi WHATSAPP_TOKEN dan WHATSAPP_PHONE_NUMBER_ID di .env.');

            return self::FAILURE;
        }

        $this->newLine();
        $this->components->info('Pemeriksaan Gemini API');

        $geminiHealth = $gemini->healthCheck();

        if (! $geminiHealth['ok']) {
            $this->components->error('Gemini API/model belum siap.');
            $this->line('Detail            : '.($geminiHealth['message'] ?? 'tidak diketahui'));
            $issues[] = 'Periksa GEMINI_API_KEY dan GEMINI_MODEL: '.($geminiHealth['message'] ?? 'tidak diketahui');
        } else {
            $this->components->info('Gemini API valid dan model tersedia.');
        }

        $this->newLine();
        $this->components->info('Pemeriksaan ke Meta Graph API');

        $displayNumber = $this->checkMetaAccount($client, $issues);

        if ($displayNumber !== null && $csNumber !== '') {
            $displayDigits = preg_replace('/\D+/', '', $displayNumber);

            if ($displayDigits !== $csNumber) {
                $this->components->warn(
                    'Nomor tombol CS ('.$this->mask($csNumber).') BERBEDA dengan nomor Cloud API ('.$this->mask($displayDigits).'). '
                    .'Pelanggan yang chat ke nomor tombol tidak akan diproses webhook. Samakan WHATSAPP_CS_NUMBER dengan nomor Cloud API.'
                );
                $issues[] = 'Nomor tombol CS dan nomor Cloud API berbeda. Tambahkan nomor CS ke Cloud API lalu perbarui WHATSAPP_PHONE_NUMBER_ID, atau ubah WHATSAPP_CS_NUMBER ke nomor Cloud API.';
            } else {
                $this->components->info('Nomor tombol CS cocok dengan nomor Cloud API.');
            }
        }

        $this->newLine();
        $this->components->info('Webhook');

        $webhookUrl = (string) ($this->option('url') ?: url('/api/webhooks/whatsapp'));
        $this->line('URL webhook       : '.$webhookUrl);

        if (! $this->checkWebhookReachability($webhookUrl)) {
            $this->line('Contoh: php artisan whatsapp:diagnose --url=https://<tunnel>/api/webhooks/whatsapp');
            $issues[] = 'Buka tunnel publik (cloudflared/ngrok) dan daftarkan https://<tunnel>/api/webhooks/whatsapp di Meta.';
        }

        $lastEvent = WhatsappWebhookEvent::query()->max('created_at');
        $events24h = WhatsappWebhookEvent::query()->where('created_at', '>=', now()->subDay())->count();
        $this->line('Event 24 jam      : '.$events24h);
        $this->line('Event terakhir    : '.($lastEvent ?? 'belum pernah'));

        if ($events24h < 1) {
            $this->components->warn('Belum ada event webhook dalam 24 jam. Meta kemungkinan belum bisa menghubungi URL webhook atau field "messages" belum disubscribe.');
            $issues[] = 'Di Meta → WhatsApp → Configuration: isi Callback URL, Verify token, lalu subscribe field "messages".';
        }

        $this->newLine();
        $this->components->info('Antrean');

        $connection = (string) config('queue.default');
        $this->line('QUEUE_CONNECTION  : '.$connection);
        $this->line('Job menunggu      : '.app('queue')->connection($connection)->size());

        if (in_array($connection, ['database', 'redis'], true)) {
            $this->components->warn('Pastikan worker jalan: php artisan queue:work');
            $issues[] = 'Jalankan worker antrean: php artisan queue:work (biarkan terminal tetap terbuka).';
        }

        $this->newLine();
        $this->components->info('Pesan keluar gagal terakhir');

        $failed = WhatsappMessage::query()
            ->where('status', WhatsappMessage::STATUS_FAILED)
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'error_code', 'body', 'created_at']);

        if ($failed->isEmpty()) {
            $this->line('Tidak ada pesan gagal.');
        } else {
            foreach ($failed as $message) {
                $this->line(sprintf(
                    '#%d | %s | %s | %s',
                    $message->id,
                    $message->error_code ?? '-',
                    $message->created_at?->toDateTimeString() ?? '-',
                    mb_substr((string) $message->body, 0, 50),
                ));
            }
        }

        if ($failed->where('error_code', '131030')->isNotEmpty()) {
            $issues[] = 'Error 131030: tambahkan nomor penerima uji ke allowed recipients di Meta API Setup, atau ajukan app live.';
        }

        $this->newLine();
        $this->components->info('Kesimpulan');

        if ($issues === []) {
            $this->components->info('Tidak ada masalah konfigurasi yang terdeteksi.');

            return self::SUCCESS;
        }

        foreach (array_values(array_unique($issues)) as $index => $issue) {
            $this->line(($index + 1).'. '.$issue);
        }

        return self::SUCCESS;
    }

    /**
     * @param  array<int, string>  $issues
     */
    private function checkMetaAccount(WhatsAppClient $client, array &$issues): ?string
    {
        $health = $client->connectionStatus(refresh: true);

        if (! $health['ok']) {
            $this->components->error('Meta menolak/ belum bisa memverifikasi kredensial (kode '.($health['error_code'] ?? '-').').');
            $this->line('Pesan Meta: '.mb_substr((string) ($health['message'] ?? '-'), 0, 250));

            if ($health['state'] === 'auth_error') {
                $this->components->warn('Buat token baru (System User, izin whatsapp_business_messaging) lalu perbarui WHATSAPP_TOKEN.');
                $issues[] = 'Perbarui WHATSAPP_TOKEN dengan token Meta baru (kode 190 = token kedaluwarsa/tidak valid).';
            } else {
                $issues[] = 'Periksa kembali WHATSAPP_PHONE_NUMBER_ID dan izin token Meta.';
            }

            return null;
        }

        $display = (string) ($health['display_phone_number'] ?? '');

        $this->components->info('Kredensial Meta valid.');
        $this->line('Nomor Cloud API   : '.($display !== '' ? $this->mask(preg_replace('/\D+/', '', $display) ?? $display) : '-'));
        $this->line('Nama bisnis       : '.(string) ($health['verified_name'] ?? '-'));

        return $display !== '' ? $display : null;
    }

    private function checkWebhookReachability(string $url): bool
    {
        $host = (string) parse_url($url, PHP_URL_HOST);

        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            $this->components->error('URL webhook masih lokal ('.$host.'). Meta TIDAK bisa mengirim event ke alamat ini.');
            $this->line('Gunakan tunnel publik (cloudflared/ngrok) atau deploy, lalu daftarkan URL https-nya di Meta.');

            return false;
        }

        if (! str_starts_with($url, 'https://')) {
            $this->components->warn('URL webhook harus https agar diterima Meta.');

            return false;
        }

        $this->components->info('URL webhook publik. Pastikan sudah didaftarkan di Meta → WhatsApp → Configuration.');

        return true;
    }

    private function mask(string $value): string
    {
        $value = (string) $value;
        $length = strlen($value);

        if ($length <= 6) {
            return str_repeat('*', $length);
        }

        return substr($value, 0, 4).str_repeat('*', max(0, $length - 8)).substr($value, -4);
    }
}
