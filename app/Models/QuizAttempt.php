<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'quiz_id',
    'status',
    'question_count',
    'correct_count',
    'wrong_count',
    'unanswered_count',
    'score',
    'duration_seconds',
    'time_limit_seconds',
    'started_at',
    'completed_at',
])]
class QuizAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const MODE_TIMED = 'timed';

    public const MODE_UNTIMED = 'untimed';

    /**
     * Pilihan jumlah soal yang boleh dipilih siswa.
     *
     * @var list<int>
     */
    public const QUESTION_COUNTS = [5, 10, 15, 20];

    /**
     * @var array<string, string>
     */
    public const MODES = [
        self::MODE_TIMED => 'Dengan batas waktu',
        self::MODE_UNTIMED => 'Tanpa batas waktu',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Quiz, $this>
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * @return HasMany<QuizAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class)->orderBy('position');
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isTimed(): bool
    {
        return $this->time_limit_seconds !== null;
    }

    /**
     * Sisa waktu berdasarkan jam server (null untuk mode tanpa batas waktu).
     */
    public function remainingSeconds(?int $now = null): ?int
    {
        if (! $this->isTimed()) {
            return null;
        }

        $now ??= now()->getTimestamp();
        $elapsed = max(0, $now - $this->started_at->getTimestamp());

        return max(0, $this->time_limit_seconds - $elapsed);
    }

    public function deadlineTimestamp(): ?int
    {
        return $this->isTimed() ? $this->started_at->getTimestamp() + $this->time_limit_seconds : null;
    }

    public function accuracy(): int
    {
        return $this->question_count > 0 ? (int) round($this->correct_count / $this->question_count * 100) : 0;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'question_count' => 'integer',
            'correct_count' => 'integer',
            'wrong_count' => 'integer',
            'unanswered_count' => 'integer',
            'score' => 'integer',
            'duration_seconds' => 'integer',
            'time_limit_seconds' => 'integer',
        ];
    }
}
