<?php

namespace App\Services\WhatsApp;

use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use Illuminate\Support\Facades\Log;

/**
 * Mengirim balasan otomatis sederhana satu kali per sesi percakapan.
 *
 * Tidak ada panggilan ke Gemini di sini. Penanda `auto_replied_at` di tabel
 * whatsapp_conversations mencegah balasan yang sama dikirim berulang saat
 * pelanggan mengirim banyak pesan atau saat Meta mengulang webhook.
 */
class WhatsAppAutoReply
{
    public function __construct(private readonly WhatsAppMessenger $messenger) {}

    public function enabled(): bool
    {
        return (bool) config('services.whatsapp.auto_reply_enabled', true);
    }

    public function message(): string
    {
        return (string) config('services.whatsapp.auto_reply_message', '');
    }

    /**
     * Kirim auto-reply bila percakapan belum pernah menerimanya pada sesi ini.
     *
     * Klaim penanda dilakukan dengan UPDATE bersyarat agar dua job yang berjalan
     * hampir bersamaan tidak mengirim dua balasan otomatis.
     */
    public function sendOnce(WhatsappConversation $conversation): ?WhatsappMessage
    {
        if (! $this->enabled()) {
            return null;
        }

        $conversation->refresh();

        // Admin sudah menangani atau percakapan sudah ditutup: jangan ganggu.
        if (in_array($conversation->status, [
            WhatsappConversation::STATUS_HANDLED,
            WhatsappConversation::STATUS_CLOSED,
        ], true)) {
            return null;
        }

        if ($conversation->auto_replied_at !== null) {
            return null;
        }

        // Kompatibilitas data lama: percakapan yang sudah punya balasan bot
        // sebelum fitur penanda ini ada tidak perlu dibalas lagi.
        $alreadyReplied = $conversation->messages()
            ->where('direction', WhatsappMessage::DIRECTION_OUT)
            ->where('sender_type', WhatsappMessage::SENDER_BOT)
            ->exists();

        if ($alreadyReplied) {
            $conversation->forceFill(['auto_replied_at' => now()])->save();

            return null;
        }

        $claimed = WhatsappConversation::query()
            ->whereKey($conversation->getKey())
            ->whereNull('auto_replied_at')
            ->update([
                'auto_replied_at' => now(),
                'updated_at' => now(),
            ]);

        if ($claimed === 0) {
            return null;
        }

        $conversation->refresh();

        $messages = $this->messenger->queue(
            $conversation,
            $this->message(),
            WhatsappMessage::SENDER_BOT,
        );

        Log::info('WhatsApp auto-reply diantrikan.', [
            'conversation_id' => $conversation->id,
            'contact_id' => $conversation->contact_id,
            'message_ids' => $messages->pluck('id')->all(),
        ]);

        return $messages->first();
    }
}
