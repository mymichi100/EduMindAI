<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'type',
    'title',
    'message',
    'url',
    'read_at',
    'is_dummy',
])]
class UserNotification extends Model
{
    public const TYPE_INFO = 'info';

    public const TYPE_MATERIAL = 'material';

    public const TYPE_QUIZ = 'quiz';

    public const TYPE_SCHEDULE = 'schedule';

    public const TYPE_REMINDER = 'study_reminder';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function markAsRead(): void
    {
        if ($this->isUnread()) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }

    public function icon(): string
    {
        return match ($this->type) {
            self::TYPE_MATERIAL => 'book-open',
            self::TYPE_QUIZ => 'list-checks',
            self::TYPE_SCHEDULE => 'calendar-days',
            self::TYPE_REMINDER => 'bell-ring',
            default => 'info',
        };
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'is_dummy' => 'boolean',
        ];
    }
}
