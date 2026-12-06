# WhatsApp AI Customer Service — Frontend (Agent 2)

Dokumentasi serah-terima untuk halaman **WhatsApp CS** di Admin Panel EduMindAI.
Halaman ini memakai data asli dari tabel `whatsapp_*` dan API JSON milik Agent 1;
tidak ada data dummy yang tersisa.

- Kontrak API backend: [`WHATSAPP_CS_API.md`](WHATSAPP_CS_API.md) (milik Agent 1, tidak diubah).
- Catatan koordinasi & riwayat perubahan: [`AGENT_COORDINATION.md`](AGENT_COORDINATION.md).

---

## 1. Halaman

Semua halaman berada di grup middleware `auth + active + admin`, memakai
`layouts.admin` dan tema dark mode yang sudah ada.

| Halaman | Rute (name) | URL |
| --- | --- | --- |
| Dashboard CS | `admin.whatsapp.dashboard` | `/admin/whatsapp` |
| Inbox | `admin.whatsapp.inbox` | `/admin/whatsapp/inbox` |
| Panel percakapan | `admin.whatsapp.conversation` | `/admin/whatsapp/inbox/{conversation}` |
| Pengaturan WhatsApp | `admin.whatsapp.settings` | `/admin/whatsapp/pengaturan` |

Sidebar admin mendapat grup menu baru **WhatsApp CS** (Dashboard CS, Inbox,
Pengaturan WhatsApp).

### Dashboard CS

- 4 kartu statistik: total percakapan, percakapan aktif, menunggu admin, pesan
  belum dibaca.
- Antrean percakapan berstatus `menunggu_admin` (dengan empty state).
- Aktivitas terbaru AI dan admin (diambil dari log percakapan/pesan).
- Ringkasan balasan terkirim dan waktu respons.
- Status layanan: WhatsApp, webhook, dan Gemini.

### Inbox

- Daftar percakapan: nama pelanggan, nomor terformat, pesan terakhir, waktu
  relatif, badge belum dibaca, dan indikator status.
- Pencarian berdasarkan nama atau nomor (`?search=`).
- Filter status: `bot` (AI aktif), `menunggu_admin`, `ditangani`, `selesai`.
- Polling berkala + tombol muat ulang + indikator "Tersinkron HH:MM".
- Banner error bila polling gagal (data terakhir tetap ditampilkan).

### Panel percakapan

- Bubble pelanggan, AI, admin, dan catatan sistem, lengkap dengan pemisah
  tanggal.
- Status pengiriman pesan: queued / sent / delivered / read / failed.
- Composer dengan penghitung karakter (maks. 4096) dan Enter untuk mengirim.
- Peringatan jendela 24 jam bila `windowIsOpen()` bernilai false; composer
  dinonaktifkan.
- Tombol **Ambil alih** (AI → admin), **Aktifkan AI** (admin → AI), dan
  **Selesaikan**.
- Membuka percakapan mereset `unread_for_admin` ke 0, sama seperti perilaku
  endpoint `admin.whatsapp.api.conversations.show`.

### Pengaturan WhatsApp

- Status koneksi WhatsApp Cloud API, ID pengirim **tersamarkan**.
- Status webhook dan Gemini (aktif/tidak, tanpa nilai rahasia).
- Tabel variabel `.env` yang dibutuhkan **tanpa nilai token**.
- Panduan 4 langkah konfigurasi (Meta app, webhook, token, verifikasi).

---

## 2. Daftar file

### File baru — milik Agent 2

| File | Isi |
| --- | --- |
| `app/Http/Controllers/Admin/WhatsAppController.php` | 4 aksi halaman + reset unread |
| `app/Support/WhatsApp/WhatsAppInboxData.php` | Repository baca DB: `conversations()`, `filteredConversations()`, `conversation()`, `stats()`, `activities()`, `connection()`, `statusMeta()` |
| `resources/views/admin/whatsapp/dashboard.blade.php` | Dashboard CS |
| `resources/views/admin/whatsapp/inbox.blade.php` | Inbox |
| `resources/views/admin/whatsapp/conversation.blade.php` | Panel percakapan |
| `resources/views/admin/whatsapp/settings.blade.php` | Pengaturan WhatsApp |
| `resources/views/admin/whatsapp/partials/conversation-list.blade.php` | Target polling `#wa-conversation-list` |
| `resources/views/admin/whatsapp/partials/messages.blade.php` | Target polling `#wa-thread` |
| `resources/views/admin/whatsapp/partials/thread-header.blade.php` | Target polling `#wa-thread-header` |
| `resources/views/components/whatsapp/avatar.blade.php` | Avatar inisial |
| `resources/views/components/whatsapp/status-badge.blade.php` | Badge status percakapan/pesan |
| `resources/views/components/whatsapp/conversation-item.blade.php` | Baris daftar percakapan |
| `resources/views/components/whatsapp/message-bubble.blade.php` | Bubble pesan |
| `resources/views/components/whatsapp/connection-row.blade.php` | Baris status koneksi |
| `resources/js/whatsapp-inbox.js` | Alpine component `whatsappInbox` |
| `tests/Feature/WhatsAppCsInboxTest.php` | 7 test integrasi |

### File yang diubah (penambahan saja, tanpa menghapus fitur)

| File | Perubahan |
| --- | --- |
| `routes/web.php` | Blok rute `admin.whatsapp.{dashboard,inbox,conversation,settings}` di dalam grup admin. Rute API Agent 1 tidak diubah. |
| `resources/views/components/admin/sidebar.blade.php` | Grup menu "WhatsApp CS". |
| `resources/js/app.js` | Ikon Lucide tambahan + `Alpine.data('whatsappInbox', …)`. |
| `public/build/*` | Hasil `npm run build`. |

Tidak ada perubahan pada database/migrasi, autentikasi, model, service, job,
atau controller backend Agent 1.

---

## 3. Kontrak API yang dipakai

Render awal sepenuhnya server-side. Aksi tulis memakai API JSON Agent 1 dengan
header `X-CSRF-TOKEN`, `Accept: application/json`.

| Aksi | Endpoint | Body |
| --- | --- | --- |
| Balas pesan | `POST /admin/whatsapp/api/conversations/{id}/messages` | `{ "body": "…" }` → 201 |
| Ambil alih | `PATCH /admin/whatsapp/api/conversations/{id}/mode` | `{ "mode": "admin" }` |
| Aktifkan AI | `PATCH /admin/whatsapp/api/conversations/{id}/mode` | `{ "mode": "ai" }` |
| Selesaikan | `PATCH /admin/whatsapp/api/conversations/{id}/status` | `{ "status": "selesai" }` |

Error `422` dengan `code: window_expired` menutup composer dan menampilkan
peringatan jendela 24 jam; `code: conversation_closed` ditampilkan sebagai pesan
error. Rate limit: `throttle:whatsapp-admin` (120/menit) dan
`throttle:whatsapp-reply` (30/menit).

### Polling

`whatsappInbox` memuat ulang halaman yang sedang dibuka (fetch HTML) setiap
10 detik di inbox dan 8 detik di panel chat, lalu mengganti
`#wa-conversation-list`, `#wa-thread-header`, dan `#wa-thread`. Dengan cara ini
markup tetap satu sumber (Blade) dan bubble pesan tidak diduplikasi di
JavaScript. Polling berhenti saat tab tidak aktif (`document.hidden`) dan
langsung menyegarkan saat tab kembali dibuka.

Alternatif yang lebih hemat (belum dipakai): `GET .../messages?after_id`
sesuai `WHATSAPP_CS_API.md` §10 — memerlukan render bubble di sisi JS.

### Mode AI vs admin

- `bot` — AI membalas otomatis.
- `menunggu_admin` / `ditangani` — AI berhenti membalas, admin membalas manual.
- Mengaktifkan AI mengembalikan status ke `bot`.

Balasan ganda dicegah di backend (pengecekan mode sebelum AI membalas); tombol
Ambil alih/Aktifkan AI hanya memicu perubahan mode.

---

## 4. Instruksi pengujian

### 4.1 Otomatis (sudah dijalankan, semuanya hijau)

```sh
php artisan test --filter=WhatsAppCsInboxTest   # 7 passed (35 assertions)
php artisan test                                # 157 passed (816 assertions)
npm run build
php artisan view:cache
```

Cakupan `WhatsAppCsInboxTest`:

1. Dashboard dan inbox merender data percakapan dari DB.
2. Filter status hanya menampilkan percakapan yang cocok.
3. Halaman hanya bisa dibuka admin (guest/redirect).
4. Panel chat menampilkan bubble dan menandai pesan sudah dibaca.
5. API balas mengirim pesan dan mengubah status menjadi `ditangani`.
6. Endpoint mode dan status memperbarui percakapan.
7. Halaman pengaturan menampilkan status koneksi tanpa token rahasia.

Test memakai database `edumindai_test`, `QUEUE_CONNECTION=sync`, dan
`Http::fake` untuk Graph API — **tidak ada pesan WhatsApp sungguhan** yang
dikirim saat pengujian.

### 4.2 Manual di browser

Prasyarat: sudah `php artisan migrate`, `npm run build`, dan login sebagai
admin. Isi `.env`: `WHATSAPP_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`,
`WHATSAPP_BUSINESS_ACCOUNT_ID`, `WHATSAPP_VERIFY_TOKEN`, `WHATSAPP_APP_SECRET`,
`WHATSAPP_GRAPH_VERSION`, `WHATSAPP_AI_ENABLED`.

1. **Dashboard** — buka `/admin/whatsapp`. Kartu statistik harus sama dengan
   jumlah baris di tabel `whatsapp_conversations` / `whatsapp_messages`.
2. **Inbox** — buka `/admin/whatsapp/inbox`. Coba `?search=<nama atau nomor>`
   dan `?status=menunggu_admin`; hasil harus konsisten.
3. **Panel chat** — buka salah satu percakapan. Badge belum dibaca di daftar
   harus hilang dan `unread_for_admin` menjadi 0 di DB.
4. **Balas** — tulis pesan, tekan Enter. Pesan harus muncul dan status
   percakapan berubah menjadi `ditangani`. Tanpa kredensial Meta yang valid,
   pesan akan berstatus `failed` dan error ditampilkan di banner.
5. **Ambil alih / Aktifkan AI / Selesaikan** — klik tiap tombol dan pastikan
   `mode`/`status` di DB berubah serta AI berhenti/mulai membalas.
6. **Polling** — buka dua tab, kirim pesan dari tab lain (atau dari webhook),
   tunggu ≤ 10 detik; thread harus menyegarkan sendiri.
7. **Pengaturan** — buka `/admin/whatsapp/pengaturan`. Token dan app secret
   tidak boleh tampil (harus tersamarkan/kosong).
8. **Responsif** — perkecil lebar jendela; daftar percakapan dan thread harus
   tetap bisa dipakai.

### 4.3 Webhook (butuh kredensial Meta)

Arahkan callback Meta ke `https://<domain>/api/webhooks/whatsapp` (GET untuk verifikasi,
POST bertanda tangan `X-Hub-Signature-256`) dengan verify token yang sama
di `.env`, lalu kirim pesan dari nomor pelanggan. Pesan harus tersimpan di
`whatsapp_messages` dan muncul di inbox tanpa refresh manual.

---

## 5. Aktivasi live (WhatsApp sungguhan)

Rantai yang harus hidup agar pelanggan benar-benar dilayani lewat WhatsApp:

```
WhatsApp pelanggan
  → Meta Cloud API
  → POST /api/webhooks/whatsapp  (signature X-Hub-Signature-256)
  → tabel whatsapp_* + antrean (QUEUE_CONNECTION=database)
  → CustomerServiceResponder → Gemini API
  → WhatsAppMessenger → POST graph.facebook.com/.../messages
  → balasan muncul di WhatsApp pelanggan
```

### 5.1 Yang sudah disiapkan (terverifikasi)

- `.env`: `WHATSAPP_VERIFY_TOKEN` diisi (sebelumnya kosong, sehingga verifikasi
  Meta selalu 403). Nilainya bisa dilihat dengan
  `grep WHATSAPP_VERIFY_TOKEN .env` dan **harus disalin ke Meta Dashboard**.
- `WHATSAPP_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`, `WHATSAPP_APP_SECRET` terisi dan
  token Meta terbukti valid (panggilan baca Graph API → HTTP 200, nomor
  `+1 555-644-7148`, nama "Test Number").
- `GEMINI_API_KEY` terisi; `CustomerServiceResponder::aiEnabled()` = `true`.
- Tunnel publik Cloudflare Quick Tunnel aktif; endpoint webhook sudah diuji dari
  internet: challenge GET ter-echo (200), token salah 403, POST tanpa signature 403.

### 5.2 Yang harus dijalankan saat uji live

Tiga proses ini wajib hidup bersamaan (terminal terpisah):

```sh
php artisan serve --host=127.0.0.1 --port=8000     # aplikasi
php artisan queue:work --tries=3 --sleep=1        # pemroses pesan + balasan AI
./tools/cloudflared.exe tunnel --url http://127.0.0.1:8000 --no-autoupdate
```

`cloudflared.exe` disimpan di `tools/` (diabaikan Git). Tanpa worker, pesan
masuk hanya tersimpan dan AI tidak pernah membalas karena job menumpuk di tabel
`jobs`.

URL tunnel berubah setiap kali `cloudflared` dijalankan ulang. Ambil URL baru
dari outputnya, formatnya `https://<kata-kata-acak>.trycloudflare.com`.

### 5.3 Pendaftaran di Meta Dashboard (wajib, sekali)

1. Buka **Meta App Dashboard → WhatsApp → Configuration**.
2. Isi **Callback URL**: `https://<url-tunnel>/api/webhooks/whatsapp`
3. Isi **Verify token**: nilai `WHATSAPP_VERIFY_TOKEN` dari `.env`.
4. Klik **Verify and save** (harus sukses; kalau gagal, cek tunnel dan token).
5. **Manage** subscription → centang field **messages** → Save.
6. Di **API Setup**, pastikan nomor WhatsApp pelanggan sudah terdaftar sebagai
   **recipient** (nomor uji Meta hanya bisa membalas nomor yang terdaftar, max 5).

### 5.4 Uji nyata

Kirim pesan dari WhatsApp pelanggan ke nomor bisnis (+1 555-644-7148), misalnya
"Halo, apa saja fitur EduMindAI?". Yang harus terjadi:

1. `whatsapp_webhook_events` bertambah satu baris dengan `processed_at` terisi.
2. `whatsapp_messages` berisi pesan masuk (`direction=in`) dan balasan AI
   (`direction=out`, `sender_type=bot`).
3. Balasan muncul di WhatsApp pelanggan dan statusnya berubah
   `sent → delivered → read` mengikuti event Meta.
4. Percakapan muncul di `/admin/whatsapp/inbox` (polling ≤ 10 detik).
5. Setelah admin klik **Ambil alih**, pesan pelanggan berikutnya tidak lagi
   dibalas AI.

Cek cepat tanpa membuka aplikasi:

```sh
php artisan tinker --execute="echo App\Models\WhatsappMessage::latest('id')->first()?->only(['direction','sender_type','status','body']);"
```

---

## 6. Batasan yang belum diverifikasi

- Pesan WhatsApp nyata dari ponsel pelanggan belum diuji: menunggu pendaftaran
  Callback URL di Meta Dashboard (§5.3), yang butuh akses akun Meta pengguna.
- `WHATSAPP_APP_SECRET` belum bisa dicocokkan dengan app Meta tanpa App ID;
  bila secret berbeda, semua POST Meta akan ditolak 403 (terlihat di log
  `storage/logs/laravel.log`).
- Nomor bisnis masih **Test Number** Meta, jadi hanya nomor penerima uji yang
  terdaftar yang bisa berkomunikasi.
- Foto profil pelanggan memakai inisial karena backend belum menyimpan foto.
- Polling memuat ulang seluruh halaman (bukan delta pesan); lihat §3.
