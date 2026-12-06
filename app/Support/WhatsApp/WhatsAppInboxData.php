<?php

namespace App\Support\WhatsApp;

use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Repository baca untuk halaman WhatsApp CS (frontend Agent 2).
 *
 * Data diambil dari tabel `whatsapp_*` milik backend Agent 1 dan dipetakan ke
 * bentuk array yang dipakai view/partial. Halaman memakai model langsung untuk
 * render awal; pembaruan berkala dan aksi tulis memakai API JSON Agent 1
 * (`/admin/whatsapp/api/*`).
 */
final class WhatsAppInboxData
{
    public const STATUS_BOT = WhatsappConversation::STATUS_BOT;

    public const STATUS_WAITING = WhatsappConversation::STATUS_WAITING;

    public const STATUS_HANDLED = WhatsappConversation::STATUS_HANDLED;

    public const STATUS_DONE = WhatsappConversation::STATUS_CLOSED;

    /**
     * Daftar percakapan, terbaru lebih dulu.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function conversations(int $limit = 50): array
    {
        return self::baseQuery()
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(fn (WhatsappConversation $conversation): array => self::present($conversation))
            ->all();
    }

    /**
     * @param  array{search?: string, status?: string}  $filters
     * @return array<int, array<string, mixed>>
     */
    public static function filteredConversations(array $filters = [], int $limit = 50): array
    {
        $status = (string) ($filters['status'] ?? '');
        $search = trim((string) ($filters['search'] ?? ''));

        $query = self::baseQuery();

        if (array_key_exists($status, WhatsappConversation::STATUSES)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $term = '%'.addcslashes(mb_substr($search, 0, 60), '%_\\').'%';

            $query->whereHas('contact', function ($contact) use ($term): void {
                $contact->where('wa_id', 'like', $term)
                    ->orWhere('profile_name', 'like', $term);
            });
        }

        return $query
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(fn (WhatsappConversation $conversation): array => self::present($conversation))
            ->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function conversation(int $id): ?array
    {
        $conversation = self::baseQuery()->find($id);

        if ($conversation === null) {
            return null;
        }

        $presented = self::present($conversation);

        $presented['messages'] = $conversation->messages()
            ->orderBy('id')
            ->limit(200)
            ->get()
            ->map(fn (WhatsappMessage $message): array => [
                'id' => $message->id,
                'from' => $message->sender_type,
                'body' => $message->body,
                'at' => $message->created_at,
                'status' => $message->status,
                'type' => $message->type,
            ])
            ->all();

        return $presented;
    }

    /**
     * Ringkasan untuk dashboard CS.
     *
     * @return array<string, int|float|null>
     */
    public static function stats(): array
    {
        $startOfDay = now()->startOfDay();

        $byStatus = WhatsappConversation::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'total' => WhatsappConversation::query()->count(),
            'incoming_today' => WhatsappMessage::query()
                ->where('direction', WhatsappMessage::DIRECTION_IN)
                ->where('created_at', '>=', $startOfDay)
                ->count(),
            'active' => WhatsappConversation::query()
                ->where('status', '!=', WhatsappConversation::STATUS_CLOSED)
                ->count(),
            'waiting' => (int) ($byStatus[WhatsappConversation::STATUS_WAITING] ?? 0),
            'unread' => (int) WhatsappConversation::query()->sum('unread_for_admin'),
            // Auto-reply sederhana tetap dicatat sebagai pesan bot agar
            // kompatibel dengan data dan statistik lama.
            'auto_replies_today' => WhatsappMessage::query()
                ->where('sender_type', WhatsappMessage::SENDER_BOT)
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
            // Belum dihitung backend; ditampilkan sebagai "—" di dashboard.
            'avg_first_response' => null,
        ];
    }

    /**
     * Aktivitas CS terbaru dari pesan terakhir di setiap percakapan.
     *
     * @return array<int, array{icon: string, title: string, description: string, at: Carbon}>
     */
    public static function activities(): array
    {
        return WhatsappMessage::query()
            ->with(['conversation.contact'])
            ->whereIn('sender_type', [
                WhatsappMessage::SENDER_CONTACT,
                WhatsappMessage::SENDER_BOT,
                WhatsappMessage::SENDER_ADMIN,
            ])
            ->latest('id')
            ->limit(30)
            ->get()
            ->filter(fn (WhatsappMessage $message): bool => $message->conversation?->contact !== null)
            ->take(6)
            ->map(function (WhatsappMessage $message): array {
                $contact = $message->conversation->contact;

                [$icon, $title] = match ($message->sender_type) {
                    WhatsappMessage::SENDER_CONTACT => ['message-square-text', 'Pesan pelanggan masuk'],
                    WhatsappMessage::SENDER_BOT => ['bot', 'AI membalas pelanggan'],
                    default => ['headset', 'Admin membalas pelanggan'],
                };

                $preview = trim((string) preg_replace('/\s+/', ' ', (string) $message->body));

                return [
                    'icon' => $icon,
                    'title' => $title,
                    'description' => $contact->displayName().' — '.($preview === '' ? '(media tanpa teks)' : mb_strimwidth($preview, 0, 70, '…')),
                    'at' => $message->created_at,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Data halaman pengaturan. Nilai rahasia tidak pernah dikirim ke browser.
     *
     * @return array<string, mixed>
     */
    public static function connection(bool $refresh = false): array
    {
        $token = (string) config('services.whatsapp.token', '');
        $phoneNumberId = (string) config('services.whatsapp.phone_number_id', '');
        $businessId = (string) config('services.whatsapp.business_id', '');
        $verifyToken = (string) config('services.whatsapp.verify_token', '');
        $appSecret = (string) config('services.whatsapp.app_secret', '');
        $geminiKey = (string) config('services.gemini.key', '');

        $whatsappReady = $token !== '' && $phoneNumberId !== '';
        $webhookReady = $verifyToken !== '' && $appSecret !== '';
        $live = app(WhatsAppClient::class)->connectionStatus($refresh);
        $liveOk = in_array($live['state'], ['ok', 'unknown'], true);

        if (! $whatsappReady) {
            $whatsappState = 'off';
            $whatsappLabel = 'Belum terhubung';
            $whatsappHint = 'Kredensial WhatsApp Cloud API belum diatur di lingkungan aplikasi.';
        } elseif ($liveOk) {
            $whatsappState = 'ok';
            $whatsappLabel = 'Terhubung';
            $whatsappHint = 'Kredensial WhatsApp Cloud API tersimpan di server dan token diterima Meta. ID pengirim disamarkan untuk keamanan.';
        } elseif ($live['state'] === 'unreachable') {
            $whatsappState = 'warn';
            $whatsappLabel = 'Meta tidak terjangkau';
            $whatsappHint = 'Server tidak dapat menghubungi Meta saat pemeriksaan. Pesan tetap diantrekan dan dicoba ulang otomatis.';
        } else {
            $whatsappState = 'warn';
            $whatsappLabel = 'Kredensial ditolak';
            $whatsappHint = 'Meta menolak kredensial WhatsApp (kode '.($live['error_code'] ?? '-').'). Perbarui WHATSAPP_TOKEN dengan token permanen lalu jalankan php artisan config:clear.';
        }

        $configRows = [
            ['label' => 'WHATSAPP_TOKEN', 'value' => $token !== '' ? 'Tersimpan' : '', 'secret' => true],
            ['label' => 'WHATSAPP_PHONE_NUMBER_ID', 'value' => self::mask($phoneNumberId), 'secret' => false],
            ['label' => 'WHATSAPP_BUSINESS_ACCOUNT_ID', 'value' => self::mask($businessId), 'secret' => false],
            ['label' => 'WHATSAPP_VERIFY_TOKEN', 'value' => $verifyToken !== '' ? 'Tersimpan' : '', 'secret' => true],
            ['label' => 'WHATSAPP_APP_SECRET', 'value' => $appSecret !== '' ? 'Tersimpan' : '', 'secret' => true],
            ['label' => 'WHATSAPP_GRAPH_VERSION', 'value' => (string) config('services.whatsapp.graph_version', ''), 'secret' => false],
            ['label' => 'WHATSAPP_AI_ENABLED', 'value' => config('services.whatsapp.ai_enabled') ? 'Aktif' : 'Nonaktif', 'secret' => false],
            ['label' => 'WHATSAPP_AUTO_REPLY_ENABLED', 'value' => config('services.whatsapp.auto_reply_enabled') ? 'Aktif' : '', 'secret' => false],
        ];

        return [
            'whatsapp' => [
                'state' => $whatsappState,
                'label' => $whatsappLabel,
                'number' => $phoneNumberId !== '' ? self::mask($phoneNumberId) : null,
                'display_name' => $live['verified_name'] ?? null,
                'live_number' => $live['display_phone_number'] ?? null,
                'hint' => $whatsappHint,
                'live' => $live,
            ],
            'webhook' => [
                'state' => $webhookReady ? 'ok' : 'off',
                'label' => $webhookReady ? 'Aktif' : 'Belum aktif',
                'hint' => $webhookReady
                    ? 'Verify token dan App Secret tersimpan, sehingga event Meta dapat diverifikasi.'
                    : 'Verify token dan App Secret diperlukan agar Meta dapat mengirim event.',
            ],
            'auto_reply' => [
                'state' => config('services.whatsapp.auto_reply_enabled') ? 'ok' : 'off',
                'label' => config('services.whatsapp.auto_reply_enabled') ? 'Aktif' : 'Nonaktif',
                'hint' => config('services.whatsapp.auto_reply_enabled')
                    ? 'Pesan pelanggan dibalas otomatis satu kali per sesi, lalu diteruskan ke antrean admin.'
                    : 'Auto-reply sederhana sedang dimatikan. Pesan pelanggan tetap masuk ke inbox.',
            ],
            'gemini' => [
                'state' => 'off',
                'label' => 'Dinonaktifkan',
                'model' => (string) config('services.gemini.model', ''),
                'hint' => $geminiKey !== ''
                    ? 'Kunci API Gemini tetap tersimpan, tetapi tidak dipakai untuk balasan WhatsApp.'
                    : 'WhatsApp CS tidak memakai Gemini. Auto-reply sederhana berjalan tanpa kunci AI.',
            ],
            'webhook_url' => url('/api/webhooks/whatsapp'),
            'graph_version' => (string) config('services.whatsapp.graph_version', ''),
            'config_rows' => array_map(fn (array $row): array => [
                'label' => $row['label'],
                'value' => $row['value'] !== '' ? $row['value'] : 'Belum diisi',
                'state' => $row['value'] !== '' ? 'ok' : 'off',
                'secret' => $row['secret'],
            ], $configRows),
            'last_checked' => now(),
        ];
    }

    /**
     * @return array{label: string, tone: string, description: string}
     */
    public static function statusMeta(string $status): array
    {
        return match ($status) {
            self::STATUS_BOT, self::STATUS_WAITING => [
                'label' => 'Menunggu Admin',
                'tone' => 'amber',
                'description' => 'Pelanggan menunggu balasan admin.',
            ],
            self::STATUS_HANDLED => [
                'label' => 'Sedang Ditangani',
                'tone' => 'brand',
                'description' => 'Admin sedang menangani percakapan ini.',
            ],
            default => [
                'label' => 'Selesai',
                'tone' => 'emerald',
                'description' => 'Percakapan sudah ditutup.',
            ],
        };
    }

    /**
     * @return Builder<WhatsappConversation>
     */
    private static function baseQuery()
    {
        return WhatsappConversation::query()
            ->with([
                'contact',
                'assignedAdmin',
                'messages' => fn ($query) => $query->latest('id')->limit(1),
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private static function present(WhatsappConversation $conversation): array
    {
        /** @var Collection<int, WhatsappMessage> $messages */
        $messages = $conversation->messages;
        $last = $messages->last();

        return [
            'id' => $conversation->id,
            'contact' => [
                'name' => $conversation->contact?->displayName() ?? 'Tanpa nama',
                'wa_id' => $conversation->contact?->wa_id ?? '',
                'photo' => null,
            ],
            'status' => $conversation->status,
            'assigned' => $conversation->assignedAdmin?->name,
            'unread' => (int) $conversation->unread_for_admin,
            'ai_enabled' => false,
            'auto_replied_at' => $conversation->auto_replied_at,
            'auto_reply_sent' => $conversation->hasAutoReplied(),
            'last_message' => (string) ($conversation->last_message_preview ?? $last?->body ?? ''),
            'last_from' => $last?->sender_type ?? WhatsappMessage::SENDER_CONTACT,
            'last_at' => $conversation->last_message_at ?? $conversation->created_at,
            'window_expires_at' => $conversation->window_expires_at,
            'messages' => [],
        ];
    }

    private static function mask(string $value): string
    {
        $length = strlen($value);

        if ($length === 0) {
            return '';
        }

        if ($length <= 4) {
            return str_repeat('•', $length);
        }

        return str_repeat('•', $length - 4).substr($value, -4);
    }
}
