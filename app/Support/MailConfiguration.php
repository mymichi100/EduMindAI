<?php

namespace App\Support;

/**
 * Memeriksa apakah pengiriman email ke kotak masuk pengguna sudah dikonfigurasi.
 * Tidak pernah membaca atau menampilkan password/kunci rahasia.
 */
final class MailConfiguration
{
    public static function mailer(): string
    {
        return strtolower(trim((string) config('mail.default', 'log')));
    }

    public static function isDeliveryConfigured(): bool
    {
        $mailer = self::mailer();

        if ($mailer === '' || in_array($mailer, ['log', 'array', 'null'], true)) {
            return false;
        }

        if ($mailer === 'smtp') {
            $url = trim((string) config('mail.mailers.smtp.url'));
            $host = strtolower(trim((string) config('mail.mailers.smtp.host')));
            $username = strtolower(trim((string) config('mail.mailers.smtp.username')));

            if (str_contains($host, 'domain-kamu') || str_contains($host, 'example.com')) {
                return false;
            }

            if (str_contains($username, 'isi-username') || str_contains($username, 'domain-kamu')) {
                return false;
            }

            if ($url !== '') {
                return true;
            }

            return $host !== '' && ! in_array($host, ['127.0.0.1', 'localhost', '::1'], true);
        }

        if ($mailer === 'sendmail') {
            $path = trim((string) config('mail.mailers.sendmail.path'));

            return $path !== '' && ! str_contains($path, 'domain-kamu');
        }

        return match ($mailer) {
            'ses', 'ses-v2' => filled(config('services.ses.key')) && filled(config('services.ses.secret')),
            'mailgun' => filled(config('services.mailgun.key')) && filled(config('services.mailgun.domain')),
            'postmark' => filled(config('services.postmark.token')),
            'resend' => filled(config('services.resend.key')),
            default => true,
        };
    }

    public static function sentMessage(): string
    {
        return 'Tautan verifikasi baru sudah dikirim ke email kamu.';
    }

    public static function unavailableMessage(): string
    {
        $mailer = self::mailer() ?: 'log';

        return 'Pengiriman email belum dikonfigurasi di server (mailer: '.$mailer.'), jadi email belum terkirim ke kotak masuk. '
            .'Minta admin mengatur MAIL_MAILER=smtp beserta MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, dan MAIL_FROM_ADDRESS di .env server.';
    }

    public static function unavailableBanner(): string
    {
        return 'Pengiriman email ke kotak masuk belum dikonfigurasi di server. Tautan verifikasi untuk sementara hanya tercatat di log server. '
            .'Minta admin mengatur SMTP di .env server.';
    }
}
