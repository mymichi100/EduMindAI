<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'library_subject_id',
    'title',
    'slug',
    'description',
    'sort_order',
    'is_published',
    'source_key',
    'content_version',
    'synced_at',
    'is_customized',
])]
class LibraryChapter extends Model
{
    /**
     * @return BelongsTo<LibrarySubject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(LibrarySubject::class, 'library_subject_id');
    }

    /**
     * @return HasMany<LibraryMaterial, $this>
     */
    public function materials(): HasMany
    {
        return $this->hasMany(LibraryMaterial::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<LibraryQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(LibraryQuestion::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<LibraryAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(LibraryAttempt::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_customized' => 'boolean',
            'sort_order' => 'integer',
            'content_version' => 'integer',
            'synced_at' => 'datetime',
        ];
    }
}
