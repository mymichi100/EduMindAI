<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Materi pembelajaran hasil generator AI milik satu siswa.
 */
#[Fillable([
    'user_id',
    'material_category_id',
    'title',
    'topic',
    'description',
    'grade_level',
    'class_level',
    'depth',
    'content',
    'status',
])]
class StudyMaterial extends Model
{
    public const DEPTH_BRIEF = 'ringkas';

    public const DEPTH_STANDARD = 'standar';

    public const DEPTH_DEEP = 'mendalam';

    /**
     * @var array<string, string>
     */
    public const DEPTHS = [
        self::DEPTH_BRIEF => 'Ringkas — inti materi saja',
        self::DEPTH_STANDARD => 'Standar — penjelasan seimbang',
        self::DEPTH_DEEP => 'Mendalam — pembahasan lengkap',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<MaterialCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'material_category_id');
    }

    public function depthLabel(): string
    {
        return __(self::DEPTHS[$this->depth] ?? ucfirst((string) $this->depth));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }
}
