# Analisis Proyek & Rancangan Integrasi WhatsApp AI Customer Service
### EduMindAI — Laravel 13 / MySQL

> **Status dokumen:** analisis dan rancangan saja. **Belum ada perubahan kode aplikasi,
> rute, database, atau desain halaman.** Dokumen ini disusun sebagai dasar keputusan
> sebelum implementasi fitur WhatsApp AI Customer Service.
>
> Tanggal: 6 Desember 2026 · Lingkup: seluruh aplikasi EduMindAI · Sifat: read-only review

---

## 1. Ringkasan Eksekutif

EduMindAI adalah aplikasi Laravel 13.43 (PHP 8.3, MySQL) dengan lima area produk:
belajar (Materi Belajar AI), AI Assistant, Rangkuman AI, Latihan Soal, Study Planner +
Statistik, serta Admin Panel. Autentikasi berbasis sesi (`web` guard) dengan dua role
(`admin`, `user`) dan status akun (`aktif`, `nonaktif`). Integrasi AI sudah terpusat di
`GeminiClient` dengan tiga mode: teks, JSON terstruktur, dan percakapan multi-giliran.

**Kesiapan untuk WhatsApp CS: baik, tetapi ada empat prasyarat penting.**

1. **Belum ada jalur HTTP publik non-sesi.** Semua rute berada di `routes/web.php`;
   tidak ada `routes/api.php`, tidak ada webhook, dan `SetLocale` yang di-append ke
   grup `web` memakai session. Webhook WhatsApp harus berada di luar middleware
   `web` (tanpa CSRF/session) atau memakai pengecualian CSRF eksplisit.
2. **Ada tabrakan nama domain.** Model `Conversation`/`Message` dan tabel
   `conversations`/`messages` sudah dipakai AI Assistant pribadi siswa. Fitur WhatsApp
   tidak boleh menumpang tabel itu (selain melanggar aturan "jangan ubah database",
   riwayat chat pribadi akan bercampur dengan antrean CS).
3. **Belum ada worker antrean yang terdokumentasi.** `QUEUE_CONNECTION=database` dan
   tabel `jobs` tersedia, tetapi tidak ditemukan konfigurasi worker (Supervisor/Docker/
   Horizon) di repo. Balasan AI tidak boleh dikerjakan sinkron di dalam request webhook.
4. **Repo sedang dalam kondisi "kotor".** 93 path belum di-commit (80 modified,
   13 untracked), termasuk fitur AI Assistant yang baru. Semua file yang akan disentuh
   WhatsApp CS (`routes/web.php`, `bootstrap/app.php`, `config/services.php`,
   `.env.example`, `app/Models/User.php`, `resources/js/app.js`, sidebar admin)
   berada di antaranya. **Commit/pisahkan pekerjaan yang ada lebih dulu.**

**Rekomendasi arsitektur singkat:** webhook publik → verifikasi signature → simpan
idempoten → `dispatch` job → balas 200 cepat; worker memanggil layanan AI (reuse
`GeminiClient`) lalu mengirim balasan lewat `WhatsAppClient`; admin memantau dan
mengambil alih percakapan dari **inbox baru di Admin Panel**. Semua tabel baru,
tidak ada tabel lama diubah.

**Baseline terverifikasi:** `php artisan test` → **121 passed (650 assertions)**,
durasi ±52 detik. PHP 8.3.31, Composer 2.11.1, Laravel 13.43.0.

---

## 2. Metode Pemeriksaan

| Aspek | Yang diperiksa |
|---|---|
| Struktur | 91 file PHP di `app/`, 30 file migrasi, struktur `resources/views`, `resources/js`, `routes`, `config`, `lang` |
| Rute | `php artisan route:list` → 105 rute terdaftar (54 GET, 28 POST, 9 PUT, 12 DELETE, 2 PATCH), seluruhnya di `routes/web.php` |
| Controller/Service/Model | Seluruh controller utama, `GeminiClient`, `AiAssistantService`, `AiSummaryGenerator`, `MaterialAiService`, `QuizGrader`, model `User`, `Conversation`, `Message`, `ActivityLog` |
| Database | 30 migrasi (tabel pengguna, planner, kuis, materi, AI, admin, conversation/message) |
| Autentikasi | `bootstrap/app.php`, middleware `active`/`admin`, `LoginRequest`, Google OAuth, reset password, sesi database |
| AI | `config/services.php` blok `gemini`, `GeminiClient`, prompt `AiAssistantService`, pola `Http::fake` pada tes |
| UI | Layout `app`, `admin`, `chat`, `auth`, `landing`; komponen sidebar/stat/card/form; tema Tailwind 4 + Alpine; registri ikon Lucide |
| Operasional | `.env.example`, driver queue/session/cache, timezone, locale, build Vite |
| Status repo | `git status`, `git log`, `AGENT_COORDINATION.md` |

Pemeriksaan bersifat baca-saja. Satu-satunya hal yang dijalankan adalah test suite
(baseline) dan perintah `route:list`/`about`; tidak ada migrasi, seeder, atau tulis DB.

---

## 3. Hasil Pemeriksaan Proyek

### 3.1 Stack dan struktur folder

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 13.43.0, PHP ^8.3 (lokal 8.3.31) |
| Database | MySQL (`DB_DATABASE=edumindai`), sesi & cache & queue memakai database |
| Frontend | Blade + Alpine.js 3.17 + Tailwind CSS 4 (`@tailwindcss/vite`) + Vite 8 |
| Utilitas UI | Lucide (ikon), `marked` + `dompurify` (render Markdown jawaban AI) |
| AI | Google Gemini via HTTP langsung (`GeminiClient`), model default `gemini-3.5-flash` |
| PDF | `barryvdh/laravel-dompdf`, `smalot/pdfparser` untuk Rangkuman AI |
| OAuth | `laravel/socialite` (Google) |
| Dev tooling | Laravel Boost 2.10, Pint, PHPUnit 12, Pail |

Struktur utama:

```
app/
  Http/Controllers/        # 31 controller: Auth, Admin/*, Quiz, Material, Study*, AI
  Http/Middleware/         # SetLocale, EnsureUserIsActive, EnsureUserIsAdmin
  Http/Requests/           # validasi form (Auth, Admin, Quiz, Study, AI)
  Models/                  # 26 model Eloquent
  Services/                # GeminiClient, AiAssistantService, AI Summary/Material, QuizGrader
  Support/                 # AppVersion, ReleaseNotes, MaterialDocument, StudySubjectResolver
resources/
  views/{ai-assistant,ai-summary,materials,quiz,study-planner,study-analytics,admin,auth,components,layouts,partials}
  js/{app.js,ai-assistant.js}
  css/app.css
routes/web.php             # SATU-SATUNYA file rute (tidak ada api.php / console.php hanya inspire)
database/migrations/       # 30 migrasi
tests/Feature/             # 15 file feature test
```

### 3.2 Routing

- Semua rute di `routes/web.php`; tidak ada `routes/api.php`.
- Tiga zona:
  1. **Publik:** `/`, `/avatars/{user}`, `/app/version`.
  2. **Guest:** login, register, Google OAuth, forgot/reset password.
  3. **`auth` + `active`:** dashboard, planner, materi, AI Assistant, rangkuman,
     kuis, profil, pengaturan, logout.
  4. **`auth` + `active` + `admin`:** seluruh `/admin/*`.
- AI Assistant punya throttle: `POST /ai-assistant/messages` → `throttle:20,1`,
  regenerate → `throttle:15,1`.
- Pola respons campuran: halaman Blade (redirect + flash) dan endpoint JSON
  (AI Assistant) yang dipanggil `fetch` dari Alpine.
- **Tidak ada rute webhook, tidak ada rute publik untuk menerima POST dari pihak
  ketiga, dan tidak ada pengecualian CSRF.**

### 3.3 Controller, service, dan pola kode

- Controller ramping; validasi dipisah ke Form Request; logika AI di `app/Services`.
- `AiAssistantController` menyimpan pesan pengguna **sebelum** memanggil AI agar input
  tidak hilang saat AI gagal; kegagalan `AiServiceException` → HTTP 503 + `retryable`.
- `AiAssistantService` membatasi konteks: 20 pesan terakhir dan 12.000 karakter,
  membangun system prompt "Mindy" (bahasa Indonesia, ramah, anti-halusinasi).
- `GeminiClient`:
  - `generateText()`, `generateJson($prompt, $schema, $system)`, `chat($turns, $system)`;
  - API key dari `config('services.gemini.key')`, header `x-goog-api-key`;
  - timeout 45 s, connect timeout 10 s, `temperature 0.4`, `maxOutputTokens 4096`;
  - memetakan 401/403, 429, dan error lain ke pesan ramah;
  - **tidak ada retry/backoff, tidak ada pencatatan usage token, tidak ada antrean.**
- Model memakai atribut PHP `#[Fillable]` / `#[Hidden]` (gaya Laravel 13), bukan
  properti `$fillable`.
- Relasi kepemilikan selalu di-scope ke user: `$request->user()->aiSummaries()->findOrFail(...)`.
  Pola ini wajib ditiru untuk data CS admin.

### 3.4 Database

±33 tabel dari 30 migrasi. Yang relevan untuk integrasi:

| Kelompok | Tabel |
|---|---|
| Pengguna & keamanan | `users`, `password_reset_tokens`, `sessions`, `login_attempts`, `activity_logs` |
| AI Assistant | `conversations` (user_id, title), `messages` (conversation_id, role, content) |
| AI lain | `ai_summaries`, `study_materials`, `material_*` (progres/favorit/rangkuman/tutor) |
| Pembelajaran | `study_subjects/schedules/tasks/goals/sessions/progress`, `quiz_*`, `questions`, `learning_materials` |
| Sistem | `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

Catatan penting:

- Tabel `messages` **sudah terpakai** dan `Message::ROLE_USER/ASSISTANT` adalah domain
  chat pribadi. Jangan menambah kolom WhatsApp ke tabel ini.
- `activity_logs` punya `ACTION_LABELS` statis di `app/Models/ActivityLog.php`; aksi
  baru harus ditambahkan di sana agar label admin panel rapi.
- Semua waktu disimpan default **UTC** (`artisan about` → timezone UTC). Perhitungan
  jendela 24 jam WhatsApp harus memakai UTC di DB dan dikonversi hanya saat tampil.

### 3.5 Autentikasi dan role

- Guard `web`, sesi disimpan di tabel `sessions` (`SESSION_DRIVER=database`).
- Registrasi manual + Google OAuth; reset password memakai notifikasi kustom.
- Role bukan package pihak ketiga: kolom `users.role` (`admin`/`user`) dengan
  `User::isAdmin()`; status `users.status` (`aktif`/`nonaktif`) dengan `isActive()`.
- Middleware:
  - `active` → logout paksa + redirect login bila akun nonaktif;
  - `admin` → 403 bila bukan admin aktif;
  - `SetLocale` → bahasa dari cookie `edumind_locale` atau session, default `id`.
- Login attempt dicatat (`login_attempts`), aktivitas admin dicatat (`ActivityLog::record`).
- **Tidak ada token API / Sanctum / Passport.** Karena itu webhook tidak bisa memakai
  autentikasi user; keamanannya harus lewat signature Meta + verify token.
- Pandangan pengguna CS: pelanggan WhatsApp **bukan** user aplikasi. Tidak ada konsep
  "tamu" di domain ini; jangan memaksa login untuk percakapan WhatsApp.

### 3.6 Integrasi Gemini yang sudah ada

- Konfigurasi: `config/services.php` → `gemini.key`, `model`, `base_url`, `timeout`.
- Dipakai bersama oleh: AI Assistant, Rangkuman AI (`AiSummaryGenerator`),
  Materi Belajar AI (`MaterialAiService`, `MaterialQuizService`).
- Kegagalan dinormalisasi oleh `AiServiceException`; halaman menampilkan pesan ramah.
- **Satu kunci API global, tanpa kuota per fitur.** Menambah beban WhatsApp CS
  berpotensi menghabiskan kuota Gemini untuk fitur belajar. Perlu pembatas terpisah
  (harian per nomor + global) dan fallback non-AI.
- Gemini hanya menerima teks pada implementasi saat ini (belum ada input gambar/audio).

### 3.7 Desain dashboard dan komponen UI

- Tema gelap default (`night-950`, `brand-*`, token `ink`, `muted`), mode terang via
  class `.light`; tema disimpan di `localStorage` lewat `partials/theme-script`.
- Layout terpisah: `layouts/app` (siswa), `layouts/admin` (admin), `layouts/chat`
  (AI Assistant full-height), `layouts/auth`, `layouts/landing`.
- Alpine dipakai untuk drawer sidebar, toast global (`x-on:toast.window`), modal
  konfirmasi, chart, dan state halaman.
- Komponen reusable: `x-app.sidebar`, `x-app.nav-link`, `x-app.stat-card`,
  `x-app.empty-state`, `x-app.form-field`, `x-app.input`, `x-admin.sidebar`,
  `x-admin.confirm-modal`, `x-auth.*`.
- **Ikon Lucide harus didaftarkan manual** di `resources/js/app.js` (import + objek
  `createIcons`). Ikon yang tidak terdaftar akan tampil kosong.
- Kelas Tailwind baru di Blade otomatis terdeteksi Tailwind 4, tetapi aset harus
  di-build (`npm run build`) agar tampil di produksi.
- Admin Panel memiliki 32 rute: dashboard, pengguna, materi, kuis/soal, keamanan,
  akun. Sidebar admin sudah punya grup "Pengembangan" berisi item `disabled`
  ("Laporan", "Pengaturan Sistem") — pola yang tepat untuk menaruh menu baru
  sebelum fitur siap.

### 3.8 Operasional

| Item | Nilai | Implikasi WhatsApp CS |
|---|---|---|
| Queue | `database` | Perlu `php artisan queue:work`; tanpa worker balasan tidak terkirim |
| Session | `database` | Request webhook di grup `web` akan membuat baris sesi sia-sia |
| Cache | `database` | Bisa dipakai untuk dedupe/rate limit jangka pendek |
| Broadcast | `log` | Tidak ada realtime; inbox admin pakai polling, bukan websocket |
| Timezone | UTC | Simpan `window_expires_at` UTC |
| Locale | `id` (fallback `en`) | Balasan CS sebaiknya Indonesia; `lang/en.json` hanya untuk UI |
| APP_URL | `http://localhost:8000` | Webhook butuh HTTPS publik (tunnel) saat development |
| Build | Vite | Perubahan JS/Blade perlu `npm run build` |

### 3.9 Status Git dan koordinasi

- 6 commit; commit terakhir `912a5a6` ("fitur V3").
- **93 path belum di-commit:** 80 `M`, 13 `??`. Termasuk AI Assistant
  (`AiAssistantController`, `Conversation`, `Message`, `AiAssistantService`,
  migrasi `conversations`, view `ai-assistant/*`, `layouts/chat`, `lang/`, tes).
- `AGENT_COORDINATION.md` menyebut commit terakhir `3a014f0`, jadi bagian "Status
  Terkini" sudah tertinggal dari kenyataan repo.
- Banyak file yang akan disentuh fitur WhatsApp masih berstatus belum di-commit.
  Ini risiko konflik tertinggi dalam proyek saat ini.

---

## 4. Aset yang Bisa Dipakai Ulang (tanpa menulis ulang)

| Kebutuhan WhatsApp CS | Sudah tersedia | Catatan |
|---|---|---|
| Klien AI percakapan | `GeminiClient::chat()` | Signature cocok; tambahkan pembatas kuota |
| Gaya prompt & nada | `AiAssistantService` (Mindy) | Buat prompt CS terpisah; jangan campur domain belajar |
| Normalisasi error AI | `AiServiceException` | Bisa dipakai apa adanya |
| Antrean | tabel `jobs`, driver database | Butuh worker + job baru |
| Panel admin & otorisasi | middleware `admin`, layout admin, komponen | Inbox baru mengikuti pola yang ada |
| Audit aktivitas | `ActivityLog::record()` | Tambah label aksi WhatsApp |
| Pola UI fetch/Alpine | `resources/js/ai-assistant.js` | Tiru untuk inbox & polling |
| Tes HTTP palsu | `Http::fake` di `AiAssistantTest` | Tiru untuk Meta Graph API |
| Bahasa & format | `lang/en.json`, locale switch | Balasan CS tetap Bahasa Indonesia |

---

## 5. Potensi Konflik dan Risiko

### 5.1 Konflik teknis (wajib diselesaikan sebelum coding)

| # | Konflik | Tingkat | Dampak | Mitigasi |
|---|---|---|---|---|
| K1 | `routes/web.php` + `bootstrap/app.php` masih belum di-commit dan akan ditambah rute webhook | **Tinggi** |Perubahan rute hilang/tertimpa saat merge | Commit dulu; tambah blok rute terpisah di akhir file |
| K2 | Nama `Conversation`, `Message`, tabel `conversations`, `messages` sudah dipakai | **Tinggi** | Salah model, data chat pribadi bercampur CS | Model/tabel baru berprefix `Whatsapp*` / `whatsapp_*` |
| K3 | Webhook masuk ke middleware `web` → CSRF 419 + session DB + `SetLocale` | **Tinggi** | Meta gagal verifikasi/kirim event | Daftarkan `routes/api.php` di `bootstrap/app.php`; jangan taruh di grup `web` |
| K4 | 93 file belum di-commit, termasuk `config/services.php`, `.env.example`, `User.php`, `app.js`, sidebar admin | **Tinggi** | Konflik & kehilangan pekerjaan agent lain | Buat branch fitur setelah commit; klaim file di `AGENT_COORDINATION.md` |
| K5 | `GeminiClient` tanpa retry/backoff/kuota; dipakai 4 fitur | **Sedang** | Kuota habis, balasan CS lambat/gagal | Batas harian per nomor + global, fallback FAQ statis, retry terbatas |
| K6 | Tidak ada worker antrean di repo | **Sedang** | Job menumpuk, pelanggan tidak dibalas | Dokumentasikan & jalankan worker; health check `queue:monitor` |
| K7 | `ActivityLog::ACTION_LABELS` statis | **Sedang** | Aksi WA tampil sebagai teks mentah | Tambah label di file (setelah commit) |
| K8 | Ikon Lucide manual di `app.js` | **Rendah** | Ikon inbox tidak muncul | Daftarkan ikon baru + `npm run build` |
| K9 | `BROADCAST_CONNECTION=log` | **Rendah** | Tidak ada update realtime | Polling 5–10 detik; upgrade nanti bila perlu |
| K10 | Timezone UTC vs WIB | **Rendah** | Salah hitung jendela 24 jam | Simpan UTC, tampilkan dengan locale |

### 5.2 Konflik produk / batasan yang harus dihormati

- **Jangan hapus/ubah fitur lama.** WhatsApp CS adalah penambahan: webhook baru,
  tabel baru, menu admin baru. Tidak menyentuh AI Assistant siswa.
- **Jangan ubah desain halaman lain.** Satu-satunya perubahan UI pada halaman lama
  adalah **satu item menu** di sidebar admin. Halaman siswa tidak berubah.
- **Jangan ubah database sekarang.** Rancangan tabel di bawah adalah usulan untuk
  fase implementasi, bukan aksi saat ini.
- **Jangan mencampur identitas.** Pelanggan WhatsApp bukan user login; admin yang
  membalas tetap user admin. Jangan membuat akun otomatis dari nomor WhatsApp.
- **Privasi (UU PDP).** Nomor WhatsApp adalah data pribadi. Perlu dasar pemrosesan,
  retensi terbatas, akses admin terbatas, dan larangan menyalin data pelanggan ke
  prompt AI tanpa kebutuhan.
- **Kebijakan Meta.** Balasan bebas hanya dalam **customer service window 24 jam**
  sejak pesan terakhir pelanggan. Di luar itu hanya **template yang disetujui**.
  Percakapan harus dimulai pelanggan (opt-in); jangan mengirim broadcast tanpa opt-in.
- **Biaya.** Pengiriman ke pelanggan dapat dikenai biaya per pesan sesuai kategori
  dan negara. Perlu pagu biaya/kuota AI dan pemantauan.

### 5.3 Risiko operasional

1. **Webhook tidak bisa diakses publik** saat dev (localhost). Solusi: tunnel HTTPS
   (cloudflared/ngrok), lalu daftarkan URL-nya di Meta App Dashboard.
2. **Meta mengirim ulang event** jika tidak menerima 200 cepat. Wajib idempotensi
   berbasis `wamid` + respons < 5 detik.
3. **Tanpa signature verification**, siapa pun bisa memicu balasan AI berbayar.
4. **Media masuk** (gambar/voice/PDF) tidak didukung `GeminiClient` saat ini; fase awal
   harus menjawab dengan pesan fallback + eskalasi, bukan gagal diam.
5. **Balasan panjang** >4096 karakter ditolak WhatsApp; perlu pemecahan pesan.
6. **Format Markdown Gemini** tidak dirender WhatsApp; perlu konversi ke format
   WhatsApp (`*tebal*`, `_miring_`, ```mono```) atau prompt khusus.
7. **Kebocoran rahasia** bila payload webhook/exception dicatat mentah (token,
   nomor telepon). Log harus disaring.

---

## 6. Rancangan Arsitektur WhatsApp Cloud API

### 6.1 Gambaran alur

```
                          ┌──────────────────────────────┐
  Pelanggan WhatsApp ───▶ │  Meta WhatsApp Cloud API     │
                          └──────────┬───────────────────┘
                                     │ POST /api/webhooks/whatsapp
                                     │ X-Hub-Signature-256
                                     ▼
                    ┌────────────────────────────────────┐
                    │ WhatsAppWebhookController          │
                    │ 1. verifikasi signature (HMAC)     │
                    │ 2. validasi phone_number_id        │
                    │ 3. simpan event (idempoten wamid)  │
                    │ 4. dispatch job                    │
                    │ 5. 200 OK < 5 detik                │
                    └──────────────┬─────────────────────┘
                                   │ queue (database)
                                   ▼
                    ┌────────────────────────────────────┐
                    │ ProcessIncomingWhatsAppMessage     │
                    │ - resolve contact & conversation   │
                    │ - simpan pesan masuk               │
                    │ - putuskan: AI / manusia / tutup   │
                    └───────┬──────────────────┬─────────┘
                            │                  │
                  mode bot  │                  │ mode human / eskalasi
                            ▼                  ▼
             ┌──────────────────────┐   ┌──────────────────────────┐
             │ CustomerService      │   │ Inbox Admin (polling)    │
             │ Responder (Gemini)   │   │ - lihat & balas          │
             │ + guardrail + limit  │   │ - ambil alih / tutup     │
             └──────────┬───────────┘   └────────────┬─────────────┘
                        │                            │
                        ▼                            ▼
             ┌────────────────────────────────────────────┐
             │ SendWhatsAppMessage job                    │
             │ WhatsAppClient → Graph API /messages       │
             │ simpan status: queued→sent→delivered→read  │
             └────────────────────────────────────────────┘
```

### 6.2 Komponen dan tanggung jawab

| Komponen | Tanggung jawab | Tidak boleh |
|---|---|---|
| `WhatsAppWebhookController` | Verifikasi GET, terima POST, validasi amplop, simpan event, dispatch, balas 200 | Memanggil Gemini atau Graph API secara sinkron |
| `VerifyWhatsAppSignature` (middleware) | Hitung HMAC-SHA256 raw body dengan app secret, bandingkan `hash_equals` | Membaca body hasil re-encode |
| `WhatsAppWebhookParser` | Normalisasi payload Meta → DTO internal (pesan/status) | Menyentuh DB |
| `WhatsAppClient` | Kirim teks/template, tandai dibaca, unduh media, retry terbatas | Menyimpan state percakapan |
| `ProcessIncomingWhatsAppMessage` (job) | Idempotensi, simpan pesan, tentukan mode, panggil responder, dispatch pengiriman | Memblokir request webhook |
| `CustomerServiceResponder` | Susun konteks + prompt CS, panggil `GeminiClient`, bersihkan & potong jawaban | Mengarang status akun/pesanan; membocorkan prompt |
| `WhatsAppFormatter` | Markdown → format WhatsApp, pecah 4096 karakter, buang HTML | Mengirim HTML mentah |
| `Admin\WhatsAppConversationController` | Daftar/detail percakapan, balas, ambil alih, tutup, assign | Menyentuh percakapan tanpa otorisasi admin |
| `SendWhatsAppMessage` (job) | Kirim ke Graph API, perbarui status, catat error | Mengulang tanpa batas |

**Keputusan kunci:** webhook di `routes/api.php` (tanpa session/CSRF/locale), bukan di
`routes/web.php`. Pendaftaran di `bootstrap/app.php`:

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

Ini penambahan konfigurasi, bukan perubahan perilaku rute lama. Alternatif yang tidak
disarankan: taruh di `web.php` lalu `validateCsrfTokens(except: ['webhooks/whatsapp'])`
— tetap membuat sesi DB dan menjalankan `SetLocale` untuk setiap event Meta.

### 6.3 Kontrak webhook

**Verifikasi (GET)** — Meta mengirim:

```
GET /api/webhooks/whatsapp?hub.mode=subscribe
    &hub.verify_token=<VERIFY_TOKEN>
    &hub.challenge=<CHALLENGE>
```

- Bandingkan `hub.verify_token` dengan env; jika cocok balas **200 text/plain**
  berisi `hub.challenge` **apa adanya** (bukan JSON).
- Catatan PHP: titik pada nama parameter diubah menjadi garis bawah, sehingga di
  Laravel nilainya dibaca `$request->query('hub_mode')`, `hub_verify_token`,
  `hub_challenge` (atau `$request->query('hub.mode')` pada versi yang menormalkan).
  Gunakan pembacaan eksplisit dan uji keduanya.

**Event (POST)** — amplop:

```json
{
  "object": "whatsapp_business_account",
  "entry": [{
    "id": "<WABA_ID>",
    "changes": [{
      "field": "messages",
      "value": {
        "messaging_product": "whatsapp",
        "metadata": { "display_phone_number": "...", "phone_number_id": "..." },
        "contacts": [{ "profile": { "name": "Nama" }, "wa_id": "62812..." }],
        "messages": [{
          "from": "62812...", "id": "wamid....", "timestamp": "1765...",
          "type": "text", "text": { "body": "Halo" }
        }]
      }
    }]
  }]
}
```

- `value.statuses[]` membawa update `sent`/`delivered`/`read`/`failed` dengan
  `id` (wamid) dan `errors[]`; tangani di jalur terpisah.
- `value.messages[]` bisa berisi tipe `text`, `image`, `document`, `audio`,
  `interactive`, `button`, `location`, dll. Fase 1 hanya `text`.
- **Idempotensi:** simpan `wamid` dengan unique index; event duplikat diabaikan.
- **Signature:** `X-Hub-Signature-256: sha256=<hex>` = HMAC-SHA256 dari **raw body**
  memakai **App Secret**, dibandingkan `hash_equals`. Tolak dengan 403 bila tidak
  cocok. Jangan pernah log signature/app secret.

**Pengiriman (outbound):**

```
POST https://graph.facebook.com/{GRAPH_VERSION}/{PHONE_NUMBER_ID}/messages
Authorization: Bearer <ACCESS_TOKEN>
Content-Type: application/json

{
  "messaging_product": "whatsapp",
  "recipient_type": "individual",
  "to": "62812...",
  "type": "text",
  "text": { "preview_url": false, "body": "Halo, ada yang bisa dibantu?" }
}
```

- Balasan bebas hanya berlaku dalam **jendela 24 jam** sejak pesan terakhir pelanggan.
- Tandai dibaca: `{"messaging_product":"whatsapp","status":"read","message_id":"wamid..."}`.
- Template: `{"type":"template","template":{"name":"...","language":{"code":"id"}}}`;
  nama/bahasa/parameter harus sesuai template yang disetujui di Meta.
- Media masuk: `GET /{media_id}` (Bearer) → URL sementara → unduh dengan Bearer.
- **Pin versi Graph API** di konfigurasi (mis. `v26.0`); versi terbaru berubah
  berkala (v27.0 dirilis November 2026), jadi jangan hardcode di banyak tempat.

### 6.4 Usulan skema data (fase implementasi, belum dibuat)

Semua tabel **baru**, tidak mengubah tabel lama.

**`whatsapp_contacts`**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `wa_id` | string(32) unique | Nomor dalam format internasional tanpa `+` |
| `bsuid` | string nullable | Business-scoped user ID (Meta dapat mengirim ini, nomor bisa tidak ada) |
| `profile_name` | string(120) nullable | Dari `contacts[].profile.name` |
| `user_id` | FK nullable → users | Tautan opsional ke siswa; **tidak** dibuat otomatis |
| `last_inbound_at` | timestamp nullable | Dasar jendela 24 jam |
| `opted_in_at` | timestamp nullable | Bukti opt-in |
| `blocked_at` | timestamp nullable | Untuk spam |
| timestamps | | |

**`whatsapp_conversations`**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `contact_id` | FK → whatsapp_contacts | cascade |
| `status` | string(20) | `bot`, `menunggu_admin`, `ditangani`, `selesai` |
| `assigned_admin_id` | FK nullable → users | Admin yang mengambil alih |
| `last_message_at` | timestamp | Urutan inbox |
| `window_expires_at` | timestamp nullable | `last_inbound_at + 24 jam` (UTC) |
| `last_message_preview` | string(200) nullable | Untuk daftar |
| `unread_for_admin` | unsigned int default 0 | Badge |
| timestamps | | index `(status, last_message_at)` |

**`whatsapp_messages`**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `conversation_id` | FK | cascade |
| `wamid` | string(191) unique nullable | ID pesan Meta; null untuk draft internal |
| `direction` | string(10) | `in` / `out` |
| `sender_type` | string(20) | `contact`, `bot`, `admin`, `system` |
| `admin_id` | FK nullable → users | Bila dibalas admin |
| `type` | string(20) | `text`, `image`, `document`, `template`, ... |
| `body` | text nullable | Teks / caption |
| `payload` | json nullable | Payload mentah yang sudah disaring |
| `status` | string(20) | `received`, `queued`, `sent`, `delivered`, `read`, `failed` |
| `error_code` | string(20) nullable | Kode error Meta |
| `ai_tokens` | unsigned int nullable | Pemantauan biaya |
| `sent_at` / `delivered_at` / `read_at` | timestamp nullable | |
| timestamps | | index `(conversation_id, id)` |

**`whatsapp_webhook_events`** (opsional, disarankan untuk audit/idempotensi)

`id`, `event_key` (wamid atau hash payload, unique), `field`, `payload` json,
`processed_at`, `error`, timestamps. Retensi dibatasi (mis. 30 hari).

**`whatsapp_quick_replies`** (fase 4, opsional): `title`, `body`, `is_active`,
`sort_order`, `created_by`.

### 6.5 Alur balasan AI dan handoff

1. Pesan masuk disimpan; jika percakapan `status = ditangani/menunggu_admin`,
   **AI tidak membalas** (manusia yang menjawab).
2. Jika `status = bot` dan AI aktif:
   - ambil 10–20 pesan terakhir sebagai konteks (batasi karakter);
   - sertakan FAQ/kebijakan ringkas dari konfigurasi (bukan data pribadi);
   - panggil `GeminiClient::chat()` dengan system prompt CS;
   - validasi keluaran: buang HTML, batasi panjang, konversi format WhatsApp;
   - simpan pesan `sender_type=bot`, kirim lewat job.
3. Eskalasi ke admin bila:
   - pelanggan mengetik kata kunci ("admin", "manusia", "komplain", "refund"),
   - topik di luar kendali (akun, pembayaran, hukum, data pribadi),
   - AI gagal/timeout/kuota habis,
   - pelanggan meminta manusia.
4. Saat admin membalas pertama kali → `status = ditangani`, `assigned_admin_id` diisi;
   AI berhenti. Admin dapat mengembalikan ke bot atau menutup percakapan.
5. Jendela 24 jam lewat → AI/admin tidak boleh mengirim teks bebas; tampilkan
   peringatan di inbox dan tawarkan template yang disetujui.

**System prompt CS (usulan prinsip, bukan teks final):** identitas sebagai asisten
EduMindAI (bukan manusia, tidak mengaku admin), Bahasa Indonesia ramah, jawab hanya
seputar produk/kendala belajar/akun, jangan mengarang kebijakan, jangan meminta
password/OTP/data pembayaran, tawarkan eskalasi, jawaban singkat (≤ ~900 karakter),
format WhatsApp.

### 6.6 Pembatas, biaya, dan performa

- **Batas AI:** per nomor (mis. 20 balasan/jam, 100/hari) dan global (mis. 500/hari),
  dikonfigurasi via env; di luar batas → balasan FAQ statis + antrean admin.
- **Dedupe & retry:** job `ShouldBeUnique` per `wamid`; retry Graph API maksimal 3×
  dengan backoff; jangan retry error 4xx permanen.
- **Timeout webhook:** simpan + dispatch + 200 dalam < 5 detik; semua kerja berat di job.
- **Ukuran pesan:** pecah teks > 4096 karakter menjadi beberapa pesan berurutan.
- **Observabilitas:** catat durasi Gemini, status Graph API, kode error; alert bila
  tingkat gagal > 5% atau antrean > 100 job.

### 6.7 Keamanan dan privasi

| Ancaman | Kontrol |
|---|---|
| Webhook palsu | Signature `X-Hub-Signature-256` + verify token + cek `phone_number_id` |
| Replay / duplikat | Unique `wamid`, `shouldBeUnique` job, tabel event |
| Pemicu AI berbayar | Signature, batas laju, batas harian, blokir nomor |
| Kebocoran token | Hanya env; jangan render/ log; `#[Hidden]` bila perlu |
| Akses inbox | `auth` + `active` + `admin`; otorisasi per aksi; audit `ActivityLog` |
| Data pribadi | Minimalkan payload yang disimpan; retensi (mis. 90 hari) + perintah pembersihan |
| Prompt injection | Perlakukan isi pesan sebagai data; instruksi sistem tidak dapat ditimpa; jangan pernah mengeksekusi perintah dari pesan |
| XSS di inbox | Escape/`textContent`; jangan render HTML mentah dari pelanggan |
| Log sensitif | Redaksi nomor/token; jangan log raw body di produksi |

### 6.8 Konfigurasi yang diusulkan

Tambahkan blok `whatsapp` di `config/services.php` (mengikuti pola `gemini`/`google`;
**tidak** membuat file config baru tanpa persetujuan):

```php
'whatsapp' => [
    'token'            => env('WHATSAPP_TOKEN'),
    'phone_number_id'  => env('WHATSAPP_PHONE_NUMBER_ID'),
    'business_id'      => env('WHATSAPP_BUSINESS_ACCOUNT_ID'),
    'verify_token'     => env('WHATSAPP_VERIFY_TOKEN'),
    'app_secret'       => env('WHATSAPP_APP_SECRET'),
    'graph_version'    => env('WHATSAPP_GRAPH_VERSION', 'v26.0'),
    'base_url'         => env('WHATSAPP_BASE_URL', 'https://graph.facebook.com'),
    'timeout'          => (int) env('WHATSAPP_TIMEOUT', 20),
    'ai_enabled'       => (bool) env('WHATSAPP_AI_ENABLED', true),
    'ai_daily_limit'   => (int) env('WHATSAPP_AI_DAILY_LIMIT', 100),
    'handoff_keywords' => ['admin', 'manusia', 'komplain', 'bantuan'],
],
```

Variabel baru di `.env.example` (tanpa nilai rahasia):

```
WHATSAPP_TOKEN=
WHATSAPP_PHONE_NUMBER_ID=
WHATSAPP_BUSINESS_ACCOUNT_ID=
WHATSAPP_VERIFY_TOKEN=
WHATSAPP_APP_SECRET=
WHATSAPP_GRAPH_VERSION=v26.0
WHATSAPP_AI_ENABLED=true
WHATSAPP_AI_DAILY_LIMIT=100
```

---

## 7. Daftar File yang Perlu Dibuat / Diubah

> Belum ada yang dibuat/diubah. Tabel ini adalah rencana; setiap file harus diklaim
> di `AGENT_COORDINATION.md` sebelum disentuh.

### 7.1 File baru

| File | Fungsi | Fase |
|---|---|---|
| `routes/api.php` | Rute webhook GET/POST (tanpa session/CSRF) | 1 |
| `app/Http/Controllers/WhatsAppWebhookController.php` | Verifikasi & penerimaan event | 1 |
| `app/Http/Middleware/VerifyWhatsAppSignature.php` | Validasi HMAC raw body | 1 |
| `app/Support/WhatsApp/WebhookPayload.php` (DTO) | Normalisasi payload Meta | 1 |
| `app/Models/WhatsappContact.php` | Kontak pelanggan | 1 |
| `app/Models/WhatsappConversation.php` | Percakapan & status penanganan | 1 |
| `app/Models/WhatsappMessage.php` | Pesan masuk/keluar & status | 1 |
| `app/Models/WhatsappWebhookEvent.php` | Audit/idempotensi event | 1 |
| `database/migrations/*_create_whatsapp_tables.php` | 4–5 tabel baru (setelah disetujui) | 1 |
| `app/Jobs/ProcessIncomingWhatsAppMessage.php` | Pipeline pesan masuk | 1 |
| `app/Services/WhatsApp/WhatsAppClient.php` | Klien Graph API | 2 |
| `app/Jobs/SendWhatsAppMessage.php` | Pengiriman asinkron + status | 2 |
| `app/Services/WhatsApp/WhatsAppFormatter.php` | Format & pemecahan pesan | 2 |
| `app/Http/Controllers/Admin/WhatsAppInboxController.php` | Daftar/detail percakapan admin | 2 |
| `app/Http/Requests/Admin/WhatsAppReplyRequest.php` | Validasi balasan admin | 2 |
| `resources/views/admin/whatsapp/index.blade.php` | Inbox (daftar + filter) | 2 |
| `resources/views/admin/whatsapp/show.blade.php` | Thread & form balasan | 2 |
| `resources/js/whatsapp-inbox.js` | Alpine: polling, kirim, state | 2 |
| `app/Services/WhatsApp/CustomerServiceResponder.php` | Prompt + panggilan Gemini + guardrail | 3 |
| `app/Jobs/EscalateWhatsAppConversation.php` (opsional) | Handoff & notifikasi | 3 |
| `app/Console/Commands/PruneWhatsAppData.php` | Retensi data | 5 |
| `app/Models/WhatsappQuickReply.php` + migrasi | Template balasan cepat | 4 |
| `tests/Feature/WhatsAppWebhookTest.php` | Verifikasi, signature, dedupe, job | 1 |
| `tests/Feature/WhatsAppSendTest.php` | Graph API, status, format | 2 |
| `tests/Feature/WhatsAppInboxTest.php` | Otorisasi & aksi admin | 2 |
| `tests/Feature/WhatsAppAiReplyTest.php` | Balasan AI, batas, handoff | 3 |

### 7.2 File yang diubah (penambahan minimal)

| File | Perubahan | Fase | Catatan konflik |
|---|---|---|---|
| `bootstrap/app.php` | Daftarkan `api: routes/api.php` | 1 | Belum di-commit |
| `config/services.php` | Blok `whatsapp` | 1 | Belum di-commit |
| `.env.example` | Variabel WhatsApp | 1 | Belum di-commit |
| `routes/web.php` | Grup `/admin/whatsapp` (auth+active+admin) | 2 | Belum di-commit; tambah di akhir |
| `resources/views/components/admin/sidebar.blade.php` | Satu item "WhatsApp CS" | 2 | Belum di-commit |
| `resources/js/app.js` | Registrasi ikon baru (`message-circle`, `send`, `inbox`, dll.) | 2 | Belum di-commit |
| `app/Models/ActivityLog.php` | Label aksi `whatsapp.*` | 3/4 | Belum di-commit |
| `app/Models/User.php` | Opsional: relasi `whatsappAssignedConversations()` | 4 | Hanya bila perlu; hindari bila tidak dipakai |
| `AGENT_COORDINATION.md` | Klaim file & log | semua | Sudah diperbarui untuk sesi analisis ini |
| `WHATSAPP_CS_ANALYSIS.md` | Dokumen ini | — | Baru |

**Tidak diubah:** seluruh view siswa, layout siswa, AI Assistant, kuis, materi,
planner, statistik, tabel lama, dan konfigurasi Gemini yang ada.

---

## 8. Rencana Implementasi Bertahap

Prinsip: setiap fase dapat dirilis dan diuji sendiri, tidak merusak fitur lama, dan
tidak memerlukan perubahan desain halaman lain.

### Fase 0 — Persiapan (tanpa kode fitur)

**Tujuan:** repo dan akun Meta siap.

1. Commit/pisahkan 93 perubahan yang ada; buat branch `feat/whatsapp-cs`.
2. Pastikan `php artisan test` hijau (baseline 121 passed).
3. Siapkan aset Meta: Business Portfolio, WhatsApp Business Account, nomor uji,
   System User access token permanen, App Secret, Verify Token, App ID.
4. Siapkan URL HTTPS publik (tunnel saat dev) dan `php artisan queue:work`.
5. Putuskan persona bot, jam layanan, admin penanggung jawab, kebijakan retensi.

**Selesai bila:** branch bersih, worker berjalan, kredensial tersimpan di `.env`
lokal (tidak di repo), dan nomor uji dapat mengirim pesan ke webhook uji.

### Fase 1 — Fondasi webhook & penyimpanan (tanpa balasan)

**Tujuan:** menerima dan menyimpan pesan dengan aman.

- Migrasi 4 tabel baru + model.
- `routes/api.php`, controller webhook, middleware signature, DTO parser.
- Job pemrosesan yang menyimpan pesan masuk dan event; belum memanggil AI.
- Log terstruktur + redaksi data sensitif.
- Tes: GET valid/invalid; POST signature salah → 403; duplikat → satu baris;
  `Queue::assertPushed`; payload status tidak error.

**Selesai bila:** pesan teks nyata dari nomor uji tersimpan < 2 detik setelah
webhook, duplikat tidak menggandakan data, dan suite tetap hijau.

### Fase 2 — Pengiriman & inbox admin (read-only → balas manual)

- `WhatsAppClient` + `SendWhatsAppMessage` + penanganan status.
- Halaman inbox admin: daftar, filter status, detail thread, indikator jendela 24 jam.
- Admin dapat membalas teks; percakapan otomatis `ditangani` saat balasan pertama.
- Polling 5–10 detik (tanpa websocket).
- Tes: otorisasi (guest/non-admin), `Http::fake` memeriksa URL/Bearer/payload,
  status `delivered/read` memperbarui baris, balasan >4096 dipecah.

**Selesai bila:** admin dapat membalas pelanggan nyata dari panel, status pengiriman
terlihat, dan tidak ada perubahan pada halaman siswa.

### Fase 3 — Balasan AI otomatis + handoff

- `CustomerServiceResponder` memakai `GeminiClient::chat`, prompt CS terpisah.
- Guardrail: panjang, format, anti-halusinasi, larangan data sensitif.
- Batas per nomor/global, fallback FAQ, deteksi kata kunci eskalasi.
- Tombol admin "ambil alih" / "kembalikan ke bot".
- Tes: balasan tersimpan & terkirim, AI berhenti saat mode manusia, batas tercapai →
  fallback, kegagalan Gemini → pesan maaf + eskalasi (bukan 500).

**Selesai bila:** pertanyaan umum dijawab otomatis, keluhan ter-eskalasi, dan kuota
AI tidak melampaui batas yang dikonfigurasi.

### Fase 4 — Alur kerja CS & operasional

- Assign admin, tandai selesai, catatan internal, balasan cepat (quick replies).
- Badge belum dibaca, filter "perlu perhatian", pencarian nomor/nama.
- Audit aktivitas (`ActivityLog`) untuk aksi WhatsApp.
- Notifikasi internal (database/email) untuk eskalasi.
- Tes: otorisasi per aksi, transisi status, audit tercatat.

### Fase 5 — Pengerasan, media, dan skala

- Dukungan media masuk (unduh via Graph API; ekstraksi teks/vision bila disetujui).
- Template message untuk di luar 24 jam (buat, ajukan, kirim dengan parameter).
- Basis FAQ/knowledge base sederhana untuk jawaban konsisten.
- Metrik: volume, waktu respons, tingkat eskalasi, biaya AI.
- Perintah retensi/anonymisasi, monitoring antrean & alert kegagalan.
- Uji beban webhook dan audit keamanan.

---

## 9. Rencana Verifikasi

| Level | Yang diuji | Alat |
|---|---|---|
| Unit | Formatter (Markdown → WA, pemecahan 4096), parser payload | PHPUnit |
| Feature webhook | Handshake, signature, idempotensi, dispatch, status | `Http::fake`/request langsung, `Queue::fake` |
| Feature outbound | URL Graph, header Bearer, body, error mapping | `Http::fake` + `Http::assertSent` |
| Feature inbox | Guest redirect, non-admin 403, balas/assign/close | `actingAs`, `RefreshDatabase` |
| Feature AI | Prompt, konteks, batas, handoff, kegagalan | `Http::fake` seperti `AiAssistantTest` |
| Regresi | Seluruh suite tetap hijau | `php artisan test` |
| Manual | Nomor uji → balasan nyata; inbox menerima; status centang | Meta test number |
| Keamanan | Signature salah, replay, payload raksasa, XSS di body | Tes + review |

Semua tes baru memakai `RefreshDatabase` dan tidak memanggil jaringan nyata.

---

## 10. Keputusan yang Perlu Diambil Pengguna

1. **Commit dulu?** Fitur WhatsApp tidak boleh dimulai sebelum 93 perubahan di-commit
   atau dipindahkan ke branch terpisah. (Rekomendasi: commit.)
2. **Lingkup:** hanya CS untuk pelanggan umum, atau juga jalur bantuan untuk siswa
   yang sudah punya akun? (Rekomendasi: pelanggan umum, tanpa pembuatan akun otomatis.)
3. **AI default:** otomatis menjawab semua pertanyaan, atau hanya di jam tertentu?
4. **Persona:** memakai nama "Mindy" juga, atau nama khusus CS?
5. **Admin penanggung jawab:** siapa saja yang boleh mengakses inbox?
6. **Eskalasi:** ke mana notifikasi dikirim (inbox saja, email, atau keduanya)?
7. **Retensi data:** berapa lama percakapan dan nomor disimpan?
8. **Template:** apakah perlu pesan proaktif di luar 24 jam? Jika ya, template mana
   yang harus diajukan ke Meta?
9. **Batas biaya AI:** angka harian per nomor dan global.
10. **Aset Meta:** apakah WABA, nomor, token permanen, dan App Secret sudah tersedia?

---

## 11. Lampiran

### 11.1 Fakta kunci proyek

- Laravel 13.43.0 · PHP 8.3.31 · MySQL · Tailwind 4 · Alpine 3.17 · Vite 8.
- 105 rute terdaftar; seluruhnya di `routes/web.php`.
- 30 migrasi; `conversations`/`messages` sudah dipakai AI Assistant.
- 121 tes lulus (650 assertion) pada baseline.
- 93 path belum di-commit (80 modified, 13 untracked).
- Queue/session/cache: database. Broadcast: log. Timezone: UTC.
- `GEMINI_API_KEY` dibaca dari env; riwayat koordinasi menyebut nilainya masih kosong —
  periksa `.env` sendiri sebelum menguji fitur AI.

### 11.2 Referensi Meta (per Desember 2026)

- Webhook endpoint & verifikasi: `developers.facebook.com/documentation/business-messaging/whatsapp/webhooks/create-webhook-endpoint`
- Referensi payload `messages`: `developers.facebook.com/docs/whatsapp/cloud-api/webhooks/components`
- Service messages & jendela 24 jam: `developers.facebook.com/documentation/business-messaging/whatsapp/messages/send-messages`
- Message API (versi Graph): `developers.facebook.com/documentation/business-messaging/whatsapp/reference/whatsapp-business-phone-number/message-api`

### 11.3 Perintah verifikasi yang sudah dijalankan

```sh
php -v                     # PHP 8.3.31
composer -V                # Composer 2.11.1
php artisan --version      # Laravel 13.43.0
php artisan test           # 121 passed (650 assertions)
php artisan route:list     # 105 rute
```

Tidak ada perintah yang mengubah database, file aplikasi, atau konfigurasi.
