<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappConversation;
use App\Support\WhatsApp\WhatsAppInboxData;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman WhatsApp CS (frontend Agent 2).
 *
 * Render awal memakai repository baca WhatsAppInboxData. Pembaruan berkala
 * (polling) memuat ulang halaman ini, sedangkan balas/ambil alih/selesaikan
 * memakai API JSON Agent 1 di `/admin/whatsapp/api/*`.
 */
class WhatsAppController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.whatsapp.dashboard', [
            'stats' => WhatsAppInboxData::stats(),
            'activities' => WhatsAppInboxData::activities(),
            'queue' => array_values(array_filter(
                WhatsAppInboxData::conversations(),
                fn (array $conversation): bool => $conversation['status'] === WhatsAppInboxData::STATUS_WAITING
            )),
            'connection' => WhatsAppInboxData::connection(),
        ]);
    }

    public function inbox(Request $request): View
    {
        $filters = [
            'search' => (string) $request->query('search', ''),
            'status' => (string) $request->query('status', ''),
        ];

        return view('admin.whatsapp.inbox', [
            'conversations' => WhatsAppInboxData::filteredConversations($filters),
            'filters' => $filters,
            'stats' => WhatsAppInboxData::stats(),
            'statuses' => self::statusOptions(),
        ]);
    }

    public function conversation(WhatsappConversation $conversation): View
    {
        // Membuka percakapan menandai pesan pelanggan sudah dibaca admin,
        // sama seperti perilaku endpoint `admin.whatsapp.api.conversations.show`.
        if ($conversation->unread_for_admin > 0) {
            $conversation->forceFill(['unread_for_admin' => 0])->save();
        }

        $selected = WhatsAppInboxData::conversation($conversation->id);

        abort_if($selected === null, 404);

        return view('admin.whatsapp.conversation', [
            'conversations' => WhatsAppInboxData::conversations(),
            'selected' => $selected,
            'windowOpen' => $conversation->windowIsOpen(),
            'whatsappConnection' => WhatsAppInboxData::connection()['whatsapp'],
        ]);
    }

    public function settings(Request $request): View
    {
        return view('admin.whatsapp.settings', [
            'connection' => WhatsAppInboxData::connection($request->boolean('refresh')),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private static function statusOptions(): array
    {
        return WhatsappConversation::STATUSES;
    }
}
