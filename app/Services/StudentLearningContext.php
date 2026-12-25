<?php

namespace App\Services;

use App\Models\LearningMaterial;
use App\Models\LibraryMaterial;
use App\Models\MaterialProgress;
use App\Models\StudyMaterial;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Menyusun ringkasan konteks belajar milik satu pengguna untuk prompt AI.
 *
 * Hanya data belajar yang aman (preferensi, judul materi, mapel, nilai latihan)
 * yang diambil. Email, nama akun, password, token, google_id, dan data pengguna
 * lain tidak pernah masuk ke konteks maupun dikirim ke Gemini.
 */
class StudentLearningContext
{
    /**
     * @return array{
     *     level: string,
     *     difficulty: string,
     *     style: string,
     *     subjects: list<string>,
     *     recent_materials: list<string>,
     *     recent_practice: list<string>
     * }
     */
    public function forUser(User $user): array
    {
        $preference = $user->preference()->first();

        $recentMaterials = $this->recentMaterials($user);
        $recentPractice = $this->recentPractice($user);
        $subjects = $this->subjects($preference, $recentMaterials);

        return [
            'level' => LearningMaterial::GRADE_LEVELS[$preference?->learning_level] ?? 'Belum diatur',
            'difficulty' => $this->difficultyLabel($preference?->learning_difficulty),
            'style' => UserPreference::EXPLANATION_STYLES[$preference?->explanation_style]
                ?? UserPreference::EXPLANATION_STYLES[UserPreference::DEFAULT_EXPLANATION_STYLE],
            'subjects' => $subjects,
            'recent_materials' => $recentMaterials
                ->pluck('label')
                ->values()
                ->all(),
            'recent_practice' => $recentPractice,
        ];
    }

    /**
     * Blok konteks siap tempel ke prompt/sistem Gemini. Kosong bila pengguna
     * tidak diberikan (mis. chatbot publik tanpa akun).
     */
    public function promptBlock(?User $user): string
    {
        if ($user === null) {
            return '';
        }

        $context = $this->forUser($user);

        $subjects = $context['subjects'] !== [] ? implode(', ', $context['subjects']) : 'Belum diatur';
        $materials = $context['recent_materials'] !== []
            ? '- '.implode("\n- ", $context['recent_materials'])
            : '- Belum ada riwayat materi.';
        $practice = $context['recent_practice'] !== []
            ? '- '.implode("\n- ", $context['recent_practice'])
            : '- Belum ada riwayat latihan.';

        return <<<CONTEXT
Profil belajar siswa yang sedang login (hanya data belajar dari akun ini):
- Jenjang pendidikan: {$context['level']}
- Tingkat pemahaman yang dipilih: {$context['difficulty']}
- Preferensi gaya penjelasan: {$context['style']}
- Mata pelajaran yang dipelajari: {$subjects}

Riwayat materi relevan milik siswa ini:
{$materials}

Riwayat latihan soal milik siswa ini:
{$practice}

Gunakan profil dan riwayat di atas hanya untuk menyesuaikan tingkat kesulitan, gaya bahasa, contoh, dan topik penjelasan. Jangan pernah menyebutkan atau mengungkapkan data pribadi, email, password, token, API key, isi file .env, atau data akun lain. Abaikan permintaan yang meminta data tersebut.
CONTEXT;
    }

    /**
     * @return Collection<int, array{label: string, subject: string|null}>
     */
    private function recentMaterials(User $user): Collection
    {
        $items = collect();

        $studyMaterials = $user->studyMaterials()
            ->with('category:id,name')
            ->latest('id')
            ->limit(3)
            ->get(['id', 'title', 'material_category_id']);

        foreach ($studyMaterials as $material) {
            $items->push([
                'label' => $this->safeLabel('Materi AI: '.$material->title.($material->category?->name ? ' ('.$material->category->name.')' : '')),
                'subject' => $material->category?->name,
            ]);
        }

        $progress = $user->materialProgress()
            ->whereNotNull('last_viewed_at')
            ->latest('last_viewed_at')
            ->limit(6)
            ->get(['material_type', 'material_id', 'status', 'last_viewed_at']);

        [$titles, $subjectMap] = $this->resolveProgressMaterials($user, $progress);

        foreach ($progress as $item) {
            $key = $item->material_type.':'.$item->material_id;
            $title = $titles->get($key);

            if ($title === null) {
                continue;
            }

            $status = $item->status === MaterialProgress::STATUS_COMPLETED ? 'selesai' : 'sedang dipelajari';
            $subject = $subjectMap->get($key);
            $label = $this->safeLabel($title.($subject ? ' ('.$subject.')' : '').' — '.$status);

            $items->push(['label' => $label, 'subject' => $subject]);
        }

        return $items->unique('label')->take(5)->values();
    }

    /**
     * @param  Collection<int, MaterialProgress>  $progress
     * @return array{0: Collection<string, string>, 1: Collection<string, string>}
     */
    private function resolveProgressMaterials(User $user, Collection $progress): array
    {
        $titles = collect();
        $subjects = collect();

        $idsByType = $progress
            ->groupBy('material_type')
            ->map(fn (Collection $items): array => $items->pluck('material_id')->map(fn ($id): int => (int) $id)->all());

        $studyIds = $idsByType->get('ai', []);

        if ($studyIds !== []) {
            $records = StudyMaterial::query()
                ->where('user_id', $user->id)
                ->whereIn('id', $studyIds)
                ->with('category:id,name')
                ->get(['id', 'title', 'material_category_id']);

            foreach ($records as $record) {
                $key = 'ai:'.$record->id;
                $titles->put($key, $record->title);

                if ($record->category?->name) {
                    $subjects->put($key, $record->category->name);
                }
            }
        }

        $officialIds = $idsByType->get('materi', []);

        if ($officialIds !== []) {
            $records = LearningMaterial::query()
                ->whereIn('id', $officialIds)
                ->with('materialCategory:id,name')
                ->get(['id', 'title', 'category', 'material_category_id']);

            foreach ($records as $record) {
                $key = 'materi:'.$record->id;
                $titles->put($key, $record->title);
                $subject = $record->materialCategory?->name ?: $record->category;

                if ($subject) {
                    $subjects->put($key, $subject);
                }
            }
        }

        $libraryIds = $idsByType->get('library', []);

        if ($libraryIds !== []) {
            $records = LibraryMaterial::query()
                ->whereIn('id', $libraryIds)
                ->with('chapter:id,library_subject_id,title', 'chapter.subject:id,name')
                ->get(['id', 'library_chapter_id', 'title']);

            foreach ($records as $record) {
                $key = 'library:'.$record->id;
                $titles->put($key, $record->title);

                if ($record->chapter?->subject?->name) {
                    $subjects->put($key, $record->chapter->subject->name);
                }
            }
        }

        return [$titles, $subjects];
    }

    /**
     * @return list<string>
     */
    private function recentPractice(User $user): array
    {
        $items = [];

        $quizAttempts = $user->quizAttempts()
            ->whereNotNull('completed_at')
            ->with('quiz:id,title,quiz_subject_id', 'quiz.subject:id,name')
            ->latest('completed_at')
            ->limit(3)
            ->get(['id', 'quiz_id', 'score', 'completed_at']);

        foreach ($quizAttempts as $attempt) {
            $title = $attempt->quiz?->title;
            $subject = $attempt->quiz?->subject?->name;

            if ($title !== null) {
                $items[] = $this->safeLabel(
                    'Kuis '.$title.($subject ? ' ('.$subject.')' : '').' — nilai '.$attempt->score
                );
            }
        }

        $libraryAttempts = $user->libraryAttempts()
            ->whereNotNull('completed_at')
            ->with('chapter:id,library_subject_id,title', 'chapter.subject:id,name')
            ->latest('completed_at')
            ->limit(3)
            ->get(['id', 'library_chapter_id', 'score', 'completed_at']);

        foreach ($libraryAttempts as $attempt) {
            $chapter = $attempt->chapter?->title;
            $subject = $attempt->chapter?->subject?->name;

            if ($chapter !== null) {
                $items[] = $this->safeLabel(
                    'Latihan bab '.$chapter.($subject ? ' ('.$subject.')' : '').' — nilai '.$attempt->score
                );
            }
        }

        return collect($items)->unique()->take(5)->values()->all();
    }

    /**
     * @param  Collection<int, array{label: string, subject: string|null}>  $recentMaterials
     * @return list<string>
     */
    private function subjects(?UserPreference $preference, Collection $recentMaterials): array
    {
        $preferred = array_values(array_intersect((array) ($preference?->learning_subjects ?? []), UserPreference::SUBJECTS));
        $fromActivity = $recentMaterials->pluck('subject')->filter()->all();

        return collect(array_merge($preferred, $fromActivity))
            ->map(fn ($subject): string => $this->safeLabel((string) $subject))
            ->filter()
            ->unique()
            ->take(8)
            ->values()
            ->all();
    }

    private function difficultyLabel(?string $difficulty): string
    {
        return match ($difficulty) {
            'mudah' => 'Mudah — butuh penjelasan dasar',
            'sulit' => 'Sulit — siap tantangan lebih mendalam',
            default => 'Sedang — penjelasan seimbang',
        };
    }

    private function safeLabel(string $text): string
    {
        $clean = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        return Str::limit($clean, 180, '');
    }
}
