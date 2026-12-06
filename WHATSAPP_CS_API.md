# WhatsApp AI Customer Service — Dokumentasi Backend & API
### EduMindAI · Laravel 13 · PHP 8.3 · MySQL · WhatsApp Cloud API · Gemini

> **Status:** backend selesai dan teruji. Tanggal: 6 Desember 2026.
> **Cakupan:** migrasi/model, webhook + signature, service WhatsApp, service Gemini
> CS, job antrean, API admin, dokumentasi, dan panduan `.env`.
> **Tidak termasuk:** halaman/UI (milik Agent 2). Tidak ada view, CSS, atau JS
> frontend WhatsApp yang diubah/dibuat pada pekerjaan ini.

Dokumen pendamping: `WHATSAPP_CS_ANALYSIS.md` (analisis & rancangan awal).

---

## 1. Ringkasan

Alur lengkap yang sudah berjalan:

```
Pelanggan WhatsApp
        │
        ▼
Meta WhatsApp Cloud API
        │  POST /api/webhooks/whatsapp  (X-Hub-Signature-256)
        ▼
WhatsAppWebhookController  ── simpan event idempoten ──► whatsapp_webhook_events
        │  dispatch (queue)
        ▼
ProcessIncomingWhatsAppMessage
        ├─ simpan kontak / percakapan / pesan masuk
        ├─ status = bot?  ── ya ──► CustomerServiceResponder (Gemini) ──► SendWhatsAppMessage
        │                    └── tidak ─► tidak ada balasan AI (admin menangani)
        └─ eskalasi (kata kunci admin / media / kuota habis / AI gagal)
                                    └──► status = menunggu_admin

Admin Panel (frontend Agent 2)
        │  JSON /admin/whatsapp/api/*
        ▼
WhatsAppInboxApiController ──► WhatsAppMessenger ──► SendWhatsAppMessage
                                                        │  Graph API /messages
                                                        ▼
                                                   status: sent → delivered → read
```

Semua tabel baru berprefix `whatsapp_`; **tidak ada tabel lama yang diubah**.
Model `Conversation`/`Message` milik AI Assistant tidak dipakai ulang.

---

## 2. Konfigurasi

### 2.1 Variabel `.env`

Tambahkan (contoh ada di `.env.example`, **tanpa nilai rahasia**):

| Variabel | Wajib | Default | Keterangan |
|---|---|---|---|
| `WHATSAPP_TOKEN` | ya | — | Permanent access token Meta. Jangan ditulis di source code. |
| `WHATSAPP_PHONE_NUMBER_ID` | ya | — | ID nomor pengirim dari Meta → API Setup. |
| `WHATSAPP_BUSINESS_ACCOUNT_ID` | tidak | — | WABA ID (dicadangkan untuk kebutuhan audit). |
| `WHATSAPP_VERIFY_TOKEN` | ya | — | String bebas; harus sama dengan "Verify token" di Meta. |
| `WHATSAPP_APP_SECRET` | ya | — | App Secret untuk validasi `X-Hub-Signature-256`. |
| `WHATSAPP_GRAPH_VERSION` | tidak | `v26.0` | Versi Graph API yang dipin. |
| `WHATSAPP_AI_ENABLED` | tidak | `true` | Matikan untuk memaksa semua percakapan ke admin. |
| `WHATSAPP_AI_DAILY_LIMIT` | tidak | `100` | Batas balasan AI global per hari (0 = tanpa batas). |
| `WHATSAPP_AI_HOURLY_LIMIT` | tidak | `20` | Batas balasan AI per nomor per jam (0 = tanpa batas). |
| `WHATSAPP_TIMEOUT` | tidak | `20` | Timeout HTTP ke Graph API (detik). |
| `WHATSAPP_CS_NUMBER` | ya (untuk tombol) | — | Nomor WhatsApp CS publik (digit, format `628…`) untuk tombol di halaman Customer. Kosong = tombol disembunyikan. |
| `WHATSAPP_CS_MESSAGE` | tidak | "Halo Admin EduMindAI, saya ingin bertanya mengenai layanan EduMindAI." | Pesan pembuka otomatis pada tautan `wa.me`. |

`GEMINI_API_KEY` tetap memakai konfigurasi yang sudah ada; tanpa kunci, AI
otomatis dialihkan ke admin (bukan error 500).

Konfigurasi dibaca lewat `config('services.whatsapp.*')` di `config/services.php`.
Token, App Secret, dan verify token **tidak pernah** dikembalikan API maupun log.

### 2.2 Langkah menyambungkan Meta

1. Isi variabel di atas pada `.env`, lalu `php artisan config:clear`.
2. Jalankan worker antrean (wajib, lihat 2.3).
3. Ekspos aplikasi lewat HTTPS publik (produksi) atau tunnel saat development.
4. Di Meta App Dashboard → WhatsApp → Configuration:
   - **Callback URL:** `https://<domain-anda>/api/webhooks/whatsapp`
   - **Verify token:** samakan dengan `WHATSAPP_VERIFY_TOKEN`.
   - Berlangganan field **messages**.
5. Kirim pesan uji dari nomor pelanggan. Balasan AI muncul setelah worker memproses job.

Verifikasi manual:

```sh
curl "https://<domain>/api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=<token>&hub.challenge=123"
# harus mengembalikan: 123  (text/plain)
```

### 2.3 Worker antrean (wajib)

`QUEUE_CONNECTION=database`, jadi tanpa worker balasan **tidak terkirim**:

```sh
php artisan queue:work --tries=3 --timeout=90
```

Produksi: jalankan di bawah Supervisor/systemd dan restart saat deploy.
Pantau dengan `php artisan queue:monitor default:100`.

### 2.4 Cloudflare Quick Tunnel (development lokal)

Meta **tidak bisa** memanggil `http://127.0.0.1:8000`; callback wajib HTTPS publik
dengan sertifikat valid. Untuk development, ekspos aplikasi lewat Cloudflare
Quick Tunnel (gratis, tanpa akun, tanpa domain).

**Prasyarat:** `cloudflared` terpasang. Windows: `winget install --id Cloudflare.cloudflared`,
macOS: `brew install cloudflared`, Linux: unduh binary resmi Cloudflare.

**Langkah:**

1. Terminal 1 — jalankan aplikasi (biarkan tetap terbuka):

   ```sh
   php artisan serve --host=127.0.0.1 --port=8000
   ```

2. Terminal 2 — buka tunnel:

   ```sh
   cloudflared tunnel --url http://127.0.0.1:8000
   ```

   Cloudflared mencetak URL acak, misalnya:

   ```
   https://kata-kata-acak-1234.trycloudflare.com
   ```

3. Terminal 3 — worker antrean (wajib agar balasan terkirim):

   ```sh
   php artisan queue:work --tries=3 --timeout=90
   ```

4. Uji dulu dari luar sebelum mendaftar ke Meta:

   ```sh
   curl "https://kata-kata-acak-1234.trycloudflare.com/api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=<VERIFY_TOKEN>&hub.challenge=123"
   ```

   Harus mengembalikan `123` (text/plain). Bila 502, aplikasi/`artisan serve` mati;
bila 403, verify token tidak cocok; bila timeout, tunnel sudah tertutup.

5. Daftarkan **Callback URL** di Meta:

   ```
   https://kata-kata-acak-1234.trycloudflare.com/api/webhooks/whatsapp
   ```

   Isi **Verify token** sama dengan `WHATSAPP_VERIFY_TOKEN`, lalu klik Verify and save.

**Catatan penting:**

- URL Quick Tunnel **berganti setiap kali `cloudflared` dijalankan ulang**, sehingga
  Callback URL di Meta harus diperbarui setiap sesi. Untuk URL tetap gunakan named
  tunnel (`cloudflared tunnel create`) atau domain sendiri — tidak wajib untuk uji coba.
- Quick Tunnel bukan untuk produksi: tanpa SLA, tanpa jaminan uptime, dan URL-nya publik.
- Webhook tetap aman karena setiap `POST` diverifikasi `X-Hub-Signature-256`; memegang
  URL saja tidak cukup untuk mengirim event palsu.
- Jangan menutup terminal tunnel/app/worker saat pengujian; Meta akan mengulang
  pengiriman dan event bisa tertunda.
- Saat tunnel mati di tengah uji, Meta menandai pengiriman gagal dan mencoba ulang
  beberapa kali; event yang sama tidak diproses ganda berkat idempotensi.

---

## 3. Mode & status percakapan

Satu kontak memiliki satu baris `whatsapp_conversations` yang dapat dibuka kembali.

| Status | Arti | AI membalas? |
|---|---|---|
| `bot` | AI aktif | ya, selama jendela 24 jam terbuka |
| `menunggu_admin` | Dieskalasi, menunggu admin | tidak |
| `ditangani` | Admin mengambil alih | tidak |
| `selesai` | Ditutup | tidak; pesan baru membuka kembali ke `bot` |

Aturan penting:

- **Jendela layanan 24 jam** dihitung dari pesan masuk terakhir
  (`window_expires_at`, UTC). Di luar jendela, balasan teks bebas ditolak API
  dengan kode `window_expired`; WhatsApp hanya mengizinkan template resmi.
- Balasan admin **pertama** otomatis mengubah status menjadi `ditangani` dan
  mengisi `assigned_admin_id`; AI berhenti membalas.
- Setiap pesan menyimpan identitas pengirim: `sender_type` =
  `contact` / `bot` / `admin` / `system`, plus `admin_id` untuk balasan admin.
- Eskalasi otomatis terjadi bila: pelanggan meminta admin/manusia/komplain,
  pesan non-teks (media), kuota AI habis, AI gagal, atau AI tidak dikonfigurasi.

---

## 4. Skema database (4 tabel baru)

`2026_12_06_000001_create_whatsapp_tables.php` — sudah dijalankan di DB lokal.

### `whatsapp_contacts`
`id`, `wa_id` (unique, format 62…), `bsuid`, `profile_name`, `user_id` (nullable,
tautan opsional ke siswa — **tidak** dibuat otomatis), `last_inbound_at`,
`opted_in_at`, `blocked_at`, timestamps.

### `whatsapp_conversations`
`id`, `contact_id` (FK cascade), `status`, `assigned_admin_id` (FK users),
`last_message_at`, `window_expires_at`, `last_message_preview`,
`unread_for_admin`, timestamps. Index `(status, last_message_at)`.

### `whatsapp_messages`
`id`, `conversation_id` (FK cascade), `wamid` (unique nullable), `direction`
(`in`/`out`), `sender_type`, `admin_id`, `type`, `body`, `payload` (json),
`status`, `error_code`, `ai_tokens`, `sent_at`, `delivered_at`, `read_at`,
timestamps. Index `(conversation_id, id)`.

### `whatsapp_webhook_events`
`id`, `event_key` (unique), `field`, `payload` (json), `processed_at`, `error`,
timestamps. Dipakai untuk idempotensi dan audit event Meta.

---

## 5. API Admin (untuk frontend Agent 2)

### 5.1 Konvensi

- **Base URL:** `/admin/whatsapp/api`
- **Autentikasi:** sesi login Laravel + middleware `auth`, `active`, `admin`.
  Hanya akun `role=admin` dan `status=aktif`.
- **CSRF:** karena rute berada di grup `web`, request `POST`/`PATCH` dari
  JavaScript **wajib** mengirim header `X-CSRF-TOKEN` (ambil dari
  `<meta name="csrf-token">`) atau `X-XSRF-TOKEN`.
- **Format:** JSON. Kirim `Accept: application/json`.
- **Rate limit:** 120 request/menit per admin (global API); balasan admin
  30/menit. Melebihi batas → HTTP 429.
- **Waktu:** ISO-8601 UTC (`toIso8601String()`); konversi ke WIB di tampilan.
- **Otorisasi data:** seluruh data WhatsApp adalah data CS global, hanya untuk admin.
- **Error validasi:** HTTP 422 `{ "message": ..., "errors": { ... } }`.
- **Error aksi:** HTTP 422 `{ "message": ..., "code": "window_expired" | "conversation_closed" }`.

Nama route Laravel: `admin.whatsapp.api.*`.

### 5.2 `GET /admin/whatsapp/api/stats`

Statistik dashboard.

```json
{
  "data": {
    "total_contacts": 12,
    "total_conversations": 15,
    "open_conversations": 7,
    "ai_active": 3,
    "waiting_admin": 2,
    "handled_by_admin": 2,
    "closed": 8,
    "unread_total": 4,
    "service_window_open": 6,
    "inbound_today": 21,
    "outbound_today": 19,
    "ai_replies_today": 14,
    "admin_replies_today": 5,
    "failed_today": 1,
    "generated_at": "2026-12-06T06:20:00+00:00",
    "total": 15,
    "active": 7,
    "waiting": 2,
    "unread": 4,
    "resolved_today": 3,
    "avg_first_response": null
  }
}
```

Field `total`, `active`, `waiting`, `unread`, `resolved_today`, dan
`avg_first_response` adalah alias yang mengikuti bentuk data demo
`App\Support\WhatsApp\WhatsAppInboxData` agar integrasi frontend mudah.
`avg_first_response` belum dihitung (null).

### 5.3 `GET /admin/whatsapp/api/settings`

Pengaturan non-rahasia. Token/secret **tidak** pernah dikirim.

```json
{
  "data": {
    "configured": true,
    "ai_configured": true,
    "ai_enabled": true,
    "phone_number_id": "•••••6789",
    "graph_version": "v26.0",
    "webhook_url": "http://localhost:8000/api/webhooks/whatsapp",
    "verify_token_set": true,
    "app_secret_set": true,
    "ai_daily_limit": 100,
    "ai_hourly_limit_per_contact": 20,
    "service_window_hours": 24,
    "max_text_length": 4096
  }
}
```

### 5.4 `GET /admin/whatsapp/api/conversations`

Query opsional: `status` (`bot|menunggu_admin|ditangani|selesai`), `search`
(nomor/nama), `per_page` (5–50, default 20), `page`.

```json
{
  "data": [
    {
      "id": 1,
      "status": "bot",
      "status_label": "AI aktif",
      "contact": {
        "id": 1,
        "wa_id": "6281234567890",
        "name": "Rina",
        "profile_name": "Rina",
        "display_name": "Rina",
        "photo": null,
        "blocked": false,
        "last_inbound_at": "2026-12-06T06:10:00+00:00"
      },
      "assigned_admin": null,
      "assigned": null,
      "last_message_at": "2026-12-06T06:12:00+00:00",
      "last_at": "2026-12-06T06:12:00+00:00",
      "window_expires_at": "2026-12-07T06:10:00+00:00",
      "window_open": true,
      "last_message_preview": "Apakah latihan soalnya ada pembahasannya?",
      "last_message": "Apakah latihan soalnya ada pembahasannya?",
      "last_from": "contact",
      "unread_for_admin": 2,
      "unread": 2,
      "ai_enabled": true,
      "created_at": "2026-12-06T05:00:00+00:00"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": null },
  "meta": { "current_page": 1, "from": 1, "last_page": 1, "per_page": 20, "to": 1, "total": 1 }
}
```

`last_from` = `contact|bot|admin|system`.

### 5.5 `GET /admin/whatsapp/api/conversations/{id}`

Detail percakapan. **Efek samping:** `unread_for_admin` direset ke 0.

```json
{
  "data": { "...": "sama seperti item daftar" },
  "meta": { "messages_count": 12, "last_message_id": 34 }
}
```

### 5.6 `GET /admin/whatsapp/api/conversations/{id}/messages`

Query: `after_id` (untuk polling, hanya pesan dengan id lebih besar) dan
`limit` (1–100, default 50). Urut naik.

```json
{
  "data": [
    {
      "id": 34,
      "conversation_id": 1,
      "direction": "out",
      "sender_type": "bot",
      "from": "bot",
      "admin_id": null,
      "type": "text",
      "body": "Halo Rina! Latihan Soal ada di menu Latihan Soal…",
      "status": "read",
      "error_code": null,
      "ai_tokens": null,
      "sent_at": "2026-12-06T06:11:00+00:00",
      "delivered_at": "2026-12-06T06:11:02+00:00",
      "read_at": "2026-12-06T06:11:30+00:00",
      "created_at": "2026-12-06T06:11:00+00:00",
      "at": "2026-12-06T06:11:00+00:00"
    }
  ],
  "meta": { "after_id": 30, "last_id": 34 }
}
```

### 5.7 `POST /admin/whatsapp/api/conversations/{id}/messages`

Balasan admin. Body:

```json
{ "body": "Halo Rina, saya admin EduMindAI. Ada yang bisa dibantu?" }
```

Validasi: wajib, bukan hanya spasi, maksimal 4096 karakter.
Pesan >4096 karakter dipecah otomatis menjadi beberapa pesan.

Respons **201**:

```json
{
  "data": [ { "...": "resource pesan yang diantrekan" } ],
  "conversation": { "...": "status ditangani, assigned_admin terisi" }
}
```

Efek: percakapan menjadi `ditangani`, `assigned_admin_id` = admin pengirim,
`unread_for_admin` = 0, pesan masuk antrean `SendWhatsAppMessage`, dan
`activity_logs` mencatat `whatsapp.replied`.

Kegagalan:
- `422 window_expired` — jendela 24 jam tertutup.
- `422 conversation_closed` — percakapan sudah `selesai`.

### 5.8 `PATCH /admin/whatsapp/api/conversations/{id}/mode`

```json
{ "mode": "admin" }
```

- `admin` → status `ditangani`, `assigned_admin_id` = admin saat ini, catatan
  sistem "mengambil alih" ditambahkan. AI berhenti membalas.
- `ai` → status `bot`, `assigned_admin_id` = null. AI aktif kembali.

Respons **200** `{ "data": { ...conversation... } }`.

### 5.9 `PATCH /admin/whatsapp/api/conversations/{id}/status`

```json
{ "status": "selesai" }
```

Nilai valid: `bot`, `menunggu_admin`, `ditangani`, `selesai`.
Status `ditangani` mengisi admin penanggung jawab bila masih kosong;
`bot` mengosongkannya; `selesai` mereset unread. Setiap perubahan menambah
catatan sistem di thread dan `activity_logs` (`whatsapp.status`).

Respons **200** `{ "data": { ...conversation... } }`.

---

## 6. Kontrak webhook (referensi)

- `GET /api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=…&hub.challenge=…`
  → `200 text/plain` berisi challenge apa adanya; token salah → 403.
- `POST /api/webhooks/whatsapp` dengan header
  `X-Hub-Signature-256: sha256=<HMAC-SHA256 raw body memakai App Secret>`.
  Signature hilang/salah atau App Secret kosong → 403.
- Payload `object=whatsapp_business_account`; `value.messages[]` dan
  `value.statuses[]` ditangani. Event untuk `phone_number_id` lain diabaikan.
- Selalu membalas `200 {"status":"ok"}` dengan cepat; kerja berat ada di antrean.
- Duplikat: `wamid` unik + `whatsapp_webhook_events.event_key` unik +
  `ShouldBeUnique` pada job. Event yang sudah `processed_at` tidak diproses ulang.
- Status `sent/delivered/read/failed` memperbarui `whatsapp_messages`.

---

## 7. Keamanan & privasi

| Kontrol | Implementasi |
|---|---|
| Webhook palsu | HMAC `X-Hub-Signature-256` + `hash_equals` atas raw body |
| Replay/duplikat | unique `wamid`, unique `event_key`, job unique |
| Pemicu AI berbayar | signature, rate limit webhook (240/menit/IP), kuota harian + per jam |
| Akses inbox | sesi + `auth` + `active` + `admin`; rate limit per admin |
| Rahasia | hanya dari env; tidak dikirim API, tidak dicatat di log |
| Prompt injection | pesan pelanggan diperlakukan sebagai data; system prompt melarang perubahan identitas/aturan |
| Data pribadi | payload diminimalkan, akses khusus admin, retensi perlu dibatasi (lihat 9) |
| XSS | API mengembalikan JSON teks; frontend wajib memakai `textContent`, bukan HTML mentah |
| Log | hanya metadata (wamid, status, kode error), tanpa token/app secret |

Catatan: nomor WhatsApp adalah data pribadi (UU PDP). Sediakan dasar pemrosesan
dan kebijakan retensi sebelum produksi.

---

## 8. File yang dibuat dan diubah

### Baru — backend

| File | Fungsi |
|---|---|
| `database/migrations/2026_12_06_000001_create_whatsapp_tables.php` | 4 tabel baru |
| `app/Models/WhatsappContact.php` | Kontak pelanggan |
| `app/Models/WhatsappConversation.php` | Percakapan, status/mode, jendela 24 jam |
| `app/Models/WhatsappMessage.php` | Pesan masuk/keluar + status |
| `app/Models/WhatsappWebhookEvent.php` | Audit & idempotensi event |
| `app/Support/WhatsApp/WebhookPayload.php` | Normalisasi payload Meta |
| `app/Http/Middleware/VerifyWhatsAppSignature.php` | Validasi signature |
| `app/Http/Controllers/WhatsAppWebhookController.php` | Verifikasi & penerimaan webhook |
| `app/Services/WhatsApp/WhatsAppClient.php` | Klien Graph API (kirim teks, tandai dibaca) |
| `app/Services/WhatsApp/WhatsAppFormatter.php` | Format WhatsApp + pecah 4096 karakter |
| `app/Services/WhatsApp/WhatsAppMessenger.php` | Simpan pesan keluar + antrekan kirim |
| `app/Services/WhatsApp/CustomerServiceResponder.php` | Prompt CS, guardrail, kuota, deteksi handoff |
| `app/Exceptions/WhatsAppApiException.php` | Error Graph API + klasifikasi retry |
| `app/Jobs/ProcessIncomingWhatsAppMessage.php` | Pipeline pesan masuk |
| `app/Jobs/SendWhatsAppMessage.php` | Pengiriman asinkron + status |
| `app/Http/Controllers/Admin/WhatsAppInboxApiController.php` | API daftar/detail/pesan/balas/mode/status |
| `app/Http/Controllers/Admin/WhatsAppStatsController.php` | API statistik |
| `app/Http/Controllers/Admin/WhatsAppSettingsController.php` | API pengaturan non-rahasia |
| `app/Http/Requests/Admin/WhatsAppReplyRequest.php` | Validasi balasan |
| `app/Http/Requests/Admin/WhatsAppModeRequest.php` | Validasi mode |
| `app/Http/Requests/Admin/WhatsAppStatusRequest.php` | Validasi status |
| `app/Http/Resources/WhatsappConversationResource.php` | Bentuk JSON percakapan |
| `app/Http/Resources/WhatsappMessageResource.php` | Bentuk JSON pesan |
| `routes/api.php` | Rute webhook (di luar grup `web`) |
| `tests/Feature/WhatsAppWebhookTest.php` | 8 tes webhook |
| `tests/Feature/WhatsAppSendTest.php` | 4 tes pengiriman/format |
| `tests/Feature/WhatsAppAiReplyTest.php` | 7 tes AI/handoff/kuota |
| `tests/Feature/WhatsAppInboxTest.php` | 10 tes API admin |
| `WHATSAPP_CS_API.md` | Dokumen ini |

### Diubah — penambahan minimal

| File | Perubahan |
|---|---|
| `bootstrap/app.php` | Daftarkan `api: routes/api.php` |
| `config/services.php` | Blok `whatsapp` (token, nomor, Graph, AI, handoff) |
| `.env.example` | Variabel WhatsApp baru tanpa nilai rahasia |
| `routes/web.php` | Blok API JSON admin WhatsApp (aditif; route lama tidak berubah) |
| `app/Providers/AppServiceProvider.php` | Rate limiter webhook/API/reply |
| `app/Models/ActivityLog.php` | Label aksi `whatsapp.*` |
| `app/Models/User.php` | Relasi `whatsappConversations()` |

Tidak diubah: seluruh view/JS/CSS WhatsApp milik Agent 2
(`Admin\WhatsAppController`, `WhatsAppInboxData`, `resources/views/admin/whatsapp/*`,
`resources/js/whatsapp-inbox.js`), AI Assistant siswa, dan tabel lama.

---

## 9. Verifikasi

### 9.1 Instruksi pengujian manual (end-to-end)

Jalankan berurutan; jangan menyimpulkan "berhasil" sebelum langkah 4–8 lolos.

**Persiapan (sekali):**

```sh
# 1. Isi WHATSAPP_TOKEN, WHATSAPP_PHONE_NUMBER_ID, WHATSAPP_VERIFY_TOKEN,
#    WHATSAPP_APP_SECRET (dan GEMINI_API_KEY) di .env, lalu:
php artisan config:clear
php artisan migrate        # bila tabel whatsapp_* belum ada

# 2. Tiga terminal: artisan serve, cloudflared, queue:work (lihat 2.4)
```

**1. Verifikasi webhook (GET).**

```sh
curl "https://<tunnel>/api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=<VERIFY_TOKEN>&hub.challenge=123"
# harapan: 123
curl -i "https://<tunnel>/api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=salah&hub.challenge=123"
# harapan: HTTP 403
```

**2. Daftarkan webhook di Meta** (WhatsApp → Configuration → Webhook):
Callback URL `https://<tunnel>/api/webhooks/whatsapp`, verify token sama dengan
`.env`, lalu **Verify and save**. Status harus "verified". Langganan field
**messages**. Setelah ini Meta mengirim event nyata.

**3. Kirim pesan teks dari nomor pelanggan** ke nomor WhatsApp Business uji.

Cek bahwa pesan tersimpan (tunggu ±5 detik worker memproses):

```sh
php artisan tinker --execute="dump(App\Models\WhatsappMessage::latest('id')->first()?->only('wamid','direction','sender_type','type','body','status'));"
```

Harapan: `direction=in`, `sender_type=contact`, `body` sesuai, lalu muncul pesan
keluar `sender_type=bot` bila AI aktif. Bila tidak ada baris sama sekali, periksa
`storage/logs/laravel.log` dan `whatsapp_webhook_events`.

**4. Status pengiriman (`sent → delivered → read`).**

Setelah balasan terkirim, tunggu beberapa detik lalu:

```sh
php artisan tinker --execute="dump(App\Models\WhatsappMessage::where('direction','out')->latest('id')->first()?->only('wamid','status','sent_at','delivered_at','read_at'));"
```

`status` harus naik menjadi `delivered`/`read` (tergantung perangkat penerima) dan
kolom waktunya terisi. `failed` berarti cek `error_code`.

**5. Uji duplikat & signature (tanpa Meta).**

```sh
set -a; source .env; set +a
URL="https://<tunnel>/api/webhooks/whatsapp"
BODY='{"object":"whatsapp_business_account","entry":[{"id":"1","changes":[{"field":"messages","value":{"messaging_product":"whatsapp","metadata":{"phone_number_id":"'"$WHATSAPP_PHONE_NUMBER_ID"'"},"contacts":[{"profile":{"name":"Uji Duplikat"},"wa_id":"6280000000000"}],"messages":[{"from":"6280000000000","id":"wamid.uji.duplikat.1","timestamp":"1700000000","type":"text","text":{"body":"tes duplikat"}}]}}]}]}'
SIG="sha256=$(printf '%s' "$BODY" | openssl dgst -sha256 -hmac "$WHATSAPP_APP_SECRET" | awk '{print $2}')"

# kirim dua kali dengan body identik
curl -s -X POST "$URL" -H 'Content-Type: application/json' -H "X-Hub-Signature-256: $SIG" --data "$BODY"
curl -s -X POST "$URL" -H 'Content-Type: application/json' -H "X-Hub-Signature-256: $SIG" --data "$BODY"
# harapan: keduanya {"status":"ok"}, tetapi hanya 1 baris pesan dengan wamid tersebut

# signature salah → 403
curl -i -X POST "$URL" -H 'Content-Type: application/json' -H 'X-Hub-Signature-256: sha256=salah' --data "$BODY"

# tanpa signature → 403
curl -i -X POST "$URL" -H 'Content-Type: application/json' --data "$BODY"
```

Periksa hasilnya:

```sh
php artisan tinker --execute="dump(App\Models\WhatsappMessage::where('wamid','wamid.uji.duplikat.1')->count());"
# harapan: 1
```

**6. Uji update status manual.**

```sh
BODY='{"object":"whatsapp_business_account","entry":[{"id":"1","changes":[{"field":"messages","value":{"messaging_product":"whatsapp","metadata":{"phone_number_id":"'"$WHATSAPP_PHONE_NUMBER_ID"'"},"statuses":[{"id":"wamid.uji.duplikat.1","status":"delivered","timestamp":"1700000005","recipient_id":"6280000000000"}]}}]}]}'
SIG="sha256=$(printf '%s' "$BODY" | openssl dgst -sha256 -hmac "$WHATSAPP_APP_SECRET" | awk '{print $2}')"
curl -s -X POST "$URL" -H 'Content-Type: application/json' -H "X-Hub-Signature-256: $SIG" --data "$BODY"
```

Pesan masuk juga memiliki `wamid` dan status; event status untuk pesan yang tidak
dikenal diabaikan dengan aman (tidak error).

**7. Uji balasan admin dari Inbox.**

Buka `/admin/whatsapp/inbox`, pilih percakapan hasil langkah 3, kirim balasan.
Harapan: pesan tampil di thread, status percakapan menjadi `ditangani`, dan pesan
muncul di WhatsApp pelanggan. Alternatif API:

```sh
curl -i -X POST "http://127.0.0.1:8000/admin/whatsapp/api/conversations/<id>/messages" \
  -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -H "X-CSRF-TOKEN: <token dari meta csrf-token>" \
  -b 'laravel_session=<cookie>' \
  --data '{"body":"Halo, ini admin EduMindAI."}'
```

**8. Uji kegagalan & jendela 24 jam.**

- Balas percakapan yang `window_expires_at`-nya sudah lewat → `422 window_expired`.
- Percakapan `selesai` → `422 conversation_closed`.
- Set `WHATSAPP_TOKEN` ke nilai salah sementara → job gagal, pesan `status=failed`
  dengan `error_code`; kembalikan token lalu `php artisan config:clear`.

**9. Periksa log & keamanan.**

```sh
php artisan queue:failed          # tidak boleh menumpuk kegagalan permanen
```

Pastikan `storage/logs/laravel.log` hanya berisi metadata (wamid, status, kode
error) dan **tidak pernah** memuat token/App Secret.

### 9.2 Hasil verifikasi otomatis

- `php artisan migrate` → migrasi `2026_12_06_000001_create_whatsapp_tables` DONE.
- `php artisan test --filter="WhatsAppWebhookTest|WhatsAppSendTest|WhatsAppAiReplyTest|WhatsAppInboxTest"`
  → **29 passed (131 assertions)**.
- `php artisan test` (seluruh suite) → **150 passed (781 assertions)**, tanpa regresi
  (baseline sebelum pekerjaan ini 121 passed).
- `vendor/bin/pint` pada 34 file → bersih (7 koreksi gaya otomatis).
- Yang **belum** diuji: pengiriman nyata ke Meta (butuh kredensial + nomor uji),
  webhook nyata dari Meta/tunnel, dan worker antrean di server. Semua panggilan HTTP
  diuji dengan `Http::fake`; jangan mengklaim integrasi Meta live sudah terbukti
  sebelum langkah 9.1 dijalankan dengan kredensial asli.

---

## 9.3 Tombol WhatsApp di halaman Customer

Komponen `resources/views/components/app/whatsapp-button.blade.php` dipasang
di `layouts/app.blade.php` sehingga muncul di semua halaman Customer
(dashboard, planner, kuis, materi, dll.). Bukan di layout Admin dan bukan di
`layouts/chat` (AI Assistant) agar tidak menutupi kolom pesan.

- Tautan: `https://wa.me/<WHATSAPP_CS_NUMBER>?text=<pesan ter-encode>`; nomor
dinormalisasi menjadi digit saja sehingga `+62 812-…` dan `62812…` sama-sama valid.
- Nomor dan pesan hanya dibaca dari konfigurasi backend; tidak ada token/secret
di HTML maupun JavaScript.
- Bila `WHATSAPP_CS_NUMBER` kosong, komponen tidak merender apa pun.
- Posisi `fixed bottom-5 right-4` (mobile) / `bottom-6 right-6` (desktop), di bawah
z-index sidebar (`z-30`), dengan transisi masuk 500 ms dan tooltip desktop.
  Toast layout digeser ke `bottom-24` agar tidak bertumpuk.
- Nomor harus sama dengan nomor WhatsApp Business yang terhubung ke Cloud API
  agar pesan masuk ke webhook dan diproses AI.

---

## 10. Catatan integrasi untuk Agent 2

1. Endpoint siap pakai di `/admin/whatsapp/api/*`; bentuk JSON sudah memakai nama
   field data demo (`contact.name`, `assigned`, `unread`, `ai_enabled`,
   `last_message`, `last_from`, `last_at`, `messages[].from`, `messages[].at`).
2. Halaman saat ini masih dirender server dari `WhatsAppInboxData` (demo). Untuk
   memakai backend: ganti sumber data dengan query model `Whatsapp*` atau panggil
   API di atas via `fetch`, lalu set `WhatsAppInboxData::backendReady()` → `true`.
3. Kirim header `X-CSRF-TOKEN` untuk `POST`/`PATCH`; gunakan `Accept: application/json`.
4. Polling: `GET …/messages?after_id=<last_id>` setiap 5–10 detik. Tidak ada
   websocket (`BROADCAST_CONNECTION=log`).
5. Tampilkan peringatan bila `window_open=false`: balasan teks bebas akan ditolak.
6. Jangan render `body` sebagai HTML; pakai `textContent`.

---

## 11. Batasan & langkah berikutnya

- **Belum ada pengiriman template** di luar jendela 24 jam (butuh template
  disetujui Meta). Saat ini API menolak dengan `window_expired`.
- **Media masuk** hanya dicatat + dieskalasi; belum diunduh/dianalisis.
- **Belum ada perintah pembersihan retensi** (`whatsapp_webhook_events`/pesan lama).
- **Belum ada notifikasi** ke admin saat eskalasi (inbox mengandalkan polling).
- **Kuota AI** memakai cache; bila cache dibersihkan, hitungan harian ikut reset.
- Jalankan worker di produksi dan pantau `failed_jobs`.
