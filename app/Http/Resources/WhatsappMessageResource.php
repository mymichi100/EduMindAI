<?php

namespace App\Http\Resources;

use App\Models\WhatsappMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin WhatsappMessage
 */
class WhatsappMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'direction' => $this->direction,
            'sender_type' => $this->sender_type,
            // Alias agar cocok dengan data demo frontend Agent 2.
            'from' => $this->sender_type,
            'at' => $this->created_at?->toIso8601String(),
            'admin_id' => $this->admin_id,
            'type' => $this->type,
            'body' => $this->body,
            'status' => $this->status,
            'error_code' => $this->error_code,
            'ai_tokens' => $this->ai_tokens,
            'sent_at' => $this->sent_at?->toIso8601String(),
            'delivered_at' => $this->delivered_at?->toIso8601String(),
            'read_at' => $this->read_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
