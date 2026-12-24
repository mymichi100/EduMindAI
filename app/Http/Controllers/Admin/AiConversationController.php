<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\WhatsappConversation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Riwayat percakapan AI Assistant pribadi siswa (tabel conversations/messages).
 * Percakapan WhatsApp CS tetap dikelola pada Inbox WhatsApp.
 */
class AiConversationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', ''),
        ];

        $conversations = Conversation::query()
            ->with('user')
            ->withCount('messages')
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $term = '%'.addcslashes(mb_substr($filters['search'], 0, 80), '%_\\').'%';

                $query->where(function ($query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhereHas('user', function ($user) use ($term): void {
                            $user->where('name', 'like', $term)->orWhere('email', 'like', $term);
                        });
                });
            })
            ->when($filters['status'] === 'eskalasi', fn ($query) => $query->whereNotNull('escalated_at'))
            ->when($filters['status'] === 'normal', fn ($query) => $query->whereNull('escalated_at'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.ai-assistant.conversations.index', [
            'conversations' => $conversations,
            'filters' => $filters,
            'stats' => [
                'total' => Conversation::query()->count(),
                'escalated' => Conversation::query()->whereNotNull('escalated_at')->count(),
                'whatsapp_waiting' => WhatsappConversation::query()
                    ->whereIn('status', [WhatsappConversation::STATUS_WAITING, WhatsappConversation::STATUS_BOT])
                    ->count(),
            ],
        ]);
    }

    public function show(Conversation $conversation): View
    {
        $conversation->load(['user', 'messages' => fn ($query) => $query->orderBy('id')]);

        return view('admin.ai-assistant.conversations.show', [
            'conversation' => $conversation,
        ]);
    }
}
