<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['study_subject_id', 'title', 'description', 'study_date', 'start_time', 'end_time'])]
class StudySchedule extends Model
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

    public function startTimeLabel(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    public function endTimeLabel(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }

    public function durationMinutes(): int
    {
        $date = $this->study_date->format('Y-m-d');
        $start = Carbon::parse($date.' '.$this->start_time);
        $end = Carbon::parse($date.' '.$this->end_time);

        return max(0, (int) $start->diffInMinutes($end));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'study_date' => 'date',
        ];
    }
}
