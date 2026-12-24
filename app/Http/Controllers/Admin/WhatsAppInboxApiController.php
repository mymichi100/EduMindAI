<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WhatsAppModeRequest;
use App\Http\Requests\Admin\WhatsAppReplyRequest;
use App\Http\Requests\Admin\WhatsAppStatusRequest;
use App\Http\Resources\WhatsappConversationResource;
use App\Http\Resources\WhatsappMessageResource;
use App\Models\ActivityLog;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppClient;
use App\Services\WhatsApp\WhatsAppMessenger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API JSON untuk inbox WhatsApp di Admin Panel. Semua rute berada di balik
 * middleware auth + active + admin, sehingga tidak ada data pelanggan yang
 * dapat diakses tanpa login admin.
 */
class WhatsAppInboxApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = (string) $request->query('status', '');

        $query = WhatsappConversation::query()
            ->with(['contact', 'assignedAdmin', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');

        // Filter menerima status lama (mis. "bot") agar riwayat tetap bisa
        // disaring, sedangkan perubahan status tetap dibatasi ke STATUSES.
        if (array_key_exists($status, WhatsappConversation::STATUS_LABELS)) {
            $query->where('status', $status);
        }

        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $term = '%'.addcslashes(mb_substr($search, 0, 60), '%_\\').'%';

            $query->whereHas('contact', function ($contact) use ($term): void {
                $contact->where('wa_id', 'like', $term)
                    ->orWhere('profile_name', 'like', $term);
            });
        }

        $perPage = min(50, max(5, (int) $request->query('per_page', 20)));

        return WhatsappConversationResource::collection($query->paginate($perPage))
            ->response();
    }

    public function show(WhatsappConversation $conversation): JsonResponse
    {
        $conversation->load(['contact', 'assignedAdmin', 'latestMessage']);

        // Membuka percakapan menandai pesan pelanggan sudah dibaca admin.
        if ($conversation->unread_for_admin > 0) {
            $conversation->forceFill(['unread_for_admin' => 0])->save();
        }

        return response()->json([
            'data' => new WhatsappConversationResource($conversation),
            'meta' => [
                'messages_count' => $conversation->messages()->count(),
                'last_message_id' => $conversation->messages()->max('id'),
            ],
        ]);
    }

    /**
     * Riwayat pesan, mendukung polling inkremental lewat `after_id`.
     */
    public function messages(Request $request, WhatsappConversation $conversation): JsonResponse
    {
        $afterId = max(0, (int) $request->query('after_id', 0));
        $limit = min(100, max(1, (int) $request->query('limit', 50)));

        $messages = $conversation->messages()
            ->when($afterId > 0, fn ($query) => $query->where('id', '>', $afterId))
            ->orderBy('id')
            ->limit($limit)
            ->get();

        return response()->json([
            'data' => WhatsappMessageResource::collection($messages),
            'meta' => [
                'after_id' => $afterId,
                'last_id' => $messages->last()?->id,
            ],
        ]);
    }

    public function reply(
        WhatsAppReplyRequest $request,
        WhatsappConversation $conversation,
        WhatsAppMessenger $messenger,
        WhatsAppClient $client,
    ): JsonResponse {
        if ($conversation->status === WhatsappConversation::STATUS_CLOSED) {
            return response()->json([
                'message' => 'Percakapan sudah ditutup. Buka kembali percakapan sebelum membalas.',
                'code' => 'conversation_closed',
            ], 422);
        }

        if (! $conversation->windowIsOpen()) {
            return response()->json([
                'message' => 'Jendela layanan 24 jam sudah berakhir. WhatsApp hanya mengizinkan template resmi di luar jendela ini.',
                'code' => 'window_expired',
            ], 422);
        }

        // Gagal kirim karena token kedaluwarsa/tidak valid jauh lebih sering
        // terjadi daripada gangguan lain. Periksa lebih dulu (hasil di-cache)
        // agar admin mendapat pesan yang jelas alih-alih "terkirim" palsu.
        $connection = $client->connectionStatus();

        if ($connection['blocking']) {
            ActivityLog::record(
                'whatsapp.reply_blocked',
                'Balasan WhatsApp gagal dikirim: '.($connection['message'] ?? $connection['state']),
                $conversation,
            );

            return response()->json([
                'message' => $this->connectionFailureMessage($connection),
                'code' => 'whatsapp_unavailable',
                'whatsapp' => $connection,
            ], 422);
        }

        $admin = $request->user();

        $messages = $messenger->queue(
            $conversation,
            (string) $request->validated('body'),
            WhatsappMessage::SENDER_ADMIN,
            $admin->id,
        );

        // Dengan queue sync hasil pengiriman sudah final; refresh agar status
        // terbaru (sent/failed) ikut dikembalikan ke inbox.
        $messages->each(fn (WhatsappMessage $message) => $message->refresh());

        // Balasan admin pertama mengambil alih percakapan dari AI.
        $conversation->forceFill([
            'status' => WhatsappConversation::STATUS_HANDLED,
            'assigned_admin_id' => $admin->id,
            'unread_for_admin' => 0,
            'last_message_at' => now(),
            'last_message_preview' => $messages->first()?->body,
        ])->save();

        ActivityLog::record(
            'whatsapp.replied',
            'Membalas percakapan WhatsApp '.$conversation->contact->wa_id,
            $conversation,
        );

        return response()->json([
            'data' => WhatsappMessageResource::collection($messages),
            'conversation' => new WhatsappConversationResource(
                $conversation->fresh(['contact', 'assignedAdmin'])
            ),
        ], 201);
    }

    /**
     * @param  array{state: string, error_code: string|null, message: string|null}  $connection
     */
    private function connectionFailureMessage(array $connection): string
    {
        return match ($connection['state']) {
            'not_configured' => 'Konfigurasi WhatsApp di server belum lengkap. Isi WHATSAPP_TOKEN dan WHATSAPP_PHONE_NUMBER_ID, lalu jalankan php artisan config:clear.',
            'auth_error' => 'Token WhatsApp ditolak Meta (kode '.($connection['error_code'] ?: '-').'). Token kemungkinan sudah kedaluwarsa. Perbarui WHATSAPP_TOKEN dengan token permanen, lalu jalankan php artisan config:clear.',
            default => 'WhatsApp belum siap menerima pesan: '.($connection['message'] ?? 'kredensial tidak valid').'.',
        };
    }

    public function updateMode(
        WhatsAppModeRequest $request,
        WhatsappConversation $conversation,
        WhatsAppMessenger $messenger,
    ): JsonResponse {
        $admin = $request->user();
        $mode = (string) $request->validated('mode');

        if ($mode === 'admin') {
            $conversation->forceFill([
                'status' => WhatsappConversation::STATUS_HANDLED,
                'assigned_admin_id' => $admin->id,
            ])->save();

            $note = 'Admin '.$admin->name.' mengambil alih percakapan. AI berhenti membalas.';
            $action = 'whatsapp.takeover';
            $description = 'Mengambil alih percakapan WhatsApp '.$conversation->contact->wa_id;
        } else {
            $conversation->forceFill([
                'status' => WhatsappConversation::STATUS_BOT,
                'assigned_admin_id' => null,
            ])->save();

            $note = 'Percakapan dikembalikan ke mode AI.';
            $action = 'whatsapp.mode';
            $description = 'Mengaktifkan AI pada percakapan WhatsApp '.$conversation->contact->wa_id;
        }

        $messenger->recordSystemNote($conversation, $note);
        ActivityLog::record($action, $description, $conversation);

        return response()->json([
            'data' => new WhatsappConversationResource(
                $conversation->fresh(['contact', 'assignedAdmin'])
            ),
        ]);
    }

    public function updateStatus(
        WhatsAppStatusRequest $request,
        WhatsappConversation $conversation,
        WhatsAppMessenger $messenger,
    ): JsonResponse {
        $status = (string) $request->validated('status');
        $admin = $request->user();

        $attributes = ['status' => $status];

        if ($status === WhatsappConversation::STATUS_HANDLED) {
            $attributes['assigned_admin_id'] = $conversation->assigned_admin_id ?? $admin->id;
        }

        if ($status === WhatsappConversation::STATUS_BOT) {
            $attributes['assigned_admin_id'] = null;
        }

        if ($status === WhatsappConversation::STATUS_CLOSED) {
            $attributes['unread_for_admin'] = 0;
        }

        $conversation->forceFill($attributes)->save();

        $messenger->recordSystemNote(
            $conversation,
            'Status percakapan diubah menjadi: '.$conversation->statusLabel().'.',
        );

        ActivityLog::record(
            'whatsapp.status',
            'Mengubah status percakapan WhatsApp '.$conversation->contact->wa_id.' menjadi '.$conversation->statusLabel(),
            $conversation,
        );

        return response()->json([
            'data' => new WhatsappConversationResource(
                $conversation->fresh(['contact', 'assignedAdmin'])
            ),
        ]);
    }
}
