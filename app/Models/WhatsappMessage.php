<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'conversation_id',
    'wamid',
    'direction',
    'sender_type',
    'admin_id',
    'type',
    'body',
    'payload',
    'status',
    'error_code',
    'ai_tokens',
    'sent_at',
    'delivered_at',
    'read_at',
])]
class WhatsappMessage extends Model
{
    public const DIRECTION_IN = 'in';

    public const DIRECTION_OUT = 'out';

    public const SENDER_CONTACT = 'contact';

    public const SENDER_BOT = 'bot';

    public const SENDER_ADMIN = 'admin';

    public const SENDER_SYSTEM = 'system';

    public const STATUS_RECEIVED = 'received';

    public const STATUS_QUEUED = 'queued';

    public const STATUS_SENT = 'sent';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_READ = 'read';

    public const STATUS_FAILED = 'failed';

    /**
     * Update status dari Meta yang boleh menimpa status pesan.
     *
     * @var array<int, string>
     */
    public const TRACKED_STATUSES = [
        self::STATUS_SENT,
        self::STATUS_DELIVERED,
        self::STATUS_READ,
        self::STATUS_FAILED,
    ];

    /**
     * @return BelongsTo<WhatsappConversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(WhatsappConversation::class, 'conversation_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function isInbound(): bool
    {
        return $this->direction === self::DIRECTION_IN;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'read_at' => 'datetime',
        ];
    }
}
