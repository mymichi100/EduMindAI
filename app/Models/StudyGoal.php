<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['study_subject_id', 'title', 'description', 'target_value', 'current_value', 'unit', 'start_date', 'end_date'])]
class StudyGoal extends Model
{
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
