<?php

namespace App\Services;

use App\Models\AiKnowledgeEntry;
use App\Models\AiKnowledgeSearch;
use App\Support\AiAssistantSettings;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Pencarian Retrieval-Augmented Generation (RAG) tahap awal untuk Knowledge
 * Base EduMindAI.
 *
 * Tahap ini memakai pencarian berbasis kata kunci dengan pembobotan: judul
 * paling kuat, lalu kata kunci, lalu isi. Struktur hasilnya sengaja dibuat
 * agar penggantian ke embeddings hanya perlu mengubah kelas ini.
 */
class KnowledgeBaseService
{
    private const MAX_QUERY_LENGTH = 500;

    private const MAX_CONTEXT_CHARACTERS = 8000;

    private const MAX_ENTRY_CHARACTERS = 1600;

    /**
     * Kata umum yang tidak membantu pencarian.
     *
     * @var array<int, string>
     */
    private const STOPWORDS = [
        'yang', 'untuk', 'dengan', 'dan', 'atau', 'apa', 'itu', 'ini', 'saya', 'aku',
        'kamu', 'anda', 'bagaimana', 'gimana', 'cara', 'adalah', 'di', 'ke', 'dari',
        'pada', 'bisa', 'tidak', 'nggak', 'ya', 'kah', 'nya', 'agar', 'dalam', 'akan',
        'ada', 'mau', 'ingin', 'tolong', 'halo', 'hai', 'min', 'kak', 'dong', 'sih',
        'kok', 'juga', 'sudah', 'belum', 'kalau', 'jika', 'saja', 'lebih', 'paling',
    ];

    /**
     * @return array{entries: Collection<int, AiKnowledgeEntry>, confidence: int}
     */
    public function search(string $query, int $limit = 5): array
    {
        $empty = ['entries' => collect(), 'confidence' => 0];

        if (! AiAssistantSettings::knowledgeEnabled()) {
            return $empty;
        }

        $keywords = $this->tokenize($query);

        if ($keywords === []) {
            return $empty;
        }

        // Ambil hanya kolom yang dipakai pencarian (isi entri tetap dibutuhkan
        // untuk skor kata kunci), lalu muat relasi kategori hanya untuk entri
        // teratas yang akhirnya dikirim ke model.
        $entries = AiKnowledgeEntry::query()
            ->usable()
            ->orderByDesc('priority')
            ->limit(500)
            ->get(['id', 'category_id', 'title', 'keywords', 'content', 'priority']);

        if ($entries->isEmpty()) {
            return $empty;
        }

        $scored = $entries->map(function (AiKnowledgeEntry $entry) use ($keywords): array {
            $title = mb_strtolower($entry->title);
            $keywordText = mb_strtolower((string) $entry->keywords);
            $content = mb_strtolower($entry->content);
            $score = 0;
            $matched = [];

            foreach ($keywords as $keyword) {
                $hits = 0;
                $hits += mb_substr_count($title, $keyword) * 6;
                $hits += mb_substr_count($keywordText, $keyword) * 4;
                $hits += mb_substr_count($content, $keyword);

                if ($hits > 0) {
                    $matched[] = $keyword;
                    $score += $hits;
                }
            }

            return [
                'entry' => $entry,
                'score' => $score,
                'matched' => count($matched),
            ];
        })->filter(fn (array $row): bool => $row['score'] > 0)
            ->sortByDesc('score')
            ->values();

        if ($scored->isEmpty()) {
            return $empty;
        }

        $best = $scored->first();
        $confidence = (int) round(($best['matched'] / max(1, count($keywords))) * 100);

        $top = new EloquentCollection($scored->take($limit)->pluck('entry')->values()->all());
        $top->load('category');

        return [
            'entries' => $top,
            'confidence' => max(0, min(100, $confidence)),
        ];
    }

    /**
     * Konteks yang dikirim ke Gemini. Hanya entri aktif yang dipakai.
     *
     * @param  Collection<int, AiKnowledgeEntry>|array<int, AiKnowledgeEntry>  $entries
     */
    public function context(iterable $entries): string
    {
        $blocks = [];
        $budget = self::MAX_CONTEXT_CHARACTERS;
        $index = 1;

        foreach ($entries as $entry) {
            if ($budget <= 0) {
                break;
            }

            $category = $entry->category?->name ?? 'Umum';
            $content = trim((string) $entry->content);
            $content = mb_strimwidth($content, 0, min(self::MAX_ENTRY_CHARACTERS, $budget), '…');

            $block = 'Sumber '.$index.' — '.$entry->title.' ('.$category.")\n".$content;

            $blocks[] = $block;
            $budget -= mb_strlen($block);
            $index++;
        }

        return implode("\n\n", $blocks);
    }

    public function hasEntries(): bool
    {
        return AiKnowledgeEntry::query()->usable()->exists();
    }

    /**
     * Catat pencarian agar admin bisa mengevaluasi kualitas Knowledge Base.
     * Kegagalan pencatatan tidak boleh mengganggu jawaban pelanggan.
     *
     * @param  array{entries: Collection<int, AiKnowledgeEntry>, confidence: int}  $result
     */
    public function logSearch(
        string $channel,
        string $query,
        array $result,
        bool $answered,
        bool $escalated,
    ): void {
        try {
            AiKnowledgeSearch::query()->create([
                'channel' => mb_substr($channel, 0, 20),
                'query' => mb_substr($query, 0, 2000),
                'matched_entry_ids' => $result['entries']->pluck('id')->all(),
                'top_score' => $result['confidence'],
                'answered' => $answered,
                'escalated' => $escalated,
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * @return array<int, string>
     */
    private function tokenize(string $query): array
    {
        $query = mb_strtolower(mb_substr(trim($query), 0, self::MAX_QUERY_LENGTH));
        $parts = preg_split('/[^\p{L}\p{N}]+/u', $query) ?: [];

        return collect($parts)
            ->map(fn (string $token): string => trim($token))
            ->filter(fn (string $token): bool => mb_strlen($token) >= 3 && ! in_array($token, self::STOPWORDS, true))
            ->unique()
            ->take(20)
            ->values()
            ->all();
    }
}
