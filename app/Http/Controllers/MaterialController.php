<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Http\Requests\GenerateMaterialRequest;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\MaterialSummary;
use App\Models\StudyMaterial;
use App\Services\MaterialAiService;
use App\Services\MaterialResolver;
use App\Support\MaterialDocument;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MaterialController extends Controller
{
    public function index(Request $request, MaterialResolver $resolver): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', Rule::exists('material_categories', 'id')],
            'jenjang' => ['nullable', Rule::in(array_keys(LearningMaterial::GRADE_LEVELS))],
            'kelas' => ['nullable', 'string', 'max:20'],
            'tab' => ['nullable', Rule::in(['semua', 'favorit', 'riwayat', 'dipelajari', 'selesai'])],
        ]);

        $tab = $filters['tab'] ?? 'semua';
        $search = trim((string) ($filters['q'] ?? ''));
        $category = isset($filters['kategori']) ? MaterialCategory::query()->find($filters['kategori']) : null;

        $progress = $user->materialProgress()->get()->keyBy(fn (MaterialProgress $item): string => $item->material_type.':'.$item->material_id);
        $favorites = $user->materialFavorites()->get()->keyBy(fn (MaterialFavorite $item): string => $item->material_type.':'.$item->material_id);

        $term = '%'.addcslashes($search, '%_\\').'%';

        $officialQuery = LearningMaterial::query()
            ->with(['subject', 'materialCategory'])
            ->where('status', LearningMaterial::STATUS_PUBLISHED)
            ->when($search !== '', fn (Builder $query) => $query->where(
                fn (Builder $inner) => $inner
                    ->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhereHas('materialCategory', fn (Builder $categoryQuery) => $categoryQuery->where('name', 'like', $term)),
            ))
            ->when($category, fn (Builder $query) => $query->where(
                fn (Builder $inner) => $inner
                    ->where('material_category_id', $category->id)
                    ->orWhere(fn (Builder $legacy) => $legacy->whereNull('material_category_id')->where('category', $category->name)),
            ))
            ->when($filters['jenjang'] ?? null, fn (Builder $query, string $level) => $query->where('grade_level', $level));

        $aiQuery = $user->studyMaterials()
            ->with('category')
            ->when($search !== '', fn (Builder $query) => $query->where(
                fn (Builder $inner) => $inner
                    ->where('title', 'like', $term)
                    ->orWhere('topic', 'like', $term)
                    ->orWhere('description', 'like', $term),
            ))
            ->when($category, fn (Builder $query) => $query->where('material_category_id', $category->id))
            ->when($filters['jenjang'] ?? null, fn (Builder $query, string $level) => $query->where('grade_level', $level))
            ->when($filters['kelas'] ?? null, fn (Builder $query, string $class) => $query->where('class_level', $class));

        $this->applyTab($officialQuery, 'materi', $tab, $progress, $favorites);
        $this->applyTab($aiQuery, 'ai', $tab, $progress, $favorites);

        $official = $officialQuery
            ->latest()
            ->paginate(9)
            ->withQueryString()
            ->through(fn (LearningMaterial $material): array => $this->card(
                MaterialDocument::fromOfficial($material),
                $progress,
                $favorites,
            ));

        $aiMaterials = $aiQuery
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (StudyMaterial $material): array => $this->card(
                MaterialDocument::fromStudy($material),
                $progress,
                $favorites,
            ));

        $continue = $this->continueLearning($resolver, $user, $progress);

        return view('materials.index', [
            'official' => $official,
            'aiMaterials' => $aiMaterials,
            'categories' => $this->categoriesWithCounts($user),
            'filters' => $filters,
            'tab' => $tab,
            'tabs' => [
                'semua' => 'Semua materi',
                'favorit' => 'Favorit',
                'riwayat' => 'Riwayat',
                'dipelajari' => 'Sedang dipelajari',
                'selesai' => 'Selesai',
            ],
            'stats' => [
                'official' => LearningMaterial::query()->where('status', LearningMaterial::STATUS_PUBLISHED)->count(),
                'ai' => $user->studyMaterials()->count(),
                'inProgress' => $progress->where('status', MaterialProgress::STATUS_IN_PROGRESS)->count(),
                'completed' => $progress->where('status', MaterialProgress::STATUS_COMPLETED)->count(),
                'favorites' => $favorites->count(),
            ],
            'continueLearning' => $continue,
            'recommendations' => $this->recommendations($continue, $progress),
        ]);
    }

    public function create(): View
    {
        return view('materials.create', [
            'categories' => MaterialCategory::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'gradeLevels' => LearningMaterial::GRADE_LEVELS,
            'depths' => StudyMaterial::DEPTHS,
        ]);
    }

    public function store(GenerateMaterialRequest $request, MaterialAiService $ai): RedirectResponse
    {
        $data = $request->validated();
        $category = MaterialCategory::query()->where('is_active', true)->findOrFail($data['material_category_id']);

        try {
            $material = $ai->generateMaterial($request->user(), $category, [
                'topic' => $data['topic'],
                'grade_level' => $data['grade_level'],
                'class_level' => $data['class_level'] ?? null,
                'depth' => $data['depth'],
            ]);
        } catch (AiServiceException $exception) {
            return back()
                ->withInput()
                ->withErrors(['topic' => $exception->getMessage()]);
        }

        return redirect()
            ->route('materials.show', ['ai', $material->id])
            ->with('status', 'Materi AI berhasil dibuat. Selamat belajar!');
    }

    public function show(Request $request, MaterialResolver $resolver, string $type, string $material): View
    {
        $user = $request->user();
        $document = $resolver->resolve($user, $type, $material);

        $progress = MaterialProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'material_type' => $document->type,
                'material_id' => $document->id,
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
        }

        $favorite = MaterialFavorite::query()->where([
            'user_id' => $user->id,
            'material_type' => $document->type,
            'material_id' => $document->id,
        ])->exists();

        $summary = MaterialSummary::query()->where([
            'user_id' => $user->id,
            'material_type' => $document->type,
            'material_id' => $document->id,
        ])->first();

        $messages = $user->materialTutorMessages()
            ->where('material_type', $document->type)
            ->where('material_id', $document->id)
            ->latest()
            ->limit(30)
            ->get()
            ->reverse()
            ->values();

        return view('materials.show', [
            'document' => $document,
            'progress' => $progress->refresh(),
            'favorite' => $favorite,
            'summary' => $summary,
            'messages' => $messages,
            'related' => LearningMaterial::query()
                ->with(['subject', 'materialCategory'])
                ->where('status', LearningMaterial::STATUS_PUBLISHED)
                ->when($document->category, fn (Builder $query, string $category) => $query->where(
                    fn (Builder $inner) => $inner
                        ->where('category', $category)
                        ->orWhereHas('materialCategory', fn (Builder $categoryQuery) => $categoryQuery->where('name', $category)),
                ))
                ->when(! $document->isAi, fn (Builder $query) => $query->whereKeyNot($document->id))
                ->latest()
                ->limit(3)
                ->get()
                ->map(fn (LearningMaterial $material): MaterialDocument => MaterialDocument::fromOfficial($material)),
        ]);
    }

    /**
     * @param  Collection<string, MaterialProgress>  $progress
     * @param  Collection<string, MaterialFavorite>  $favorites
     */
    private function applyTab(Builder|Relation $query, string $type, string $tab, Collection $progress, Collection $favorites): void
    {
        $ids = fn (array $statuses) => $progress
            ->where('material_type', $type)
            ->whereIn('status', $statuses)
            ->pluck('material_id')
            ->all();

        match ($tab) {
            'favorit' => $query->whereIn('id', $favorites->where('material_type', $type)->pluck('material_id')->all()),
            'riwayat' => $query->whereIn('id', $progress->where('material_type', $type)->pluck('material_id')->all()),
            'dipelajari' => $query->whereIn('id', $ids([MaterialProgress::STATUS_IN_PROGRESS])),
            'selesai' => $query->whereIn('id', $ids([MaterialProgress::STATUS_COMPLETED])),
            default => null,
        };
    }

    /**
     * @param  Collection<string, MaterialProgress>  $progress
     * @param  Collection<string, MaterialFavorite>  $favorites
     * @return array{document: MaterialDocument, progress: MaterialProgress|null, favorite: bool}
     */
    private function card(MaterialDocument $document, Collection $progress, Collection $favorites): array
    {
        $key = $document->type.':'.$document->id;

        return [
            'document' => $document,
            'progress' => $progress->get($key),
            'favorite' => $favorites->has($key),
        ];
    }

    /**
     * @param  Collection<string, MaterialProgress>  $progress
     * @return array{document: MaterialDocument, progress: MaterialProgress}|null
     */
    private function continueLearning(MaterialResolver $resolver, $user, Collection $progress): ?array
    {
        $latest = $progress
            ->filter(fn (MaterialProgress $item): bool => $item->last_viewed_at !== null)
            ->sortByDesc(fn (MaterialProgress $item): int => $item->last_viewed_at?->getTimestamp() ?? 0)
            ->first();

        if ($latest === null) {
            return null;
        }

        try {
            return [
                'document' => $resolver->resolve($user, $latest->material_type, (string) $latest->material_id),
                'progress' => $latest,
            ];
        } catch (NotFoundHttpException) {
            return null;
        }
    }

    /**
     * @param  array{document: MaterialDocument, progress: MaterialProgress}|null  $continue
     * @param  Collection<string, MaterialProgress>  $progress
     * @return Collection<int, MaterialDocument>
     */
    private function recommendations(?array $continue, Collection $progress): Collection
    {
        $viewedKeys = $progress->keys()->all();

        $query = LearningMaterial::query()
            ->with('subject')
            ->where('status', LearningMaterial::STATUS_PUBLISHED)
            ->when($continue, fn (Builder $builder) => $builder->where('category', $continue['document']->category))
            ->latest()
            ->limit(12);

        return $query->get()
            ->reject(fn (LearningMaterial $material): bool => in_array('materi:'.$material->id, $viewedKeys, true))
            ->take(3)
            ->map(fn (LearningMaterial $material): MaterialDocument => MaterialDocument::fromOfficial($material))
            ->values();
    }

    /**
     * @return Collection<int, array{model: MaterialCategory, total: int}>
     */
    private function categoriesWithCounts($user): Collection
    {
        $officialByCategory = LearningMaterial::query()
            ->where('status', LearningMaterial::STATUS_PUBLISHED)
            ->whereNotNull('material_category_id')
            ->selectRaw('material_category_id, count(*) as total')
            ->groupBy('material_category_id')
            ->pluck('total', 'material_category_id');

        // Data lama yang belum sempat memiliki relasi tetap dihitung lewat nama kategori.
        $officialLegacyByName = LearningMaterial::query()
            ->where('status', LearningMaterial::STATUS_PUBLISHED)
            ->whereNull('material_category_id')
            ->whereNotNull('category')
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $aiCounts = $user->studyMaterials()
            ->whereNotNull('material_category_id')
            ->selectRaw('material_category_id, count(*) as total')
            ->groupBy('material_category_id')
            ->pluck('total', 'material_category_id');

        return MaterialCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (MaterialCategory $category): array => [
                'model' => $category,
                'total' => (int) ($officialByCategory[$category->id] ?? 0)
                    + (int) ($officialLegacyByName[$category->name] ?? 0)
                    + (int) ($aiCounts[$category->id] ?? 0),
            ]);
    }
}
