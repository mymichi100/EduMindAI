<?php

namespace App\Support;

use App\Models\LibraryMaterial;

/**
 * Mengubah isi materi terstruktur menjadi teks form admin yang mudah diedit,
 * lalu mengubahnya kembali menjadi JSON konten yang tersimpan di database.
 */
class LibraryContentForm
{
    /**
     * @return array<string, string>
     */
    public static function toForm(?array $content): array
    {
        $content = is_array($content) ? $content : [];

        $theory = collect((array) ($content['theory'] ?? []))
            ->filter(fn ($section): bool => is_array($section) && trim((string) ($section['body'] ?? '')) !== '')
            ->map(fn (array $section): string => '## '.trim((string) ($section['heading'] ?? 'Pembahasan'))."\n".trim((string) ($section['body'] ?? '')))
            ->implode("\n\n");

        $terms = collect((array) ($content['key_terms'] ?? []))
            ->filter(fn ($term): bool => is_array($term) && trim((string) ($term['term'] ?? '')) !== '')
            ->map(fn (array $term): string => trim((string) $term['term']).': '.trim((string) ($term['definition'] ?? '')))
            ->implode("\n");

        $examples = collect((array) ($content['examples'] ?? []))
            ->filter(fn ($example): bool => is_array($example) && trim((string) ($example['question'] ?? '')) !== '')
            ->map(fn (array $example): string => "Soal: ".trim((string) ($example['question'] ?? ''))."\nPembahasan: ".trim((string) ($example['answer'] ?? '')))
            ->implode("\n---\n");

        return [
            'objectives' => implode("\n", self::stringList($content['objectives'] ?? [])),
            'competencies' => implode("\n", self::stringList($content['competencies'] ?? [])),
            'introduction' => trim((string) ($content['introduction'] ?? '')),
            'theory' => $theory,
            'key_terms' => $terms,
            'applications' => implode("\n", self::stringList($content['applications'] ?? [])),
            'examples' => $examples,
            'common_mistakes' => implode("\n", self::stringList($content['common_mistakes'] ?? [])),
            'summary' => trim((string) ($content['summary'] ?? '')),
            'references' => implode("\n", self::stringList($content['references'] ?? [])),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function fromRequest(array $data): array
    {
        return [
            'objectives' => self::lines($data['objectives'] ?? null),
            'competencies' => self::lines($data['competencies'] ?? null),
            'introduction' => trim((string) ($data['introduction'] ?? '')),
            'theory' => self::parseTheory((string) ($data['theory'] ?? '')),
            'key_terms' => self::parseTerms((string) ($data['key_terms'] ?? '')),
            'applications' => self::lines($data['applications'] ?? null),
            'examples' => self::parseExamples((string) ($data['examples'] ?? '')),
            'common_mistakes' => self::lines($data['common_mistakes'] ?? null),
            'summary' => trim((string) ($data['summary'] ?? '')),
            'references' => self::lines($data['references'] ?? null),
        ];
    }

    /**
     * @return list<string>
     */
    private static function lines(mixed $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $value) ?: [];

        return array_values(array_filter(
            array_map(fn (string $line): string => trim($line), $lines),
            fn (string $line): bool => $line !== '',
        ));
    }

    /**
     * @return list<string>
     */
    private static function stringList(mixed $value): array
    {
        return array_values(array_filter(
            array_map(fn ($item): string => is_string($item) ? trim($item) : '', (array) $value),
            fn (string $item): bool => $item !== '',
        ));
    }

    /**
     * @return list<array{heading: string, body: string}>
     */
    private static function parseTheory(string $text): array
    {
        $sections = [];
        $heading = null;
        $body = [];

        foreach (preg_split('/\r\n|\r|\n/', $text) ?: [] as $line) {
            if (preg_match('/^##\s+(.+)$/', trim($line), $matches)) {
                if ($heading !== null || trim(implode("\n", $body)) !== '') {
                    $content = trim(implode("\n", $body));

                    if ($content !== '') {
                        $sections[] = ['heading' => $heading ?: 'Pembahasan', 'body' => $content];
                    }
                }

                $heading = trim($matches[1]);
                $body = [];

                continue;
            }

            $body[] = $line;
        }

        $content = trim(implode("\n", $body));

        if ($content !== '') {
            $sections[] = ['heading' => $heading ?: 'Pembahasan materi', 'body' => $content];
        }

        return $sections;
    }

    /**
     * @return list<array{term: string, definition: string}>
     */
    private static function parseTerms(string $text): array
    {
        $terms = [];

        foreach (self::lines($text) as $line) {
            $parts = preg_split('/\s*[:=]\s*/', $line, 2) ?: [];

            if (count($parts) === 2 && trim($parts[0]) !== '' && trim($parts[1]) !== '') {
                $terms[] = ['term' => trim($parts[0]), 'definition' => trim($parts[1])];
            }
        }

        return $terms;
    }

    /**
     * @return list<array{question: string, answer: string}>
     */
    private static function parseExamples(string $text): array
    {
        $examples = [];

        foreach (preg_split('/\n\s*-{3,}\s*\n/', $text) ?: [] as $block) {
            $block = trim($block);

            if ($block === '') {
                continue;
            }

            if (! preg_match('/Soal\s*:\s*(.+?)\s*Pembahasan\s*:\s*(.+)$/is', $block, $matches)) {
                continue;
            }

            $question = trim($matches[1]);
            $answer = trim($matches[2]);

            if ($question !== '' && $answer !== '') {
                $examples[] = ['question' => $question, 'answer' => $answer];
            }
        }

        return $examples;
    }
}
