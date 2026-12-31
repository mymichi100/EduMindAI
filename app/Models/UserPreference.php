<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'theme',
    'notify_study',
    'notify_schedule',
    'notify_activity',
    'learning_subjects',
    'learning_level',
    'learning_difficulty',
    'explanation_style',
    'reminder_enabled',
    'reminder_time',
    'reminder_days',
    'reminder_timezone',
    'reminder_last_sent_on',
])]
class UserPreference extends Model
{
    public const THEMES = ['light', 'dark', 'system'];

    public const SUBJECTS = [
        'Matematika',
        'Fisika',
        'Kimia',
        'Biologi',
        'Bahasa Inggris',
        'Bahasa Indonesia',
        'Sejarah',
        'Ekonomi',
        'Informatika',
    ];

    public const LEVELS = ['sd', 'smp', 'sma', 'mahasiswa', 'umum'];

    public const DIFFICULTIES = ['mudah', 'sedang', 'sulit'];

    /**
     * Preferensi gaya penjelasan AI Assistant.
     *
     * @var array<string, string>
     */
    public const EXPLANATION_STYLES = [
        'langkah' => 'Langkah demi langkah',
        'ringkas' => 'Ringkas dan langsung ke inti',
        'analogi' => 'Analogi dan contoh sehari-hari',
        'mendalam' => 'Mendalam dan rinci',
    ];

    public const DEFAULT_EXPLANATION_STYLE = 'langkah';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'theme' => 'dark',
            'notify_study' => false,
            'notify_schedule' => false,
            'notify_activity' => false,
            'learning_subjects' => [],
            'learning_level' => '',
            'learning_difficulty' => 'sedang',
            'explanation_style' => self::DEFAULT_EXPLANATION_STYLE,
            'reminder_enabled' => false,
            'reminder_time' => null,
            'reminder_days' => [],
            'reminder_timezone' => 'Asia/Jakarta',
            'reminder_last_sent_on' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toSettingsArray(): array
    {
        return [
            'theme' => in_array($this->theme, self::THEMES, true) ? $this->theme : 'dark',
            'notify_study' => (bool) $this->notify_study,
            'notify_schedule' => (bool) $this->notify_schedule,
            'notify_activity' => (bool) $this->notify_activity,
            'learning_subjects' => array_values(array_intersect((array) ($this->learning_subjects ?? []), self::SUBJECTS)),
            'learning_level' => in_array($this->learning_level, self::LEVELS, true) ? $this->learning_level : '',
            'learning_difficulty' => in_array($this->learning_difficulty, self::DIFFICULTIES, true) ? $this->learning_difficulty : 'sedang',
            'explanation_style' => array_key_exists((string) $this->explanation_style, self::EXPLANATION_STYLES)
                ? $this->explanation_style
                : self::DEFAULT_EXPLANATION_STYLE,
            'reminder_enabled' => (bool) $this->reminder_enabled,
            'reminder_time' => $this->reminder_time ? substr((string) $this->reminder_time, 0, 5) : null,
            'reminder_days' => array_values(array_map('intval', array_intersect((array) ($this->reminder_days ?? []), [1, 2, 3, 4, 5, 6, 7]))),
            'reminder_timezone' => $this->reminder_timezone ?: 'Asia/Jakarta',
            'reminder_last_sent_on' => $this->reminder_last_sent_on?->toDateString(),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'notify_study' => 'boolean',
            'notify_schedule' => 'boolean',
            'notify_activity' => 'boolean',
            'learning_subjects' => 'array',
            'reminder_enabled' => 'boolean',
            'reminder_days' => 'array',
            'reminder_last_sent_on' => 'date',
        ];
    }
}
