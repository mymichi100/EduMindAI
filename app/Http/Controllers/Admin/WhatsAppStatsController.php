<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use Illuminate\Http\JsonResponse;

/**
 * Statistik ringkas untuk dashboard WhatsApp CS.
 */
class WhatsAppStatsController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $startOfDay = now()->startOfDay();

        $byStatus = WhatsappConversation::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalConversations = WhatsappConversation::query()->count();
        $openConversations = WhatsappConversation::query()
            ->where('status', '!=', WhatsappConversation::STATUS_CLOSED)
            ->count();
        $unreadTotal = (int) WhatsappConversation::query()->sum('unread_for_admin');

        return response()->json([
            'data' => [
                'total_contacts' => WhatsappContact::query()->count(),
                'total_conversations' => $totalConversations,
                // Alias yang dipakai data demo frontend Agent 2.
                'total' => $totalConversations,
                'active' => $openConversations,
                'waiting' => (int) ($byStatus[WhatsappConversation::STATUS_WAITING] ?? 0),
                'unread' => $unreadTotal,
                'open_conversations' => WhatsappConversation::query()
                    ->where('status', '!=', WhatsappConversation::STATUS_CLOSED)
                    ->count(),
                'ai_active' => (int) ($byStatus[WhatsappConversation::STATUS_BOT] ?? 0),
                'waiting_admin' => (int) ($byStatus[WhatsappConversation::STATUS_WAITING] ?? 0),
                'handled_by_admin' => (int) ($byStatus[WhatsappConversation::STATUS_HANDLED] ?? 0),
                'closed' => (int) ($byStatus[WhatsappConversation::STATUS_CLOSED] ?? 0),
                'unread_total' => $unreadTotal,
                'service_window_open' => WhatsappConversation::query()
                    ->where('window_expires_at', '>', now())
                    ->count(),
                'inbound_today' => WhatsappMessage::query()
                    ->where('direction', WhatsappMessage::DIRECTION_IN)
                    ->where('created_at', '>=', $startOfDay)
                    ->count(),
                'outbound_today' => WhatsappMessage::query()
                    ->where('direction', WhatsappMessage::DIRECTION_OUT)
                    ->where('created_at', '>=', $startOfDay)
                    ->count(),
                'ai_replies_today' => WhatsappMessage::query()
                    ->where('sender_type', WhatsappMessage::SENDER_BOT)
                    ->where('created_at', '>=', $startOfDay)
                    ->count(),
                'admin_replies_today' => WhatsappMessage::query()
                    ->where('sender_type', WhatsappMessage::SENDER_ADMIN)
                    ->where('created_at', '>=', $startOfDay)
                    ->count(),
                'resolved_today' => WhatsappConversation::query()
                    ->where('status', WhatsappConversation::STATUS_CLOSED)
                    ->where('updated_at', '>=', $startOfDay)
                    ->count(),
                'avg_first_response' => null,
                'failed_today' => WhatsappMessage::query()
                    ->where('status', WhatsappMessage::STATUS_FAILED)
                    ->where('created_at', '>=', $startOfDay)
                    ->count(),
                'generated_at' => now()->toIso8601String(),
            ],
        ]);
    }
}
