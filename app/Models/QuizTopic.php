<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['quiz_subject_id', 'name', 'description', 'sort_order'])]
class QuizTopic extends Model
{
    /**
     * @return BelongsTo<QuizSubject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(QuizSubject::class, 'quiz_subject_id');
    }

    /**
     * @return HasMany<Quiz, $this>
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
