<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'color'])]
class StudySubject extends Model
{
    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<StudySchedule, $this>
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(StudySchedule::class);
    }

    /**
     * @return HasMany<StudyTask, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(StudyTask::class);
    }

    /**
     * @return HasMany<StudyGoal, $this>
     */
    public function goals(): HasMany
    {
        return $this->hasMany(StudyGoal::class);
    }

    /**
     * @return HasMany<StudySession, $this>
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }

    /**
     * @return HasMany<StudyProgress, $this>
     */
    public function progressEntries(): HasMany
    {
        return $this->hasMany(StudyProgress::class);
    }
}
