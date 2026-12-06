<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['quiz_id', 'type', 'body', 'explanation', 'position'])]
class Question extends Model
{
    public const TYPE_MULTIPLE_CHOICE = 'pilihan_ganda';

    public const TYPE_ESSAY = 'esai';

    /**
     * @var array<string, string>
     */
    public const TYPES = [
        self::TYPE_MULTIPLE_CHOICE => 'Pilihan ganda',
        self::TYPE_ESSAY => 'Esai',
    ];

    public function typeLabel(): string
    {
        return __(self::TYPES[$this->type] ?? ucfirst((string) $this->type));
    }

    /**
     * @return BelongsTo<Quiz, $this>
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * @return HasMany<QuestionOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('position');
    }

    /**
     * @return HasOne<QuestionOption, $this>
     */
    public function correctOption(): HasOne
    {
        return $this->hasOne(QuestionOption::class)->where('is_correct', true);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }
}
