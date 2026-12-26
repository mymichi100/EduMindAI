<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Support\UploadDisk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'quiz_subject_id',
    'created_by',
    'title',
    'slug',
    'description',
    'category',
    'material_category_id',
    'grade_level',
    'content',
    'document_path',
    'status',
])]
class LearningMaterial extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_DRAFT => 'Draf',
        self::STATUS_PUBLISHED => 'Terbit',
    ];

    /**
     * @var array<string, string>
     */
    public const GRADE_LEVELS = [
        'sd' => 'SD',
        'smp' => 'SMP',
        'sma' => 'SMA / SMK',
        'mahasiswa' => 'Mahasiswa',
        'umum' => 'Umum',
    ];

    /**
     * @return BelongsTo<QuizSubject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(QuizSubject::class, 'quiz_subject_id');
    }

    /**
     * @return BelongsTo<MaterialCategory, $this>
     */
    public function materialCategory(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'material_category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        return __(self::STATUSES[$this->status] ?? ucfirst((string) $this->status));
    }

    public function gradeLevelLabel(): string
    {
        return __(self::GRADE_LEVELS[$this->grade_level] ?? '—');
    }

    public function documentUrl(): ?string
    {
        return $this->document_path ? UploadDisk::disk()->url($this->document_path) : null;
    }
}
