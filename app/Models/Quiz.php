<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['quiz_subject_id', 'quiz_topic_id', 'title', 'difficulty', 'description', 'seconds_per_question', 'is_active'])]
class Quiz extends Model
{
    public const DIFFICULTY_EASY = 'mudah';

    public const DIFFICULTY_MEDIUM = 'sedang';

    public const DIFFICULTY_HARD = 'sulit';

    /**
     * @var array<string, string>
     */
    public const DIFFICULTIES = [
        self::DIFFICULTY_EASY => 'Mudah',
        self::DIFFICULTY_MEDIUM => 'Sedang',
        self::DIFFICULTY_HARD => 'Sulit',
    ];

    /**
     * @return BelongsTo<QuizSubject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(QuizSubject::class, 'quiz_subject_id');
    }

    /**
     * @return BelongsTo<QuizTopic, $this>
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(QuizTopic::class, 'quiz_topic_id');
    }

    /**
     * @return HasMany<Question, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /**
     * @return HasMany<QuizAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function difficultyLabel(): string
    {
        return __(self::DIFFICULTIES[$this->difficulty] ?? ucfirst($this->difficulty));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'seconds_per_question' => 'integer',
        ];
    }
}
