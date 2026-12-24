<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\AiServiceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LearningMaterialRequest;
use App\Models\ActivityLog;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\UserNotification;
use App\Services\MaterialAiService;
use App\Services\NotificationService;
use App\Support\LibraryContentForm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Menu Materi Belajar terpadu di Admin Panel. Mengelola library_materials
 * (sumber data yang sama dengan halaman Materi Belajar siswa) dengan bantuan
 * opsional dari AI saat membuat atau mengedit materi.
 */
class LearningMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'mapel' => ['nullable', 'string', 'max:110'],
        ]);

        $search = trim((string) ($filters['q'] ?? ''));
        $term = '%'.addcslashes($search, '%_\\').'%';

        $materials = LibraryMaterial::query()
            ->with(['chapter.subject'])
            ->when($search !== '', fn (Builder $query) => $query->where(
                fn (Builder $inner) => $inner
                    ->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('content', 'like', $term)
                    ->orWhereHas('chapter', fn (Builder $chapter) => $chapter
                        ->where('title', 'like', $term)
                        ->orWhereHas('subject', fn (Builder $subject) => $subject->where('name', 'like', $term))),
            ))
            ->when(
                filled($filters['mapel'] ?? null),
                fn (Builder $query) => $query->whereHas('chapter.subject', fn (Builder $subject) => $subject->where('slug', $filters['mapel'])),
            )
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.learning.index', [
            'materials' => $materials,
            'subjects' => LibrarySubject::query()->orderBy('sort_order')->orderBy('name')->get(),
            'filters' => $filters,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.learning.form', [
            'material' => new LibraryMaterial(['is_published' => true]),
            'form' => LibraryContentForm::toForm([]),
            'subjects' => $this->subjects(),
            'mode' => 'create',
            'currentSubjectId' => null,
            'currentChapterTitle' => '',
        ]);
    }

    public function store(LearningMaterialRequest $request, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validated();
        $subject = $this->resolveSubject($data);
        $chapter = $this->resolveChapter($subject, (string) ($data['chapter_title'] ?? ''));

        $material = LibraryMaterial::query()->create([
            'library_chapter_id' => $chapter->id,
            'title' => $data['title'],
            'slug' => $this->uniqueMaterialSlug($chapter, $data['title']),
            'description' => $data['description'] ?? null,
            'content' => LibraryContentForm::fromRequest($data),
            'image_path' => $request->hasFile('image') ? $request->file('image')->store('library', 'public') : null,
            'sort_order' => (int) ($data['sort_order'] ?? ((int) $chapter->materials()->max('sort_order') + 1)),
            'is_published' => $request->boolean('is_published'),
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);

        ActivityLog::record('learning.material.created', 'Menambah materi belajar "'.$material->title.'"', $material);

        if ($material->is_published) {
            $notifications->sendToActiveStudents(
                UserNotification::TYPE_MATERIAL,
                'Materi baru tersedia',
                'Materi "'.$material->title.'" sudah dapat dipelajari.',
                route('library.material', $material, false),
            );
        }

        return redirect()
            ->route('admin.learning.index')
            ->with('status', 'Materi "'.$material->title.'" berhasil ditambahkan.');
    }

    public function edit(LibraryMaterial $material): View
    {
        $material->loadMissing('chapter.subject');

        return view('admin.learning.form', [
            'material' => $material,
            'form' => LibraryContentForm::toForm($material->content),
            'subjects' => $this->subjects(),
            'mode' => 'edit',
            'currentSubjectId' => $material->chapter?->library_subject_id,
            'currentChapterTitle' => $material->chapter?->title ?? '',
        ]);
    }

    public function update(LearningMaterialRequest $request, LibraryMaterial $material, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validated();
        $material->loadMissing('chapter.subject');
        $wasPublished = (bool) $material->is_published;

        $subject = $this->resolveSubject($data, $material);
        $chapter = $this->resolveChapter($subject, (string) ($data['chapter_title'] ?? ''), $material->chapter);
        $chapterChanged = $material->library_chapter_id !== $chapter->id;

        $attributes = [
            'library_chapter_id' => $chapter->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'content' => LibraryContentForm::fromRequest($data),
            'is_published' => $request->boolean('is_published'),
            'is_customized' => true,
        ];

        if (filled($data['sort_order'] ?? null)) {
            $attributes['sort_order'] = (int) $data['sort_order'];
        }

        if ($chapterChanged || $material->title !== $data['title']) {
            $attributes['slug'] = $this->uniqueMaterialSlug($chapter, $data['title'], $material->id);
        }

        if ($request->hasFile('image')) {
            if ($material->image_path) {
                Storage::disk('public')->delete($material->image_path);
            }

            $attributes['image_path'] = $request->file('image')->store('library', 'public');
        }

        $material->update($attributes);

        ActivityLog::record('learning.material.updated', 'Memperbarui materi belajar "'.$material->title.'"', $material);

        if (! $wasPublished && $material->is_published) {
            $notifications->sendToActiveStudents(
                UserNotification::TYPE_MATERIAL,
                'Materi baru tersedia',
                'Materi "'.$material->title.'" sudah dapat dipelajari.',
                route('library.material', $material, false),
            );
        }

        return redirect()
            ->route('admin.learning.index')
            ->with('status', 'Materi "'.$material->title.'" berhasil diperbarui.');
    }

    public function destroy(LibraryMaterial $material): RedirectResponse
    {
        $title = $material->title;

        if ($material->image_path) {
            Storage::disk('public')->delete($material->image_path);
        }

        ActivityLog::record('learning.material.deleted', 'Menghapus materi belajar "'.$title.'"', $material);
        $material->delete();

        return redirect()
            ->route('admin.learning.index')
            ->with('status', 'Materi "'.$title.'" telah dihapus.');
    }

    public function aiDraft(Request $request, MaterialAiService $ai): JsonResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'topic' => ['required', 'string', 'min:3', 'max:180'],
            'category' => ['nullable', 'string', 'max:100'],
            'context' => ['nullable', 'string', 'max:20000'],
        ], [
            'topic.required' => 'Tulis topik materi terlebih dahulu.',
            'topic.min' => 'Topik materi minimal 3 karakter.',
        ]);

        try {
            $draft = $ai->draftLibraryMaterial([
                'topic' => trim($data['topic']),
                'category' => $data['category'] ?? null,
                'context' => $data['context'] ?? null,
            ]);
        } catch (AiServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        return response()->json([
            'title' => $draft['title'],
            'description' => $draft['description'],
            'fields' => LibraryContentForm::toForm($draft['content']),
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, LibrarySubject>
     */
    private function subjects()
    {
        return LibrarySubject::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveSubject(array $data, ?LibraryMaterial $material = null): LibrarySubject
    {
        $newCategory = trim((string) ($data['new_category'] ?? ''));

        if ($newCategory !== '') {
            return $this->findOrCreateSubject($newCategory);
        }

        if (filled($data['subject_id'] ?? null)) {
            return LibrarySubject::query()->findOrFail($data['subject_id']);
        }

        if ($material?->chapter?->subject !== null) {
            return $material->chapter->subject;
        }

        abort(422, 'Kategori materi wajib dipilih.');
    }

    private function findOrCreateSubject(string $name): LibrarySubject
    {
        $slug = Str::slug($name) ?: 'materi-umum';

        $existing = LibrarySubject::query()
            ->where('slug', $slug)
            ->orWhere('name', $name)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return LibrarySubject::query()->create([
            'name' => mb_substr($name, 0, 100),
            'slug' => $this->uniqueSubjectSlug($slug),
            'description' => 'Kumpulan materi '.$name.' untuk siswa.',
            'icon' => 'book-open',
            'color' => 'brand',
            'sort_order' => (int) LibrarySubject::query()->max('sort_order') + 1,
            'is_published' => true,
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);
    }

    private function resolveChapter(LibrarySubject $subject, string $title, ?LibraryChapter $current = null): LibraryChapter
    {
        $title = trim($title) ?: 'Materi Umum';

        if ($current !== null
            && $current->library_subject_id === $subject->id
            && strcasecmp($current->title, $title) === 0) {
            return $current;
        }

        $slug = Str::slug($title) ?: 'materi-umum';

        $existing = LibraryChapter::query()
            ->where('library_subject_id', $subject->id)
            ->where('slug', $slug)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return LibraryChapter::query()->create([
            'library_subject_id' => $subject->id,
            'title' => mb_substr($title, 0, 180),
            'slug' => $this->uniqueChapterSlug($subject, $slug),
            'description' => null,
            'sort_order' => (int) $subject->chapters()->max('sort_order') + 1,
            'is_published' => true,
            'source_key' => null,
            'content_version' => 1,
            'is_customized' => true,
        ]);
    }

    private function uniqueSubjectSlug(string $base): string
    {
        $slug = $base;
        $counter = 2;

        while (LibrarySubject::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    private function uniqueChapterSlug(LibrarySubject $subject, string $base): string
    {
        $slug = $base;
        $counter = 2;

        while (LibraryChapter::query()
            ->where('library_subject_id', $subject->id)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    private function uniqueMaterialSlug(LibraryChapter $chapter, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'materi';
        $slug = $base;
        $counter = 2;

        while (LibraryMaterial::query()
            ->where('library_chapter_id', $chapter->id)
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
