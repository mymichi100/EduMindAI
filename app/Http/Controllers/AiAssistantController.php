<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\AiAssistantService;
use App\Services\StudentLearningContext;
use App\Support\AiAssistantSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiAssistantController extends Controller
{
    private const MAX_MESSAGE_LENGTH = 4000;

    public function index(Request $request, AiAssistantService $assistant, StudentLearningContext $learningContext): View
    {
        $user = $request->user();

        $conversations = $user->conversations()
            ->withCount('messages')
            ->latest('updated_at')
            ->limit(50)
            ->get();

        // Deep link: /ai-assistant?conversation=12 membuka percakapan lama.
        $active = null;

        if ($request->filled('conversation')) {
            $active = $user->conversations()
                ->with(['messages' => fn ($query) => $query->orderBy('id')])
                ->find($request->integer('conversation'));
        }

        return view('ai-assistant.index', [
            'conversations' => $conversations->map(fn (Conversation $conversation): array => $this->conversationPayload($conversation))->all(),
            'activeConversation' => $active ? $this->conversationPayload($active) : null,
            'initialMessages' => $active ? $this->serializeMessages($active->messages) : [],
            'aiConfigured' => $assistant->isConfigured(),
            'learningProfile' => $learningContext->forUser($user),
        ]);
    }

    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        $conversation = $request->user()->conversations()->findOrFail($conversation->id);

        $messages = $conversation->messages()->orderBy('id')->get();

        return response()->json([
            'conversation' => $this->serializeConversation($conversation),
            'messages' => $this->serializeMessages($messages),
        ]);
    }

    public function send(Request $request, AiAssistantService $assistant): JsonResponse
    {
        $prepared = $this->prepareMessage($request, $assistant);

        if ($prepared instanceof JsonResponse) {
            return $prepared;
        }

        [$conversation, $userMessage, $startedAt, $preparedAt] = $prepared;

        if (! AiAssistantSettings::enabled()) {
            return $this->disabledResponse($conversation, $userMessage);
        }

        try {
            $result = $assistant->respond($conversation);
        } catch (AiServiceException $exception) {
            Log::warning('AI Assistant request gagal.', [
                'channel' => 'web',
                'conversation_id' => $conversation->id,
                'streamed' => false,
                'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
                'ai_ms' => $this->elapsedMs($preparedAt),
                'total_ms' => $this->elapsedMs($startedAt),
            ]);

            return response()->json([
                'message' => $exception->getMessage(),
                'conversation' => $this->serializeConversation($conversation),
                'user_message' => $this->serializeMessage($userMessage),
                'retryable' => true,
            ], 503);
        }

        $aiFinishedAt = microtime(true);
        $assistantMessage = $this->storeAnswer($conversation, $result);

        Log::info('AI Assistant request selesai.', [
            'channel' => 'web',
            'conversation_id' => $conversation->id,
            'streamed' => false,
            'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
            'ai_ms' => $this->elapsedMs($preparedAt, $aiFinishedAt),
            'persist_ms' => $this->elapsedMs($aiFinishedAt),
            'total_ms' => $this->elapsedMs($startedAt),
            'escalated' => $result['escalated'],
        ]);

        return response()->json([
            'conversation' => $this->serializeConversation($conversation),
            'user_message' => $this->serializeMessage($userMessage),
            'assistant_message' => $this->serializeMessage($assistantMessage),
            'escalation' => $result['escalated'] ? $this->escalationPayload() : null,
        ]);
    }

    /**
     * Versi streaming SSE dari send(). Pengguna langsung menerima event
     * `meta`, lalu `delta` tiap potongan jawaban, dan `done` setelah jawaban
     * lengkap disimpan. Kegagalan AI dikirim sebagai event `error`.
     */
    public function streamSend(Request $request, AiAssistantService $assistant): StreamedResponse|JsonResponse
    {
        $prepared = $this->prepareMessage($request, $assistant);

        if ($prepared instanceof JsonResponse) {
            return $prepared;
        }

        [$conversation, $userMessage, $startedAt, $preparedAt] = $prepared;

        if (! AiAssistantSettings::enabled()) {
            Log::warning('AI Assistant dinonaktifkan saat request stream.', [
                'channel' => 'web',
                'conversation_id' => $conversation->id,
                'streamed' => true,
                'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
                'total_ms' => $this->elapsedMs($startedAt),
            ]);

            return $this->disabledResponse($conversation, $userMessage);
        }

        return response()->stream(function () use ($conversation, $userMessage, $assistant, $startedAt, $preparedAt): void {
            // Cegah kompresi/buffering menahan potongan SSE di sebagian server.
            @ini_set('zlib.output_compression', '0');

            $this->emitSse('meta', [
                'conversation' => $this->serializeConversation($conversation),
                'user_message' => $this->serializeMessage($userMessage),
            ]);

            $aiStartedAt = microtime(true);
            $firstDeltaAt = null;

            try {
                $result = $assistant->stream($conversation, function (string $delta) use (&$firstDeltaAt): void {
                    if ($firstDeltaAt === null) {
                        $firstDeltaAt = microtime(true);
                    }

                    $this->emitSse('delta', ['text' => $delta]);
                });
            } catch (AiServiceException $exception) {
                Log::warning('AI Assistant request gagal.', [
                    'channel' => 'web',
                    'conversation_id' => $conversation->id,
                    'streamed' => true,
                    'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
                    'ai_ms' => $this->elapsedMs($preparedAt),
                    'ttft_ms' => $firstDeltaAt !== null ? $this->elapsedMs($preparedAt, $firstDeltaAt) : null,
                    'total_ms' => $this->elapsedMs($startedAt),
                ]);

                $this->emitSse('error', [
                    'message' => $exception->getMessage(),
                    'retryable' => true,
                    'conversation' => $this->serializeConversation($conversation),
                    'user_message' => $this->serializeMessage($userMessage),
                ]);

                return;
            } catch (\Throwable $exception) {
                report($exception);

                Log::error('AI Assistant stream gagal.', [
                    'channel' => 'web',
                    'conversation_id' => $conversation->id,
                    'streamed' => true,
                    'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
                    'ai_ms' => $this->elapsedMs($preparedAt),
                    'total_ms' => $this->elapsedMs($startedAt),
                    'error' => $exception->getMessage(),
                ]);

                $this->emitSse('error', [
                    'message' => 'Layanan AI gagal dihubungi. Silakan coba lagi beberapa saat lagi.',
                    'retryable' => true,
                    'conversation' => $this->serializeConversation($conversation),
                    'user_message' => $this->serializeMessage($userMessage),
                ]);

                return;
            }

            // Klien menekan Stop atau menutup halaman: jangan simpan jawaban setengah jadi.
            if (connection_aborted()) {
                Log::info('AI Assistant stream dibatalkan pengguna.', [
                    'channel' => 'web',
                    'conversation_id' => $conversation->id,
                    'streamed' => true,
                    'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
                    'ai_ms' => $this->elapsedMs($preparedAt),
                    'total_ms' => $this->elapsedMs($startedAt),
                ]);

                return;
            }

            $aiFinishedAt = microtime(true);
            $assistantMessage = $this->storeAnswer($conversation, $result);

            $this->emitSse('done', [
                'conversation' => $this->serializeConversation($conversation),
                'assistant_message' => $this->serializeMessage($assistantMessage),
                'escalation' => $result['escalated'] ? $this->escalationPayload() : null,
            ]);

            Log::info('AI Assistant request selesai.', [
                'channel' => 'web',
                'conversation_id' => $conversation->id,
                'streamed' => true,
                'prepare_ms' => $this->elapsedMs($startedAt, $preparedAt),
                'ttft_ms' => $firstDeltaAt !== null ? $this->elapsedMs($preparedAt, $firstDeltaAt) : null,
                'ai_ms' => $this->elapsedMs($preparedAt, $aiFinishedAt),
                'persist_ms' => $this->elapsedMs($aiFinishedAt),
                'total_ms' => $this->elapsedMs($startedAt),
                'escalated' => $result['escalated'],
            ]);
        }, 200, [
            'Content-Type' => 'text/event-stream; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function regenerate(Request $request, Conversation $conversation, AiAssistantService $assistant): JsonResponse
    {
        $conversation = $request->user()->conversations()->findOrFail($conversation->id);

        $last = $conversation->messages()->orderByDesc('id')->first();

        if ($last === null) {
            return response()->json(['message' => 'Percakapan ini belum memiliki pesan.'], 422);
        }

        // Jawaban lama tetap disimpan bila AI gagal, lalu diganti saat berhasil.
        $pending = $last->role === Message::ROLE_USER
            ? $last
            : $conversation->messages()->orderByDesc('id')->skip(1)->first();

        if ($pending === null || $pending->role !== Message::ROLE_USER) {
            return response()->json(['message' => 'Tidak ada pertanyaan yang bisa dijawab ulang.'], 422);
        }

        if (! AiAssistantSettings::enabled()) {
            return response()->json([
                'message' => 'AI Assistant sedang dinonaktifkan oleh admin. Silakan coba lagi nanti.',
                'retryable' => false,
            ], 503);
        }

        try {
            $result = $assistant->respond($conversation);
        } catch (AiServiceException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'retryable' => true,
            ], 503);
        }

        $assistantMessage = DB::transaction(function () use ($conversation, $last, $result): Message {
            if ($last->role === Message::ROLE_ASSISTANT) {
                $last->delete();
            }

            return $this->storeAnswer($conversation, $result);
        });

        return response()->json([
            'conversation' => $this->serializeConversation($conversation),
            'assistant_message' => $this->serializeMessage($assistantMessage),
            'escalation' => $result['escalated'] ? $this->escalationPayload() : null,
        ]);
    }

    public function destroy(Request $request, Conversation $conversation): JsonResponse
    {
        $conversation = $request->user()->conversations()->findOrFail($conversation->id);
        $conversation->delete();

        return response()->json([
            'message' => 'Percakapan berhasil dihapus.',
            'conversation_id' => $conversation->id,
        ]);
    }

    /**
     * Validasi input, temukan/buat percakapan, dan simpan pesan pengguna.
     * Pesan pengguna disimpan lebih dulu agar tidak hilang bila AI gagal.
     *
     * @return array{0: Conversation, 1: Message, 2: float, 3: float}|JsonResponse
     */
    private function prepareMessage(Request $request, AiAssistantService $assistant): array|JsonResponse
    {
        $startedAt = microtime(true);

        $data = $request->validate([
            'conversation_id' => ['nullable', 'integer'],
            'message' => ['required', 'string', 'max:'.self::MAX_MESSAGE_LENGTH],
        ], [
            'message.required' => 'Tulis pertanyaan atau materimu terlebih dahulu.',
            'message.max' => 'Pesan terlalu panjang. Maksimal '.self::MAX_MESSAGE_LENGTH.' karakter.',
            'message.string' => 'Pesan tidak valid.',
        ]);

        $text = trim($data['message']);

        if ($text === '') {
            return response()->json(['message' => 'Pesan tidak boleh hanya berisi spasi.'], 422);
        }

        $user = $request->user();
        $conversation = null;

        if (! empty($data['conversation_id'])) {
            $conversation = $user->conversations()->find($data['conversation_id']);

            if ($conversation === null) {
                return response()->json(['message' => 'Percakapan tidak ditemukan.'], 404);
            }
        }

        $conversation ??= $user->conversations()->create([
            'title' => $assistant->titleFrom($text),
        ]);

        $userMessage = $conversation->messages()->create([
            'role' => Message::ROLE_USER,
            'content' => $text,
        ]);
        $conversation->touch();

        return [$conversation, $userMessage, $startedAt, microtime(true)];
    }

    private function disabledResponse(Conversation $conversation, Message $userMessage): JsonResponse
    {
        return response()->json([
            'message' => 'AI Assistant sedang dinonaktifkan oleh admin. Silakan coba lagi nanti.',
            'conversation' => $this->serializeConversation($conversation),
            'user_message' => $this->serializeMessage($userMessage),
            'retryable' => false,
        ], 503);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function emitSse(string $event, array $payload): void
    {
        echo 'event: '.$event."\n";
        echo 'data: '.json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n\n";

        if (app()->runningUnitTests()) {
            return;
        }

        if (ob_get_level() > 0) {
            @ob_flush();
        }

        flush();
    }

    /**
     * @param  array{content: string, escalated: bool, reason: string|null}  $result
     */
    private function storeAnswer(Conversation $conversation, array $result): Message
    {
        $message = $conversation->messages()->create([
            'role' => Message::ROLE_ASSISTANT,
            'content' => $result['content'],
        ]);

        $conversation->forceFill([
            'escalated_at' => $result['escalated'] ? now() : null,
            'escalation_reason' => $result['escalated'] ? mb_substr((string) $result['reason'], 0, 255) : null,
        ])->save();

        $conversation->touch();

        return $message;
    }

    /**
     * @param  iterable<int, Message>  $messages
     * @return array<int, array<string, mixed>>
     */
    private function serializeMessages(iterable $messages): array
    {
        return collect($messages)->map(fn (Message $message): array => $this->serializeMessage($message))->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeMessage(Message $message): array
    {
        return [
            'id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'role' => $message->role,
            'content' => $message->content,
            'time' => $message->created_at?->format('H:i') ?? now()->format('H:i'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeConversation(Conversation $conversation): array
    {
        return $this->conversationPayload($conversation);
    }

    /**
     * @return array<string, mixed>
     */
    private function conversationPayload(Conversation $conversation): array
    {
        return [
            'id' => $conversation->id,
            'title' => $conversation->title,
            'updated_at' => $conversation->updated_at?->toIso8601String(),
            'date_label' => $this->dateLabel($conversation),
            'messages_count' => $conversation->messages_count ?? $conversation->messages()->count(),
            'escalation' => $conversation->isEscalated() ? $this->escalationPayload() : null,
        ];
    }

    /**
     * Kontak admin diambil dari pengaturan (bukan ditulis permanen di kode).
     *
     * @return array{message: string, admin_name: string, admin_whatsapp: string, whatsapp_url: string|null}
     */
    private function escalationPayload(): array
    {
        return [
            'message' => AiAssistantSettings::handoffMessage(),
            'admin_name' => AiAssistantSettings::adminName(),
            'admin_whatsapp' => AiAssistantSettings::adminWhatsappLabel(),
            'whatsapp_url' => AiAssistantSettings::whatsappUrl(),
        ];
    }

    /**
     * Selisih waktu dalam milidetik. Bila $endedAt kosong, dihitung sampai sekarang.
     */
    private function elapsedMs(float $startedAt, ?float $endedAt = null): int
    {
        return (int) round((($endedAt ?? microtime(true)) - $startedAt) * 1000);
    }

    private function dateLabel(Conversation $conversation): string
    {
        $updated = $conversation->updated_at;

        if ($updated === null) {
            return '';
        }

        if ($updated->isToday()) {
            return 'Hari ini';
        }

        if ($updated->isYesterday()) {
            return 'Kemarin';
        }

        return $updated->locale(app()->getLocale())->isoFormat('D MMM YYYY');
    }
}
