<?php

namespace App\Http\Controllers;

use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\MaterialSummary;
use App\Models\MaterialTutorMessage;
use App\Services\LibraryProgressService;
use App\Services\LibraryTutorService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class LibraryController extends Controller
{
    public function __construct(
        private readonly LibraryProgressService $progress,
        private readonly LibraryTutorService $tutor,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'mapel' => ['nullable', 'string', 'max:110'],
            'kategori' => ['nullable', 'string', 'max:110'],
        ]);

        $search = trim((string) ($filters['q'] ?? ''));
        $categorySlug = trim((string) ($filters['kategori'] ?? $filters['mapel'] ?? ''));

        $subjects = LibrarySubject::query()
            ->published()
            ->with(['chapters' => fn ($query) => $query
                ->where('is_published', true)
                ->with(['materials' => fn ($materials) => $materials->where('is_published', true)->select('id', 'library_chapter_id')])])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $counts = $subjects->mapWithKeys(fn (LibrarySubject $subject): array => [
            $subject->id => (int) $subject->chapters->sum(fn (LibraryChapter $chapter): int => $chapter->materials->count()),
        ]);

        $categories = $subjects
            ->filter(fn (LibrarySubject $subject): bool => ($counts[$subject->id] ?? 0) > 0)
            ->values()
            ->map(fn (LibrarySubject $subject): array => [
                'model' => $subject,
                'total' => (int) ($counts[$subject->id] ?? 0),
            ]);

        $activeCategory = $categorySlug !== '' ? $categories->first(fn (array $item): bool => $item['model']->slug === $categorySlug) : null;

        $term = '%'.addcslashes($search, '%_\\').'%';

        $materials = LibraryMaterial::query()
            ->published()
            ->whereHas('chapter', fn (Builder $query) => $query
                ->where('is_published', true)
                ->whereHas('subject', fn (Builder $subject) => $subject
                    ->where('is_published', true)
                    ->when($categorySlug !== '', fn (Builder $filtered) => $filtered->where('slug', $categorySlug))))
            ->with('chapter.subject')
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $inner) use ($term): void {
                $inner->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('content', 'like', $term)
                    ->orWhereHas('chapter', fn (Builder $chapter) => $chapter
                        ->where('title', 'like', $term)
                        ->orWhereHas('subject', fn (Builder $subject) => $subject->where('name', 'like', $term)));
            }))
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $completedIds = MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('material_type', LibraryProgressService::TYPE)
            ->where('status', MaterialProgress::STATUS_COMPLETED)
            ->whereIn('material_id', $materials->getCollection()->pluck('id')->all())
            ->pluck('material_id')
            ->all();

        return view('library.index', [
            'materials' => $materials,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'categorySlug' => $categorySlug,
            'filters' => $filters,
            'search' => $search,
            'completedIds' => $completedIds,
        ]);
    }

    public function showSubject(Request $request, LibrarySubject $subject): View
    {
        abort_unless($subject->is_published, 404);

        $user = $request->user();
        $search = trim((string) $request->query('q', ''));

        $chapters = $subject->chapters()
            ->where('is_published', true)
            ->with([
                'materials' => fn ($query) => $query->where('is_published', true)->orderBy('sort_order')->orderBy('id'),
                'questions' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->get();

        $progressMap = $this->progress->subjectProgressMap($user, collect([$subject]))[$subject->id]
            ?? ['total' => 0, 'completed' => 0, 'in_progress' => 0, 'percent' => 0];

        $materialIds = $chapters->flatMap(fn (LibraryChapter $chapter) => $chapter->materials->pluck('id'))->all();
        $progressRows = $materialIds === []
            ? collect()
            : MaterialProgress::query()
                ->where('user_id', $user->id)
                ->where('material_type', LibraryProgressService::TYPE)
                ->whereIn('material_id', $materialIds)
                ->get()
                ->keyBy('material_id');

        $favoriteIds = MaterialFavorite::query()
            ->where('user_id', $user->id)
            ->where('material_type', LibraryProgressService::TYPE)
            ->whereIn('material_id', $materialIds)
            ->pluck('material_id')
            ->all();

        $chapters = $chapters
            ->map(function (LibraryChapter $chapter) use ($progressRows, $search): ?array {
                if ($search !== '') {
                    $matches = Str::contains($chapter->title, $search, true)
                        || $chapter->materials->contains(fn (LibraryMaterial $material): bool => Str::contains($material->title.' '.$material->description, $search, true));

                    if (! $matches) {
                        return null;
                    }
                }

                $materials = $chapter->materials->map(fn (LibraryMaterial $material): array => [
                    'model' => $material,
                    'progress' => $progressRows->get($material->id),
                ]);

                $completed = $materials->filter(fn (array $item): bool => (bool) $item['progress']?->isCompleted())->count();
                $total = $materials->count();

                return [
                    'model' => $chapter,
                    'materials' => $materials,
                    'questions' => $chapter->questions->count(),
                    'completed' => $completed,
                    'total' => $total,
                    'percent' => $total > 0 ? (int) round($completed / $total * 100) : 0,
                    'next' => $materials->first(fn (array $item): bool => ! $item['progress']?->isCompleted())['model'] ?? $materials->first()['model'] ?? null,
                ];
            })
            ->filter()
            ->values();

        $attempts = $user->libraryAttempts()
            ->whereIn('library_chapter_id', $chapters->pluck('model.id')->all())
            ->where('status', LibraryAttempt::STATUS_COMPLETED)
            ->with('chapter')
            ->latest('completed_at')
            ->limit(5)
            ->get();

        return view('library.subject', [
            'subject' => $subject,
            'chapters' => $chapters,
            'progress' => $progressMap,
            'favoriteIds' => $favoriteIds,
            'attempts' => $attempts,
            'search' => $search,
        ]);
    }

    public function showMaterial(Request $request, LibraryMaterial $material): View
    {
        $user = $request->user();
        $material->loadMissing('chapter.subject');

        abort_unless(
            $material->is_published
            && $material->chapter !== null
            && $material->chapter->is_published
            && $material->chapter->subject !== null
            && $material->chapter->subject->is_published,
            404,
        );

        $chapter = $material->chapter;
        $subject = $chapter->subject;

        $progress = $this->progress->recordView($user, $material);

        $summary = MaterialSummary::query()->where([
            'user_id' => $user->id,
            'material_type' => LibraryProgressService::TYPE,
            'material_id' => $material->id,
        ])->first();

        $messages = $user->materialTutorMessages()
            ->where('material_type', LibraryProgressService::TYPE)
            ->where('material_id', $material->id)
            ->latest()
            ->limit(30)
            ->get()
            ->reverse()
            ->values();

        $chapter->load(['questions' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);
        $ordered = LibraryTutorService::orderedMaterialsForSubject($subject->id);
        $position = $ordered->search(fn (LibraryMaterial $item): bool => $item->id === $material->id);
        $previous = $position === false ? null : $ordered->get($position - 1);
        $next = $position === false ? null : $ordered->get($position + 1);

        $subjectProgress = $this->progress->subjectProgressMap($user, collect([$subject]))[$subject->id]
            ?? ['total' => 0, 'completed' => 0, 'in_progress' => 0, 'percent' => 0];

        return view('library.material', [
            'material' => $material,
            'chapter' => $chapter,
            'subject' => $subject,
            'progress' => $progress,
            'favorite' => $this->progress->isFavorite($user, $material),
            'summary' => $summary,
            'messages' => $messages,
            'questionsCount' => $chapter->questions->count(),
            'previous' => $previous,
            'next' => $next,
            'recommendations' => $this->tutor->recommendations($material, 3),
            'subjectProgress' => $subjectProgress,
            'latestAttempt' => $user->libraryAttempts()
                ->where('library_chapter_id', $chapter->id)
                ->where('status', LibraryAttempt::STATUS_COMPLETED)
                ->latest('completed_at')
                ->first(),
            'tutorActions' => LibraryTutorService::ACTIONS,
            'materialStudySeconds' => (int) $progress->time_spent_seconds,
        ]);
    }

    /**
     * Pastikan materi benar-benar terbit dan bisa diakses siswa.
     */
    public static function ensurePublished(LibraryMaterial $material): void
    {
        $material->loadMissing('chapter.subject');

        if (! $material->is_published
            || $material->chapter === null
            || ! $material->chapter->is_published
            || $material->chapter->subject === null
            || ! $material->chapter->subject->is_published) {
            throw new NotFoundHttpException('Materi tidak ditemukan.');
        }
    }
}
