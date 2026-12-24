<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LibrarySubjectRequest;
use App\Models\ActivityLog;
use App\Models\LibraryQuestion;
use App\Models\LibrarySubject;
use App\Models\MaterialProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LibrarySubjectController extends Controller
{
    public function index(): View
    {
        $subjects = LibrarySubject::query()
            ->withCount(['chapters', 'materials'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $questionCounts = LibraryQuestion::query()
            ->join('library_chapters', 'library_chapters.id', '=', 'library_questions.library_chapter_id')
            ->groupBy('library_chapters.library_subject_id')
            ->selectRaw('library_chapters.library_subject_id as subject_id, count(*) as total')
            ->pluck('total', 'subject_id');

        $studentCounts = MaterialProgress::query()
            ->join('library_materials', 'library_materials.id', '=', 'material_progress.material_id')
            ->join('library_chapters', 'library_chapters.id', '=', 'library_materials.library_chapter_id')
            ->where('material_progress.material_type', 'library')
            ->groupBy('library_chapters.library_subject_id')
            ->selectRaw('library_chapters.library_subject_id as subject_id, count(distinct material_progress.user_id) as total')
            ->pluck('total', 'subject_id');

        return view('admin.library.subjects.index', [
            'subjects' => $subjects,
            'questionCounts' => $questionCounts,
            'studentCounts' => $studentCounts,
            'stats' => [
                'subjects' => $subjects->count(),
                'chapters' => (int) $subjects->sum('chapters_count'),
                'materials' => (int) $subjects->sum('materials_count'),
                'students' => MaterialProgress::query()
                    ->where('material_type', 'library')
                    ->distinct()
                    ->count('user_id'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.library.subjects.form', [
            'subject' => new LibrarySubject(['is_published' => true, 'icon' => 'book-open']),
            'mode' => 'create',
        ]);
    }

    public function store(LibrarySubjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $subject = LibrarySubject::query()->create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
            'icon' => filled($data['icon'] ?? null) ? $data['icon'] : 'book-open',
            'color' => 'brand',
            'sort_order' => (int) ($data['sort_order'] ?? ((int) LibrarySubject::max('sort_order') + 1)),
            'is_published' => $request->boolean('is_published'),
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);

        ActivityLog::record('library.subject.created', 'Menambah mata pelajaran perpustakaan "'.$subject->name.'"', $subject);

        return redirect()
            ->route('admin.library.subjects.index')
            ->with('status', 'Mata pelajaran "'.$subject->name.'" berhasil ditambahkan.');
    }

    public function edit(LibrarySubject $subject): View
    {
        return view('admin.library.subjects.form', [
            'subject' => $subject,
            'mode' => 'edit',
        ]);
    }

    public function update(LibrarySubjectRequest $request, LibrarySubject $subject): RedirectResponse
    {
        $data = $request->validated();
        $attributes = [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => filled($data['icon'] ?? null) ? $data['icon'] : 'book-open',
            'sort_order' => (int) ($data['sort_order'] ?? $subject->sort_order),
            'is_published' => $request->boolean('is_published'),
            'is_customized' => true,
        ];

        if ($subject->name !== $data['name']) {
            $attributes['slug'] = $this->uniqueSlug($data['name'], $subject->id);
        }

        $subject->update($attributes);

        ActivityLog::record('library.subject.updated', 'Memperbarui mata pelajaran perpustakaan "'.$subject->name.'"', $subject);

        return redirect()
            ->route('admin.library.subjects.index')
            ->with('status', 'Mata pelajaran "'.$subject->name.'" berhasil diperbarui.');
    }

    public function destroy(LibrarySubject $subject): RedirectResponse
    {
        $name = $subject->name;
        ActivityLog::record('library.subject.deleted', 'Menghapus mata pelajaran perpustakaan "'.$name.'"', $subject);
        $subject->delete();

        return redirect()
            ->route('admin.library.subjects.index')
            ->with('status', 'Mata pelajaran "'.$name.'" beserta bab dan materinya telah dihapus.');
    }

    public function publish(LibrarySubject $subject): RedirectResponse
    {
        $subject->update([
            'is_published' => ! $subject->is_published,
            'is_customized' => true,
        ]);

        return back()->with('status', $subject->is_published
            ? 'Mata pelajaran "'.$subject->name.'" dipublikasikan.'
            : 'Mata pelajaran "'.$subject->name.'" disembunyikan dari siswa.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'mapel';
        $slug = $base;
        $counter = 2;

        while (LibrarySubject::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
