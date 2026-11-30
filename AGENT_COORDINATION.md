# AGENT_COORDINATION.md

Catatan koordinasi bersama untuk pengembangan EduMindAI.
Semua agent WAJIB membaca file ini sebelum mengubah file, dan memperbarui bagian
"Log Aktivitas" saat mulai dan selesai bekerja.

---

## Aturan Singkat

1. Klaim file di tabel **Klaim File** sebelum mengubahnya (tulis nama agent + waktu).
2. Jangan mengubah file yang sedang diklaim agent lain tanpa persetujuan pengguna.
3. Jangan menimpa atau menghapus perubahan agent lain.
4. Jika butuh file yang sama, tulis di **Potensi Konflik** + rekomendasi, lalu lapor ke pengguna.
5. Pengguna adalah pengambil keputusan akhir.
6. Jangan ubah `.env`, jangan `git reset --hard`, jangan merge/push tanpa izin.
7. Jalankan pengujian setelah selesai bekerja dan catat hasilnya di sini.

---

## Klaim File

| File | Agent | Status | Mulai | Selesai |
| --- | --- | --- | --- | --- |
| `resources/views/settings.blade.php` | Agent 2 (dugaan) → Agent 1 | **Berubah, belum di-commit** | Agent 2: ± 09:35–09:41 · Agent 1: ± 10:05 | Agent 1: 10:05 (hapus Catatan Pembaruan) |
| `app/Support/AppVersion.php` | Agent 2 (dugaan) | **Baru, belum di-commit** | ± 09:43 | — |
| `app/Support/ReleaseNotes.php` | Agent 2 (dugaan) | **Baru, belum di-commit** | ± 09:35 | — |
| `app/Http/Controllers/AppVersionController.php` | Agent 2 (dugaan) | **Baru, belum di-commit** | ± 09:40 | — |
| `app/Http/Controllers/ProfilePhotoController.php` | Agent 2 (dugaan) | Berubah, belum di-commit | ± 09:17 | — |
| `routes/web.php`, `config/app.php`, `.env.example`, `CHANGELOG.md` | Agent 2 (dugaan) | Berubah, belum di-commit | ± 09:35 | — |
| `database/seeders/DemoDataSeeder.php` | Agent 1 | **Baru** | 27 Nov 2026 ± 10:20 | 10:32 |
| `AGENT_COORDINATION.md` | Agent 1 | Diperbarui | 27 Nov 2026 09:52 | 10:33 |

> Agent 1 = sesi ini. Agent 1 hanya menyentuh `settings.blade.php` (menghapus
> bagian Catatan Pembaruan atas instruksi pengguna). File milik Agent 2 lainnya
> tidak diubah.

---

## Log Aktivitas

### 2026-11-27 09:51 — Agent 1: mulai sesi

- Tugas dari pengguna: perbaikan halaman **Pengaturan** (`/settings`).
- Sebelum mengubah apa pun, Agent 1 memeriksa repo dan menemukan:
  - Tidak ada `AGENT_COORDINATION.md` sebelumnya (file ini dibuat sekarang).
  - Ada perubahan **belum di-commit** pada 5 file termodifikasi + 5 file baru
    (fitur versi otomatis, endpoint `/app/version`, catatan pembaruan dari
    `CHANGELOG.md`, perbaikan foto profil).
  - Waktu modifikasi file-file tersebut: **09:17–09:43** hari ini, sementara
    sekarang ± 09:51. Artinya pekerjaan itu **sangat baru** dan kemungkinan
    sedang dikerjakan Agent 2.
- Karena itu Agent 1 **belum mengubah file aplikasi apa pun** (khususnya
  `resources/views/settings.blade.php`) dan melaporkan konflik ke pengguna lebih dulu.

### Pemeriksaan yang sudah dilakukan Agent 1 (tanpa mengubah file)

- `php artisan test --filter="AppVersion|ProfilePhoto"` → **7 passed (40 assertions)**.
- Render `/settings` sebagai user login → **HTTP 200**, tidak ada exception.
- Struktur `<div>` pada `settings.blade.php` → seimbang (tidak ada tag rusak).
- Semua ikon Lucide yang dipakai halaman Pengaturan
  (`palette`, `bell`, `shield-check`, `key-round`, `graduation-cap`,
  `languages`, `history`, `circle-alert`, `sparkles`, `check`, `moon`, `sun`,
  `monitor`, `save`, `log-out`, `info`, `chevron-right`) **terdaftar** di
  `resources/js/app.js`.
- Kesimpulan awal: halaman Pengaturan **tidak mengalami error fatal**; yang
  belum ada adalah daftar cacat/perbaikan yang diminta pengguna.

### 2026-11-27 09:56 — Agent 1: keputusan pengguna dicatat

Pengguna memutuskan:

1. **Konflik file:** Agent 1 **menunggu Agent 2 commit lebih dulu**. Agent 1
   TIDAK mengubah `settings.blade.php`, `routes/web.php`, atau file lain yang
   masih berstatus belum di-commit milik Agent 2.
2. **Target perbaikan halaman Pengaturan:** setelan **tersimpan di akun
   (backend)**, bukan hanya `localStorage`.

Status repo saat itu: belum ada commit baru; perubahan Agent 2 (dugaan) terakhir
berubah 09:41 dan belum di-commit.

---

## Rencana Kerja Agent 1 (menunggu commit Agent 2)

Rencana untuk menyimpan preferensi Pengaturan ke akun. Belum diimplementasikan.

1. **Migrasi** `create_user_settings_table` (tabel baru, tidak mengubah tabel `users`):
   `user_id` (unique, FK cascade), `theme`, `notifications` (json), `subjects` (json),
   `education_level`, `difficulty`, `language`, timestamps.
2. **Model** `UserSetting` + relasi `User::setting()` (`hasOne`).
3. **Controller** `SettingsController` (`show`, `update`) + `UpdateSettingsRequest`
   untuk validasi (theme in light/dark/system, notifications boolean, subjects
   dibatasi daftar mata pelajaran, level & difficulty dibatasi enum, language in id/en).
4. **Rute:** `GET /settings` → `SettingsController@show` (menggantikan
   `Route::view`), `PATCH /settings` → `update`. Tetap di middleware `auth`.
5. **View:** nilai awal dari server (`$settings`), tombol Simpan mengirim PATCH
   lalu menampilkan toast; teks "disimpan di perangkat ini saja" diganti dengan
   status tersimpan di akun. Tema tetap juga ditulis ke `localStorage` agar
   tidak berkedip saat halaman dimuat (partial `theme-script` tidak diubah).
6. **Tes:** halaman menampilkan nilai tersimpan; user dapat menyimpan & nilainya
   tersimpan di DB; validasi menolak nilai tak dikenal; tamu diarahkan ke login.

**Bergantung pada file milik Agent 2:** `resources/views/settings.blade.php` dan
`routes/web.php`. Jadi implementasi baru dimulai setelah keduanya di-commit/pull.

---

### 2026-11-27 ± 10:20–10:33 — Agent 1: seeder data dummy

Diminta pengguna: "tambahkan data dummy agar aku bisa melihat tampilan aslinya".

- File baru: `database/seeders/DemoDataSeeder.php` (hanya file ini; tidak ada
  file Agent 2 yang disentuh).
- Akun demo: **demo@edumindai.test / password** — nama "Raka Pratama".
- Isi data: 4 mata pelajaran, 8 jadwal (hari ini, beberapa hari ke depan, dan
  pekan lalu), 11 tugas (done / in_progress / todo, termasuk yang terlambat),
  5 target (2 tercapai, 2 berjalan, 1 lewat), 52 sesi fokus + 52 jeda dalam 40
  hari terakhir, dan 14 catatan progres harian.
- Seeder aman dijalankan ulang: hanya membersihkan data milik akun demo,
  akun user lain tidak disentuh.
- Progres target dihitung ulang lewat `StudyGoalProgress::sync()` di akhir
  seeder, agar angka tidak bertentangan dengan sesi/tugas yang dibuat.
- Perintah: `php artisan db:seed --class=DemoDataSeeder`

**Aksi DB yang dilakukan Agent 1 di database lokal (`edumindai`):**

1. `php artisan migrate` — menjalankan satu migrasi yang masih *pending*:
   `2026_11_26_000001_add_planner_fields_to_study_tables` (menambah kolom
   `assigned_date`, `type`, `period`, `notes`; hanya menambah, tidak menghapus).
2. `php artisan db:seed --class=DemoDataSeeder` — mengisi akun demo.
   Tidak ada tabel yang di-*truncate*; data user lain tidak diubah.

**Verifikasi:** `php artisan test` → **48 passed (276 assertions)**. Halaman
`settings`, `dashboard`, `profile`, `study-planner`, dan `study-analytics`
dirender dengan data demo tanpa error (analitik: 14j 3m belajar, 5 tugas
selesai, 40% target tercapai, 4 mapel).

---

### 2026-11-27 ± 11:15 — Agent 1: data dummy untuk akun pengguna

Diminta pengguna: "di study planner dan statistik belajar juga tambahkan data dummy".

- Penyebab halaman terlihat kosong: data dummy sebelumnya hanya di akun demo,
  sedangkan pengguna login dengan akun sendiri.
- `DemoDataSeeder` diubah: logika isi data dipindah ke `public function seedFor(User $user)`
  sehingga bisa dipakai untuk akun mana pun; `run()` tetap mengisi akun demo.
- **Data dummy diisi ke akun `m@gmail.com`** (pilihan pengguna) lewat
  `app(DemoDataSeeder::class)->seedFor($user)`. Akun demo tidak berubah.
- Bug yang ditemukan & diperbaiki saat pengerjaan: `StudyProgress::create([...])`
  membuang `user_id` (model memakai `#[Fillable]` tanpa `user_id`) saat dipanggil
  di luar `db:seed`, karena `db:seed` menjalankan model dalam mode *unguarded*.
  Sekarang memakai relasi `$user->studyProgressEntries()->create([...])`.
- Verifikasi akun `m@gmail.com`: planner menampilkan 2 jadwal hari ini, 7 jadwal
  bulan ini, tugas 4 belum / 2 dikerjakan / 5 selesai, 5 target (3 aktif),
  50 sesi tampil; analitik menampilkan 14j 3m, 5 tugas selesai, 40% target, 4 mapel.
  Kedua halaman dirender tanpa error.

---

## Potensi Konflik

### 1. `resources/views/settings.blade.php` — klaim ganda

- Agent 2 (dugaan) baru saja menambahkan bagian **"Catatan Pembaruan"** dan
  mengganti baris **"Versi aplikasi"** menjadi `AppVersion::label()`.
- Agent 1 diminta memperbaiki halaman yang sama.
- **Risiko:** jika kedua agent menulis file ini bersamaan, salah satu perubahan
  bisa hilang (Blade view tidak bisa di-merge otomatis seperti kode berbaris).

**Rekomendasi (pilih salah satu, keputusan pengguna):**

1. **Agent 1 menunggu** sampai Agent 2 selesai & commit, lalu Agent 1 bekerja di
   atas hasil terbaru (paling aman).
2. **Agent 1 mengambil alih** `settings.blade.php`; Agent 2 diminta menghentikan
   perubahan pada file itu sampai Agent 1 selesai (hindari tulis bersamaan).
3. **Pembagian area:** Agent 2 hanya menangani fitur versi/changelog, Agent 1
   hanya menangani area lain (tema, notifikasi, keamanan, preferensi, bahasa) —
   tetap berisiko karena satu file, jadi harus bergantian, bukan bersamaan.

### 2. Perubahan belum di-commit

- Fitur versi otomatis + catatan pembaruan sudah berfungsi dan lulus tes, tetapi
  belum di-commit. Sebaiknya pengguna (atau agent pemilik pekerjaan) melakukan
  commit sebelum pekerjaan baru dimulai, agar tidak tercampur.

---

## Status Terkini

- Agent 1: **selesai** mengisi data dummy study planner + statistik untuk akun
  **m@gmail.com** (± 11:15), dan tetap tersedia akun demo
  **demo@edumindai.test / password**.
- Agent 1: **selesai** menghapus bagian "Catatan Pembaruan" dari halaman Pengaturan
  (instruksi pengguna, 27 Nov 2026 ± 10:05).
- File yang diubah Agent 1: `resources/views/settings.blade.php` (hanya blok
  Catatan Pembaruan + variabel `$releaseNotes`) dan `AGENT_COORDINATION.md`.
- Tidak ada file agent lain yang dihapus/ditimpa; perubahan Agent 2 lainnya
  (versi otomatis, foto profil, endpoint `/app/version`, `CHANGELOG.md`)
  dipertahankan apa adanya.
- Langkah berikutnya (setelah commit Agent 2): mulai rencana persistensi setelan
  ke akun (poin rencana di atas).
- Commit terakhir tetap `3a014f0`; pekerjaan Agent 2 masih belum di-commit.

---

## Perubahan Agent 1 (27 Nov 2026 ± 10:05)

Diminta pengguna: "hilangkan fitur catatan pembaruan di pengaturan".

- Dihapus dari `resources/views/settings.blade.php`:
  - baris `@php $releaseNotes = \App\Support\ReleaseNotes::all();`
  - seluruh `<section>` "Catatan Pembaruan" (`aria-labelledby="catatan-pembaruan"`).
- **Sengaja tidak diubah** (masih dipakai/berdiri sendiri):
  - `app/Support/ReleaseNotes.php`
  - field `notes` pada endpoint `GET /app/version` (`AppVersionController`)
  - `CHANGELOG.md` dan `tests/Feature/AppVersionTest.php`
- Catatan kecil: `CHANGELOG.md` baris "Bagian Catatan Pembaruan di halaman
  Pengaturan" kini tidak lagi sesuai. Belum diubah karena itu file Agent 2 —
  menunggu keputusan pengguna.
- Verifikasi: `php artisan test --filter="SettingsRenderTest|AppVersion|ProfilePhoto"`
  → **8 passed (44 assertions)**; `/settings` HTTP 200; `Catatan Pembaruan`
  dipastikan tidak ada lagi di HTML; struktur `<div>` seimbang (0).

---

## Log Aktivitas Agent 2 — 2026-11-27 ± 10:20 (fitur Latihan Soal)

Tugas dari pengguna: membangun fitur **Latihan Soal (Practice Quiz)** lengkap
(kategori mapel, pengaturan latihan, pengerjaan, penilaian backend, hasil,
pembahasan, riwayat, statistik).

### Klaim file (Agent 2)

- `database/migrations/2026_11_27_*_create_quiz_*.php` (baru)
- `app/Models/{QuizSubject,QuizTopic,Quiz,Question,QuestionOption,QuizAttempt,QuizAnswer}.php` (baru)
- `database/seeders/QuizSeeder.php` (baru)
- `app/Services/QuizGrader.php` (baru)
- `app/Http/Requests/{StartQuizRequest,SubmitQuizAttemptRequest}.php` (baru)
- `app/Http/Controllers/{QuizController,QuizAttemptController}.php` (baru)
- `resources/views/quiz/*` (baru)
- `routes/web.php` — **hanya menambah blok route kuis** di dalam grup `auth`
- `resources/views/components/app/sidebar.blade.php` — **hanya mengisi `href` menu "Latihan Soal"**
- `app/Models/User.php` — **hanya menambah relasi `quizAttempts()`**
- `tests/Feature/QuizPracticeTest.php` (baru)

### Catatan konflik untuk Agent 1

- `routes/web.php` dan `app/Models/User.php` juga ada di rencana Agent 1
  (SettingsController & relasi `setting()`). Perubahan Agent 2 hanya **penambahan
  baris baru** di blok terpisah, jadi konflik dapat diselesaikan tanpa membuang
  pekerjaan siapa pun — silakan lanjutkan rencana Settings setelah itu.
- Tabel kuis bersifat **global** (bukan per-user), dibuat terpisah dari
  `study_subjects` milik Study Planner. Tidak ada tabel lama yang diubah.
- `resources/views/settings.blade.php` milik Agent 1 **tidak disentuh** Agent 2.

### 2026-11-27 ± 11:05 — Agent 2: fitur Latihan Soal SELESAI

Semua file yang diklaim di atas sudah dibuat/diubah dan **tidak ada yang
di-commit** (menunggu instruksi pengguna).

Ringkasan implementasi:

- Tabel baru: `quiz_subjects`, `quiz_topics`, `quizzes`, `questions`,
  `question_options`, `quiz_attempts`, `quiz_answers`. Tidak ada tabel lama diubah.
- Route baru di dalam grup `auth`: `quiz.index`, `quiz.create`, `quiz.store`,
  `quiz.history`, `quiz.attempt`, `quiz.attempt.submit`, `quiz.attempt.result`,
  `quiz.attempt.review`.
- Menu sidebar "Latihan Soal" kini punya `href` ke `quiz.index`.
- `User::quizAttempts()` ditambahkan (penambahan method baru, tidak mengubah yang ada).
- `DatabaseSeeder` sekarang memanggil `QuizSeeder` (bank soal 8 kategori, 14 kuis,
  80 soal + pembahasan). Seeder aman dijalankan berulang.
- `public/build/*` di-rebuild (`npm run build`) karena ada kelas Tailwind baru.

Hasil pengujian:

- `php artisan test --filter=QuizPracticeTest` → **11 passed (54 assertions)**.
- `php artisan test` (seluruh suite) → **59 passed (330 assertions)**.
- `vendor/bin/pint` pada 14 file baru → bersih.
- `php artisan view:cache` sukses.

Catatan untuk Agent 1: `routes/web.php`, `app/Models/User.php`, dan
`resources/views/components/app/sidebar.blade.php` sudah berisi penambahan Agent 2.
Silakan lanjutkan rencana Settings di atasnya (bagian berbeda), atau beri tahu
pengguna jika ingin urutan lain.

---

## Log Aktivitas — 2026-11-30: Admin Panel + Akun Admin

Tugas dari pengguna: membuat Admin Panel EduMindAI (Dashboard, Manajemen
Pengguna, Materi Pembelajaran, Latihan Soal, Cyber Security) dan akun admin
utama `admin@gmail.com` dengan role admin serta status aktif.

### File baru

- Migrasi: `2026_11_30_000001_add_admin_fields_to_users_table`,
  `..._create_learning_materials_table`, `..._create_login_attempts_table`,
  `..._create_activity_logs_table`, `..._add_type_to_questions_table`.
- Model: `ActivityLog`, `LoginAttempt`, `LearningMaterial`.
- Middleware: `EnsureUserIsAdmin`, `EnsureUserIsActive`.
- Controller `app/Http/Controllers/Admin/*` (7 file) dan Request
  `app/Http/Requests/Admin/*` (5 file).
- View `resources/views/layouts/admin.blade.php`, `resources/views/admin/*`,
  komponen `resources/views/components/admin/*`.
- Seeder `AdminUserSeeder` (idempoten, password `Hash::make`, role admin, status
  aktif; password awal dapat diatur lewat `ADMIN_INITIAL_PASSWORD`).
- Test `tests/Feature/AdminPanelTest.php` (11 test).

### File yang diubah (penambahan, bukan penghapusan)

- `routes/web.php` (grup route `/admin` + middleware `active`),
  `bootstrap/app.php` (alias middleware), `app/Models/User.php` (role/status),
  `app/Models/Question.php` (tipe soal), `app/Services/QuizGrader.php` (latihan
  otomatis hanya memakai soal pilihan ganda), `app/Http/Requests/Auth/LoginRequest.php`
  (blokir akun nonaktif + log percobaan login), `database/seeders/DatabaseSeeder.php`,
  `database/factories/UserFactory.php`, `resources/js/app.js` (ikon), sidebar
  pengguna (tautan Admin Panel hanya untuk admin), `.env.example`,
  `AGENT_COORDINATION.md`. Tidak ada tabel lama yang dihapus dan tidak ada akun
  pengguna lama yang diubah datanya.

### Verifikasi

- `php artisan migrate` + `php artisan db:seed --class=AdminUserSeeder` berhasil;
  akun admin tersimpan dengan role `admin`, status `aktif`, password bcrypt.
- `php artisan view:cache` sukses; 32 route admin terdaftar.
- `npm run build` sukses.
- `vendor/bin/pint` pada 32 file PHP baru/berubah: bersih.
- `php artisan test --filter=AdminPanelTest` → 11 passed (80 assertions).
- `php artisan test` (seluruh suite) → 70 passed (410 assertions).
- Catatan keamanan: password awal admin **tidak ditulis** di dokumentasi/frontend;
  segera ganti melalui menu Akun Admin setelah login.

---

## Log Aktivitas — 2026-11-30: Fitur Rangkuman AI (mandiri)

Tugas dari pengguna: menambahkan fitur **Rangkuman AI** (input teks/PDF/TXT,
rangkuman terstruktur via Gemini, riwayat per siswa, buka/hapus/salin/unduh PDF).

### File baru (Agent Rangkuman)

- Migrasi `2026_11_30_100000_create_ai_summaries_table` (tabel baru, tidak
  mengubah tabel lama; sudah dijalankan di DB lokal).
- Model `app/Models/AiSummary.php`.
- Service `app/Services/AiSummaryGenerator.php` (prompt + skema JSON + normalisasi)
  dan `app/Services/DocumentTextExtractor.php` (PDF via smalot/pdfparser, TXT).
- Request `app/Http/Requests/StoreAiSummaryRequest.php`, controller
  `app/Http/Controllers/AiSummaryController.php`.
- View `resources/views/ai-summary/{index,show,pdf}.blade.php`.
- Test `tests/Feature/AiSummaryTest.php` (15 test).
- Dependensi baru di `composer.json`: `smalot/pdfparser`, `barryvdh/laravel-dompdf`.

### File yang diubah (penambahan saja)

- `routes/web.php` — blok route `rangkuman` (`summaries.*`) di grup `auth`.
- `app/Models/User.php` — relasi `aiSummaries()`.
- `resources/views/components/app/sidebar.blade.php` — menu "Rangkuman" kini
  punya `href` (sebelumnya placeholder).
- `resources/js/app.js` — ikon `copy`, `upload`, `wand-sparkles`.
- `config/services.php` dan `.env.example` — memakai entri `gemini` yang sudah
  dibuat agent Materi Belajar (duplikat yang sempat dibuat dihapus).

### Catatan koordinasi

- `app/Services/GeminiClient.php` dan `app/Exceptions/AiServiceException.php`
  milik agent Materi Belajar **dipakai bersama, tidak ditimpa**. Generator
  Rangkuman menyesuaikan signature terbaru `generateJson($prompt, $schema, $system)`.
- Tidak ada route/model/tabel lama yang dihapus atau diubah strukturnya.
- `GEMINI_API_KEY` di `.env` **masih kosong**; fitur menampilkan pesan ramah
  sampai kunci diisi pengguna.

### Verifikasi

- `php artisan test --filter=AiSummaryTest` → 15 passed (69 assertions).
- `php artisan test` (seluruh suite) → 95 passed (538 assertions).
- `vendor/bin/pint` pada 7 file → bersih.
- `npm run build` dan `php artisan view:cache` → sukses.
- Ekstraksi PDF diuji dengan PDF berlapis teks; PDF tanpa teks ditolak dan
  tidak pernah dikirim ke AI.

---

## Log Aktivitas — 2026-11-30: Fitur Materi Belajar AI

Tugas dari pengguna: membangun fitur **Materi Belajar AI** (katalog + pencarian,
generator materi AI, detail materi, AI Tutor, rangkuman, kuis AI, planner,
statistik, favorit, dan riwayat).

### File baru (agent Materi Belajar)

- Migrasi: `2026_11_30_000007_create_material_categories_table`,
  `..._000008_create_study_materials_table`, `..._000009_create_material_engagement_tables`
  (progres, favorit, rangkuman, pesan tutor). Semua tabel baru; tidak ada tabel
  lama yang dihapus/diubah.
- Model: `MaterialCategory`, `StudyMaterial`, `MaterialProgress`, `MaterialFavorite`,
  `MaterialSummary`, `MaterialTutorMessage`.
- Layanan: `GeminiClient` (dipakai bersama dengan Rangkuman AI), `MaterialAiService`,
  `MaterialQuizService`, `MaterialResolver`; DTO `App\Support\MaterialDocument`.
- Controller: `MaterialController`, `MaterialActionController`; request
  `GenerateMaterialRequest`.
- View: `resources/views/materials/*`.
- Seeder: `MaterialSeeder` (13 kategori + 8 materi resmi, idempoten).
- Test: `tests/Feature/MaterialLearningTest.php`.

### File yang diubah (penambahan)

- `routes/web.php` (grup `materi-belajar`), `resources/views/components/app/sidebar.blade.php`
  (href menu Materi Belajar), `app/Models/User.php` (relasi materi),
  `app/Http/Controllers/StudyAnalyticsController.php` + view statistik
  (blok "Progres Materi Belajar"), `config/services.php` + `.env.example`
  (entri `gemini`), `resources/js/app.js` (ikon kategori), `database/seeders/DatabaseSeeder.php`.

### Catatan koordinasi

- `app/Services/GeminiClient.php` sengaja dibuat dengan signature
  `generateJson($prompt, $schema, $system)` agar kompatibel dengan Rangkuman AI.
- `AiSummaryException` yang sempat hilang saat pengembangan dipulihkan sebagai
  turunan `AiServiceException`, sehingga kegagalan klien AI tertangkap di kedua fitur.
- `GEMINI_API_KEY` di `.env` masih kosong; halaman menampilkan pesan ramah dan
  tidak pernah menulis kunci ke source code.
- Tidak ada route/controller/fitur lama yang dihapus atau diubah perilakunya.
