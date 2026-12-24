<?php

namespace App\Support;

use RuntimeException;

/**
 * Memuat file konten perpustakaan yang ikut tersimpan di repository
 * (database/content/perpustakaan/*.php). Satu mapel boleh dipecah menjadi
 * beberapa file; semua bab digabung berdasarkan slug mapel.
 */
class LibraryContentRepository
{
    public function directory(): string
    {
        return database_path('content/perpustakaan');
    }

    /**
     * @return list<string>
     */
    public function files(): array
    {
        $files = glob($this->directory().DIRECTORY_SEPARATOR.'*.php') ?: [];
        sort($files);

        return array_values($files);
    }

    /**
     * Semua mapel dari file konten, digabung dan diurutkan sesuai nama file.
     *
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        $subjects = [];

        foreach ($this->files() as $file) {
            $payload = require $file;

            if (! is_array($payload) || ! isset($payload['subject']) || ! is_array($payload['subject'])) {
                throw new RuntimeException('Format file konten tidak valid: '.basename($file));
            }

            $subject = $payload['subject'];
            $slug = trim((string) ($subject['slug'] ?? ''));

            if ($slug === '') {
                throw new RuntimeException('Slug mapel kosong pada file: '.basename($file));
            }

            $chapters = is_array($payload['chapters'] ?? null) ? $payload['chapters'] : [];

            if (! isset($subjects[$slug])) {
                $subject['chapters'] = [];
                $subjects[$slug] = $subject;
            }

            foreach ($chapters as $chapter) {
                $subjects[$slug]['chapters'][] = $chapter;
            }
        }

        return array_values($subjects);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $slug): ?array
    {
        foreach ($this->all() as $subject) {
            if (($subject['slug'] ?? null) === $slug) {
                return $subject;
            }
        }

        return null;
    }
}
