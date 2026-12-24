<?php

namespace App\Jobs;

use App\Exceptions\AiServiceException;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Models\WhatsappWebhookEvent;
use App\Services\WhatsApp\CustomerServiceResponder;
use App\Services\WhatsApp\WhatsAppAutoReply;
use App\Services\WhatsApp\WhatsAppFormatter;
use App\Services\WhatsApp\WhatsAppMessenger;
use App\Support\AiAssistantSettings;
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
 * perbarui jendela 24 jam, lalu jawab dengan Gemini berdasarkan Knowledge Base
 * EduMindAI. Bila AI tidak yakin atau pelanggan meminta manusia, percakapan
 * dialihkan ke admin (status menunggu_admin) dan ditandai untuk inbox CS.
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

    public function handle(
        WhatsAppFormatter $formatter,
        WhatsAppMessenger $messenger,
        CustomerServiceResponder $responder,
        ?WhatsAppAutoReply $autoReply = null,
    ): void {
        $autoReply ??= app(WhatsAppAutoReply::class);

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

        $this->reply($conversation, $contact, $messenger, $responder, $autoReply);

        $event->forceFill(['processed_at' => now(), 'error' => null])->save();
    }

    private function reply(
        WhatsappConversation $conversation,
        WhatsappContact $contact,
        WhatsAppMessenger $messenger,
        CustomerServiceResponder $responder,
        WhatsAppAutoReply $autoReply,
    ): void {
        $conversation->refresh();

        // Admin sudah mengambil alih atau percakapan sudah selesai: AI diam.
        if (in_array($conversation->status, [
            WhatsappConversation::STATUS_HANDLED,
            WhatsappConversation::STATUS_CLOSED,
        ], true)) {
            Log::info('WhatsApp AI dilewati: percakapan ditangani admin atau selesai.', [
                'conversation_id' => $conversation->id,
                'status' => $conversation->status,
            ]);

            return;
        }

        // AI nonaktif: pakai auto-reply sederhana yang sudah ada.
        if (! $responder->aiEnabled()) {
            $autoReply->sendOnce($conversation);

            return;
        }

        // Sudah menunggu admin (mis. eskalasi sebelumnya): jangan memaksa AI
        // menjawab lagi sampai admin mengaktifkan AI kembali.
        if ($conversation->status === WhatsappConversation::STATUS_WAITING) {
            Log::info('WhatsApp AI dilewati: percakapan menunggu admin.', [
                'conversation_id' => $conversation->id,
            ]);

            return;
        }

        $type = (string) ($this->message['type'] ?? 'text');
        $body = trim((string) ($this->message['body'] ?? ''));

        if ($type !== 'text' || $body === '') {
            $messenger->queue($conversation, CustomerServiceResponder::MEDIA_MESSAGE, WhatsappMessage::SENDER_BOT);
            $this->escalate($conversation, $messenger, 'Pesan non-teks memerlukan pemeriksaan admin.');

            return;
        }

        if ($responder->shouldHandoff($body)) {
            $messenger->queue($conversation, CustomerServiceResponder::HANDOFF_MESSAGE, WhatsappMessage::SENDER_BOT);

            if ($card = $responder->contactCard()) {
                $messenger->queue($conversation, $card, WhatsappMessage::SENDER_BOT);
            }

            $this->escalate($conversation, $messenger, 'Pelanggan meminta bantuan admin.');

            return;
        }

        if ($responder->quotaExceeded($contact)) {
            $messenger->queue($conversation, CustomerServiceResponder::FALLBACK_MESSAGE, WhatsappMessage::SENDER_BOT);
            $this->escalate($conversation, $messenger, 'Kuota AI harian/per jam tercapai.');

            return;
        }

        try {
            $result = $responder->respond($conversation);
        } catch (AiServiceException $exception) {
            Log::warning('WhatsApp AI gagal menjawab, dialihkan ke admin.', [
                'conversation_id' => $conversation->id,
                'error' => $exception->getMessage(),
            ]);

            $messenger->queue($conversation, CustomerServiceResponder::FALLBACK_MESSAGE, WhatsappMessage::SENDER_BOT);
            $this->escalate($conversation, $messenger, 'Layanan AI gagal merespons.');

            return;
        }

        if ($result['escalated']) {
            $messenger->queue($conversation, $result['content'], WhatsappMessage::SENDER_BOT);
            $this->escalate($conversation, $messenger, (string) ($result['reason'] ?? 'AI mengalihkan ke admin.'));

            return;
        }

        $messenger->queue($conversation, $result['content'], WhatsappMessage::SENDER_BOT);

        $conversation->forceFill([
            'status' => WhatsappConversation::STATUS_BOT,
            'handoff_at' => null,
            'handoff_reason' => null,
        ])->save();

        $responder->recordReply($contact);

        Log::info('WhatsApp AI menjawab berdasarkan Knowledge Base.', [
            'conversation_id' => $conversation->id,
            'confidence' => $result['confidence'],
        ]);
    }

    /**
     * Tandai percakapan menunggu admin dan simpan alasan pengalihan agar
     * terlihat di inbox CS.
     */
    private function escalate(
        WhatsappConversation $conversation,
        WhatsAppMessenger $messenger,
        string $reason,
    ): void {
        $conversation->forceFill([
            'status' => WhatsappConversation::STATUS_WAITING,
            'handoff_at' => now(),
            'handoff_reason' => mb_substr($reason, 0, 255),
            'assigned_admin_id' => null,
        ])->save();

        $messenger->recordSystemNote(
            $conversation,
            'Percakapan dialihkan ke admin: '.$reason,
        );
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

            $aiActive = AiAssistantSettings::enabled();

            $conversation = WhatsappConversation::query()->firstOrCreate(
                ['contact_id' => $contact->id],
                [
                    'status' => $aiActive
                        ? WhatsappConversation::STATUS_BOT
                        : WhatsappConversation::STATUS_WAITING,
                    'last_message_at' => $now,
                ],
            );

            // Pesan baru dari pelanggan membuka kembali percakapan yang sudah
            // ditutup sebagai sesi baru.
            if ($conversation->status === WhatsappConversation::STATUS_CLOSED) {
                $conversation->status = $aiActive
                    ? WhatsappConversation::STATUS_BOT
                    : WhatsappConversation::STATUS_WAITING;
                $conversation->assigned_admin_id = null;
                $conversation->unread_for_admin = 0;
                $conversation->auto_replied_at = null;
                $conversation->handoff_at = null;
                $conversation->handoff_reason = null;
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
