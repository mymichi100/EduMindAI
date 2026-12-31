<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\LibraryAttempt;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialProgress;
use App\Models\QuizAttempt;
use App\Models\StudySession;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

/**
 * Menyusun data Dashboard Siswa hanya dari aktivitas milik pengguna yang
 * sedang login. Semua angka dihitung dari database, tanpa fallback dummy.
 */
class StudentDashboardService
{
    public function __construct(private readonly LibraryProgressService $progress) {}

    /**
     * @return array<string, mixed>
     */
    public function build(User $user): array
    {
        $now = now();
        $weekStart = $now->copy()->subDays(6)->startOfDay();
        $weekEnd = $now->copy()->endOfDay();

        $progressEntries = MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('material_type', LibraryProgressService::TYPE)
            ->get();

        $progressMaterials = LibraryMaterial::query()
            ->whereIn('id', $progressEntries->pluck('material_id')->unique()->values())
            ->with('chapter.subject')
            ->get()
            ->keyBy('id');

        // Hanya hitung progres untuk materi yang masih ada di database.
        $progressEntries = $progressEntries
            ->filter(fn (MaterialProgress $entry): bool => $progressMaterials->has($entry->material_id))
            ->unique('material_id')
            ->values();

        $publishedMaterialsQuery = fn (): Builder => LibraryMaterial::query()
            ->published()
            ->whereHas('chapter', fn (Builder $chapter) => $chapter
                ->where('is_published', true)
                ->whereHas('subject', fn (Builder $subject) => $subject->where('is_published', true)));

        $materialsAvailable = $publishedMaterialsQuery()->count();
        $materialsStudied = $progressEntries->count();
        $materialsCompleted = $progressEntries
            ->where('status', MaterialProgress::STATUS_COMPLETED)
            ->count();

        $completionRate = $materialsStudied > 0
            ? (int) round($materialsCompleted / $materialsStudied * 100)
            : 0;

        // Progres mapel: hanya mapel yang materinya sudah dipublikasikan admin.
        $subjects = LibrarySubject::query()
            ->published()
            ->whereHas('chapters', fn (Builder $chapter) => $chapter
                ->where('is_published', true)
                ->whereHas('materials', fn (Builder $material) => $material->where('is_published', true)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $subjectProgressMap = $this->progress->subjectProgressMap($user, $subjects);
        $tones = [
            'brand' => ['icon' => 'text-brand-300', 'bar' => 'from-brand-400 to-brand-600'],
            'sky' => ['icon' => 'text-sky-300', 'bar' => 'from-sky-400 to-sky-500'],
            'amber' => ['icon' => 'text-amber-300', 'bar' => 'from-amber-300 to-amber-500'],
            'emerald' => ['icon' => 'text-emerald-300', 'bar' => 'from-emerald-400 to-emerald-500'],
            'rose' => ['icon' => 'text-rose-300', 'bar' => 'from-rose-400 to-rose-500'],
        ];

        $subjectProgress = $subjects
            ->map(function (LibrarySubject $subject) use ($subjectProgressMap, $tones): array {
                $data = $subjectProgressMap[$subject->id]
                    ?? ['total' => 0, 'completed' => 0, 'in_progress' => 0, 'percent' => 0];
                $tone = $tones[$subject->color] ?? $tones['brand'];

                return [
                    'name' => $subject->name,
                    'icon' => $subject->icon ?: 'book-open',
                    'iconClass' => $tone['icon'],
                    'barClass' => $tone['bar'],
                    'total' => $data['total'],
                    'completed' => $data['completed'],
                    'in_progress' => $data['in_progress'],
                    'percent' => $data['percent'],
                ];
            })
            ->filter(fn (array $item): bool => $item['completed'] > 0 || $item['in_progress'] > 0)
            ->sortByDesc('percent')
            ->take(5)
            ->values();

        $completedLibraryAttempts = $user->libraryAttempts()
            ->where('status', LibraryAttempt::STATUS_COMPLETED)
            ->get(['id', 'score', 'completed_at', 'library_chapter_id']);

        $completedQuizAttempts = $user->quizAttempts()
            ->where('status', QuizAttempt::STATUS_COMPLETED)
            ->get(['id', 'score', 'completed_at', 'quiz_id']);

        $attemptsCompleted = $completedLibraryAttempts->count() + $completedQuizAttempts->count();
        $averageScore = $attemptsCompleted > 0
            ? (int) round(($completedLibraryAttempts->sum('score') + $completedQuizAttempts->sum('score')) / $attemptsCompleted)
            : 0;

        $conversationsCount = $user->conversations()->count();
        $quizzesCompleted = $completedQuizAttempts->count();
        $focusStats = $user->studySessions()
            ->where('type', StudySession::TYPE_FOCUS)
            ->selectRaw('COUNT(*) as sessions_count, COALESCE(SUM(duration_minutes), 0) as total_minutes')
            ->first();
        $focusSessionsCount = (int) ($focusStats->sessions_count ?? 0);
        $studyMinutes = (int) ($focusStats->total_minutes ?? 0);
        $materialReadSeconds = (int) $progressEntries->sum('time_spent_seconds');
        $totalStudySeconds = ($studyMinutes * 60) + $materialReadSeconds;

        [$studyValue, $studyUnit] = $this->studyTimeDisplay($totalStudySeconds);

        // Grafik aktivitas nyata 7 hari terakhir; kosong bila tidak ada aktivitas.
        $buckets = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i)->startOfDay();
            $buckets[$date->toDateString()] = [
                'date' => $date,
                'label' => $date->locale(app()->getLocale())->translatedFormat('D'),
                'count' => 0,
                'is_today' => $i === 0,
            ];
        }

        $addActivity = function (?CarbonInterface $at) use (&$buckets, $weekStart, $weekEnd): void {
            if ($at === null || $at->lessThan($weekStart) || $at->greaterThan($weekEnd)) {
                return;
            }

            $key = $at->toDateString();

            if (isset($buckets[$key])) {
                $buckets[$key]['count']++;
            }
        };

        $user->studySessions()
            ->where('type', StudySession::TYPE_FOCUS)
            ->whereBetween('started_at', [$weekStart, $weekEnd])
            ->get(['id', 'started_at'])
            ->each(fn (StudySession $session) => $addActivity($session->started_at));

        $user->libraryAttempts()
            ->where('status', LibraryAttempt::STATUS_COMPLETED)
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->get(['id', 'completed_at'])
            ->each(fn (LibraryAttempt $attempt) => $addActivity($attempt->completed_at));

        $user->quizAttempts()
            ->where('status', QuizAttempt::STATUS_COMPLETED)
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->get(['id', 'completed_at'])
            ->each(fn (QuizAttempt $attempt) => $addActivity($attempt->completed_at));

        $user->conversations()
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->get(['id', 'updated_at'])
            ->each(fn (Conversation $conversation) => $addActivity($conversation->updated_at));

        $progressEntries->each(function (MaterialProgress $entry) use ($addActivity): void {
            $eventAt = $entry->isCompleted()
                ? ($entry->completed_at ?? $entry->last_viewed_at)
                : $entry->last_viewed_at;

            $addActivity($eventAt);
        });

        $activityBuckets = collect($buckets)->values();
        $maxCount = (int) $activityBuckets->max('count');
        $hasChartActivity = $activityBuckets->sum('count') > 0;
        $chartPoints = $activityBuckets->map(function (array $bucket, int $index) use ($maxCount): array {
            $x = round(8 + $index * (624 / 6), 1);
            $y = $maxCount > 0
                ? round(190 - ($bucket['count'] / $maxCount) * 150, 1)
                : 190;

            return $bucket + ['x' => $x, 'y' => $y];
        })->values();

        $chartLine = $chartPoints
            ->map(fn (array $point): string => $point['x'].' '.$point['y'])
            ->implode(' L ');
        $chartLine = $chartLine !== '' ? 'M '.$chartLine : '';
        $chartArea = $chartLine !== '' ? $chartLine.' L 632 198 L 8 198 Z' : '';

        // Aktivitas terbaru: gabungan riwayat milik pengguna ini saja.
        $recentActivities = collect();

        $progressEntries
            ->sortByDesc(fn (MaterialProgress $entry): int => ($entry->completed_at ?? $entry->last_viewed_at)?->getTimestamp() ?? 0)
            ->take(5)
            ->each(function (MaterialProgress $entry) use (&$recentActivities, $progressMaterials): void {
                $material = $progressMaterials->get($entry->material_id);

                if ($material === null) {
                    return;
                }

                $isCompleted = $entry->isCompleted();
                $at = $isCompleted
                    ? ($entry->completed_at ?? $entry->last_viewed_at)
                    : $entry->last_viewed_at;

                if ($at === null) {
                    return;
                }

                $canOpen = $material->is_published
                    && $material->chapter?->is_published
                    && $material->chapter?->subject?->is_published;

                $recentActivities->push([
                    'icon' => $isCompleted ? 'circle-check' : 'book-open',
                    'title' => $isCompleted ? 'Menyelesaikan materi' : 'Mempelajari materi',
                    'description' => $material->title,
                    'url' => $canOpen ? route('library.material', $material, false) : null,
                    'at' => $at,
                ]);
            });

        $user->libraryAttempts()
            ->where('status', LibraryAttempt::STATUS_COMPLETED)
            ->with('chapter')
            ->latest('completed_at')
            ->limit(5)
            ->get()
            ->each(function (LibraryAttempt $attempt) use (&$recentActivities): void {
                if ($attempt->completed_at === null) {
                    return;
                }

                $recentActivities->push([
                    'icon' => 'list-checks',
                    'title' => 'Menyelesaikan latihan bab',
                    'description' => ($attempt->chapter?->title ?? 'Latihan').' · Skor '.$attempt->score,
                    'url' => route('library.practice.result', $attempt, false),
                    'at' => $attempt->completed_at,
                ]);
            });

        $user->quizAttempts()
            ->where('status', QuizAttempt::STATUS_COMPLETED)
            ->with('quiz')
            ->latest('completed_at')
            ->limit(5)
            ->get()
            ->each(function (QuizAttempt $attempt) use (&$recentActivities): void {
                if ($attempt->completed_at === null) {
                    return;
                }

                $recentActivities->push([
                    'icon' => 'clipboard-list',
                    'title' => 'Mengumpulkan latihan soal',
                    'description' => ($attempt->quiz?->title ?? 'Latihan Soal').' · Skor '.$attempt->score,
                    'url' => route('quiz.attempt.result', $attempt, false),
                    'at' => $attempt->completed_at,
                ]);
            });

        $user->studySessions()
            ->where('type', StudySession::TYPE_FOCUS)
            ->with('subject')
            ->latest('started_at')
            ->limit(5)
            ->get()
            ->each(function (StudySession $session) use (&$recentActivities): void {
                $recentActivities->push([
                    'icon' => 'clock',
                    'title' => 'Sesi belajar',
                    'description' => ($session->subject?->name ?? 'Belajar').' · '.$session->duration_minutes.' menit',
                    'url' => route('study-planner', ['tab' => 'aktivitas'], false),
                    'at' => $session->started_at,
                ]);
            });

        $user->conversations()
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->each(function (Conversation $conversation) use (&$recentActivities): void {
                $recentActivities->push([
                    'icon' => 'message-circle',
                    'title' => 'Bercakap dengan AI Assistant',
                    'description' => $conversation->title,
                    'url' => route('ai-assistant.conversations.show', $conversation, false),
                    'at' => $conversation->updated_at,
                ]);
            });

        $recentActivities = $recentActivities
            ->sortByDesc(fn (array $activity): int => $activity['at']->getTimestamp())
            ->take(6)
            ->values();

        $latestMaterials = $publishedMaterialsQuery()
            ->with('chapter.subject')
            ->latest('updated_at')
            ->latest('id')
            ->limit(3)
            ->get()
            ->map(function (LibraryMaterial $material) use ($progressEntries): array {
                $entry = $progressEntries->firstWhere('material_id', $material->id);

                $percentage = $entry?->isCompleted()
                    ? 100
                    : min(99, max(0, (int) ($entry?->progress ?? 0)));

                return [
                    'material' => $material,
                    'progress' => $percentage,
                ];
            });

        $hasAnyActivity = $progressEntries->isNotEmpty()
            || $attemptsCompleted > 0
            || $focusSessionsCount > 0
            || $recentActivities->isNotEmpty();

        return [
            'stats' => [
                'materialsStudied' => $materialsStudied,
                'materialsCompleted' => $materialsCompleted,
                'materialsAvailable' => $materialsAvailable,
                'completionRate' => $completionRate,
                'averageScore' => $averageScore,
                'attemptsCompleted' => $attemptsCompleted,
                'quizzesCompleted' => $quizzesCompleted,
                'conversationsCount' => $conversationsCount,
                'studySessionsCount' => $focusSessionsCount,
                'totalStudySeconds' => $totalStudySeconds,
                'studyValue' => $studyValue,
                'studyUnit' => $studyUnit,
                'studyDurationLabel' => $this->formatDuration($totalStudySeconds),
            ],
            'subjectProgress' => $subjectProgress,
            'activityBuckets' => $chartPoints,
            'chartLine' => $chartLine,
            'chartArea' => $chartArea,
            'hasChartActivity' => $hasChartActivity,
            'hasAnyActivity' => $hasAnyActivity,
            'recentActivities' => $recentActivities,
            'latestMaterials' => $latestMaterials,
        ];
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    private function studyTimeDisplay(int $seconds): array
    {
        $minutes = intdiv(max(0, $seconds), 60);

        if ($minutes >= 60) {
            return [sprintf('%dj %02dm', intdiv($minutes, 60), $minutes % 60), null];
        }

        return [(string) $minutes, 'menit'];
    }

    private function formatDuration(int $seconds): string
    {
        $minutes = intdiv(max(0, $seconds), 60);

        if ($minutes >= 60) {
            return sprintf('%dj %02dm', intdiv($minutes, 60), $minutes % 60);
        }

        return $minutes.'m';
    }
}
