<?php

namespace App\Console\Commands;

use App\Exceptions\WhatsAppApiException;
use App\Services\WhatsApp\WhatsAppClient;
use Illuminate\Console\Command;

/**
 * Kirim satu pesan uji langsung ke Graph API. Berguna untuk memastikan token,
 * Phone Number ID, dan nomor penerima sudah benar sebelum menguji lewat webhook.
 */
class WhatsAppTestSend extends Command
{
    protected $signature = 'whatsapp:test-send {to : Nomor tujuan format internasional, mis. 6281234567890}
                            {--text= : Isi pesan (default: pesan uji)}';

    protected $description = 'Kirim pesan WhatsApp uji langsung lewat Cloud API untuk memverifikasi token dan nomor.';

    public function handle(WhatsAppClient $client): int
    {
        $to = preg_replace('/\D+/', '', (string) $this->argument('to'));
        $text = trim((string) ($this->option('text') ?: 'Pesan uji dari EduMindAI. Jika Anda menerima ini, token dan nomor WhatsApp sudah benar.'));

        if ($to === '') {
            $this->components->error('Nomor tujuan tidak valid. Gunakan format internasional tanpa "+", mis. 6281234567890.');

            return self::FAILURE;
        }

        if (! $client->isConfigured()) {
            $this->components->error('WHATSAPP_TOKEN / WHATSAPP_PHONE_NUMBER_ID belum diisi.');

            return self::FAILURE;
        }

        $this->line('Mengirim ke: '.$this->mask($to));

        try {
            $result = $client->sendText($to, $text);
        } catch (WhatsAppApiException $exception) {
            $this->components->error('Gagal mengirim (kode '.$exception->errorCode.'): '.$exception->getMessage());

            if ($exception->errorCode === '190') {
                $this->components->warn('Token Meta tidak valid/kedaluwarsa. Buat token baru lalu perbarui WHATSAPP_TOKEN.');
            }

            if ($exception->errorCode === '131030') {
                $this->components->warn('Nomor tujuan belum diizinkan. Tambahkan ke allowed recipients di Meta API Setup atau ajukan app live.');
            }

            return self::FAILURE;
        }

        $this->components->info('Terkirim. wamid='.$result['wamid']);

        return self::SUCCESS;
    }

    private function mask(string $value): string
    {
        $length = strlen($value);

        if ($length <= 6) {
            return str_repeat('*', $length);
        }

        return substr($value, 0, 4).str_repeat('*', max(0, $length - 8)).substr($value, -4);
    }
}
