<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\MaterialCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MaterialCategoryController extends Controller
{
    public function index(): View
    {
        $categories = MaterialCategory::query()
            ->withCount(['studyMaterials', 'learningMaterials'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new MaterialCategory(['icon' => 'book-open', 'is_active' => true, 'sort_order' => 0]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        $category = MaterialCategory::query()->create($data + [
            'description' => null,
            'icon' => 'book-open',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        ActivityLog::record('category.created', 'Menambah kategori materi "'.$category->name.'"', $category);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori "'.$category->name.'" berhasil ditambahkan.');
    }

    public function edit(MaterialCategory $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, MaterialCategory $category): RedirectResponse
    {
        $data = $this->validated($request);

        $renamed = $category->name !== $data['name'];

        if ($renamed) {
            $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
        }

        $category->update($data);

        if ($renamed) {
            // Jaga nama kategori pada materi lama tetap sama dengan kategori terpilih.
            $category->learningMaterials()->update(['category' => $category->name]);
        }

        ActivityLog::record('category.updated', 'Memperbarui kategori materi "'.$category->name.'"', $category);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori "'.$category->name.'" berhasil diperbarui.');
    }

    public function destroy(MaterialCategory $category): RedirectResponse
    {
        $studyCount = $category->studyMaterials()->count();
        $legacyCount = $category->learningMaterials()->count();
        $materialCount = $studyCount + $legacyCount;

        if ($materialCount > 0) {
            return back()->withErrors([
                'category' => 'Kategori "'.$category->name.'" masih dipakai oleh '.$materialCount.' materi ('.$studyCount.' materi AI, '.$legacyCount.' materi lama). Pindahkan materi ke kategori lain sebelum menghapus kategori.',
            ]);
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record('category.deleted', 'Menghapus kategori materi "'.$name.'"');

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori "'.$name.'" berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 80 karakter.',
            'description.max' => 'Deskripsi maksimal 255 karakter.',
            'icon.max' => 'Nama ikon maksimal 40 karakter.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
            'sort_order.min' => 'Urutan minimal 0.',
            'sort_order.max' => 'Urutan maksimal 255.',
        ]);

        if (array_key_exists('description', $data)) {
            $data['description'] = filled($data['description']) ? trim((string) $data['description']) : null;
        }

        if (array_key_exists('icon', $data)) {
            $data['icon'] = filled($data['icon']) ? trim((string) $data['icon']) : 'book-open';
        }

        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        }

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $counter = 2;

        while (MaterialCategory::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
