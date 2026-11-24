<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['study_subject_id', 'recorded_on', 'minutes_studied', 'tasks_completed', 'sessions_completed'])]
class StudyProgress extends Model
{
    protected $table = 'study_progress';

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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recorded_on' => 'date',
            'minutes_studied' => 'integer',
            'tasks_completed' => 'integer',
            'sessions_completed' => 'integer',
        ];
    }
}
