# EduMindAI

Platform belajar berbasis Laravel (PHP 8.3+) dengan database MySQL/MariaDB.

## Akun Super Admin

Seeder membuat satu akun Super Admin permanen dengan email `admin@gmail.com` dan role `super_admin`. Tidak ada password default yang tertanam di source code.

- Isi `ADMIN_INITIAL_PASSWORD` di `.env` (minimal 8 karakter) sebelum menjalankan `AdminSeeder` atau `composer run setup` pertama kali.
- Bila `ADMIN_INITIAL_PASSWORD` kosong, seeder membuat password acak dan menampilkannya **satu kali di terminal** saat seeder dijalankan. Catat password itu lalu segera ganti.
- Bila `ADMIN_INITIAL_PASSWORD` diisi tetapi kurang dari 8 karakter, seeder menolak membuat akun dan menampilkan pesan error.
- Akun dicocokkan lewat email, jadi seeder aman dijalankan berkali-kali dan tidak membuat duplikat.
- Password disimpan sebagai hash (`Hash::make`), tidak pernah teks biasa.
- Bila akun sudah ada, password tidak pernah ditimpa, walaupun `ADMIN_INITIAL_PASSWORD` diubah. Hanya role dan status yang dipastikan tetap `super_admin` aktif.
- Bila email `admin@gmail.com` sudah dipakai akun pengguna biasa, seeder tidak menaikkan akun itu menjadi Super Admin.
- Segera ganti password setelah login pertama melalui menu **Akun → Ganti Password**.
- Jangan menulis password atau API key di issue, laporan, atau commit.

## Instalasi di komputer baru (setelah clone dari GitHub)

Prasyarat: PHP 8.3+, Composer, Node.js, dan MySQL/MariaDB yang sedang berjalan.

```bash
git clone <url-repo> edumindai
cd edumindai

composer install
cp .env.example .env
php artisan key:generate
```

Buat database `edumindai` di MySQL, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

Jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
```

`db:seed` menjalankan `DatabaseSeeder`, yang memanggil `AdminSeeder`, `QuizSeeder`, `MaterialSeeder`, dan `LibrarySeeder` (perpustakaan materi). Untuk membuat akun Super Admin saja:

```bash
php artisan db:seed --class=AdminSeeder
```

Alternatif satu perintah (menjalankan migrasi, seeder admin, materi, perpustakaan, dan build aset):

```bash
composer run setup
```

Sebelum `composer run setup` pertama kali, isi `ADMIN_INITIAL_PASSWORD` di `.env` (minimal 8 karakter). Bila masih kosong, `AdminSeeder` membuat password acak dan menampilkannya satu kali di terminal.

Jalankan aplikasi:

```bash
npm install
npm run build
php artisan serve
```

Login di `/login` dengan `admin@gmail.com` dan password awal yang kamu isi di `ADMIN_INITIAL_PASSWORD` (atau password acak yang ditampilkan terminal saat seeder), lalu buka `/admin`.

## Deploy ke hosting

Konfigurasi produksi wajib memakai `.env.production.example` sebagai acuan, lalu sesuaikan di server:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-kamu.com
SESSION_SECURE_COOKIE=true
LOG_LEVEL=warning
MAIL_MAILER=smtp
ADMIN_INITIAL_PASSWORD=isi-password-awal-yang-kuat
```

Database baru:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan db:seed --class=MaterialSeeder --force
php artisan library:import
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Database yang sudah berjalan: cukup jalankan `php artisan migrate --force`, lalu `php artisan db:seed --class=AdminSeeder --force`, `php artisan db:seed --class=MaterialSeeder --force`, dan `php artisan library:import`. Seeder tidak menghapus atau menimpa password akun yang sudah ada. Importer perpustakaan tidak pernah menghapus materi dan tidak menimpa materi yang sudah diedit admin.

### Checklist keamanan produksi

- `APP_ENV=production` dan `APP_DEBUG=false` agar detail error tidak tampil ke pengunjung.
- `APP_URL` memakai `https://` dan `SESSION_SECURE_COOKIE=true` agar cookie sesi hanya dikirim lewat HTTPS.
- `SESSION_DRIVER=database` agar sesi dapat dicabut dari server.
- `MAIL_MAILER` diisi SMTP produksi, bukan `log`.
- `ADMIN_INITIAL_PASSWORD` diisi sebelum seeder pertama, lalu dihapus/diubah setelah akun dibuat. Jangan pernah commit `.env`.
- `GEMINI_API_KEY`, `GOOGLE_CLIENT_SECRET`, dan `WHATSAPP_TOKEN` hanya diisi di `.env` server.
- Jalankan `php artisan migrate --force --pretend` atau backup database sebelum migrasi produksi.
- Setelah deploy, buka **Admin Panel → Keamanan** untuk memeriksa status konfigurasi.
- Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis dan `php artisan storage:link` sudah dijalankan.

Akun Super Admin disimpan di tabel `users` pada database, bukan di session atau file lokal. Semua pemeriksaan role membaca langsung dari database.

## Email, verifikasi fitur sensitif, dan pengingat belajar

### Fitur yang memerlukan email terverifikasi

Verifikasi email tidak memblokir seluruh aplikasi. Siswa yang belum verifikasi tetap dapat membuka dashboard, materi, perpustakaan, latihan soal, profil, dan pengaturan. Middleware `email.verified` hanya membatasi fitur sensitif yang memakai kuota Gemini atau membuat data AI:

- AI Assistant: kirim pesan, streaming, dan jawaban ulang.
- Rangkuman AI: membuat rangkuman baru.
- Materi Belajar AI: membuat materi AI, ringkasan AI, tanya AI Tutor, dan kuis AI.
- Perpustakaan: AI Tutor per materi.

Permintaan AJAX yang ditolak mendapat HTTP 403 dengan JSON `{message, verification_required, verify_url}`; formulir biasa diarahkan ke `/email/verify` dengan peringatan. Mengganti email di halaman Profil selalu mengosongkan `email_verified_at` dan mengirim tautan verifikasi baru ke email baru.

### Konfigurasi SMTP di hosting

Isi `.env` server (contoh lengkap ada di `.env.production.example`), lalu jalankan `php artisan config:clear` atau `php artisan config:cache`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.domain-kamu.com
MAIL_PORT=587
MAIL_USERNAME=alamat-email@domain-kamu.com
MAIL_PASSWORD=password-smtp
MAIL_FROM_ADDRESS="noreply@domain-kamu.com"
MAIL_FROM_NAME="${APP_NAME}"
```

- Jangan memakai `MAIL_MAILER=log` atau `array` di produksi. Pada mode itu aplikasi **tidak** mengklaim email terkirim: halaman verifikasi, pesan setelah registrasi/kirim ulang, dan halaman Pengaturan menampilkan peringatan bahwa pengiriman email belum dikonfigurasi.
- Jika konfigurasi SMTP masih placeholder (`smtp.domain-kamu.com` / `127.0.0.1` tanpa URL SMTP), aplikasi juga menganggap email belum siap dan menampilkan peringatan.
- Setelah SMTP diatur, uji kirim verifikasi dan reset password ke kotak masuk nyata, lalu periksa folder spam. Password SMTP tidak pernah ditampilkan di halaman atau log aplikasi.
- Notifikasi verifikasi email bawaan Laravel dikirim langsung (bukan `ShouldQueue`), dan pengingat belajar dikirim sebagai notifikasi in-app. Queue worker tidak diperlukan untuk fitur ini pada konfigurasi sekarang. Bila nanti notifikasi diubah menjadi queued, isi `QUEUE_CONNECTION=database` atau Redis dan jalankan `php artisan queue:work` sebagai proses latar yang dipantau.

### Cron pengingat belajar

`routes/console.php` menjadwalkan `php artisan study-reminders:dispatch` setiap menit. Tambahkan cron di hosting:

```cron
* * * * * cd /path/ke/project && php artisan schedule:run >> /dev/null 2>&1
```

Di lokal dapat memakai `php artisan schedule:work`; cek daftar jadwal dengan `php artisan schedule:list`. Command hanya mengirim pengingat dalam aplikasi sesuai jam, hari, dan zona waktu di Pengaturan siswa. Pengingat yang sudah dikirim hari itu tidak dikirim ulang (deduplikasi `last_reminder_sent_on`), dan dashboard tetap memicu pengiriman jatuh tempo sebagai pengaman bila cron sempat terlewat. Bila cron tidak berjalan, pengingat tidak dikirim tepat waktu.

## Login dengan Google (Google OAuth 2.0)

Tombol **Masuk dengan Google** di halaman login dan **Daftar dengan Google** di halaman daftar memakai `laravel/socialite`. Proses OAuth berjalan penuh di backend; browser tidak pernah menerima Client Secret.

### Penyebab pesan "Login dengan Google belum dikonfigurasi"

Pesan ini muncul saat `GOOGLE_CLIENT_ID` atau `GOOGLE_CLIENT_SECRET` di `.env` masih kosong. Isi keduanya sesuai langkah di bawah, lalu jalankan ulang `php artisan config:clear` (atau `php artisan config:cache` di hosting).

### Langkah mendapatkan Client ID dan Client Secret

1. Buka [Google Cloud Console](https://console.cloud.google.com/) dan buat atau pilih project.
2. Buka **APIs & Services → OAuth consent screen**.
   - Pilih **External** (atau **Internal** bila memakai Google Workspace).
   - Isi App name, User support email, dan Developer contact information.
   - Pada **Scopes**, tambahkan `openid`, `email`, dan `profile`.
   - Pada **Test users**, tambahkan alamat Gmail yang akan dipakai selama aplikasi masih berstatus **Testing**.
   - Untuk publik, klik **Publish app** (atau tetap Testing dan daftarkan test user).
3. Buka **APIs & Services → Credentials → Create Credentials → OAuth client ID**.
   - Application type: **Web application**.
   - Isi **Authorized JavaScript origins** dan **Authorized redirect URIs** seperti tabel di bawah.
4. Salin **Client ID** dan **Client Secret** ke `.env`. Jangan commit `.env` ke GitHub.

### Authorized JavaScript origins dan Authorized redirect URIs

Gunakan nilai yang sama persis dengan URL callback yang dikirim aplikasi. Google menolak dengan `redirect_uri_mismatch` bila ada beda huruf, port, atau `www`.

| Lingkungan | Authorized JavaScript origins | Authorized redirect URIs | Nilai `.env` |
| --- | --- | --- | --- |
| Localhost | `http://localhost:8000`, `http://127.0.0.1:8000` | `http://localhost:8000/auth/google/callback`, `http://127.0.0.1:8000/auth/google/callback` | `APP_URL=http://localhost:8000` dan `GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback` (atau kosongkan agar mengikuti `APP_URL`) |
| Hosting | `https://domain-website.com`, `https://www.domain-website.com` | `https://domain-website.com/auth/google/callback`, `https://www.domain-website.com/auth/google/callback` | `APP_URL=https://domain-website.com`, `GOOGLE_REDIRECT_URI=https://domain-website.com/auth/google/callback` (atau kosongkan agar mengikuti `APP_URL`) |

Satu OAuth client boleh memiliki beberapa redirect URI. Daftarkan URI localhost dan hosting pada client yang sama, atau buat client terpisah per lingkungan.

Contoh `.env` lokal:

```dotenv
APP_URL=http://localhost:8000
GOOGLE_CLIENT_ID=isi-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=isi-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Contoh `.env` hosting (wajib HTTPS):

```dotenv
APP_URL=https://domain-website.com
GOOGLE_CLIENT_ID=isi-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=isi-client-secret
GOOGLE_REDIRECT_URI=https://domain-website.com/auth/google/callback
```

Bila `GOOGLE_REDIRECT_URI` dikosongkan, aplikasi memakai `APP_URL` + `/auth/google/callback`. Semua nilai dibaca lewat `config/services.php`.

### Perilaku setelah login Google

- Email Google harus sudah terverifikasi dan ID Google harus valid.
- Pengguna dicari lewat `google_id`, lalu lewat email.
- Pengguna baru dibuat otomatis dengan role `user` dan status aktif.
- Akun email/password lama dengan email yang sama dihubungkan ke Google tanpa mengubah password atau role.
- Role dan status tidak pernah diambil dari data Google. Pengguna Google tidak pernah otomatis menjadi admin.
- Akun nonaktif dan akun yang sudah terhubung ke Google lain ditolak.
- Jika dibatalkan, state OAuth tidak cocok, callback gagal, atau konfigurasi kosong, pengguna dikembalikan ke halaman login dengan pesan yang jelas.
- Setelah berhasil, pengguna diarahkan ke dashboard (`/dashboard`). Admin dan Super Admin dapat membuka Admin Panel dari menu yang tersedia.

## Keamanan role

- `super_admin` dan `admin` dapat membuka seluruh fitur Admin Panel.
- Pengguna biasa (`user`) ditolak dengan 403 di semua halaman admin.
- Hanya `super_admin` yang dapat memberi role `super_admin` atau mengubah, menonaktifkan, dan menghapus akun `super_admin`.
- Super Admin terakhir tidak dapat diturunkan, dinonaktifkan, atau dihapus.
- Halaman login, log, dan pesan error tidak menampilkan password.

## Perpustakaan Materi Pembelajaran

Siswa membuka perpustakaan di `/perpustakaan`. Fitur yang tersedia: kartu mata pelajaran, daftar bab, materi dengan daftar isi, pencarian materi, filter mapel, progres belajar per akun, favorit, waktu belajar, latihan soal acak (nilai dan riwayat tersimpan di database), serta AI Tutor yang memakai isi materi sebagai konteks.

### Struktur database

Tabel utama perpustakaan (migrasi `2026_12_24_000001_create_library_tables.php`):

| Tabel | Isi |
| --- | --- |
| `library_subjects` | Mata pelajaran (slug, nama, deskripsi, ikon, warna, urutan, status publish, versi konten, `source_key`). |
| `library_chapters` | Bab per mata pelajaran (judul, slug, deskripsi, urutan, status publish, versi konten, `source_key`). |
| `library_materials` | Materi utama per bab; seluruh isi terstruktur disimpan sebagai JSON di kolom `content` (tujuan, kompetensi, pengantar, teori, istilah, penerapan, contoh soal, kesalahan umum, rangkuman, referensi) beserta gambar pendukung. |
| `library_questions` | Soal latihan per bab: pilihan ganda, benar/salah, isian singkat, uraian, studi kasus, penerapan; berisi kunci dan pembahasan. |
| `library_attempts` | Nilai, jawaban, rincian penilaian, dan riwayat latihan per pengguna. |

Progres siswa memakai tabel yang sudah ada dengan `material_type = 'library'`: `material_progress` (status, progres, waktu belajar `time_spent_seconds`), `material_favorites`, `material_tutor_messages`, dan `material_summaries`. Semua data terikat `user_id` di database, sehingga tetap sama saat login dari perangkat lain. Migrasi `2026_12_24_000002_add_time_spent_to_material_progress_table.php` menambahkan kolom waktu belajar.

### File konten dan cara memasukkan materi awal

File konten ada di repository: `database/content/perpustakaan/`. Setiap file berisi metadata mapel dan beberapa bab lengkap beserta soal. File untuk mapel yang sama digabung otomatis.

Importer (`App\Services\LibraryContentImporter`) mencocokkan data dengan `source_key`, sehingga:

- Seeder/impor aman dijalankan berulang kali tanpa membuat duplikasi.
- Baris yang sudah diedit admin (`is_customized = true`) tidak pernah ditimpa.
- Perubahan file hanya diterapkan bila `version` di file lebih besar daripada `content_version` di database.
- Konten lama tidak pernah dihapus, termasuk saat deployment versi baru.

Perintah yang tersedia:

```bash
# Impor semua mapel yang ada di folder konten
php artisan library:import

# Impor satu mapel saja
php artisan library:import --subject=matematika

# Sama dengan menjalankan LibrarySeeder
php artisan db:seed --class=LibrarySeeder --force
```

Saat `php artisan migrate && php artisan db:seed` dijalankan pada instalasi baru, `LibrarySeeder` otomatis mengisi materi awal ke database. File konten ikut ter-commit di GitHub sehingga tidak bergantung pada file lokal developer.

### Status konten saat ini

Semua mapel bawaan memiliki file konten permanen di `database/content/perpustakaan/`:

| Mapel | File konten | Status |
| --- | --- | --- |
| Matematika | `matematika-01.php` sampai `matematika-05.php` | Lengkap: 15 bab, 150 soal |
| Bahasa Indonesia | `bahasa-indonesia-01.php` | 2 bab, 20 soal |
| Bahasa Inggris | `bahasa-inggris-01.php` | 2 bab, 20 soal |
| Informatika | `informatika-01.php` | 2 bab, 20 soal |
| IPA | `ipa-01.php` | 2 bab, 20 soal |
| Sejarah | `sejarah-01.php` | 2 bab, 20 soal |
| Ekonomi | `ekonomi-01.php` | 2 bab, 20 soal |
| Produktif Kejuruan (SMK) | `produktif-kejuruan-smk-01.php` | 2 bab, 20 soal |

Setiap bab memiliki isi terstruktur lengkap (tujuan, kompetensi, pengantar, teori, istilah, penerapan, contoh, kesalahan umum, rangkuman, referensi) dan 10 soal latihan yang mencakup pilihan ganda, benar/salah, isian singkat, uraian, studi kasus, dan penerapan. Materi legacy dari `MaterialSeeder` tetap ikut digabung oleh `LibrarySeeder` bila ada. `composer run setup` menjalankan `MaterialSeeder` lalu `LibrarySeeder` sehingga seluruh materi bawaan tersedia pada instalasi baru. Hanya mapel yang sudah memiliki bab yang ditampilkan di halaman perpustakaan, sehingga tidak ada kartu mapel kosong.

### Menambahkan materi baru

Cara 1 (lewat file konten, disarankan untuk batch besar):

1. Buat file baru di `database/content/perpustakaan/`, misalnya `fisika-01.php`, mengikuti format file Matematika (kunci `subject`, `chapters`, `content`, `questions`).
2. Bila memperbarui bab yang sudah ada, naikkan `version` bab (dan mapel) di file.
3. Jalankan `php artisan library:import --subject=fisika`.
4. Periksa hasil impor (dibuat/diperbarui/dilewati) di output perintah.

Cara 2 (lewat dashboard admin): masuk sebagai Super Admin, buka `/admin/perpustakaan`.

### Mengelola materi dari dashboard admin

Menu **Perpustakaan Materi** di sidebar Admin Panel hanya dapat dibuka oleh role `super_admin`; `admin` biasa dan pengguna biasa ditolak (403).

- `/admin/perpustakaan`: daftar mapel, tambah/edit/hapus mapel (dengan konfirmasi), atur urutan, publish/sembunyikan.
- `/admin/perpustakaan/mapel/{subject}/bab`: daftar bab, tambah/edit/hapus bab, publish/sembunyikan.
- Halaman detail bab: daftar materi dan soal, jumlah siswa yang mempelajari, tambah/edit/hapus materi dan soal.
- Form materi mendukung upload gambar pendukung, pengaturan urutan, dan seluruh bagian materi terstruktur.
- Perubahan dari admin ditandai `is_customized = true` sehingga tidak tertimpa importer saat deployment berikutnya.

Siswa hanya melihat mapel, bab, dan materi yang berstatus published.

### AI Tutor dan konfigurasi

AI Tutor di halaman materi memakai Gemini melalui `GEMINI_API_KEY` di `.env` (lihat `config/services.php`). Aksi yang tersedia: tanya materi, jelaskan sederhana, contoh tambahan, jelaskan bagian sulit, petunjuk mengerjakan soal, evaluasi pemahaman, rangkuman (tersimpan di akun), dan rekomendasi materi lanjutan. Rekomendasi dihitung dari urutan materi di database; jawaban AI lain dibatasi pada isi materi yang sedang dipelajari. Tanpa `GEMINI_API_KEY`, AI Tutor mengembalikan pesan bahwa layanan belum dikonfigurasi (HTTP 503), sedangkan rekomendasi tetap berfungsi.

### Backup dan pemulihan database

Semua materi dan progres siswa ada di database, jadi backup database adalah backup lengkap. File konten di repository tetap menjadi cadangan tambahan.

Backup (MySQL/MariaDB):

```bash
mysqldump -u root -p edumindai > backup_edumindai_$(date +%F).sql
```

Pulihkan ke database baru:

```bash
mysql -u root -p -e "CREATE DATABASE edumindai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p edumindai < backup_edumindai_2026-12-24.sql
```

Di hosting tanpa akses SSH, gunakan menu Export/Import database di cPanel atau phpMyAdmin. Bila hanya ingin memulihkan materi awal tanpa data siswa, cukup jalankan `php artisan migrate --force` lalu `php artisan library:import`.

### Alur deployment singkat

1. Upload/pull kode terbaru (termasuk `database/content/perpustakaan`).
2. `php artisan migrate --force`.
3. `php artisan library:import` (materi baru/versi baru masuk, editan admin dan materi lama tetap aman).
4. `php artisan config:cache && php artisan route:cache && php artisan view:cache`.

## Data dummy pengujian (development/testing)

Admin Panel dan Dashboard Siswa bisa diisi data dummy lengkap untuk pengujian. Semua baris dummy diberi penanda `is_dummy = true`, sedangkan data asli tetap `is_dummy = false` dan tidak diubah atau dihapus.

```bash
# Buat atau isi ulang data dummy (aman dijalankan berkali-kali, tanpa duplikasi)
php artisan dummy:seed

# Hapus hanya data dummy, data asli dan akun admin utama tetap aman
php artisan dummy:clear
```

Bisa juga lewat seeder: `php artisan db:seed --class=DummyDataSeeder`. `DummyDataSeeder` tidak dipanggil otomatis oleh `DatabaseSeeder`. Kedua perintah dan seeder menolak berjalan saat `APP_ENV=production`.

Data yang dibuat antara lain:

- 25 siswa dummy (20 aktif, 5 nonaktif) dan 3 admin dummy dengan email `@dummy.edumindai.test` dan password acak (tidak ada kredensial umum yang dibagikan).
- 12 kategori materi, 36 materi belajar lengkap (28 terbit, 8 draf), 36 soal latihan materi, dan 24 percobaan latihan materi.
- 12 materi lama pada tabel `learning_materials` (8 terbit, 4 draf), 37 percobaan kuis, dan 185 jawaban kuis.
- Aktivitas belajar: progres materi, favorit, ringkasan, pesan tutor, sesi belajar, progres harian, jadwal, tugas, dan target belajar milik siswa dummy.
- Rangkuman AI, percakapan AI, pengetahuan AI, pencarian AI, percakapan WhatsApp dummy, percobaan login (gagal dan berhasil), serta log aktivitas admin.

Penghapusan hanya tersedia lewat perintah CLI di development/testing, bukan tombol di production. Data dummy dapat diedit atau dihapus lewat fitur admin biasa; `php artisan dummy:clear` tetap hanya membersihkan baris bertanda `is_dummy`.

Pengujian otomatis: `php artisan test --compact tests/Feature/DummyDataTest.php`.

## Bahasa aplikasi

EduMindAI hanya memakai **Bahasa Indonesia** sebagai bahasa antarmuka dan bahasa jawaban AI Assistant. Opsi English sudah dihapus dari halaman Pengaturan. Konfigurasi lokalisasi memakai `APP_LOCALE=id` dan `APP_FALLBACK_LOCALE=id`. Preferensi lama yang tersimpan sebagai `en` di sesi atau cookie otomatis diarahkan ke `id`. Pesan validasi bawaan ada di `lang/id/validation.php`.

## Pengujian

```bash
php artisan test --compact tests/Feature/SuperAdminSeederTest.php
php artisan test --compact tests/Feature/AdminPanelTest.php
php artisan test --compact tests/Feature/LibraryLearningTest.php
php artisan test --compact tests/Feature/IndonesianLocaleTest.php
```
