<?php

namespace App\Support;

use App\Models\AiSetting;

/**
 * Pengaturan AI Assistant yang disimpan di tabel `ai_settings` dan dapat
 * diubah admin dari panel. Nilai default dipakai bila admin belum menyimpan
 * pengaturan apa pun.
 */
final class AiAssistantSettings
{
    public const AI_ENABLED = 'ai_enabled';

    public const KNOWLEDGE_BASE_ENABLED = 'knowledge_base_enabled';

    public const ADMIN_NAME = 'admin_name';

    public const ADMIN_WHATSAPP = 'admin_whatsapp';

    public const HANDOFF_MESSAGE = 'handoff_message';

    public const MIN_CONFIDENCE = 'min_confidence';

    public const DEFAULT_HANDOFF_MESSAGE = "Maaf, saya belum dapat memberikan jawaban yang tepat untuk pertanyaan tersebut. Agar kamu mendapatkan bantuan yang lebih akurat, silakan hubungi admin EduMindAI melalui kontak berikut:\n\nNama Admin: {admin_name}\nWhatsApp Admin: {admin_whatsapp}\n\nAdmin kami akan membantu menangani pertanyaan atau kendala kamu. Terima kasih telah menggunakan EduMindAI!";

    /**
     * @var array<string, string>
     */
    public const DEFAULTS = [
        self::AI_ENABLED => '1',
        self::KNOWLEDGE_BASE_ENABLED => '1',
        self::ADMIN_NAME => 'Admin EduMindAI',
        self::ADMIN_WHATSAPP => '',
        self::HANDOFF_MESSAGE => self::DEFAULT_HANDOFF_MESSAGE,
        self::MIN_CONFIDENCE => '60',
    ];

    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        return array_merge(self::DEFAULTS, AiSetting::allValues());
    }

    public static function get(string $key): string
    {
        $value = AiSetting::value($key);

        return $value !== null && $value !== '' ? $value : (string) (self::DEFAULTS[$key] ?? '');
    }

    public static function enabled(): bool
    {
        return self::get(self::AI_ENABLED) === '1';
    }

    public static function knowledgeEnabled(): bool
    {
        return self::get(self::KNOWLEDGE_BASE_ENABLED) === '1';
    }

    public static function minConfidence(): int
    {
        return max(0, min(100, (int) self::get(self::MIN_CONFIDENCE)));
    }

    public static function adminName(): string
    {
        $name = trim(self::get(self::ADMIN_NAME));

        return $name !== '' ? $name : 'Admin EduMindAI';
    }

    /**
     * Nomor WhatsApp admin dalam format digit internasional (tanpa +, spasi,
     * atau karakter lain), siap dipakai pada tautan wa.me.
     */
    public static function adminWhatsapp(): string
    {
        $number = self::get(self::ADMIN_WHATSAPP);

        if ($number === '') {
            $number = (string) config('services.whatsapp.cs_number', '');
        }

        $digits = preg_replace('/\D+/', '', $number) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits;
    }

    public static function adminWhatsappLabel(): string
    {
        $digits = self::adminWhatsapp();

        return $digits !== '' ? '+'.$digits : '-';
    }

    public static function whatsappUrl(): ?string
    {
        $digits = self::adminWhatsapp();

        return $digits !== '' ? 'https://wa.me/'.$digits : null;
    }

    /**
     * Pesan pengalihan dengan nama dan nomor admin yang sudah diisi.
     */
    public static function handoffMessage(): string
    {
        return self::renderHandoff((string) self::get(self::HANDOFF_MESSAGE));
    }

    public static function renderHandoff(string $template): string
    {
        return str_replace(
            ['{admin_name}', '{admin_whatsapp}'],
            [self::adminName(), self::adminWhatsappLabel()],
            $template,
        );
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function update(array $values): void
    {
        foreach (self::DEFAULTS as $key => $default) {
            if (! array_key_exists($key, $values)) {
                continue;
            }

            $value = $values[$key];

            if (is_bool($value)) {
                $value = $value ? '1' : '0';
            }

            AiSetting::put($key, $value === null ? '' : (string) $value);
        }

        AiSetting::flushCache();
    }
}
