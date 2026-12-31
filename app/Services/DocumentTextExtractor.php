<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use Illuminate\Http\UploadedFile;
use Smalot\PdfParser\Parser;
use Throwable;

class DocumentTextExtractor
{
    /**
     * Batas teks yang diekstrak agar file besar tidak memicu prompt raksasa.
     * Sama dengan batas input materi teks di StoreAiSummaryRequest.
     */
    private const MAX_CHARACTERS = 50000;

    /**
     * Ambil teks dari file PDF atau TXT yang diunggah.
     *
     * @throws AiServiceException bila isi dokumen tidak bisa dibaca.
     */
    public function extract(UploadedFile $file): string
    {
        $extension = strtolower((string) $file->getClientOriginalExtension());

        $text = match (true) {
            $extension === 'pdf' => $this->fromPdf($file),
            default => $this->fromText($file),
        };

        $text = $this->normalize($text);

        // PDF hasil scan / gambar tidak punya lapisan teks. Jangan pernah
        // merangkum dari isi kosong atau potongan yang tidak terbaca.
        if (mb_strlen($text) < 100) {
            throw new AiServiceException(
                'Isi file tidak dapat dibaca dengan jelas. Pastikan PDF berisi teks (bukan hasil scan/gambar) atau unggah file TXT.',
            );
        }

        return mb_substr($text, 0, self::MAX_CHARACTERS);
    }

    private function fromPdf(UploadedFile $file): string
    {
        try {
            $document = (new Parser)->parseContent((string) file_get_contents($file->getRealPath()));

            return $document->getText();
        } catch (Throwable $exception) {
            throw new AiServiceException(
                'File PDF tidak dapat dibaca. Pastikan file tidak rusak dan tidak dilindungi kata sandi.',
                previous: $exception,
            );
        }
    }

    private function fromText(UploadedFile $file): string
    {
        $content = @file_get_contents($file->getRealPath());

        if ($content === false) {
            throw new AiServiceException('File teks tidak dapat dibaca. Coba unggah ulang file tersebut.');
        }

        if (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
        }

        return str_replace("\0", '', $content);
    }

    private function normalize(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
