<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['study_subject_id', 'type', 'duration_minutes', 'started_at', 'ended_at', 'notes'])]
class StudySession extends Model
{
    public const TYPE_FOCUS = 'focus';

    public const TYPE_BREAK = 'break';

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

    public function startTimeLabel(): string
    {
        return $this->started_at->format('H:i');
    }

    public function endTimeLabel(): string
    {
        return $this->ended_at ? $this->ended_at->format('H:i') : '—';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }
}
