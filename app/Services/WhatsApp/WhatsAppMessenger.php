<?php

namespace App\Services\WhatsApp;

use App\Jobs\SendWhatsAppMessage;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use Illuminate\Support\Collection;

/**
 * Menyimpan pesan keluar ke database lalu mengantrekannya untuk dikirim ke
 * WhatsApp. Dipakai oleh job balasan AI maupun API admin.
 */
class WhatsAppMessenger
{
    public function __construct(private readonly WhatsAppFormatter $formatter) {}

    /**
     * @return Collection<int, WhatsappMessage>
     */
    public function queue(
        WhatsappConversation $conversation,
        string $body,
        string $senderType = WhatsappMessage::SENDER_BOT,
        ?int $adminId = null,
    ): Collection {
        $chunks = $this->formatter->split($this->formatter->format($body));

        $messages = collect($chunks)->map(function (string $chunk) use ($conversation, $senderType, $adminId): WhatsappMessage {
            $message = $conversation->messages()->create([
                'direction' => WhatsappMessage::DIRECTION_OUT,
                'sender_type' => $senderType,
                'admin_id' => $adminId,
                'type' => 'text',
                'body' => $chunk,
                'status' => WhatsappMessage::STATUS_QUEUED,
            ]);

            SendWhatsAppMessage::dispatch($message->id);

            return $message;
        });

        $last = $messages->last();

        if ($last !== null) {
            $conversation->forceFill([
                'last_message_at' => now(),
                'last_message_preview' => $this->formatter->preview((string) $last->body),
            ])->save();
        }

        return $messages;
    }

    /**
     * Catatan internal (tidak dikirim ke pelanggan).
     */
    public function recordSystemNote(WhatsappConversation $conversation, string $body): WhatsappMessage
    {
        return $conversation->messages()->create([
            'direction' => WhatsappMessage::DIRECTION_OUT,
            'sender_type' => WhatsappMessage::SENDER_SYSTEM,
            'type' => 'system',
            'body' => $body,
            'status' => WhatsappMessage::STATUS_SENT,
            'sent_at' => now(),
        ]);
    }
}
