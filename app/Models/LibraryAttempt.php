<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'library_chapter_id',
    'status',
    'question_count',
    'correct_count',
    'score',
    'question_ids',
    'responses',
    'details',
    'started_at',
    'completed_at',
    'duration_seconds',
])]
class LibraryAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<LibraryChapter, $this>
     */
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(LibraryChapter::class, 'library_chapter_id');
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'question_ids' => 'array',
            'responses' => 'array',
            'details' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'question_count' => 'integer',
            'correct_count' => 'integer',
            'score' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }
}
