<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use App\Models\AiSummary;
use App\Models\User;

/**
 * Menyusun prompt dan menormalkan hasil Gemini untuk fitur Rangkuman AI.
 * Klien Gemini dipakai bersama dengan fitur AI lain agar konfigurasi tetap satu.
 */
class AiSummaryGenerator
{
    public function __construct(
        private readonly GeminiClient $client,
        private readonly StudentLearningContext $learningContext,
    ) {}

    /**
     * Rangkum materi menjadi struktur yang siap disimpan.
     *
     * @return array{
     *     summary: string,
     *     key_points: array<int, string>,
     *     concepts: array<int, array{title: string, explanation: string}>,
     *     terms: array<int, array{term: string, definition: string}>,
     *     conclusion: string
     * }
     */
    public function generate(string $material, string $title, string $subject, string $length, ?User $user = null): array
    {
        $profile = $this->learningContext->promptBlock($user);

        $lengthRule = match ($length) {
            AiSummary::LENGTH_SHORT => 'Buat rangkuman sangat ringkas: 2-3 kalimat untuk ringkasan umum, 3-5 poin penting, 2 konsep, 3-5 istilah.',
            AiSummary::LENGTH_FULL => 'Buat rangkuman lengkap dan mendalam: 1-2 paragraf ringkasan umum, 6-10 poin penting, 4-6 konsep, 6-10 istilah.',
            default => 'Buat rangkuman sedang: 1 paragraf ringkasan umum, 4-6 poin penting, 3 konsep, 5-7 istilah.',
        };

        $prompt = <<<PROMPT
        Judul materi: {$title}
        Mata pelajaran: {$subject}

        {$profile}

        Aturan panjang rangkuman:
        {$lengthRule}

        Materi sumber (di antara penanda):
        <<<MATERI>>>
        {$material}
        <<<AKHIR MATERI>>>

        Tugas:
        1. Identifikasi inti pembahasan materi.
        2. Ambil poin-poin penting yang benar-benar ada di materi.
        3. Jelaskan konsep yang sulit dengan bahasa sederhana.
        4. Susun rangkuman yang terstruktur dan mudah dibaca.
        5. Tulis kesimpulan materi.
        6. Daftarkan istilah penting beserta penjelasannya.

        Balas HANYA dengan JSON valid berstruktur berikut (tanpa markdown, tanpa teks lain):
        {
          "summary": "ringkasan umum materi",
          "key_points": ["poin penting 1", "poin penting 2"],
          "concepts": [{"title": "nama konsep", "explanation": "penjelasan sederhana"}],
          "terms": [{"term": "istilah", "definition": "arti istilah"}],
          "conclusion": "kesimpulan materi"
        }
        PROMPT;

        $systemInstruction = <<<'INSTRUCTION'
        Anda adalah asisten belajar Bahasa Indonesia yang membantu siswa merangkum materi pelajaran.
        Aturan wajib:
        - Gunakan HANYA informasi yang tertulis pada materi sumber.
        - Jangan mengarang fakta, angka, rumus, atau contoh yang tidak ada di materi.
        - Jika suatu bagian tidak dijelaskan di materi, tulis "Informasi ini tidak tersedia dalam materi."
        - Selalu tulis rangkuman, poin penting, konsep, istilah, dan kesimpulan dalam Bahasa Indonesia yang jelas, sederhana, dan mudah dipahami siswa, walaupun materi sumber memakai bahasa lain. Istilah teknis asing boleh dipakai bila perlu, tetapi wajib disertai penjelasan dalam Bahasa Indonesia.
        - Jangan menyalin seluruh materi; rangkum dengan kata-katamu sendiri.
        - Keluarkan hanya satu objek JSON valid sesuai struktur yang diminta.
        INSTRUCTION;

        $result = $this->client->generateJson($prompt, $this->schema(), $systemInstruction);

        return $this->normalize($result);
    }

    /**
     * Skema JSON agar keluaran AI selalu punya struktur yang sama.
     *
     * @return array<string, mixed>
     */
    private function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'summary' => [
                    'type' => 'string',
                    'description' => 'Ringkasan umum materi dalam 1-2 paragraf.',
                ],
                'key_points' => [
                    'type' => 'array',
                    'description' => 'Poin-poin penting materi.',
                    'items' => ['type' => 'string'],
                ],
                'concepts' => [
                    'type' => 'array',
                    'description' => 'Konsep utama beserta penjelasan sederhana.',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'title' => ['type' => 'string'],
                            'explanation' => ['type' => 'string'],
                        ],
                        'required' => ['title', 'explanation'],
                    ],
                ],
                'terms' => [
                    'type' => 'array',
                    'description' => 'Daftar istilah penting dan artinya.',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'term' => ['type' => 'string'],
                            'definition' => ['type' => 'string'],
                        ],
                        'required' => ['term', 'definition'],
                    ],
                ],
                'conclusion' => [
                    'type' => 'string',
                    'description' => 'Kesimpulan materi.',
                ],
            ],
            'required' => ['summary', 'key_points', 'concepts', 'terms', 'conclusion'],
        ];
    }

    /**
     * @param  array<string, mixed>  $result
     * @return array{summary: string, key_points: array<int, string>, concepts: array<int, array{title: string, explanation: string}>, terms: array<int, array{term: string, definition: string}>, conclusion: string}
     */
    private function normalize(array $result): array
    {
        $summary = $this->cleanText($result['summary'] ?? '');
        $conclusion = $this->cleanText($result['conclusion'] ?? '');

        $keyPoints = collect($result['key_points'] ?? [])
            ->map(fn ($point): string => $this->cleanText(is_array($point) ? ($point['text'] ?? '') : $point))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $concepts = collect($result['concepts'] ?? [])
            ->filter(fn ($concept): bool => is_array($concept))
            ->map(fn (array $concept): array => [
                'title' => $this->cleanText($concept['title'] ?? ''),
                'explanation' => $this->cleanText($concept['explanation'] ?? ''),
            ])
            ->filter(fn (array $concept): bool => $concept['title'] !== '' || $concept['explanation'] !== '')
            ->values()
            ->all();

        $terms = collect($result['terms'] ?? [])
            ->filter(fn ($term): bool => is_array($term))
            ->map(fn (array $term): array => [
                'term' => $this->cleanText($term['term'] ?? ''),
                'definition' => $this->cleanText($term['definition'] ?? ''),
            ])
            ->filter(fn (array $term): bool => $term['term'] !== '' && $term['definition'] !== '')
            ->unique('term')
            ->values()
            ->all();

        if ($summary === '' && $conclusion === '' && $keyPoints === []) {
            throw new AiServiceException('AI tidak menghasilkan rangkuman yang bisa dibaca. Coba lagi dengan materi lain.');
        }

        return [
            'summary' => $summary,
            'key_points' => $keyPoints,
            'concepts' => $concepts,
            'terms' => $terms,
            'conclusion' => $conclusion,
        ];
    }

    private function cleanText(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $value = trim(str_replace(["\r\n", "\r"], "\n", $value));

        return preg_replace('/[ \t]+/', ' ', $value) ?? $value;
    }
}
