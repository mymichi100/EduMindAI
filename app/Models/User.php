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

#[Fillable(['name', 'email', 'password', 'avatar_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        // Versi unik per file agar browser tidak memakai gambar lama setelah foto diganti.
        return route('profile.avatar.show', $this).'?v='.substr(md5($this->avatar_path), 0, 12);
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
     * @return HasMany<QuizAttempt, $this>
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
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
