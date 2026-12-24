<?php

namespace App\Support;

/**
 * Gemini diminta menambahkan penanda kecil di akhir jawaban agar sistem dapat
 * memutuskan eskalasi ke admin tanpa membuat panggilan API tambahan.
 *
 * Penanda selalu dibuang sebelum jawaban ditampilkan/dikirim ke pengguna dan
 * tidak pernah disimpan di database.
 */
final class AiResponseParser
{
    public const HANDOFF_MARKER = '[[eskalasi]]';

    public const CONFIDENCE_MARKER = '[[keyakinan:NN]]';

    /**
     * @return array{text: string, handoff: bool, confidence: int|null}
     */
    public static function parse(string $raw): array
    {
        $handoff = false;
        $confidence = null;

        $markers = '/\[\[\s*(eskalasi|keyakinan)\s*(?::\s*(\d{1,3}))?\s*\]\]/iu';

        $text = preg_replace_callback($markers, function (array $matches) use (&$handoff, &$confidence): string {
            if (mb_strtolower($matches[1]) === 'eskalasi') {
                $handoff = true;

                return '';
            }

            if (isset($matches[2]) && $matches[2] !== '') {
                $confidence = max(0, min(100, (int) $matches[2]));
            }

            return '';
        }, $raw) ?? $raw;

        $text = trim(preg_replace("/[ \t]+\n/u", "\n", $text) ?? $text);
        $text = trim(preg_replace("/\n{3,}/u", "\n\n", $text) ?? $text);

        return [
            'text' => $text,
            'handoff' => $handoff,
            'confidence' => $confidence,
        ];
    }

    /**
     * Permintaan eksplisit untuk berbicara dengan manusia.
     */
    public static function wantsHuman(string $text): bool
    {
        $keywords = [
            'admin', 'manusia', 'operator', 'customer service', 'cs',
            'komplain', 'keluhan', 'refund', 'pengembalian dana',
        ];

        // Sapaan bawaan tombol WhatsApp bukan permintaan bantuan manusia.
        $text = preg_replace('/Admin\s+EduMindAI/iu', '', $text) ?? $text;

        foreach ($keywords as $keyword) {
            if (preg_match('/\b'.preg_quote($keyword, '/').'\b/iu', $text) === 1) {
                return true;
            }
        }

        return false;
    }
}
