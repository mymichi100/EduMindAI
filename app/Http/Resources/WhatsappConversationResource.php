<?php

namespace App\Http\Resources;

use App\Models\WhatsappConversation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin WhatsappConversation
 */
class WhatsappConversationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'contact' => $this->whenLoaded('contact', fn (): array => [
                'id' => $this->contact->id,
                'wa_id' => $this->contact->wa_id,
                // Alias agar cocok dengan data demo frontend Agent 2.
                'name' => $this->contact->displayName(),
                'profile_name' => $this->contact->profile_name,
                'display_name' => $this->contact->displayName(),
                'photo' => null,
                'blocked' => $this->contact->isBlocked(),
                'last_inbound_at' => $this->contact->last_inbound_at?->toIso8601String(),
            ]),
            'assigned_admin' => $this->whenLoaded('assignedAdmin', fn () => $this->assignedAdmin?->only(['id', 'name'])),
            'assigned' => $this->whenLoaded('assignedAdmin', fn () => $this->assignedAdmin?->name),
            'last_message_at' => $this->last_message_at?->toIso8601String(),
            'last_at' => $this->last_message_at?->toIso8601String(),
            'window_expires_at' => $this->window_expires_at?->toIso8601String(),
            'window_open' => $this->windowIsOpen(),
            'last_message_preview' => $this->last_message_preview,
            'last_message' => $this->last_message_preview,
            // Relasi latestMessage dimuat di daftar maupun detail.
            'last_from' => $this->whenLoaded('latestMessage', fn () => $this->latestMessage?->sender_type),
            'unread_for_admin' => $this->unread_for_admin,
            'unread' => $this->unread_for_admin,
            'ai_enabled' => false,
            'auto_replied_at' => $this->auto_replied_at?->toIso8601String(),
            'auto_reply_sent' => $this->hasAutoReplied(),
            'messages' => WhatsappMessageResource::collection($this->whenLoaded('messages')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
