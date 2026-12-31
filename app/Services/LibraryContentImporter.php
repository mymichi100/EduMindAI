<?php

namespace App\Services;

use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibraryQuestion;
use App\Models\LibrarySubject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Memasukkan konten perpustakaan dari file terstruktur ke database secara
 * idempoten dan berversi.
 *
 * Aturan keamanan konten:
 * - Data dicocokkan lewat source_key, sehingga seeder berulang tidak menduplikasi.
 * - Konten yang sudah diedit admin (is_customized = true) tidak pernah ditimpa.
 * - Konten hanya diperbarui bila versi di file lebih baru dari content_version.
 * - Tidak ada materi lama yang dihapus saat impor.
 */
class LibraryContentImporter
{
    /**
     * @param  list<array<string, mixed>>  $subjects
     * @return array<string, int>
     */
    public function importAll(array $subjects): array
    {
        $stats = $this->blankStats();

        foreach ($subjects as $subject) {
            $stats = $this->addStats($stats, $this->importSubject($subject));
        }

        return $stats;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, int>
     */
    public function importSubject(array $data): array
    {
        $stats = $this->blankStats();
        $slug = trim((string) ($data['slug'] ?? ''));

        if ($slug === '') {
            return $stats;
        }

        $version = max(1, (int) ($data['version'] ?? 1));

        DB::transaction(function () use ($data, $slug, $version, &$stats): void {
            $subject = LibrarySubject::query()->where('source_key', $slug)->first();

            if ($subject === null) {
                $conflict = LibrarySubject::query()->where('slug', $slug)->first();

                if ($conflict !== null) {
                    if ($conflict->source_key !== null) {
                        // Mapel dengan slug sama berasal dari sumber lain: jangan ditimpa.
                        $stats['subjects_skipped']++;

                        return;
                    }

                    // Mapel sudah ada sebelum importer berbasis file (misalnya hasil impor
                    // materi lama atau dibuat admin). Tautkan source_key tanpa mengubah
                    // nama/deskripsi, lalu lanjut menambahkan bab bawaan yang belum ada.
                    $conflict->forceFill(['source_key' => $slug])->save();
                    $subject = $conflict->refresh();
                    $stats['subjects_skipped']++;
                } else {
                    $subject = LibrarySubject::query()->create([
                        'name' => (string) ($data['name'] ?? $slug),
                        'slug' => $slug,
                        'description' => $data['description'] ?? null,
                        'icon' => (string) ($data['icon'] ?? 'book-open'),
                        'color' => (string) ($data['color'] ?? 'brand'),
                        'sort_order' => (int) ($data['sort_order'] ?? (LibrarySubject::max('sort_order') + 1)),
                        'is_published' => true,
                        'source_key' => $slug,
                        'content_version' => $version,
                        'synced_at' => now(),
                        'is_customized' => false,
                    ]);

                    $stats['subjects_created']++;
                }
            } elseif (! $subject->is_customized && $version > $subject->content_version) {
                $subject->update([
                    'name' => (string) ($data['name'] ?? $subject->name),
                    'description' => $data['description'] ?? $subject->description,
                    'icon' => (string) ($data['icon'] ?? $subject->icon),
                    'color' => (string) ($data['color'] ?? $subject->color),
                    'content_version' => $version,
                    'synced_at' => now(),
                ]);

                $stats['subjects_updated']++;
            } else {
                $stats['subjects_skipped']++;
            }

            $chapters = is_array($data['chapters'] ?? null) ? $data['chapters'] : [];

            foreach (array_values($chapters) as $index => $chapterData) {
                if (is_array($chapterData)) {
                    $this->importChapter($subject, $chapterData, $index + 1, $version, $stats);
                }
            }
        });

        return $stats;
    }

    /**
     * @param  array<string, mixed>  $chapterData
     * @param  array<string, int>  $stats
     */
    private function importChapter(LibrarySubject $subject, array $chapterData, int $position, int $subjectVersion, array &$stats): void
    {
        $chapterSlug = trim((string) ($chapterData['slug'] ?? Str::slug((string) ($chapterData['title'] ?? ''))));
        $chapterTitle = trim((string) ($chapterData['title'] ?? ''));

        if ($chapterSlug === '' || $chapterTitle === '') {
            return;
        }

        $sourceKey = $subject->source_key.'/'.$chapterSlug;
        $version = max(1, (int) ($chapterData['version'] ?? $subjectVersion));
        $chapter = LibraryChapter::query()->where('source_key', $sourceKey)->first();
        $isNewChapter = false;
        $chapterChanged = false;

        if ($chapter === null) {
            $conflict = LibraryChapter::query()
                ->where('library_subject_id', $subject->id)
                ->where('slug', $chapterSlug)
                ->first();

            if ($conflict !== null) {
                // Bab dengan slug yang sama sudah dibuat admin: jangan ditimpa.
                $stats['chapters_skipped']++;
                $stats['questions_skipped'] += is_array($chapterData['questions'] ?? null) ? count($chapterData['questions']) : 0;

                return;
            } else {
                $chapter = LibraryChapter::query()->create([
                    'library_subject_id' => $subject->id,
                    'title' => $chapterTitle,
                    'slug' => $chapterSlug,
                    'description' => $chapterData['description'] ?? null,
                    'sort_order' => (int) ($chapterData['sort_order'] ?? $position),
                    'is_published' => true,
                    'source_key' => $sourceKey,
                    'content_version' => $version,
                    'synced_at' => now(),
                    'is_customized' => false,
                ]);

                $isNewChapter = true;
                $chapterChanged = true;
                $stats['chapters_created']++;
            }
        } elseif (! $chapter->is_customized && $version > $chapter->content_version) {
            $chapter->update([
                'title' => $chapterTitle,
                'description' => $chapterData['description'] ?? $chapter->description,
                'sort_order' => (int) ($chapterData['sort_order'] ?? $chapter->sort_order),
                'content_version' => $version,
                'synced_at' => now(),
            ]);

            $chapterChanged = true;
            $stats['chapters_updated']++;
        } else {
            $stats['chapters_skipped']++;
        }

        if ($chapter === null) {
            return;
        }

        $materialKey = $sourceKey.'/materi-utama';
        $material = LibraryMaterial::query()->where('source_key', $materialKey)->first();
        $content = is_array($chapterData['content'] ?? null) ? $chapterData['content'] : [];

        if ($material === null) {
            LibraryMaterial::query()->create([
                'library_chapter_id' => $chapter->id,
                'title' => $chapterTitle,
                'slug' => $chapterSlug,
                'description' => $chapterData['description'] ?? null,
                'content' => $content,
                'sort_order' => 1,
                'is_published' => true,
                'source_key' => $materialKey,
                'content_version' => $version,
                'synced_at' => now(),
                'is_customized' => false,
            ]);

            $stats['materials_created']++;
        } elseif (! $material->is_customized && $version > $material->content_version) {
            $material->update([
                'title' => $chapterTitle,
                'description' => $chapterData['description'] ?? $material->description,
                'content' => $content,
                'content_version' => $version,
                'synced_at' => now(),
            ]);

            $stats['materials_updated']++;
        } else {
            $stats['materials_skipped']++;
        }

        $questions = is_array($chapterData['questions'] ?? null) ? $chapterData['questions'] : [];
        $shouldSyncQuestions = ! $chapter->is_customized
            && $questions !== []
            && ($chapterChanged || ! $chapter->questions()->exists());

        if (! $shouldSyncQuestions) {
            $stats['questions_skipped'] += count($questions);

            return;
        }

        $chapter->questions()->delete();

        foreach (array_values($questions) as $index => $question) {
            if (! is_array($question)) {
                continue;
            }

            $type = (string) ($question['type'] ?? LibraryQuestion::TYPE_MULTIPLE_CHOICE);
            $type = array_key_exists($type, LibraryQuestion::TYPES) ? $type : LibraryQuestion::TYPE_MULTIPLE_CHOICE;
            $text = trim((string) ($question['question'] ?? ''));

            if ($text === '') {
                continue;
            }

            $options = null;

            if ($type === LibraryQuestion::TYPE_MULTIPLE_CHOICE) {
                $options = array_values(array_map(
                    fn ($option): string => trim((string) $option),
                    (array) ($question['options'] ?? []),
                ));
            }

            LibraryQuestion::query()->create([
                'library_chapter_id' => $chapter->id,
                'type' => $type,
                'question' => $text,
                'options' => $options,
                'correct_answer' => isset($question['correct_answer']) ? (string) $question['correct_answer'] : null,
                'explanation' => isset($question['explanation']) ? trim((string) $question['explanation']) : null,
                'sort_order' => $index + 1,
            ]);

            $stats['questions_created']++;
        }
    }

    /**
     * @return array<string, int>
     */
    private function blankStats(): array
    {
        return [
            'subjects_created' => 0,
            'subjects_updated' => 0,
            'subjects_skipped' => 0,
            'chapters_created' => 0,
            'chapters_updated' => 0,
            'chapters_skipped' => 0,
            'materials_created' => 0,
            'materials_updated' => 0,
            'materials_skipped' => 0,
            'questions_created' => 0,
            'questions_skipped' => 0,
        ];
    }

    /**
     * @param  array<string, int>  $left
     * @param  array<string, int>  $right
     * @return array<string, int>
     */
    private function addStats(array $left, array $right): array
    {
        foreach ($right as $key => $value) {
            $left[$key] = ($left[$key] ?? 0) + $value;
        }

        return $left;
    }
}
