<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['study_subject_id', 'title', 'description', 'type', 'period', 'target_value', 'current_value', 'unit', 'start_date', 'end_date'])]
class StudyGoal extends Model
{
    public const TYPE_DURATION = 'duration';

    public const TYPE_TASK = 'task';

    public const PERIOD_DAILY = 'harian';

    public const PERIOD_WEEKLY = 'mingguan';

    public const PERIOD_MONTHLY = 'bulanan';

    /**
     * @var array<string, string>
     */
    public const TYPES = [
        self::TYPE_DURATION => 'Durasi Belajar',
        self::TYPE_TASK => 'Penyelesaian Tugas',
    ];

    /**
     * @var array<string, string>
     */
    public const PERIODS = [
        self::PERIOD_DAILY => 'Harian',
        self::PERIOD_WEEKLY => 'Mingguan',
        self::PERIOD_MONTHLY => 'Bulanan',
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

    public function typeLabel(): string
    {
        return __(self::TYPES[$this->type] ?? self::TYPES[self::TYPE_DURATION]);
    }

    public function periodLabel(): string
    {
        return __(self::PERIODS[$this->period] ?? self::PERIODS[self::PERIOD_WEEKLY]);
    }

    /**
     * Unit stored with the goal, derived from its type.
     */
    public function unitForType(): string
    {
        return $this->type === self::TYPE_TASK ? __('tugas') : __('menit');
    }

    public function progressPercentage(): int
    {
        if ($this->target_value <= 0) {
            return 100;
        }

        return (int) min(100, round(($this->current_value / $this->target_value) * 100));
    }

    public function isComplete(): bool
    {
        return $this->current_value >= $this->target_value;
    }

    public function isActive(): bool
    {
        return ! $this->isComplete()
            && $this->start_date->lte(today())
            && $this->end_date->gte(today());
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_value' => 'integer',
            'current_value' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
}
