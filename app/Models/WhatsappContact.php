<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['wa_id', 'bsuid', 'profile_name', 'user_id', 'last_inbound_at', 'opted_in_at', 'blocked_at'])]
class WhatsappContact extends Model
{
    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<WhatsappConversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(WhatsappConversation::class, 'contact_id');
    }

    public function isBlocked(): bool
    {
        return $this->blocked_at !== null;
    }

    public function displayName(): string
    {
        return $this->profile_name !== null && trim($this->profile_name) !== ''
            ? $this->profile_name
            : $this->wa_id;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_inbound_at' => 'datetime',
            'opted_in_at' => 'datetime',
            'blocked_at' => 'datetime',
        ];
    }
}
