<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\AiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AiAssistantController extends Controller
{
    private const MAX_MESSAGE_LENGTH = 4000;

    public function index(Request $request, AiAssistantService $assistant): View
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

        // Pesan pengguna disimpan lebih dulu agar tidak hilang bila AI gagal.
        $userMessage = $conversation->messages()->create([
            'role' => Message::ROLE_USER,
            'content' => $text,
        ]);
        $conversation->touch();

        try {
            $answer = $assistant->reply($conversation);
        } catch (AiServiceException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'conversation' => $this->serializeConversation($conversation),
                'user_message' => $this->serializeMessage($userMessage),
                'retryable' => true,
            ], 503);
        }

        $assistantMessage = $this->storeAnswer($conversation, $answer);

        return response()->json([
            'conversation' => $this->serializeConversation($conversation),
            'user_message' => $this->serializeMessage($userMessage),
            'assistant_message' => $this->serializeMessage($assistantMessage),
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

        try {
            $answer = $assistant->reply($conversation);
        } catch (AiServiceException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'retryable' => true,
            ], 503);
        }

        $assistantMessage = DB::transaction(function () use ($conversation, $last, $answer): Message {
            if ($last->role === Message::ROLE_ASSISTANT) {
                $last->delete();
            }

            return $this->storeAnswer($conversation, $answer);
        });

        return response()->json([
            'conversation' => $this->serializeConversation($conversation),
            'assistant_message' => $this->serializeMessage($assistantMessage),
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

    private function storeAnswer(Conversation $conversation, string $answer): Message
    {
        $message = $conversation->messages()->create([
            'role' => Message::ROLE_ASSISTANT,
            'content' => $answer,
        ]);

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
        ];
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
