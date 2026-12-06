<?php

namespace App\Jobs;

use App\Exceptions\WhatsAppApiException;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Mengirim satu pesan keluar ke WhatsApp lalu menyimpan wamid/status.
 * Retry hanya untuk error jaringan, 429, dan 5xx.
 */
class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [5, 30];

    public function __construct(public int $messageId) {}

    public function handle(WhatsAppClient $client): void
    {
        $message = WhatsappMessage::query()
            ->with('conversation.contact')
            ->find($this->messageId);

        if ($message === null || $message->sender_type === WhatsappMessage::SENDER_SYSTEM) {
            return;
        }

        if (in_array($message->status, [
            WhatsappMessage::STATUS_SENT,
            WhatsappMessage::STATUS_DELIVERED,
            WhatsappMessage::STATUS_READ,
        ], true)) {
            return;
        }

        $waId = $message->conversation?->contact?->wa_id;

        if ($waId === null) {
            Log::warning('WhatsApp gagal mengirim pesan keluar: kontak tidak ditemukan.', [
                'message_id' => $message->id,
                'conversation_id' => $message->conversation_id,
            ]);

            $message->forceFill(['status' => WhatsappMessage::STATUS_FAILED, 'error_code' => 'missing_contact'])->save();

            return;
        }

        Log::info('WhatsApp mencoba mengirim pesan keluar.', [
            'message_id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'to_suffix' => substr($waId, -4),
            'body_chars' => mb_strlen((string) $message->body),
        ]);

        try {
            $result = $client->sendText($waId, (string) $message->body);
        } catch (WhatsAppApiException $exception) {
            $message->forceFill([
                'status' => WhatsappMessage::STATUS_FAILED,
                'error_code' => $exception->errorCode,
            ])->save();

            Log::warning('WhatsApp gagal mengirim pesan keluar.', [
                'message_id' => $message->id,
                'conversation_id' => $message->conversation_id,
                'to_suffix' => substr($waId, -4),
                'error_code' => $exception->errorCode,
                'error_message' => $exception->getMessage(),
                'http_status' => $exception->getCode(),
                'retryable' => $exception->isRetryable(),
            ]);

            if ($exception->isRetryable() && $this->attempts() < $this->tries) {
                throw $exception;
            }

            return;
        }

        $message->forceFill([
            'wamid' => $result['wamid'],
            'status' => WhatsappMessage::STATUS_SENT,
            'error_code' => null,
            'sent_at' => now(),
            'payload' => $result['response'],
        ])->save();

        Log::info('WhatsApp pesan keluar terkirim.', [
            'message_id' => $message->id,
            'wamid' => $result['wamid'],
            'conversation_id' => $message->conversation_id,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        WhatsappMessage::query()
            ->whereKey($this->messageId)
            ->whereNotIn('status', [
                WhatsappMessage::STATUS_SENT,
                WhatsappMessage::STATUS_DELIVERED,
                WhatsappMessage::STATUS_READ,
            ])
            ->update([
                'status' => WhatsappMessage::STATUS_FAILED,
                'error_code' => 'job_failed',
                'updated_at' => now(),
            ]);
    }
}
