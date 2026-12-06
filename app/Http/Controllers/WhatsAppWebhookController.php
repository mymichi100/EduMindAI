<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\WhatsappMessage;
use App\Models\WhatsappWebhookEvent;
use App\Support\WhatsApp\WebhookPayload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

/**
 * Menerima event WhatsApp Cloud API. Controller ini sengaja tidak memanggil
 * Gemini maupun Graph API secara sinkron: semua kerja berat masuk ke antrean
 * agar Meta selalu menerima 200 dengan cepat.
 */
class WhatsAppWebhookController extends Controller
{
    /**
     * Verifikasi webhook (GET) yang dipanggil Meta satu kali saat pendaftaran.
     */
    public function verify(Request $request): Response
    {
        $mode = (string) $request->query('hub_mode', $request->query('hub.mode', ''));
        $token = (string) $request->query('hub_verify_token', $request->query('hub.verify_token', ''));
        $challenge = (string) $request->query('hub_challenge', $request->query('hub.challenge', ''));
        $expected = (string) config('services.whatsapp.verify_token');

        if ($mode !== 'subscribe' || $expected === '' || ! hash_equals($expected, $token)) {
            abort(403, 'Invalid verify token.');
        }

        return response($challenge, 200)->header('Content-Type', 'text/plain');
    }

    /**
     * Menerima event pesan dan update status.
     */
    public function receive(Request $request): JsonResponse
    {
        Log::info('WhatsApp webhook request diterima.', [
            'ip' => $request->ip(),
            'body_bytes' => strlen($request->getContent()),
        ]);

        $payload = $request->json()->all();

        if (! is_array($payload) || $payload === []) {
            Log::warning('WhatsApp webhook payload kosong atau bukan JSON yang valid.', [
                'body_bytes' => strlen($request->getContent()),
            ]);

            return response()->json(['status' => 'ignored']);
        }

        if (! WebhookPayload::isWhatsAppEvent($payload)) {
            // Balas 200 agar Meta tidak mengulang event yang bukan untuk aplikasi ini.
            Log::info('WhatsApp webhook bukan event WhatsApp, diabaikan.', [
                'object' => $payload['object'] ?? null,
            ]);

            return response()->json(['status' => 'ignored']);
        }

        $expectedPhoneNumberId = (string) config('services.whatsapp.phone_number_id');
        $messages = WebhookPayload::messages($payload);
        $statuses = WebhookPayload::statuses($payload);

        Log::info('WhatsApp webhook diterima.', [
            'object' => $payload['object'] ?? null,
            'messages' => count($messages),
            'statuses' => count($statuses),
            'message_types' => array_values(array_unique(array_column($messages, 'type'))),
        ]);

        foreach ($messages as $message) {
            if ($expectedPhoneNumberId !== ''
                && $message['phone_number_id'] !== ''
                && $message['phone_number_id'] !== $expectedPhoneNumberId) {
                Log::warning('WhatsApp webhook diabaikan: phone_number_id tidak cocok.', [
                    'expected' => $expectedPhoneNumberId,
                    'actual' => $message['phone_number_id'],
                    'wamid' => $message['wamid'],
                ]);

                continue;
            }

            $event = WhatsappWebhookEvent::query()->firstOrCreate(
                ['event_key' => $message['wamid']],
                ['field' => 'messages', 'payload' => $message['raw']],
            );

            // Event yang sudah selesai diproses tidak boleh memicu balasan kedua.
            if ($event->isProcessed()) {
                Log::info('WhatsApp webhook duplikat diabaikan.', ['wamid' => $message['wamid']]);

                continue;
            }

            ProcessIncomingWhatsAppMessage::dispatch($message, $event->id);

            Log::info('WhatsApp pesan masuk diantrikan.', [
                'wamid' => $message['wamid'],
                'from' => $message['from'],
                'type' => $message['type'],
                'body_chars' => mb_strlen((string) $message['body']),
                'event_id' => $event->id,
            ]);
        }

        foreach ($statuses as $status) {
            $this->applyStatusUpdate($status);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * @param  array{wamid: string, status: string, error_code: string|null, error_title: string|null, timestamp: int|null}  $status
     */
    private function applyStatusUpdate(array $status): void
    {
        if (! in_array($status['status'], WhatsappMessage::TRACKED_STATUSES, true)) {
            return;
        }

        $eventKey = 'status:'.$status['wamid'].':'.$status['status'];

        $event = WhatsappWebhookEvent::query()->firstOrCreate(
            ['event_key' => $eventKey],
            ['field' => 'statuses', 'payload' => $status],
        );

        if ($event->isProcessed()) {
            return;
        }

        $message = WhatsappMessage::query()->where('wamid', $status['wamid'])->first();

        if ($message !== null) {
            $at = $status['timestamp'] !== null
                ? now()->setTimestamp($status['timestamp'])
                : now();

            $message->status = $status['status'];

            if ($status['status'] === WhatsappMessage::STATUS_FAILED) {
                $message->error_code = $status['error_code'] ?? 'unknown';
            }

            match ($status['status']) {
                WhatsappMessage::STATUS_SENT => $message->sent_at ??= $at,
                WhatsappMessage::STATUS_DELIVERED => $message->delivered_at ??= $at,
                WhatsappMessage::STATUS_READ => $message->read_at ??= $at,
                default => null,
            };

            $message->save();
        }

        $event->forceFill(['processed_at' => now()])->save();

        Log::info('WhatsApp status diperbarui.', [
            'wamid' => $status['wamid'],
            'status' => $status['status'],
        ]);
    }
}
