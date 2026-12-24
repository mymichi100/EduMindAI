<?php

namespace App\Services;

use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Menyimpan dan menghitung progres belajar Perpustakaan. Semua data diikat ke
 * user_id di tabel material_progress / material_favorites dengan tipe "library",
 * sehingga progres tetap sama saat siswa login dari komputer lain.
 */
class LibraryProgressService
{
    public const TYPE = 'library';

    public function recordView(User $user, LibraryMaterial $material): MaterialProgress
    {
        $progress = MaterialProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'material_type' => self::TYPE,
                'material_id' => $material->id,
            ],
            [
                'status' => MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => 10,
                'last_viewed_at' => now(),
            ],
        );

        if (! $progress->isCompleted()) {
            $progress->update([
                'last_viewed_at' => now(),
                'progress' => max(10, (int) $progress->progress),
            ]);
        } else {
            $progress->update(['last_viewed_at' => now()]);
        }

        return $progress->refresh();
    }

    public function setStatus(User $user, LibraryMaterial $material, string $status): MaterialProgress
    {
        $completed = $status === MaterialProgress::STATUS_COMPLETED;

        return MaterialProgress::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'material_type' => self::TYPE,
                'material_id' => $material->id,
            ],
            [
                'status' => $completed ? MaterialProgress::STATUS_COMPLETED : MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => $completed ? 100 : 10,
                'last_viewed_at' => now(),
                'completed_at' => $completed ? now() : null,
            ],
        );
    }

    public function markChapterCompleted(User $user, LibraryChapter $chapter): void
    {
        $chapter->loadMissing('materials');

        foreach ($chapter->materials->where('is_published', true) as $material) {
            $this->setStatus($user, $material, MaterialProgress::STATUS_COMPLETED);
        }
    }

    public function addTime(User $user, LibraryMaterial $material, int $seconds): int
    {
        $seconds = max(0, min(300, $seconds));

        if ($seconds === 0) {
            return 0;
        }

        $progress = MaterialProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'material_type' => self::TYPE,
                'material_id' => $material->id,
            ],
            [
                'status' => MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => 10,
                'last_viewed_at' => now(),
            ],
        );

        $progress->increment('time_spent_seconds', $seconds);

        return $seconds;
    }

    public function toggleFavorite(User $user, LibraryMaterial $material): bool
    {
        $favorite = MaterialFavorite::query()->where([
            'user_id' => $user->id,
            'material_type' => self::TYPE,
            'material_id' => $material->id,
        ])->first();

        if ($favorite !== null) {
            $favorite->delete();

            return false;
        }

        MaterialFavorite::query()->create([
            'user_id' => $user->id,
            'material_type' => self::TYPE,
            'material_id' => $material->id,
        ]);

        return true;
    }

    public function isFavorite(User $user, LibraryMaterial $material): bool
    {
        return MaterialFavorite::query()->where([
            'user_id' => $user->id,
            'material_type' => self::TYPE,
            'material_id' => $material->id,
        ])->exists();
    }

    /**
     * Progres per mata pelajaran: total materi terbit, selesai, sedang dipelajari.
     *
     * @param  Collection<int, LibrarySubject>  $subjects
     * @return array<int, array{total: int, completed: int, in_progress: int, percent: int}>
     */
    public function subjectProgressMap(User $user, Collection $subjects): array
    {
        if ($subjects->isEmpty()) {
            return [];
        }

        $subjectIds = $subjects->pluck('id')->all();

        $totals = LibraryMaterial::query()
            ->join('library_chapters', 'library_chapters.id', '=', 'library_materials.library_chapter_id')
            ->whereIn('library_chapters.library_subject_id', $subjectIds)
            ->where('library_materials.is_published', true)
            ->where('library_chapters.is_published', true)
            ->groupBy('library_chapters.library_subject_id')
            ->selectRaw('library_chapters.library_subject_id as subject_id, count(*) as total')
            ->pluck('total', 'subject_id');

        $rows = MaterialProgress::query()
            ->join('library_materials', 'library_materials.id', '=', 'material_progress.material_id')
            ->join('library_chapters', 'library_chapters.id', '=', 'library_materials.library_chapter_id')
            ->where('material_progress.user_id', $user->id)
            ->where('material_progress.material_type', self::TYPE)
            ->whereIn('library_chapters.library_subject_id', $subjectIds)
            ->where('library_materials.is_published', true)
            ->groupBy('library_chapters.library_subject_id')
            ->selectRaw(
                'library_chapters.library_subject_id as subject_id, '
                .'sum(case when material_progress.status = ? then 1 else 0 end) as completed, '
                .'sum(case when material_progress.status = ? then 1 else 0 end) as in_progress',
                [MaterialProgress::STATUS_COMPLETED, MaterialProgress::STATUS_IN_PROGRESS],
            )
            ->get()
            ->keyBy('subject_id');

        $map = [];

        foreach ($subjectIds as $subjectId) {
            $total = (int) ($totals[$subjectId] ?? 0);
            $completed = (int) ($rows[$subjectId]->completed ?? 0);
            $inProgress = (int) ($rows[$subjectId]->in_progress ?? 0);

            $map[$subjectId] = [
                'total' => $total,
                'completed' => min($completed, $total),
                'in_progress' => min($inProgress, max(0, $total - $completed)),
                'percent' => $total > 0 ? (int) round(min($completed, $total) / $total * 100) : 0,
            ];
        }

        return $map;
    }

    /**
     * Progres belajar siswa untuk materi pada satu bab.
     *
     * @return array<int, MaterialProgress>
     */
    public function chapterProgress(User $user, LibraryChapter $chapter): array
    {
        $materialIds = $chapter->materials->pluck('id')->all();

        return MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('material_type', self::TYPE)
            ->whereIn('material_id', $materialIds)
            ->get()
            ->keyBy('material_id')
            ->all();
    }

    public function totalStudySeconds(User $user): int
    {
        return (int) MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('material_type', self::TYPE)
            ->sum('time_spent_seconds');
    }
}
