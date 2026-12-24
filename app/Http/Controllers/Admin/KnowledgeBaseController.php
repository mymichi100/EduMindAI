<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KnowledgeEntryRequest;
use App\Models\ActivityLog;
use App\Models\AiKnowledgeCategory;
use App\Models\AiKnowledgeEntry;
use App\Models\AiKnowledgeSearch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Admin mengelola sumber pengetahuan AI Assistant. Perubahan langsung dipakai
 * pada pertanyaan berikutnya; tidak ada pemindaian otomatis source code.
 */
class KnowledgeBaseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'category' => (string) $request->query('category', ''),
            'status' => (string) $request->query('status', ''),
        ];

        $entries = AiKnowledgeEntry::query()
            ->with(['category', 'author'])
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $term = '%'.addcslashes(mb_substr($filters['search'], 0, 80), '%_\\').'%';

                $query->where(function ($query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('content', 'like', $term)
                        ->orWhere('keywords', 'like', $term);
                });
            })
            ->when($filters['category'] !== '', fn ($query) => $query->where('category_id', (int) $filters['category']))
            ->when($filters['status'] === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($filters['status'] === 'nonaktif', fn ($query) => $query->where('is_active', false))
            ->orderByDesc('priority')
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ai-assistant.knowledge.index', [
            'entries' => $entries,
            'filters' => $filters,
            'categories' => AiKnowledgeCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
            'stats' => [
                'total' => AiKnowledgeEntry::query()->count(),
                'active' => AiKnowledgeEntry::query()->where('is_active', true)->count(),
                'categories' => AiKnowledgeCategory::query()->count(),
                'searches_30' => AiKnowledgeSearch::query()
                    ->where('created_at', '>=', now()->subDays(30))
                    ->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.ai-assistant.knowledge.form', [
            'entry' => new AiKnowledgeEntry(['is_active' => true, 'priority' => 0]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(KnowledgeEntryRequest $request): RedirectResponse
    {
        $entry = AiKnowledgeEntry::query()->create([
            'category_id' => $request->validated('category_id'),
            'title' => $request->validated('title'),
            'slug' => $this->uniqueSlug((string) $request->validated('title')),
            'keywords' => $request->validated('keywords'),
            'content' => $request->validated('content'),
            'source' => $request->validated('source'),
            'priority' => (int) $request->validated('priority', 0),
            'is_active' => $request->boolean('is_active'),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        ActivityLog::record(
            'ai.knowledge.created',
            'Menambah pengetahuan AI: '.$entry->title,
            $entry,
        );

        return redirect()
            ->route('admin.ai-assistant.knowledge.index')
            ->with('status', 'Pengetahuan "'.$entry->title.'" berhasil ditambahkan.');
    }

    public function edit(AiKnowledgeEntry $entry): View
    {
        return view('admin.ai-assistant.knowledge.form', [
            'entry' => $entry,
            'categories' => $this->categories(),
        ]);
    }

    public function update(KnowledgeEntryRequest $request, AiKnowledgeEntry $entry): RedirectResponse
    {
        $entry->update([
            'category_id' => $request->validated('category_id'),
            'title' => $request->validated('title'),
            'keywords' => $request->validated('keywords'),
            'content' => $request->validated('content'),
            'source' => $request->validated('source'),
            'priority' => (int) $request->validated('priority', 0),
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ]);

        ActivityLog::record(
            'ai.knowledge.updated',
            'Memperbarui pengetahuan AI: '.$entry->title,
            $entry,
        );

        return redirect()
            ->route('admin.ai-assistant.knowledge.index')
            ->with('status', 'Pengetahuan "'.$entry->title.'" berhasil diperbarui.');
    }

    public function destroy(AiKnowledgeEntry $entry): RedirectResponse
    {
        $title = $entry->title;
        $entry->delete();

        ActivityLog::record(
            'ai.knowledge.deleted',
            'Menghapus pengetahuan AI: '.$title,
        );

        return redirect()
            ->route('admin.ai-assistant.knowledge.index')
            ->with('status', 'Pengetahuan "'.$title.'" berhasil dihapus.');
    }

    /**
     * @return Collection<int, AiKnowledgeCategory>
     */
    private function categories()
    {
        return AiKnowledgeCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function uniqueSlug(string $title): string
    {
        $base = AiKnowledgeEntry::makeSlug($title);
        $base = $base !== '' ? $base : 'pengetahuan';
        $slug = $base;
        $counter = 2;

        while (AiKnowledgeEntry::query()->where('slug', $slug)->exists()) {
            $slug = Str::limit($base, 170, '').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
