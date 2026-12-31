<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'name',
    'slug',
    'description',
    'icon',
    'color',
    'sort_order',
    'is_published',
    'source_key',
    'content_version',
    'synced_at',
    'is_customized',
])]
class LibrarySubject extends Model
{
    /**
     * @return HasMany<LibraryChapter, $this>
     */
    public function chapters(): HasMany
    {
        return $this->hasMany(LibraryChapter::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasManyThrough<LibraryMaterial, LibraryChapter, $this>
     */
    public function materials(): HasManyThrough
    {
        return $this->hasManyThrough(LibraryMaterial::class, LibraryChapter::class);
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
