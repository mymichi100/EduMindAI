<?php

namespace App\Support;

/**
 * Membaca catatan pengembangan dari CHANGELOG.md di root proyek.
 *
 * Format yang didukung:
 *
 *   ## [1.0.2] - 2026-11-27
 *   ### Ditambahkan
 *   - Sesuatu
 */
class ReleaseNotes
{
    /**
     * @return list<array{version: string, date: ?string, sections: list<array{title: string, items: list<string>}>}>
     */
    public static function all(): array
    {
        $path = base_path('CHANGELOG.md');

        if (! is_file($path)) {
            return [];
        }

        $contents = @file_get_contents($path);

        if ($contents === false || trim($contents) === '') {
            return [];
        }

        $entries = [];
        $current = null;
        $section = null;

        foreach (preg_split('/\R/', $contents) ?: [] as $line) {
            $line = rtrim($line);
            $trimmed = trim($line);

            if (preg_match('/^##\s+(.+)$/', $trimmed, $matches) === 1) {
                if ($current !== null) {
                    $entries[] = self::closeSection($current, $section);
                }

                [$version, $date] = self::parseHeading($matches[1]);

                $current = ['version' => $version, 'date' => $date, 'sections' => []];
                $section = null;

                continue;
            }

            if ($current === null) {
                continue;
            }

            if (preg_match('/^###\s+(.+)$/', $trimmed, $matches) === 1) {
                if ($section !== null) {
                    $current['sections'][] = $section;
                }

                $section = ['title' => trim($matches[1]), 'items' => []];

                continue;
            }

            if (preg_match('/^[-*]\s+(.+)$/', $trimmed, $matches) === 1) {
                $section ??= ['title' => 'Perubahan', 'items' => []];
                $section['items'][] = trim($matches[1]);

                continue;
            }

            // Baris lanjutan dari bullet sebelumnya.
            if ($section !== null && $section['items'] !== [] && $trimmed !== '') {
                $last = array_key_last($section['items']);
                $section['items'][$last] .= ' '.$trimmed;
            }
        }

        if ($current !== null) {
            $entries[] = self::closeSection($current, $section);
        }

        return $entries;
    }

    /**
     * @return array{version: string, date: ?string, sections: list<array{title: string, items: list<string>}>}|null
     */
    public static function latest(): ?array
    {
        return self::all()[0] ?? null;
    }

    /**
     * @param  array{version: string, date: ?string, sections: list<array{title: string, items: list<string>}>}  $entry
     * @param  array{title: string, items: list<string>}|null  $section
     * @return array{version: string, date: ?string, sections: list<array{title: string, items: list<string>}>}
     */
    private static function closeSection(array $entry, ?array $section): array
    {
        if ($section !== null && $section['items'] !== []) {
            $entry['sections'][] = $section;
        }

        return $entry;
    }

    /**
     * @return array{0: string, 1: ?string}
     */
    private static function parseHeading(string $heading): array
    {
        $heading = trim($heading);
        $date = null;

        if (preg_match('/^(.*?)\s+[-–—]\s+(\d{4}-\d{2}-\d{2})$/', $heading, $matches) === 1) {
            $heading = trim($matches[1]);
            $date = $matches[2];
        }

        $version = trim($heading, " \t[]");

        return [$version, $date];
    }
}
