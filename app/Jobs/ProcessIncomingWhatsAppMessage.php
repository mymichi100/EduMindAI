<?php

namespace App\Jobs;

use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Models\WhatsappWebhookEvent;
use App\Services\WhatsApp\WhatsAppAutoReply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Pipeline pesan masuk: simpan kontak/percakapan/pesan secara idempoten,
 * perbarui jendela 24 jam, lalu kirim auto-reply sederhana satu kali.
 *
 * Gemini tidak dipanggil dari jalur WhatsApp ini. Semua pesan pelanggan
 * diteruskan ke antrean admin di dashboard CS.
 */
class ProcessIncomingWhatsAppMessage implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** Cegah dua job untuk wamid yang sama berjalan bersamaan. */
    public int $uniqueFor = 3600;

    /**
     * @param  array{wamid: string, from: string, type: string, body: string, profile_name: string, phone_number_id: string, timestamp: int|null, raw: array<string, mixed>}  $message
     */
    public function __construct(
        public array $message,
        public int $eventId,
    ) {}

    public function uniqueId(): string
    {
        return 'whatsapp-in-'.$this->message['wamid'];
    }

    public function handle(WhatsAppAutoReply $autoReply): void
    {
        $event = WhatsappWebhookEvent::query()->find($this->eventId);

        if ($event === null) {
            Log::warning('WhatsApp job dilewati: event webhook tidak ditemukan.', [
                'event_id' => $this->eventId,
                'wamid' => $this->message['wamid'] ?? null,
            ]);

            return;
        }

        if ($event->isProcessed()) {
            // Perbaiki keadaan inkonsisten: event ditandai selesai tapi pesan
            // masuknya belum tersimpan (mis. percobaan sebelumnya gagal sebagian).
            $alreadyStored = WhatsappMessage::query()
                ->where('wamid', $this->message['wamid'])
                ->where('direction', WhatsappMessage::DIRECTION_IN)
                ->exists();

            if ($alreadyStored) {
                return;
            }

            Log::warning('WhatsApp event diproses ulang karena pesan masuk belum tersimpan.', [
                'wamid' => $this->message['wamid'] ?? null,
                'event_id' => $event->id,
            ]);
        }

        try {
            $stored = $this->storeInbound();
        } catch (Throwable $exception) {
            $event->forceFill(['error' => mb_substr($exception->getMessage(), 0, 500)])->save();

            Log::error('WhatsApp gagal menyimpan pesan masuk.', [
                'wamid' => $this->message['wamid'] ?? null,
                'error' => $exception->getMessage(),
            ]);

            throw $exception;
        }

        // Duplikat wamid: tidak perlu diproses lagi.
        if ($stored === null) {
            $event->forceFill(['processed_at' => now()])->save();

            Log::info('WhatsApp pesan masuk duplikat dilewati.', [
                'wamid' => $this->message['wamid'] ?? null,
            ]);

            return;
        }

        [$conversation, $contact] = $stored;

        Log::info('WhatsApp pesan masuk tersimpan.', [
            'conversation_id' => $conversation->id,
            'contact' => $contact->wa_id,
            'wamid' => $this->message['wamid'] ?? null,
            'type' => $this->message['type'] ?? null,
        ]);

        if ($contact->isBlocked()) {
            Log::info('WhatsApp pesan dari kontak diblokir, tidak dibalas.', [
                'conversation_id' => $conversation->id,
                'contact' => $contact->wa_id,
            ]);

            $event->forceFill(['processed_at' => now()])->save();

            return;
        }

        // Auto-reply sederhana (tanpa Gemini). Service memakai penanda
        // auto_replied_at agar hanya terkirim sekali per sesi percakapan.
        $autoReply->sendOnce($conversation);

        $event->forceFill(['processed_at' => now(), 'error' => null])->save();
    }

    /**
     * @return array{0: WhatsappConversation, 1: WhatsappContact}|null
     */
    private function storeInbound(): ?array
    {
        return DB::transaction(function (): ?array {
            $payload = $this->message;
            $now = $payload['timestamp'] !== null
                ? now()->setTimestamp($payload['timestamp'])
                : now();

            $contact = WhatsappContact::query()->firstOrCreate(
                ['wa_id' => $payload['from']],
                [
                    'profile_name' => $payload['profile_name'] !== '' ? $payload['profile_name'] : null,
                    'last_inbound_at' => $now,
                    'opted_in_at' => $now,
                ],
            );

            $contact->forceFill([
                'profile_name' => $payload['profile_name'] !== ''
                    ? $payload['profile_name']
                    : $contact->profile_name,
                'last_inbound_at' => $now,
                'opted_in_at' => $contact->opted_in_at ?? $now,
            ])->save();

            $conversation = WhatsappConversation::query()->firstOrCreate(
                ['contact_id' => $contact->id],
                [
                    'status' => WhatsappConversation::STATUS_WAITING,
                    'last_message_at' => $now,
                ],
            );

            // Pesan baru dari pelanggan membuka kembali percakapan yang sudah
            // ditutup sebagai sesi baru, sehingga auto-reply boleh dikirim lagi.
            if ($conversation->status === WhatsappConversation::STATUS_CLOSED) {
                $conversation->status = WhatsappConversation::STATUS_WAITING;
                $conversation->assigned_admin_id = null;
                $conversation->unread_for_admin = 0;
                $conversation->auto_replied_at = null;
            }

            // Status lama dari masa AI Gemini dipetakan ke antrean admin.
            if ($conversation->status === WhatsappConversation::STATUS_BOT) {
                $conversation->status = WhatsappConversation::STATUS_WAITING;
            }

            $body = trim((string) $payload['body']);
            $preview = $body !== '' ? $body : '['.$payload['type'].']';

            $message = WhatsappMessage::query()->firstOrCreate(
                ['wamid' => $payload['wamid']],
                [
                    'conversation_id' => $conversation->id,
                    'direction' => WhatsappMessage::DIRECTION_IN,
                    'sender_type' => WhatsappMessage::SENDER_CONTACT,
                    'type' => $payload['type'],
                    'body' => $body !== '' ? $body : null,
                    'payload' => $payload['raw'],
                    'status' => WhatsappMessage::STATUS_RECEIVED,
                ],
            );

            if (! $message->wasRecentlyCreated) {
                return null;
            }

            $conversation->extendServiceWindow($now);
            $conversation->last_message_at = $now;
            $conversation->last_message_preview = Str::limit($preview, 200, '');
            $conversation->unread_for_admin = min(
                9999,
                (int) $conversation->unread_for_admin + 1,
            );
            $conversation->save();

            return [$conversation, $contact];
        });
    }
}
