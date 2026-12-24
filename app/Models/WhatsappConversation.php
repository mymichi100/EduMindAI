<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

#[Fillable([
    'contact_id',
    'status',
    'assigned_admin_id',
    'handoff_at',
    'handoff_reason',
    'last_message_at',
    'window_expires_at',
    'last_message_preview',
    'auto_replied_at',
    'unread_for_admin',
])]
class WhatsappConversation extends Model
{
    /**
     * Status lama saat AI Gemini masih membalas otomatis. Dipertahankan agar
     * data lama tetap terbaca, tetapi tidak lagi dipakai untuk percakapan baru.
     */
    public const STATUS_BOT = 'bot';

    /** Menunggu admin manusia mengambil alih. */
    public const STATUS_WAITING = 'menunggu_admin';

    /** Admin sedang menangani percakapan. */
    public const STATUS_HANDLED = 'ditangani';

    /** Percakapan selesai. */
    public const STATUS_CLOSED = 'selesai';

    /**
     * Status yang boleh dipilih dari dashboard. STATUS_BOT sengaja tidak
     * dimasukkan karena balasan AI Gemini sedang dinonaktifkan.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_WAITING => 'Menunggu Admin',
        self::STATUS_HANDLED => 'Sedang Ditangani',
        self::STATUS_CLOSED => 'Selesai',
    ];

    /**
     * Label untuk semua status, termasuk status lama.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        self::STATUS_BOT => 'Menunggu Admin',
        self::STATUS_WAITING => 'Menunggu Admin',
        self::STATUS_HANDLED => 'Sedang Ditangani',
        self::STATUS_CLOSED => 'Selesai',
    ];

    public const SERVICE_WINDOW_HOURS = 24;

    /**
     * @return BelongsTo<WhatsappContact, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(WhatsappContact::class, 'contact_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    /**
     * @return HasMany<WhatsappMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(WhatsappMessage::class, 'conversation_id');
    }

    /**
     * Pesan terakhir, dipakai daftar inbox tanpa memuat seluruh riwayat.
     *
     * @return HasOne<WhatsappMessage, $this>
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(WhatsappMessage::class, 'conversation_id')->latestOfMany();
    }

    /**
     * Percakapan yang belum ditutup.
     *
     * @param  Builder<WhatsappConversation>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->where('status', '!=', self::STATUS_CLOSED);
    }

    public function isBotActive(): bool
    {
        return $this->status === self::STATUS_BOT;
    }

    public function hasAutoReplied(): bool
    {
        return $this->auto_replied_at !== null;
    }

    /**
     * AI hanya boleh membalas bila percakapan masih dipegang bot.
     */
    public function aiMayReply(): bool
    {
        return $this->isBotActive() && $this->windowIsOpen();
    }

    public function windowIsOpen(): bool
    {
        return $this->window_expires_at !== null
            && $this->window_expires_at->isFuture();
    }

    public function extendServiceWindow(?Carbon $inboundAt = null): void
    {
        $this->window_expires_at = ($inboundAt ?? now())->copy()
            ->addHours(self::SERVICE_WINDOW_HOURS);
    }

    public function statusLabel(): string
    {
        return __(self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'handoff_at' => 'datetime',
            'window_expires_at' => 'datetime',
            'auto_replied_at' => 'datetime',
        ];
    }
}
