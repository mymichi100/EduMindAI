<?php

namespace App\Support\WhatsApp;

/**
 * Menormalkan payload WhatsApp Cloud API menjadi bentuk internal yang stabil.
 * Kelas ini tidak menyentuh database dan tidak memanggil API apa pun.
 */
class WebhookPayload
{
    public const OBJECT = 'whatsapp_business_account';

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function isWhatsAppEvent(array $payload): bool
    {
        return ($payload['object'] ?? null) === self::OBJECT;
    }

    /**
     * Pesan masuk yang dikenali, sudah dinormalkan.
     *
     * @param  array<string, mixed>  $payload
     * @return array<int, array{
     *     wamid: string,
     *     from: string,
     *     type: string,
     *     body: string,
     *     profile_name: string,
     *     phone_number_id: string,
     *     timestamp: int|null,
     *     raw: array<string, mixed>
     * }>
     */
    public static function messages(array $payload): array
    {
        $messages = [];

        foreach (self::changes($payload) as $change) {
            $value = $change['value'] ?? [];

            if (! is_array($value)) {
                continue;
            }

            $phoneNumberId = (string) data_get($value, 'metadata.phone_number_id', '');
            $profileName = (string) data_get($value, 'contacts.0.profile.name', '');

            foreach ((array) ($value['messages'] ?? []) as $message) {
                if (! is_array($message) || blank($message['id'] ?? null) || blank($message['from'] ?? null)) {
                    continue;
                }

                $type = (string) ($message['type'] ?? 'unknown');

                $messages[] = [
                    'wamid' => (string) $message['id'],
                    'from' => (string) $message['from'],
                    'type' => $type,
                    'body' => self::body($message),
                    'profile_name' => $profileName,
                    'phone_number_id' => $phoneNumberId,
                    'timestamp' => isset($message['timestamp']) ? (int) $message['timestamp'] : null,
                    'raw' => $message,
                ];
            }
        }

        return $messages;
    }

    /**
     * Update status pengiriman (sent/delivered/read/failed).
     *
     * @param  array<string, mixed>  $payload
     * @return array<int, array{wamid: string, status: string, error_code: string|null, error_title: string|null, timestamp: int|null}>
     */
    public static function statuses(array $payload): array
    {
        $statuses = [];

        foreach (self::changes($payload) as $change) {
            $value = $change['value'] ?? [];

            if (! is_array($value)) {
                continue;
            }

            foreach ((array) ($value['statuses'] ?? []) as $status) {
                if (! is_array($status) || blank($status['id'] ?? null) || blank($status['status'] ?? null)) {
                    continue;
                }

                $statuses[] = [
                    'wamid' => (string) $status['id'],
                    'status' => (string) $status['status'],
                    'error_code' => isset($status['errors'][0]['code']) ? (string) $status['errors'][0]['code'] : null,
                    'error_title' => isset($status['errors'][0]['title']) ? (string) $status['errors'][0]['title'] : null,
                    'timestamp' => isset($status['timestamp']) ? (int) $status['timestamp'] : null,
                ];
            }
        }

        return $statuses;
    }

    /**
     * Ambil teks dari tipe pesan yang didukung. Media hanya memakai caption;
     * isi media tidak diunduh agar payload tetap kecil dan aman.
     *
     * @param  array<string, mixed>  $message
     */
    private static function body(array $message): string
    {
        $text = match ((string) ($message['type'] ?? '')) {
            'text' => data_get($message, 'text.body'),
            'button' => data_get($message, 'button.text'),
            'interactive' => data_get($message, 'interactive.button_reply.title')
                ?? data_get($message, 'interactive.list_reply.title'),
            'image', 'video', 'document' => data_get($message, 'image.caption')
                ?? data_get($message, 'video.caption')
                ?? data_get($message, 'document.caption'),
            'location' => trim(
                (string) data_get($message, 'location.name').' '.(string) data_get($message, 'location.address')
            ),
            default => null,
        };

        return trim((string) $text);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<int, array<string, mixed>>
     */
    private static function changes(array $payload): array
    {
        $changes = [];

        foreach ((array) ($payload['entry'] ?? []) as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            foreach ((array) ($entry['changes'] ?? []) as $change) {
                if (is_array($change)) {
                    $changes[] = $change;
                }
            }
        }

        return $changes;
    }
}
