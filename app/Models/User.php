<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'avatar_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    /**
     * @return HasMany<StudySubject, $this>
     */
    public function studySubjects(): HasMany
    {
        return $this->hasMany(StudySubject::class);
    }

    /**
     * @return HasMany<StudySchedule, $this>
     */
    public function studySchedules(): HasMany
    {
        return $this->hasMany(StudySchedule::class);
    }

    /**
     * @return HasMany<StudyTask, $this>
     */
    public function studyTasks(): HasMany
    {
        return $this->hasMany(StudyTask::class);
    }

    /**
     * @return HasMany<StudyGoal, $this>
     */
    public function studyGoals(): HasMany
    {
        return $this->hasMany(StudyGoal::class);
    }

    /**
     * @return HasMany<StudySession, $this>
     */
    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }

    /**
     * @return HasMany<StudyProgress, $this>
     */
    public function studyProgressEntries(): HasMany
    {
        return $this->hasMany(StudyProgress::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
