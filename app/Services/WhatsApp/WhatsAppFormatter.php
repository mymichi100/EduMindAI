<?php

namespace App\Services\WhatsApp;

/**
 * WhatsApp tidak merender Markdown/HTML. Kelas ini membersihkan keluaran AI,
 * mengubah penekanan Markdown ke sintaks WhatsApp, dan memecah pesan panjang.
 */
class WhatsAppFormatter
{
    public function maxLength(): int
    {
        return max(200, (int) config('services.whatsapp.max_text_length', 4096));
    }

    public function format(string $text): string
    {
        $clean = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Heading Markdown → teks tebal WhatsApp.
        $clean = preg_replace('/^#{1,6}\s*(.+)$/mu', '*$1*', $clean) ?? $clean;

        // **tebal** → *tebal*, __miring__ → _miring_.
        $clean = preg_replace('/\*\*(.+?)\*\*/su', '*$1*', $clean) ?? $clean;
        $clean = preg_replace('/__(.+?)__/su', '_$1_', $clean) ?? $clean;

        // Buang bahasa pada blok kode: ```php → ```.
        $clean = preg_replace('/^```[a-zA-Z0-9_+-]*\s*$/mu', '```', $clean) ?? $clean;

        $clean = str_replace(['<br>', '<br/>', '<br />'], "\n", $clean);
        $clean = preg_replace("/\n{3,}/", "\n\n", $clean) ?? $clean;

        return trim($clean);
    }

    /**
     * Pecah teks agar tidak melebihi batas WhatsApp, sedapat mungkin di batas
     * baris/paragraf.
     *
     * @return array<int, string>
     */
    public function split(string $text, ?int $limit = null): array
    {
        $limit = $limit ?? $this->maxLength();
        $remaining = trim($text);
        $chunks = [];

        while ($remaining !== '') {
            if (mb_strlen($remaining) <= $limit) {
                $chunks[] = $remaining;
                break;
            }

            $slice = mb_substr($remaining, 0, $limit);
            $breakAt = mb_strrpos($slice, "\n");

            if ($breakAt === false || $breakAt < (int) ($limit * 0.5)) {
                $breakAt = mb_strrpos($slice, ' ');
            }

            if ($breakAt === false || $breakAt < (int) ($limit * 0.5)) {
                $breakAt = $limit;
            }

            $chunks[] = trim(mb_substr($remaining, 0, $breakAt));
            $remaining = trim(mb_substr($remaining, $breakAt));
        }

        return array_values(array_filter($chunks, fn (string $chunk): bool => $chunk !== ''));
    }

    public function preview(string $text, int $limit = 200): string
    {
        $plain = trim(preg_replace('/\s+/u', ' ', $this->format($text)) ?? $text);

        return mb_substr($plain, 0, $limit);
    }
}
