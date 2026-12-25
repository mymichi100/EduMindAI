<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaterialRequest;
use App\Models\ActivityLog;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\QuizSubject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'integer', Rule::exists('quiz_subjects', 'id')],
            'category_id' => ['nullable', 'integer', Rule::exists('material_categories', 'id')],
            'status' => ['nullable', Rule::in(array_keys(LearningMaterial::STATUSES))],
        ]);

        $search = (string) ($validated['search'] ?? '');
        $term = '%'.addcslashes($search, '%_\\').'%';

        $materials = LearningMaterial::query()
            ->with(['subject', 'author', 'materialCategory'])
            ->when($search !== '', fn ($query) => $query
                ->where(fn ($inner) => $inner
                    ->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhereHas('materialCategory', fn ($categoryQuery) => $categoryQuery->where('name', 'like', $term))))
            ->when($validated['subject'] ?? null, fn ($query, $subject) => $query->where('quiz_subject_id', $subject))
            ->when($validated['category_id'] ?? null, fn ($query, $categoryId) => $query->where(
                fn ($inner) => $inner
                    ->where('material_category_id', $categoryId)
                    ->orWhere(fn ($legacy) => $legacy->whereNull('material_category_id')->whereIn('category', MaterialCategory::whereKey($categoryId)->pluck('name'))),
            ))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.materials.index', [
            'materials' => $materials,
            'subjects' => QuizSubject::orderBy('sort_order')->get(),
            'categories' => MaterialCategory::orderBy('sort_order')->orderBy('name')->get(),
            'filters' => $validated,
            'stats' => [
                'total' => LearningMaterial::count(),
                'published' => LearningMaterial::where('status', LearningMaterial::STATUS_PUBLISHED)->count(),
                'draft' => LearningMaterial::where('status', LearningMaterial::STATUS_DRAFT)->count(),
                'withDocument' => LearningMaterial::whereNotNull('document_path')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.materials.form', [
            'material' => new LearningMaterial(['status' => LearningMaterial::STATUS_DRAFT]),
            'subjects' => QuizSubject::orderBy('sort_order')->get(),
            'categories' => MaterialCategory::orderBy('sort_order')->orderBy('name')->get(),
            'mode' => 'create',
        ]);
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $category = $this->resolveMaterialCategory($data);
        $data['material_category_id'] = $category?->id;
        $data['category'] = $category?->name ?? ($data['category'] ?? null);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['created_by'] = $request->user()->id;
        $data['document_path'] = $request->hasFile('document')
            ? $request->file('document')->store('materials', 'public')
            : null;
        unset($data['document']);

        $material = LearningMaterial::create($data);

        ActivityLog::record('material.created', 'Menambah materi "'.$material->title.'"', $material);

        return redirect()
            ->route('admin.materials.index')
            ->with('status', 'Materi "'.$material->title.'" berhasil ditambahkan.');
    }

    public function show(LearningMaterial $material): View
    {
        $material->load(['subject', 'author', 'materialCategory']);

        return view('admin.materials.show', ['material' => $material]);
    }

    public function edit(LearningMaterial $material): View
    {
        return view('admin.materials.form', [
            'material' => $material->loadMissing('materialCategory'),
            'subjects' => QuizSubject::orderBy('sort_order')->get(),
            'categories' => MaterialCategory::orderBy('sort_order')->orderBy('name')->get(),
            'mode' => 'edit',
        ]);
    }

    public function update(MaterialRequest $request, LearningMaterial $material): RedirectResponse
    {
        $data = $request->validated();
        $category = $this->resolveMaterialCategory($data, $material);
        $data['material_category_id'] = $category?->id;
        $data['category'] = $category?->name ?? ($data['category'] ?? null);

        if ($material->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $material->id);
        }

        if ($request->hasFile('document')) {
            if ($material->document_path) {
                Storage::disk('public')->delete($material->document_path);
            }

            $data['document_path'] = $request->file('document')->store('materials', 'public');
        }

        unset($data['document']);
        $material->update($data);

        ActivityLog::record('material.updated', 'Memperbarui materi "'.$material->title.'"', $material);

        return redirect()
            ->route('admin.materials.index')
            ->with('status', 'Materi "'.$material->title.'" berhasil diperbarui.');
    }

    public function destroy(LearningMaterial $material): RedirectResponse
    {
        $title = $material->title;

        if ($material->document_path) {
            Storage::disk('public')->delete($material->document_path);
        }

        ActivityLog::record('material.deleted', 'Menghapus materi "'.$title.'"', $material);
        $material->delete();

        return redirect()
            ->route('admin.materials.index')
            ->with('status', 'Materi "'.$title.'" telah dihapus.');
    }

    /**
     * Menentukan kategori materi dari pilihan admin atau nama kategori lama.
     * Kategori yang belum ada dibuat agar materi lama dan baru konsisten.
     *
     * @param  array<string, mixed>  $data
     */
    private function resolveMaterialCategory(array $data, ?LearningMaterial $existing = null): ?MaterialCategory
    {
        if (filled($data['material_category_id'] ?? null)) {
            return MaterialCategory::query()->find($data['material_category_id']);
        }

        $name = trim((string) ($data['category'] ?? ''));

        if ($name === '' && $existing !== null) {
            return $existing->materialCategory;
        }

        if ($name === '') {
            return null;
        }

        $slug = Str::slug($name) ?: 'kategori';
        $category = MaterialCategory::query()
            ->where('slug', $slug)
            ->orWhere('name', $name)
            ->first();

        if ($category !== null) {
            return $category;
        }

        $uniqueSlug = $slug;
        $counter = 2;

        while (MaterialCategory::query()->where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = $slug.'-'.$counter++;
        }

        return MaterialCategory::query()->create([
            'name' => mb_substr($name, 0, 80),
            'slug' => $uniqueSlug,
            'description' => null,
            'icon' => 'book-open',
            'sort_order' => ((int) MaterialCategory::query()->max('sort_order')) + 1,
            'is_active' => true,
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'materi';
        $slug = $base;
        $counter = 2;

        while (LearningMaterial::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
