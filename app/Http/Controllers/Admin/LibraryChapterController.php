<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LibraryChapterRequest;
use App\Models\ActivityLog;
use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibrarySubject;
use App\Models\MaterialProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LibraryChapterController extends Controller
{
    public function index(LibrarySubject $subject): View
    {
        $chapters = $subject->chapters()
            ->withCount(['materials', 'questions'])
            ->get();

        $studentCounts = MaterialProgress::query()
            ->join('library_materials', 'library_materials.id', '=', 'material_progress.material_id')
            ->where('material_progress.material_type', 'library')
            ->whereIn('library_materials.library_chapter_id', $chapters->pluck('id')->all())
            ->groupBy('library_materials.library_chapter_id')
            ->selectRaw('library_materials.library_chapter_id as chapter_id, count(distinct material_progress.user_id) as total')
            ->pluck('total', 'chapter_id');

        return view('admin.library.chapters.index', [
            'subject' => $subject,
            'chapters' => $chapters,
            'studentCounts' => $studentCounts,
        ]);
    }

    public function create(LibrarySubject $subject): View
    {
        return view('admin.library.chapters.form', [
            'subject' => $subject,
            'chapter' => new LibraryChapter(['is_published' => true]),
            'mode' => 'create',
        ]);
    }

    public function store(LibraryChapterRequest $request, LibrarySubject $subject): RedirectResponse
    {
        $data = $request->validated();

        $chapter = $subject->chapters()->create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $subject),
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? ((int) $subject->chapters()->max('sort_order') + 1)),
            'is_published' => $request->boolean('is_published'),
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);

        ActivityLog::record('library.chapter.created', 'Menambah bab perpustakaan "'.$chapter->title.'"', $chapter);

        return redirect()
            ->route('admin.library.chapters.show', $chapter)
            ->with('status', 'Bab "'.$chapter->title.'" berhasil ditambahkan. Sekarang tambahkan materi dan soal latihan.');
    }

    public function show(LibraryChapter $chapter): View
    {
        $chapter->load(['subject', 'materials', 'questions']);

        $materialIds = $chapter->materials->pluck('id')->all();

        $students = $materialIds === []
            ? 0
            : MaterialProgress::query()
                ->where('material_type', 'library')
                ->whereIn('material_id', $materialIds)
                ->distinct()
                ->count('user_id');

        $attemptStats = LibraryAttempt::query()
            ->where('library_chapter_id', $chapter->id)
            ->where('status', LibraryAttempt::STATUS_COMPLETED)
            ->selectRaw('count(*) as total, coalesce(avg(score), 0) as average')
            ->first();

        return view('admin.library.chapters.show', [
            'chapter' => $chapter,
            'subject' => $chapter->subject,
            'students' => $students,
            'attemptCount' => (int) ($attemptStats->total ?? 0),
            'averageScore' => (int) round((float) ($attemptStats->average ?? 0)),
        ]);
    }

    public function edit(LibraryChapter $chapter): View
    {
        return view('admin.library.chapters.form', [
            'subject' => $chapter->subject,
            'chapter' => $chapter,
            'mode' => 'edit',
        ]);
    }

    public function update(LibraryChapterRequest $request, LibraryChapter $chapter): RedirectResponse
    {
        $data = $request->validated();
        $attributes = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $chapter->sort_order),
            'is_published' => $request->boolean('is_published'),
            'is_customized' => true,
        ];

        if ($chapter->title !== $data['title']) {
            $attributes['slug'] = $this->uniqueSlug($data['title'], $chapter->subject, $chapter->id);
        }

        $chapter->update($attributes);

        ActivityLog::record('library.chapter.updated', 'Memperbarui bab perpustakaan "'.$chapter->title.'"', $chapter);

        return redirect()
            ->route('admin.library.chapters.show', $chapter)
            ->with('status', 'Bab "'.$chapter->title.'" berhasil diperbarui.');
    }

    public function destroy(LibraryChapter $chapter): RedirectResponse
    {
        $subject = $chapter->subject;
        $title = $chapter->title;

        ActivityLog::record('library.chapter.deleted', 'Menghapus bab perpustakaan "'.$title.'"', $chapter);
        $chapter->delete();

        return redirect()
            ->route('admin.library.chapters.index', $subject)
            ->with('status', 'Bab "'.$title.'" beserta materi dan soalnya telah dihapus.');
    }

    public function publish(LibraryChapter $chapter): RedirectResponse
    {
        $chapter->update([
            'is_published' => ! $chapter->is_published,
            'is_customized' => true,
        ]);

        return back()->with('status', $chapter->is_published
            ? 'Bab "'.$chapter->title.'" dipublikasikan.'
            : 'Bab "'.$chapter->title.'" disembunyikan dari siswa.');
    }

    private function uniqueSlug(string $title, LibrarySubject $subject, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'bab';
        $slug = $base;
        $counter = 2;

        while (LibraryChapter::query()
            ->where('library_subject_id', $subject->id)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
