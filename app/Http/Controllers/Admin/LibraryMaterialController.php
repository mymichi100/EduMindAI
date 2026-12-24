<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LibraryMaterialRequest;
use App\Models\ActivityLog;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Support\LibraryContentForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LibraryMaterialController extends Controller
{
    public function create(LibraryChapter $chapter): View
    {
        return view('admin.library.materials.form', [
            'chapter' => $chapter,
            'material' => new LibraryMaterial([
                'is_published' => true,
                'sort_order' => (int) $chapter->materials()->max('sort_order') + 1,
            ]),
            'form' => LibraryContentForm::toForm([]),
            'mode' => 'create',
        ]);
    }

    public function store(LibraryMaterialRequest $request, LibraryChapter $chapter): RedirectResponse
    {
        $data = $request->validated();

        $material = $chapter->materials()->create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $chapter),
            'description' => $data['description'] ?? null,
            'content' => LibraryContentForm::fromRequest($data),
            'image_path' => $request->hasFile('image') ? $request->file('image')->store('library', 'public') : null,
            'sort_order' => (int) ($data['sort_order'] ?? ((int) $chapter->materials()->max('sort_order') + 1)),
            'is_published' => $request->boolean('is_published'),
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);

        ActivityLog::record('library.material.created', 'Menambah materi perpustakaan "'.$material->title.'"', $material);

        return redirect()
            ->route('admin.library.chapters.show', $chapter)
            ->with('status', 'Materi "'.$material->title.'" berhasil ditambahkan.');
    }

    public function edit(LibraryMaterial $material): View
    {
        $material->loadMissing('chapter.subject');

        return view('admin.library.materials.form', [
            'chapter' => $material->chapter,
            'material' => $material,
            'form' => LibraryContentForm::toForm($material->content),
            'mode' => 'edit',
        ]);
    }

    public function update(LibraryMaterialRequest $request, LibraryMaterial $material): RedirectResponse
    {
        $data = $request->validated();
        $attributes = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'content' => LibraryContentForm::fromRequest($data),
            'sort_order' => (int) ($data['sort_order'] ?? $material->sort_order),
            'is_published' => $request->boolean('is_published'),
            'is_customized' => true,
        ];

        if ($material->title !== $data['title']) {
            $attributes['slug'] = $this->uniqueSlug($data['title'], $material->chapter, $material->id);
        }

        if ($request->hasFile('image')) {
            if ($material->image_path) {
                Storage::disk('public')->delete($material->image_path);
            }

            $attributes['image_path'] = $request->file('image')->store('library', 'public');
        }

        $material->update($attributes);

        ActivityLog::record('library.material.updated', 'Memperbarui materi perpustakaan "'.$material->title.'"', $material);

        return redirect()
            ->route('admin.library.chapters.show', $material->chapter)
            ->with('status', 'Materi "'.$material->title.'" berhasil diperbarui.');
    }

    public function destroy(LibraryMaterial $material): RedirectResponse
    {
        $chapter = $material->chapter;
        $title = $material->title;

        if ($material->image_path) {
            Storage::disk('public')->delete($material->image_path);
        }

        ActivityLog::record('library.material.deleted', 'Menghapus materi perpustakaan "'.$title.'"', $material);
        $material->delete();

        return redirect()
            ->route('admin.library.chapters.show', $chapter)
            ->with('status', 'Materi "'.$title.'" telah dihapus.');
    }

    public function publish(LibraryMaterial $material): RedirectResponse
    {
        $material->update([
            'is_published' => ! $material->is_published,
            'is_customized' => true,
        ]);

        return back()->with('status', $material->is_published
            ? 'Materi "'.$material->title.'" dipublikasikan.'
            : 'Materi "'.$material->title.'" disembunyikan dari siswa.');
    }

    private function uniqueSlug(string $title, LibraryChapter $chapter, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'materi';
        $slug = $base;
        $counter = 2;

        while (LibraryMaterial::query()
            ->where('library_chapter_id', $chapter->id)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
