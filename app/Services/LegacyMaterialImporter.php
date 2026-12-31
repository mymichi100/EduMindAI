<?php

namespace App\Services;

use App\Models\LearningMaterial;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialCategory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Menyalin materi resmi lama (tabel learning_materials) ke tabel perpustakaan
 * (library_subjects, library_chapters, library_materials) tanpa menghapus data
 * lama. Idempotent: baris dicocokkan lewat source_key "legacy-learning-material-{id}".
 */
class LegacyMaterialImporter
{
    public function importAll(): int
    {
        if (! Schema::hasTable('learning_materials') || ! Schema::hasTable('library_materials')) {
            return 0;
        }

        $imported = 0;

        LearningMaterial::query()->orderBy('id')->chunkById(100, function ($materials) use (&$imported): void {
            foreach ($materials as $legacy) {
                if ($this->importOne($legacy)) {
                    $imported++;
                }
            }
        });

        return $imported;
    }

    public function importOne(LearningMaterial $legacy): bool
    {
        $sourceKey = 'legacy-learning-material-'.$legacy->id;

        if (LibraryMaterial::query()->where('source_key', $sourceKey)->exists()) {
            return false;
        }

        $categoryName = trim((string) ($legacy->category ?: $legacy->subject?->name)) ?: 'Materi Umum';
        $subject = $this->resolveSubject($categoryName);
        $chapter = $this->resolveChapter($subject);
        $content = $this->buildContent($legacy);

        $slug = $this->uniqueMaterialSlug($chapter, $legacy->title);

        LibraryMaterial::query()->create([
            'library_chapter_id' => $chapter->id,
            'title' => mb_substr(trim($legacy->title), 0, 180),
            'slug' => $slug,
            'description' => $legacy->description ?: null,
            'content' => $content,
            'image_path' => null,
            'sort_order' => (int) $chapter->materials()->max('sort_order') + 1,
            'is_published' => $legacy->status === LearningMaterial::STATUS_PUBLISHED,
            'source_key' => $sourceKey,
            'content_version' => 1,
            'synced_at' => now(),
            'is_customized' => true,
        ]);

        return true;
    }

    private function resolveSubject(string $name): LibrarySubject
    {
        $slug = Str::slug($name) ?: 'materi-umum';

        $existing = LibrarySubject::query()
            ->where('slug', $slug)
            ->orWhere('name', $name)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        $icon = MaterialCategory::query()->where('name', $name)->value('icon') ?: 'book-open';

        return LibrarySubject::query()->create([
            'name' => mb_substr($name, 0, 100),
            'slug' => $this->uniqueSubjectSlug($slug),
            'description' => 'Kumpulan materi '.$name.' untuk siswa.',
            'icon' => $icon,
            'color' => 'brand',
            'sort_order' => (int) LibrarySubject::query()->max('sort_order') + 1,
            'is_published' => true,
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);
    }

    private function resolveChapter(LibrarySubject $subject): LibraryChapter
    {
        $chapter = LibraryChapter::query()
            ->where('library_subject_id', $subject->id)
            ->where('slug', 'materi-umum')
            ->first();

        if ($chapter !== null) {
            return $chapter;
        }

        return LibraryChapter::query()->create([
            'library_subject_id' => $subject->id,
            'title' => 'Materi Umum',
            'slug' => 'materi-umum',
            'description' => 'Materi pendukung '.$subject->name.'.',
            'sort_order' => (int) $subject->chapters()->max('sort_order') + 100,
            'is_published' => true,
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildContent(LearningMaterial $legacy): array
    {
        $raw = trim((string) $legacy->content);
        $paragraphs = array_values(array_filter(
            array_map(fn (string $part): string => trim($part), preg_split('/\n\s*\n/', $raw) ?: []),
            fn (string $part): bool => $part !== '',
        ));

        $theory = [];

        foreach ($paragraphs as $index => $paragraph) {
            $theory[] = [
                'heading' => 'Pembahasan '.($index + 1),
                'body' => $paragraph,
            ];
        }

        return [
            'objectives' => [],
            'competencies' => [],
            'introduction' => trim((string) $legacy->description),
            'theory' => $theory,
            'key_terms' => [],
            'applications' => [],
            'examples' => [],
            'common_mistakes' => [],
            'summary' => '',
            'references' => [],
        ];
    }

    private function uniqueSubjectSlug(string $base): string
    {
        $slug = $base;
        $counter = 2;

        while (LibrarySubject::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    private function uniqueMaterialSlug(LibraryChapter $chapter, string $title): string
    {
        $base = Str::slug($title) ?: 'materi';
        $slug = $base;
        $counter = 2;

        while (LibraryMaterial::query()
            ->where('library_chapter_id', $chapter->id)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
