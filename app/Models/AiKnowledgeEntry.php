<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'title',
    'slug',
    'keywords',
    'content',
    'source',
    'priority',
    'is_active',
    'created_by',
    'updated_by',
])]
class AiKnowledgeEntry extends Model
{
    /**
     * @return BelongsTo<AiKnowledgeCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(AiKnowledgeCategory::class, 'category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Entri yang boleh dipakai sebagai sumber jawaban AI.
     *
     * @param  Builder<AiKnowledgeEntry>  $query
     */
    public function scopeUsable(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(function (Builder $query): void {
                $query->whereNull('category_id')
                    ->orWhereHas('category', fn (Builder $category) => $category->where('is_active', true));
            });
    }

    /**
     * Kata kunci dalam bentuk daftar bersih.
     *
     * @return array<int, string>
     */
    public function keywordList(): array
    {
        return collect(preg_split('/[,;\n]+/u', (string) $this->keywords) ?: [])
            ->map(fn (string $keyword): string => trim($keyword))
            ->filter()
            ->values()
            ->all();
    }

    public static function makeSlug(string $title): string
    {
        return Str::limit(Str::slug($title), 160, '');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
