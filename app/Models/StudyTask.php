<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['study_subject_id', 'title', 'description', 'assigned_date', 'due_date', 'priority', 'status', 'completed_at'])]
class StudyTask extends Model
{
    public const PRIORITY_LOW = 'low';

    public const PRIORITY_MEDIUM = 'medium';

    public const PRIORITY_HIGH = 'high';

    public const STATUS_TODO = 'todo';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_DONE = 'done';

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_TODO => 'Belum Dikerjakan',
        self::STATUS_IN_PROGRESS => 'Sedang Dikerjakan',
        self::STATUS_DONE => 'Selesai',
    ];

    /**
     * @var array<string, string>
     */
    public const PRIORITIES = [
        self::PRIORITY_LOW => 'Rendah',
        self::PRIORITY_MEDIUM => 'Sedang',
        self::PRIORITY_HIGH => 'Tinggi',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<StudySubject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(StudySubject::class, 'study_subject_id');
    }

    public function isDone(): bool
    {
        return $this->status === self::STATUS_DONE;
    }

    public function statusLabel(): string
    {
        return __(match ($this->status) {
            self::STATUS_IN_PROGRESS => 'Sedang Dikerjakan',
            self::STATUS_DONE => 'Selesai',
            default => 'Belum Dikerjakan',
        });
    }

    public function priorityLabel(): string
    {
        return __(match ($this->priority) {
            self::PRIORITY_HIGH => 'Tinggi',
            self::PRIORITY_LOW => 'Rendah',
            default => 'Sedang',
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }
}
