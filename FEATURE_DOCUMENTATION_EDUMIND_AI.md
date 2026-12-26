# Dokumentasi Fitur Website EduMindAI

Dokumen ini disusun dari audit langsung kode sumber (routes, controller, model, middleware, view, JavaScript, CSS, database, dan API) proyek EduMindAI. Setiap fitur dijelaskan dengan format: Nama Fitur, Lokasi Fitur, Fungsi, Cara Kerja, Elemen dan Tombol, Data yang Diproses, Hasil, dan Kalimat Penjelasan. Status tiap fitur ditandai: **Aktif**, **Sebagian Aktif**, atau **Belum Aktif**.

---

## 1. Landing Page

Halaman publik di alamat `/` (`Route::view('/', 'landing')`), memakai layout `layouts/landing`.

### 1.1 Navbar dan Logo Landing Page

**1. Nama Fitur:** Navbar dan Logo Landing Page
**2. Lokasi Fitur:** Bagian paling atas halaman `/` (komponen `components/landing/navbar.blade.php`).
**3. Fungsi:** Menyediakan navigasi cepat antarbagian landing page serta akses masuk/daftar.
**4. Cara Kerja:** Navbar menempel di atas halaman (`sticky`). Menu berupa tautan anchor ke `#beranda`, `#tentang`, `#fitur`, `#faq`, dan `#kontak`, sehingga halaman menggulir ke bagian terkait. Saat pengunjung belum login, tombol **Masuk** diarahkan ke `/login` dan **Daftar** ke `/register`. Jika pengunjung sudah login (sesi aktif), tombol berubah menjadi **Dashboard** yang mengarah ke `/dashboard`. Pada layar kecil, menu tersembunyi dan dibuka lewat tombol hamburger (ikon menu) dengan panel navigasi mobile; tombol ditutup dengan ikon X atau tombol Escape.
**5. Elemen dan Tombol:** Logo EduMindAI (tautan ke `/`), menu Beranda, Tentang Kami, Fitur, FAQ, Kontak, tombol Masuk, tombol Daftar/Dashboard, tombol buka menu mobile.
**6. Data yang Diproses:** Status login pengunjung (`auth()->check()`), daftar tautan anchor statis.
**7. Hasil:** Pengunjung berpindah bagian halaman atau masuk ke halaman login/registrasi/dashboard.
**8. Kalimat Penjelasan:** "Di bagian atas halaman utama ada logo EduMindAI dan menu navigasi ke Beranda, Tentang Kami, Fitur, FAQ, dan Kontak; kalau belum punya akun kamu bisa klik Masuk atau Daftar, dan kalau sudah masuk tombolnya berubah menjadi Dashboard."
**Status:** Aktif.

### 1.2 Hero Section (Beranda)

**1. Nama Fitur:** Hero Section Beranda
**2. Lokasi Fitur:** Bagian `#beranda` paling atas landing page.
**3. Fungsi:** Menampilkan identitas dan pesan utama EduMindAI serta tombol aksi utama.
**4. Cara Kerja:** Menampilkan label "Pembelajaran Cerdas Berbasis AI", judul "Belajar Lebih Cerdas, Raih Masa Depan Lebih Baik.", deskripsi singkat, dan ilustrasi maskot Mindy. Tombol menyesuaikan status login: pengunjung baru melihat tombol **Mulai Sekarang** (daftar) dan tautan "Sudah punya akun? Masuk di sini"; pengunjung yang sudah login melihat **Buka Dashboard** / "Lanjut ke dashboard". Tersedia juga tautan **Jelajahi Fitur** yang menggulir ke `#fitur`.
**5. Elemen dan Tombol:** Label badge, judul, paragraf deskripsi, tombol Buka Dashboard/Mulai Sekarang, tautan Masuk di sini, tautan Jelajahi Fitur, gambar maskot dengan badge "AI Siap Membantu" dan "Rangkuman otomatis".
**6. Data yang Diproses:** Status autentikasi pengunjung; konten teks statis.
**7. Hasil:** Pengunjung diarahkan ke pendaftaran, login, dashboard, atau bagian fitur.
**8. Kalimat Penjelasan:** "Bagian atas ini memperkenalkan EduMindAI; kalau kamu belum punya akun klik Mulai Sekarang untuk mendaftar, atau klik Jelajahi Fitur untuk melihat fitur-fiturnya, sedangkan pengguna yang sudah masuk langsung bisa membuka Dashboard."
**Status:** Aktif.

### 1.3 Bagian Tentang EduMindAI

**1. Nama Fitur:** Bagian Tentang EduMindAI
**2. Lokasi Fitur:** Bagian `#tentang` landing page.
**3. Fungsi:** Menjelaskan apa itu EduMindAI, tujuan, cara AI membantu, dan manfaatnya bagi pelajar.
**4. Cara Kerja:** Menampilkan empat kartu informasi: "Apa itu EduMind AI?", "Tujuan Kami", "Bagaimana AI Membantu?", dan "Manfaat untuk Pelajar". Seluruhnya konten statis di view.
**5. Elemen dan Tombol:** Judul bagian, empat kartu teks beserta ikon.
**6. Data yang Diproses:** Tidak ada data dinamis; hanya teks statis.
**7. Hasil:** Pengunjung memahami gambaran umum produk.
**8. Kalimat Penjelasan:** "Di bagian Tentang EduMind AI, ada empat kartu yang menerangkan apa itu EduMindAI, tujuannya, cara AI membantu belajar, dan manfaatnya untuk pelajar."
**Status:** Aktif (konten statis).

### 1.4 Bagian Fitur Unggulan

**1. Nama Fitur:** Bagian Fitur Unggulan
**2. Lokasi Fitur:** Bagian `#fitur` landing page.
**3. Fungsi:** Memperkenalkan enam fitur utama platform.
**4. Cara Kerja:** Menampilkan enam kartu fitur statis: AI Assistant, Materi Belajar, Rangkuman, Latihan Soal, Statistik Belajar, dan Study Planner. Kartu hanya informasi; tidak ada tautan langsung ke fitur (pengguna perlu login untuk mencoba).
**5. Elemen dan Tombol:** Judul bagian, subjudul, enam kartu ikon + judul + deskripsi.
**6. Data yang Diproses:** Teks statis.
**7. Hasil:** Pengunjung mengetahui fitur yang tersedia.
**8. Kalimat Penjelasan:** "Bagian Fitur menampilkan enam fitur utama, yaitu AI Assistant, Materi Belajar, Rangkuman, Latihan Soal, Statistik Belajar, dan Study Planner."
**Status:** Aktif (konten statis).

### 1.5 Bagian Keunggulan

**1. Nama Fitur:** Bagian Keunggulan
**2. Lokasi Fitur:** Bagian `#keunggulan` landing page.
**3. Fungsi:** Menjelaskan lima keunggulan EduMindAI.
**4. Cara Kerja:** Menampilkan lima poin: pembelajaran lebih personal, dukungan kecerdasan buatan, pengelolaan aktivitas belajar, pemantauan perkembangan, dan tampilan yang mudah digunakan, disertai kartu ilustrasi "Mindy, teman belajar AI-mu" dan keterangan bahwa semua fitur bisa diakses dari satu dashboard.
**5. Elemen dan Tombol:** Judul, subjudul, daftar lima keunggulan, kartu ilustrasi.
**6. Data yang Diproses:** Teks statis.
**7. Hasil:** Pengunjung memahami nilai tambah platform.
**8. Kalimat Penjelasan:** "Bagian Keunggulan merangkum lima keunggulan EduMindAI, mulai dari pembelajaran personal, dukungan AI, pengelolaan aktivitas belajar, pemantauan perkembangan, sampai tampilan yang mudah digunakan."
**Status:** Aktif (konten statis).

### 1.6 Bagian FAQ

**1. Nama Fitur:** FAQ (Accordion Pertanyaan Umum)
**2. Lokasi Fitur:** Bagian `#faq` landing page.
**3. Fungsi:** Menjawab pertanyaan umum seputar EduMindAI.
**4. Cara Kerja:** Lima pertanyaan ditampilkan sebagai accordion (Alpine.js `open`). Klik pertanyaan membuka jawaban, klik lagi menutup. Salah satu item dapat dibuka pada satu waktu. Tombol **Hubungi Kami** menggulir ke bagian kontak.
**5. Elemen dan Tombol:** Daftar pertanyaan (Apa itu EduMind AI? Apakah EduMind AI gratis digunakan? Apakah AI Assistant bisa menggantikan guru? Bagaimana cara mulai belajar? Apakah data belajarku aman?), tombol buka/tutup jawaban, tombol Hubungi Kami.
**6. Data yang Diproses:** Teks statis daftar FAQ.
**7. Hasil:** Jawaban pertanyaan terbuka/tertutup di halaman.
**8. Kalimat Penjelasan:** "Di bagian FAQ ada lima pertanyaan umum; klik pertanyaannya untuk melihat jawabannya, dan kalau masih belum terjawab bisa klik Hubungi Kami untuk menuju kontak."
**Status:** Aktif.

### 1.7 Bagian CTA (Mulai Hari Ini)

**1. Nama Fitur:** Ajakan Mulai (CTA)
**2. Lokasi Fitur:** Sebelum footer landing page.
**3. Fungsi:** Mengajak pengunjung membuat akun atau masuk.
**4. Cara Kerja:** Menampilkan judul "Siap Memulai Perjalanan Belajarmu?" dengan tombol yang menyesuaikan status login: pengunjung baru melihat **Daftar Sekarang** dan **Masuk**; pengguna yang sudah login melihat **Buka Dashboard**.
**5. Elemen dan Tombol:** Tombol Buka Dashboard / Daftar Sekarang / Masuk.
**6. Data yang Diproses:** Status login.
**7. Hasil:** Pengunjung diarahkan ke halaman daftar, login, atau dashboard.
**8. Kalimat Penjelasan:** "Bagian ajakan di bawah mengarahkan pengunjung baru untuk klik Daftar Sekarang atau Masuk, sementara pengguna yang sudah login bisa langsung membuka Dashboard."
**Status:** Aktif.

### 1.8 Footer dan Kontak

**1. Nama Fitur:** Footer dan Kontak
**2. Lokasi Fitur:** Bagian `#kontak` / kaki halaman landing page (`components/landing/footer.blade.php`).
**3. Fungsi:** Navigasi tambahan, informasi platform, dan kontak dukungan.
**4. Cara Kerja:** Footer menampilkan logo dan deskripsi singkat EduMindAI, kolom **Navigasi** (Beranda, Tentang Kami, Fitur, FAQ, Kontak), tautan aksi (Buka Dashboard/Masuk/Daftar sesuai status login), serta kolom **Kontak** berisi alamat email `halo@edumindai.id` (tautan `mailto:`). Email ini statis di view, bukan data dari database.
**5. Elemen dan Tombol:** Navigasi footer, tombol Masuk/Daftar/Buka Dashboard, tautan email halo@edumindai.id.
**6. Data yang Diproses:** Status login; teks statis.
**7. Hasil:** Pengunjung dapat menavigasi ulang bagian halaman, masuk/daftar, atau mengirim email ke alamat dukungan.
**8. Kalimat Penjelasan:** "Di footer ada navigasi ulang, tombol masuk atau daftar, dan alamat email kontak halo@edumindai.id yang bisa diklik untuk mengirim pesan."
**Status:** Aktif (email kontak masih statis di view, bukan diambil dari Pengaturan Sistem).

---

## 2. Registrasi dan Login

### 2.1 Halaman Registrasi (Daftar Akun)

**1. Nama Fitur:** Registrasi Akun
**2. Lokasi Fitur:** Halaman `/register` (menu **Daftar** di navbar landing, tautan "Daftar Sekarang" di CTA/footer).
**3. Fungsi:** Membuat akun siswa baru dengan email dan password.
**4. Cara Kerja:** Pengguna mengisi nama, email, password, dan konfirmasi password, mencentang persetujuan syarat, lalu mengirim form (POST `/register`, dibatasi throttle 6 permintaan per menit). Server memvalidasi input, mengecek email unik di tabel `users`, lalu membuat user dengan role `user`, status aktif. JavaScript di halaman mencocokkan password dan konfirmasi sebelum dikirim. Setelah berhasil, pengguna otomatis login dan diarahkan ke dashboard. Halaman registrasi memuat komponen chatbot tamu (lihat 2.7). Pengunjung yang sudah login diarahkan ke halaman lain (route guest).
**5. Elemen dan Tombol:** Input nama, email, password (dengan tombol tampilkan/sembunyikan), konfirmasi password, checkbox persetujuan, tombol submit Registrasi, tautan ke halaman Login, tautan Kebijakan Privasi/Syarat bila ada, panel chatbot tamu.
**6. Data yang Diproses:** Nama, email, password (di-hash), persetujuan syarat; disimpan ke tabel `users`; tercatat di `login_attempts`/`activity_logs` bila ada.
**7. Hasil:** Akun siswa dibuat dan aktif, pengguna masuk ke dashboard dalam keadaan email belum terverifikasi (banner pengingat verifikasi tampil; fitur AI memerlukan verifikasi).
**8. Kalimat Penjelasan:** "Di halaman Daftar kamu mengisi nama, email, dan password, lalu klik Registrasi; kalau validasi cocok, akun langsung dibuat dan kamu masuk ke dashboard."
**Status:** Aktif.

### 2.2 Halaman Login

**1. Nama Fitur:** Login dengan Email dan Password
**2. Lokasi Fitur:** Halaman `/login` (tombol **Masuk** di navbar, CTA, footer, dan tautan dari halaman registrasi).
**3. Fungsi:** Masuk ke akun yang sudah terdaftar.
**4. Cara Kerja:** Pengguna memasukkan email dan password (opsional centang "Ingat saya"). Permintaan POST `/login` dibatasi 5 percobaan per kombinasi email + IP; percobaan gagal dicatat. Jika kredensial benar, sistem memperbarui sesi, mencatat `LoginAttempt` dan `ActivityLog` login, lalu mengarahkan pengguna ke halaman yang semula dituju (`intended`) atau dashboard. Jika akun berstatus nonaktif, pengguna ditolak/dipaksa keluar oleh middleware `EnsureUserIsActive`. Jika email belum diverifikasi, login tetap bisa, tetapi fitur AI dibatasi dan banner verifikasi tampil.
**5. Elemen dan Tombol:** Input email, input password dengan tombol tampilkan/sembunyikan, checkbox Ingat saya, tombol Masuk, tautan Lupa password, tautan Daftar, tombol Login dengan Google (bila dikonfigurasi), panel chatbot tamu.
**6. Data yang Diproses:** Email, password, status ingat saya; verifikasi terhadap tabel `users`; pencatatan sesi, `login_attempts`, `activity_logs`.
**7. Hasil:** Sesi login dibuat, pengguna diarahkan ke dashboard atau halaman tujuan.
**8. Kalimat Penjelasan:** "Di halaman login kamu masukkan email dan password lalu klik Masuk; kalau berhasil kamu langsung dibawa ke dashboard, dan kalau salah password akan ada pesan kesalahan."
**Status:** Aktif.

### 2.3 Login dengan Google

**1. Nama Fitur:** Login Google (OAuth)
**2. Lokasi Fitur:** Tombol **Login dengan Google** di halaman login dan registrasi (komponen `components/auth/google-button.blade.php`).
**3. Fungsi:** Masuk atau mendaftar memakai akun Google.
**4. Cara Kerja:** Tombol hanya berfungsi bila kredensial Google OAuth di `.env` (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`) sudah diisi; jika belum, tombol tidak menjalankan proses OAuth. Saat aktif, pengguna diarahkan ke Google, lalu Google mengembalikan data profil. Server memeriksa email Google sudah terverifikasi, menolak akun nonaktif, mencegah konflik `google_id`, lalu menautkan `google_id` ke akun dengan email sama bila belum tertaut. Jika akun belum ada, sistem membuat user baru role `user`, status aktif, email terverifikasi, dengan password acak. Login dicatat di `LoginAttempt` dan `ActivityLog`, dengan sesi "ingat saya".
**5. Elemen dan Tombol:** Tombol ikon Google + teks "Login dengan Google".
**6. Data yang Diproses:** Profil Google (nama, email, `google_id`, foto bila dipakai), data user di `users`.
**7. Hasil:** Pengguna masuk ke dashboard; akun baru otomatis dibuat bila belum ada.
**8. Kalimat Penjelasan:** "Kalau konfigurasi Google sudah diisi admin, kamu bisa klik Login dengan Google untuk masuk cepat; akun baru dengan email Google otomatis dibuat dan langsung terverifikasi."
**Status:** Sebagian Aktif (kode lengkap, tetapi hanya berfungsi bila kredensial Google OAuth diisi di server).

### 2.4 Verifikasi Email

**1. Nama Fitur:** Verifikasi Email
**2. Lokasi Fitur:** Halaman `/email/verify` (notice), tautan bertanda tangan di email verifikasi (`/email/verify/{id}/{hash}`), tombol **Verifikasi email** di banner layout aplikasi, dan tombol kirim ulang di halaman Pengaturan serta halaman notice.
**3. Fungsi:** Memverifikasi alamat email pengguna dan membuka akses fitur AI.
**4. Cara Kerja:** Setelah registrasi, email verifikasi dikirim melalui mailer Laravel (bila SMTP sudah dikonfigurasi). Tautan bertanda tangan memverifikasi email dan menandai `email_verified_at`. Jika mailer belum dikonfigurasi, pesan di halaman menjelaskan bahwa tautan hanya tercatat di log. Pengguna bisa meminta kirim ulang (`POST /email/verification-notification`, dibatasi throttle). Middleware `email.verified` memblokir fitur AI (AI Assistant, Rangkuman, materi AI, kuis AI, AI Tutor) bagi akun yang belum terverifikasi, berupa respons JSON 403 `verification_required` dengan `verify_url` atau redirect dengan peringatan.
**5. Elemen dan Tombol:** Tombol Kirim ulang email verifikasi, tautan Verifikasi email di banner, tombol keluar.
**6. Data yang Diproses:** `email_verified_at`, token tanda tangan URL, status mailer.
**7. Hasil:** Email terverifikasi, banner hilang, fitur AI terbuka.
**8. Kalimat Penjelasan:** "Setelah daftar, kamu buka tautan verifikasi yang dikirim ke emailmu; selama belum diverifikasi, fitur AI dibatasi dan banner pengingat muncul di dashboard."
**Status:** Sebagian Aktif (pengiriman email bergantung konfigurasi SMTP; tanpa SMTP hanya tercatat di log).

### 2.5 Lupa Password dan Reset Password

**1. Nama Fitur:** Lupa Password dan Reset Password
**2. Lokasi Fitur:** Halaman `/forgot-password` (tautan Lupa password di halaman login) dan `/reset-password/{token}`.
**3. Fungsi:** Memungkinkan pengguna mengatur ulang password melalui email.
**4. Cara Kerja:** Pengguna memasukkan email; server selalu menampilkan pesan generik (mencegah penebakan email terdaftar) dan mengirim tautan reset bila email terdaftar dan mailer berfungsi. Halaman reset menerima token, email, password baru, dan konfirmasi password; server memvalidasi token, aturan kekuatan password, lalu mengubah password dan mencatat event reset, kemudian mengarahkan ke login dengan pesan status. Jika mailer belum dikonfigurasi, tautan hanya ada di log.
**5. Elemen dan Tombol:** Input email, tombol Kirim tautan reset, input password baru + konfirmasi, tombol Reset password, tautan kembali ke Login.
**6. Data yang Diproses:** Email, token reset, password baru (hash), `password_reset_tokens`.
**7. Hasil:** Password diperbarui; pengguna bisa login dengan password baru.
**8. Kalimat Penjelasan:** "Kalau lupa password, klik Lupa password, masukkan email, lalu buka tautan reset untuk membuat password baru."
**Status:** Sebagian Aktif (butuh SMTP untuk pengiriman email; tanpa SMTP tautan hanya tercatat di log).

### 2.6 Logout

**1. Nama Fitur:** Keluar (Logout)
**2. Lokasi Fitur:** Menu profil di navbar aplikasi, sidebar admin, dan tombol Keluar di halaman Pengaturan.
**3. Fungsi:** Mengakhiri sesi pengguna.
**4. Cara Kerja:** Tombol mengirim POST `/logout`; server menghapus sesi, meregenerasi token CSRF, lalu mengarahkan ke halaman login dengan pesan status.
**5. Elemen dan Tombol:** Tombol Keluar.
**6. Data yang Diproses:** Sesi login, token CSRF.
**7. Hasil:** Pengguna keluar dan kembali ke halaman login.
**8. Kalimat Penjelasan:** "Klik Keluar di menu profil atau halaman Pengaturan untuk mengakhiri sesi dan kembali ke halaman login."
**Status:** Aktif.

### 2.7 Chatbot Tamu (Guest Assistant)

**1. Nama Fitur:** Chatbot Tamu di Halaman Login/Daftar
**2. Lokasi Fitur:** Panel chatbot di halaman `/login` dan `/register` (komponen `components/guest-assistant.blade.php` dengan `resources/js/guest-assistant.js`).
**3. Fungsi:** Menjawab pertanyaan calon pengguna tentang EduMindAI sebelum login.
**4. Cara Kerja:** Pengunjung mengetik pertanyaan (maksimal 1000 karakter) atau memilih pertanyaan cepat, lalu POST `/guest-assistant/messages` (throttle `guest-assistant`). Server mencari jawaban di Knowledge Base AI, lalu meminta jawaban ke Gemini memakai model tamu (`GEMINI_GUEST_MODEL`) dengan batas riwayat 10. Panah riwayat disimpan di browser. Percakapan tidak disimpan ke database; pencarian hanya dicatat ke `ai_knowledge_searches` dengan sumber `guest`.
**5. Elemen dan Tombol:** Kotak input pertanyaan, tombol kirim, chip pertanyaan cepat, daftar balasan.
**6. Data yang Diproses:** Pertanyaan pengguna, riwayat singkat di klien, hasil pencarian Knowledge Base, log pencarian.
**7. Hasil:** Jawaban AI tampil di panel; tidak ada akun atau percakapan yang dibuat.
**8. Kalimat Penjelasan:** "Di halaman login dan daftar ada chatbot yang bisa menjawab pertanyaanmu soal EduMindAI tanpa perlu punya akun; percakapannya tidak disimpan ke database."
**Status:** Aktif (membutuhkan `GEMINI_API_KEY`; tanpa kunci akan muncul pesan error AI belum dikonfigurasi).

---

## 3. Dashboard Siswa

Halaman `/dashboard` untuk semua pengguna login (route middleware `auth`, `active`), memakai layout `layouts/app` dan data dari `StudentDashboardService`.

### 3.1 Layout Aplikasi Siswa: Sidebar

**1. Nama Fitur:** Sidebar Navigasi Siswa
**2. Lokasi Fitur:** Sisi kiri seluruh halaman siswa (komponen `components/app/sidebar.blade.php`).
**3. Fungsi:** Navigasi utama ke seluruh menu siswa.
**4. Cara Kerja:** Sidebar dikelompokkan menjadi tiga grup: **Menu Utama** (Dashboard), **Belajar** (AI Assistant, Materi Belajar, Rangkuman, Latihan Soal, Statistik Belajar, Study Planner), dan **Akun** (Pengaturan, Profil Pengguna, dan Admin Panel yang hanya muncul bagi user dengan role admin/super admin). Menu aktif ditandai sesuai route yang sedang dibuka. Di layar kecil sidebar tersembunyi dan dibuka lewat tombol menu di navbar; ditutup dengan tombol X atau overlay.
**5. Elemen dan Tombol:** Logo EduMindAI (ke dashboard), item menu dengan ikon, tombol tutup menu (mobile).
**6. Data yang Diproses:** Route aktif, status role pengguna.
**7. Hasil:** Pengguna berpindah ke halaman menu yang dipilih.
**8. Kalimat Penjelasan:** "Di sisi kiri ada sidebar dengan menu Dashboard, lalu grup Belajar berisi AI Assistant, Materi Belajar, Rangkuman, Latihan Soal, Statistik Belajar, dan Study Planner, serta grup Akun untuk Pengaturan dan Profil."
**Status:** Aktif.

### 3.2 Layout Aplikasi Siswa: Navbar, Notifikasi, dan Menu Profil

**1. Nama Fitur:** Navbar Aplikasi (Notifikasi dan Menu Profil)
**2. Lokasi Fitur:** Bagian atas seluruh halaman siswa (`layouts/app.blade.php`).
**3. Fungsi:** Sapaan pengguna, akses notifikasi, dan akses cepat profil/pengaturan/logout.
**4. Cara Kerja:** Navbar menampilkan tombol menu mobile, teks sapaan ("Selamat Datang Kembali!"), lonceng notifikasi dengan jumlah belum dibaca, serta avatar/nama pengguna. Klik lonceng membuka dropdown daftar notifikasi terbaru; klik satu notifikasi membuka tujuannya sekaligus menandai dibaca (`GET /notifikasi/{notification}`), dan tombol **Tandai semua dibaca** memanggil `POST /notifikasi/baca-semua`. Klik avatar membuka menu Profil Saya, Pengaturan, dan Keluar. Bila email belum terverifikasi, muncul banner peringatan dengan tombol **Verifikasi email**. Bila pengguna admin, tampil tautan ke Admin Panel. Tombol WhatsApp CS mengambang (komponen `x-app.whatsapp-button`) hanya muncul jika `WHATSAPP_CS_NUMBER` diisi di `.env`.
**5. Elemen dan Tombol:** Tombol menu mobile, lonceng notifikasi, daftar notifikasi, tombol Tandai semua dibaca, dropdown profil (Profil Saya, Pengaturan, Keluar), banner verifikasi + tombol Verifikasi email, tombol WhatsApp CS (opsional).
**6. Data yang Diproses:** `navbarNotifications` (notifikasi milik user), jumlah belum dibaca, status verifikasi email, data profil pengguna, nomor CS dari env.
**7. Hasil:** Notifikasi ditandai dibaca dan diarahkan ke halaman terkait, atau pengguna masuk ke profil/pengaturan atau logout.
**8. Kalimat Penjelasan:** "Di navbar atas ada lonceng notifikasi yang bisa dibuka untuk melihat pemberitahuan dan menandainya sudah dibaca, lalu menu profil untuk membuka Profil Saya, Pengaturan, atau Keluar."
**Status:** Aktif (tombol WhatsApp CS opsional, butuh `WHATSAPP_CS_NUMBER`).

### 3.3 Sapaan, Pengumuman, dan Pengingat Belajar

**1. Nama Fitur:** Sapaan, Banner Pengumuman, dan Pengingat Belajar di Dashboard
**2. Lokasi Fitur:** Bagian atas halaman `/dashboard`.
**3. Fungsi:** Menyapa siswa, menampilkan pengumuman dari admin, dan menampilkan pengingat jadwal belajar.
**4. Cara Kerja:** Dashboard menampilkan sapaan bernama pengguna. Banner pengumuman diambil dari `AppSettings` (key `announcement_enabled`, `announcement_title`, `announcement_message`) yang diatur admin di menu Pengaturan Sistem; tampil hanya bila diaktifkan. Pengingat belajar dihitung `StudyReminderService`: jika fitur pengingat aktif di preferensi pengguna dan waktu saat ini masuk jendela 60 menit sebelum jadwal belajar (sesuai zona waktu pengguna), pengingat ditampilkan sekali per hari. Pengingat juga dapat dikirim sebagai notifikasi in-app oleh scheduler setiap menit.
**5. Elemen dan Tombol:** Teks sapaan, banner pengumuman (judul + isi), kartu pengingat belajar dengan tautan ke Study Planner.
**6. Data yang Diproses:** Nama pengguna, data `app_settings`, preferensi pengingat (`reminder_enabled`, `reminder_time`, `reminder_timezone`, `reminder_days`), data jadwal belajar hari ini.
**7. Hasil:** Siswa melihat informasi penting dan pengingat untuk membuka Study Planner.
**8. Kalimat Penjelasan:** "Di atas dashboard ada sapaan, pengumuman dari admin kalau diaktifkan, dan pengingat belajar yang muncul menjelang jadwal belajarmu."
**Status:** Aktif.

### 3.4 Kartu Ringkasan Statistik Siswa

**1. Nama Fitur:** Empat Kartu Statistik Dashboard
**2. Lokasi Fitur:** Halaman `/dashboard`, di bawah sapaan.
**3. Fungsi:** Menampilkan ringkasan aktivitas belajar siswa.
**4. Cara Kerja:** `StudentDashboardService` menghitung empat angka: **Materi Dipelajari** (jumlah materi dengan progres dipelajari/selesai dari semua jenis materi), **Percakapan AI** (jumlah percakapan AI Assistant milik user), **Rata-rata Nilai** (rata-rata nilai kuis dan latihan yang sudah selesai), dan **Waktu Belajar** (total durasi sesi belajar dari Study Planner). Nilai dikirim ke komponen `stat-card`.
**5. Elemen dan Tombol:** Empat kartu `stat-card` dengan ikon, label, angka, satuan, dan keterangan.
**6. Data yang Diproses:** `material_progress`, `conversations`, `quiz_attempts`, `library_attempts`, `study_sessions` milik user.
**7. Hasil:** Ringkasan angka tampil; bukan tautan.
**8. Kalimat Penjelasan:** "Ada empat kartu ringkasan: jumlah materi yang dipelajari, jumlah percakapan AI, rata-rata nilai latihan, dan total waktu belajar."
**Status:** Aktif.

### 3.5 Grafik Aktivitas 7 Hari

**1. Nama Fitur:** Grafik Aktivitas Belajar 7 Hari
**2. Lokasi Fitur:** Halaman `/dashboard`.
**3. Fungsi:** Menampilkan pola aktivitas belajar tujuh hari terakhir.
**4. Cara Kerja:** Data tujuh hari terakhir (kuis selesai dan sesi belajar) dirender sebagai grafik SVG oleh komponen `stats-chart` (`app/components/app/stats-chart.blade.php`). Grafik bersifat tampilan data, tanpa interaksi klik.
**5. Elemen dan Tombol:** Judul grafik, grafik batang/garis SVG dengan label hari dan satuan aktivitas.
**6. Data yang Diproses:** `quiz_attempts` selesai dan `study_sessions` per hari selama 7 hari terakhir.
**7. Hasil:** Grafik aktivitas tampil.
**8. Kalimat Penjelasan:** "Grafik ini menunjukkan aktivitas belajarmu selama tujuh hari terakhir, dihitung dari kuis yang selesai dan sesi belajar yang tercatat."
**Status:** Aktif.

### 3.6 Progres Pembelajaran per Mata Pelajaran

**1. Nama Fitur:** Panel Progres Pembelajaran
**2. Lokasi Fitur:** Halaman `/dashboard`.
**3. Fungsi:** Menampilkan kemajuan belajar per mata pelajaran.
**4. Cara Kerja:** Service mengelompokkan materi yang pernah dibuka/dipelajari pengguna berdasarkan mata pelajaran, lalu menghitung persentase materi selesai berbanding total materi pada mapel tersebut. Tiap baris menampilkan nama mapel, jumlah selesai/total, dan bar progres.
**5. Elemen dan Tombol:** Daftar mapel dengan bar progres; bila kosong tampil `empty-state`.
**6. Data yang Diproses:** `material_progress` dengan status selesai/dipelajari, relasi kategori/bab/mapel materi.
**7. Hasil:** Siswa melihat mapel mana yang paling maju.
**8. Kalimat Penjelasan:** "Panel ini memperlihatkan progres per mata pelajaran, misalnya berapa materi yang sudah selesai dari total materi yang tersedia."
**Status:** Aktif.

### 3.7 Aktivitas Terbaru

**1. Nama Fitur:** Daftar Aktivitas Terbaru
**2. Lokasi Fitur:** Halaman `/dashboard`.
**3. Fungsi:** Menampilkan riwayat aktivitas terakhir siswa.
**4. Cara Kerja:** Service mengambil maksimal enam aktivitas terbaru yang relevan (latihan selesai, sesi belajar, materi yang dipelajari, percakapan AI) beserta waktu relatif dan ikon jenis aktivitas. Bila belum ada data, tampil `empty-state`.
**5. Elemen dan Tombol:** Daftar item aktivitas dengan ikon, judul, keterangan, dan waktu.
**6. Data yang Diproses:** Kuis, latihan perpustakaan, sesi belajar, progres materi, percakapan AI milik user.
**7. Hasil:** Daftar aktivitas terbaru ditampilkan.
**8. Kalimat Penjelasan:** "Bagian Aktivitas Terbaru merangkum kegiatan belajarmu yang terakhir, dari latihan, sesi belajar, sampai materi yang kamu buka."
**Status:** Aktif.

### 3.8 Materi Terbaru

**1. Nama Fitur:** Daftar Materi Terbaru
**2. Lokasi Fitur:** Halaman `/dashboard`.
**3. Fungsi:** Menampilkan tiga materi terbaru yang bisa dipelajari.
**4. Cara Kerja:** Service mengambil maksimal tiga materi dari perpustakaan/materi yang relevan lalu menampilkannya sebagai kartu dengan judul, mapel, dan tautan ke detail materi.
**5. Elemen dan Tombol:** Kartu materi (tautan ke `/perpustakaan/materi/{id}` atau materi terkait), `empty-state` bila kosong.
**6. Data yang Diproses:** Data materi perpustakaan (`library_materials`) beserta bab/mapel.
**7. Hasil:** Siswa dapat membuka materi terbaru.
**8. Kalimat Penjelasan:** "Di bagian Materi Terbaru ada tiga materi terbaru yang bisa langsung kamu klik untuk mulai belajar."
**Status:** Aktif.

---

## 4. Seluruh Fitur dan Menu Siswa

### 4.1 AI Assistant (Mindy)

**1. Nama Fitur:** AI Assistant "Mindy"
**2. Lokasi Fitur:** Menu **AI Assistant** di sidebar (halaman `/ai-assistant`, layout `layouts/chat`).
**3. Fungsi:** Obrolan belajar dengan asisten AI dan pemandu penggunaan EduMindAI.
**4. Cara Kerja:** Pengguna memilih percakapan lama dari sidebar riwayat (maksimal 50 percakapan) atau memulai percakapan baru. Saat mengirim pesan, frontend (`resources/js/ai-assistant.js`) memanggil endpoint streaming `POST /ai-assistant/messages/stream` (SSE dengan event `meta`, `delta`, `done`, `error`); tersedia juga endpoint non-stream `POST /ai-assistant/messages`. Sebelum memanggil Gemini, backend mencari konteks di Knowledge Base AI, menyisipkan profil preferensi belajar siswa (`StudentLearningContext`: jenjang, tingkat kesulitan, gaya penjelasan, mapel, materi terakhir, nilai latihan terakhir — tanpa email/password/data sensitif), dan mengirim maksimal 20 pesan terakhir (batas 12.000 karakter). Jika AI yakin rendah atau pengguna meminta bantuan manusia, jawaban diganti pesan pengalihan ke admin (eskalasi) dan percakapan ditandai dialihkan. Fitur wajib email terverifikasi, dibatasi throttle 20 pesan/menit (regenerate 15/menit) dan bergantung pada `GEMINI_API_KEY`; model utama `gemini-3.5-flash-lite` dengan model cadangan `gemini-3.1-flash-lite` dan cooldown saat provider sibuk. Jika klien berhenti di tengah stream, jawaban parsial tidak disimpan.
**5. Elemen dan Tombol:** Sidebar riwayat percakapan (dengan pencarian daftar), tombol **Percakapan Baru**, tombol hapus percakapan dengan modal konfirmasi, area pesan dengan render Markdown (marked + DOMPurify), tombol **Salin** jawaban, tombol **Regenerate**, tombol **Stop** saat streaming, saran pertanyaan awal, tombol kirim, input pesan. Pesan eskalasi menampilkan kontak admin/WhatsApp dari pengaturan AI.
**6. Data yang Diproses:** Percakapan (`conversations`, `messages`), judul otomatis dari pesan pertama (maks 80 karakter), profil belajar siswa, entri Knowledge Base, log pencarian (`ai_knowledge_searches`), hasil jawaban Gemini.
**7. Hasil:** Jawaban AI tersimpan dan tampil di halaman; riwayat muncul di sidebar; percakapan yang dieskalasi terlihat di admin.
**8. Kalimat Penjelasan:** "Di menu AI Assistant kamu bisa bertanya apa saja kepada Mindy; jawabannya muncul bertahap, bisa disalin atau diulang, dan semua riwayat percakapan tersimpan di sidebar kiri."
**Status:** Aktif (wajib email terverifikasi dan `GEMINI_API_KEY`; tanpa kunci akan muncul pesan error).

### 4.2 Materi Belajar / Perpustakaan

#### 4.2.1 Halaman Utama Materi Belajar

**1. Nama Fitur:** Katalog Materi Belajar (Perpustakaan)
**2. Lokasi Fitur:** Menu **Materi Belajar** di sidebar (halaman `/perpustakaan`, route `library.index`).
**3. Fungsi:** Menampilkan katalog mata pelajaran dan materi belajar yang sudah dipublikasikan admin.
**4. Cara Kerja:** Halaman menampilkan daftar mata pelajaran (mapel) yang aktif dan dipublikasikan beserta daftar materi di dalamnya. Tersedia pencarian dan filter; data diambil dari tabel `library_subjects`, `library_chapters`, `library_materials`. Pengguna bisa membuka halaman mapel atau langsung membuka materi. Tautan **Riwayat Latihan** mengarah ke `/perpustakaan/riwayat`.
**5. Elemen dan Tombol:** Kotak pencarian, filter, kartu mata pelajaran (jumlah bab/materi/progres), tombol **Riwayat**, `empty-state` bila belum ada konten.
**6. Data yang Diproses:** Mapel, bab, materi perpustakaan, progres dan favorit milik user (`material_progress`, `material_favorites` dengan tipe `library`).
**7. Hasil:** Siswa memilih mapel/materi untuk dipelajari.
**8. Kalimat Penjelasan:** "Di menu Materi Belajar kamu melihat semua mata pelajaran dan daftar materinya; klik salah satu untuk membuka isi materinya."
**Status:** Aktif.

#### 4.2.2 Halaman Mata Pelajaran

**1. Nama Fitur:** Halaman Detail Mata Pelajaran
**2. Lokasi Fitur:** `/perpustakaan/mapel/{slug}` (klik kartu mapel di katalog).
**3. Fungsi:** Menampilkan bab-bab dan materi dalam satu mata pelajaran.
**4. Cara Kerja:** Halaman menampilkan daftar bab yang dipublikasikan; tiap bab memuat daftar materi, progres belajar siswa pada bab tersebut, tautan untuk memulai latihan bab (`/perpustakaan/bab/{chapter}/latihan`), ringkasan percobaan latihan sebelumnya, dan tips. Materi yang belum/telah dipelajari ditandai status. Data hanya bab dan materi berstatus `is_published`.
**5. Elemen dan Tombol:** Judul mapel, daftar bab, daftar materi (tautan ke `/perpustakaan/materi/{id}`), tombol **Latihan Bab**, status progres, riwayat percobaan, tips.
**6. Data yang Diproses:** `library_chapters`, `library_materials`, `library_questions`, `library_attempts`, progres materi user.
**7. Hasil:** Siswa membuka materi atau memulai latihan bab.
**8. Kalimat Penjelasan:** "Setelah memilih mapel, kamu melihat daftar bab; di setiap bab ada materi yang bisa dibuka dan tombol Latihan Bab untuk menguji pemahaman."
**Status:** Aktif.

#### 4.2.3 Halaman Detail Materi dan AI Tutor

**1. Nama Fitur:** Detail Materi dengan AI Tutor dan Pelacakan Waktu
**2. Lokasi Fitur:** `/perpustakaan/materi/{material}`.
**3. Fungsi:** Menampilkan isi materi lengkap, mencatat progres dan waktu belajar, serta menyediakan AI Tutor khusus materi tersebut.
**4. Cara Kerja:** Isi materi tersusun dalam bagian terstruktur (tujuan pembelajaran, teori, contoh soal, dan lain-lain sesuai `LibraryContentForm`). Halaman mencatat kunjungan sebagai progres (`POST /perpustakaan/materi/{id}/progres` untuk menandai sedang dipelajari/selesai), tombol favorit (`POST .../favorit`), dan mengirim tambahan waktu belajar (`POST .../waktu`) secara berkala selama halaman terlihat di browser. AI Tutor (`POST /perpustakaan/materi/{id}/tutor`, throttle `ai-assist`, wajib email terverifikasi) memakai `LibraryTutorService` dengan konteks isi materi yang sedang dibuka; aksi cepat yang tersedia: `tanya`, `sederhana` (bahasa sederhana), `contoh`, `bagian`, `petunjuk`, `evaluasi`, `ringkasan`, `lanjutan`. Untuk aksi `ringkasan`, hasilnya juga disimpan sebagai ringkasan materi (`material_summaries`), dan pesan disimpan di `material_tutor_messages`. Aksi `lanjutan` menghasilkan rekomendasi materi lanjutan dari data materi. Jika `GEMINI_API_KEY` kosong, AI Tutor menampilkan error.
**5. Elemen dan Tombol:** Judul materi, gambar, isi bagian materi, tombol **Tandai Dipelajari/Selesai**, tombol **Favorit**, kotak tanya AI Tutor dengan tombol aksi cepat (Jelaskan sederhana, Contoh, Ringkasan, dll.), tombol kirim, riwayat tanya-jawab, tombol menuju latihan bab.
**6. Data yang Diproses:** `library_materials`, `material_progress` (tipe `library`, status dipelajari/selesai, waktu belajar), `material_favorites`, `material_tutor_messages`, `material_summaries`, isi kueri.
**7. Hasil:** Progres dan waktu belajar tersimpan, favorit tersimpan, jawaban AI Tutor tampil dan tersimpan.
**8. Kalimat Penjelasan:** "Di halaman materi kamu bisa membaca isi lengkap, menandainya selesai atau favorit, bertanya ke AI Tutor dengan tombol cepat seperti penjelasan sederhana atau ringkasan, dan waktu bacamu otomatis tercatat."
**Status:** Aktif (AI Tutor butuh `GEMINI_API_KEY` dan email terverifikasi).

#### 4.2.4 Latihan Bab (Praktik Perpustakaan)

**1. Nama Fitur:** Latihan Soal Bab Perpustakaan
**2. Lokasi Fitur:** Tombol **Latihan Bab** di halaman mapel (tautan `/perpustakaan/bab/{chapter}/latihan`), lalu `/perpustakaan/latihan/{attempt}`.
**3. Fungsi:** Mengerjakan soal latihan dari bab yang dipilih.
**4. Cara Kerja:** Membuka `practice.start` membuat attempt baru (atau melanjutkan attempt yang belum selesai) untuk bab tersebut. Soal mencakup berbagai tipe di `LibraryQuestion::TYPES`: pilihan ganda, benar/salah, isian singkat, uraian, studi kasus, dan penerapan. Jawaban dikirim lewat `POST /perpustakaan/latihan/{attempt}`. Tipe objektif dinilai otomatis oleh layanan penilaian (`LibraryGradingService`); soal uraian/terbuka yang menuntut koreksi manual ditandai "Terjawab" tanpa skor otomatis. Setelah semua terjawab/selesai, attempt ditutup dan skor dihitung.
**5. Elemen dan Tombol:** Soal per halaman/daftar, input jawaban sesuai tipe (radio, teks, textarea), tombol **Kirim Jawaban**, navigasi soal, tombol kembali ke bab.
**6. Data yang Diproses:** `library_questions`, jawaban siswa, `library_attempts` (skor, status selesai, waktu), jawaban per soal.
**7. Hasil:** Attempt selesai dan skor tersimpan; siswa diarahkan ke halaman hasil.
**8. Kalimat Penjelasan:** "Klik Latihan Bab untuk mulai mengerjakan soal bab tersebut; soal pilihan ganda, benar-salah, dan isian langsung dinilai otomatis, sedangkan soal uraian ditandai sudah terjawab."
**Status:** Aktif.

#### 4.2.5 Hasil Latihan Perpustakaan

**1. Nama Fitur:** Halaman Hasil Latihan Bab
**2. Lokasi Fitur:** `/perpustakaan/latihan/{attempt}/hasil` (otomatis setelah submit; `practice.result`).
**3. Fungsi:** Menampilkan skor dan rincian jawaban latihan.
**4. Cara Kerja:** Halaman menampilkan skor total, jumlah benar/salah, durasi, serta rincian per soal berisi jawaban siswa, jawaban benar (untuk soal objektif), dan pembahasan. Dari halaman ini siswa dapat mengulang latihan atau kembali ke halaman mapel/bab.
**5. Elemen dan Tombol:** Ringkasan skor, daftar rincian soal dengan status benar/salah, tombol **Ulangi**, tautan kembali ke bab dan mapel.
**6. Data yang Diproses:** `library_attempts`, jawaban per soal, kunci jawaban dan pembahasan dari `library_questions`.
**7. Hasil:** Siswa melihat hasil; skor juga menjadi data dashboard dan Statistik Belajar.
**8. Kalimat Penjelasan:** "Setelah mengerjakan latihan, halaman hasil menampilkan skor dan rincian tiap soal, lengkap dengan jawaban benar dan pembahasannya."
**Status:** Aktif.

#### 4.2.6 Riwayat Latihan Perpustakaan

**1. Nama Fitur:** Riwayat Latihan
**2. Lokasi Fitur:** `/perpustakaan/riwayat` (tautan **Riwayat** di halaman Materi Belajar).
**3. Fungsi:** Menampilkan riwayat percobaan latihan bab siswa.
**4. Cara Kerja:** Daftar attempt latihan milik user diurutkan dari yang terbaru, menampilkan bab, mapel, skor, status, dan waktu pengerjaan, dengan tautan ke halaman hasil.
**5. Elemen dan Tombol:** Daftar riwayat (tautan Lihat Hasil), `empty-state` bila kosong, navigasi halaman.
**6. Data yang Diproses:** `library_attempts` milik user dengan relasi bab dan mapel.
**7. Hasil:** Siswa dapat membuka kembali hasil latihan lama.
**8. Kalimat Penjelasan:** "Menu Riwayat menyimpan semua latihan bab yang pernah kamu kerjakan beserta skornya, dan bisa dibuka lagi untuk melihat pembahasannya."
**Status:** Aktif.

### 4.3 Materi Belajar Versi Lama (`/materi-belajar`)

Grup route `materials.*` masih aktif di server, tetapi **tidak lagi ditautkan di sidebar siswa** (sidebar memakai `/perpustakaan`).

#### 4.3.1 Katalog Materi Lama

**1. Nama Fitur:** Katalog Materi Pembelajaran Lama
**2. Lokasi Fitur:** `/materi-belajar` (route `materials.index`, tidak ada tautan menu di UI saat ini).
**3. Fungsi:** Menampilkan materi resmi dari admin (tabel `learning_materials`) dan materi buatan AI milik siswa (tabel `study_materials`).
**4. Cara Kerja:** Halaman memiliki tab **Semua**, **Favorit**, **Riwayat**, **Dipelajari**, dan **Selesai**, serta filter pencarian `q`, kategori, jenjang, dan kelas. Jenis materi ditentukan resolver (`MaterialResolver`): tipe `materi` untuk materi resmi, tipe `ai` untuk materi AI. Setiap aksi memakai URL `{type}/{material}`.
**5. Elemen dan Tombol:** Tab filter, kotak pencarian, filter kategori/jenjang/kelas, tombol **Buat Materi AI** (`/materi-belajar/buat`), kartu materi dengan tautan detail, tombol favorit.
**6. Data yang Diproses:** `learning_materials`, `study_materials`, `material_categories`, `material_progress`, `material_favorites`.
**7. Hasil:** Siswa memilih materi untuk dibuka atau membuat materi AI baru.
**8. Kalimat Penjelasan:** "Halaman materi versi lama ini masih bisa diakses lewat alamat /materi-belajar; isinya daftar materi resmi dan materi AI dengan tab Semua, Favorit, Riwayat, Dipelajari, dan Selesai."
**Status:** Sebagian Aktif (rute dan fungsi berjalan, tetapi menu tidak ditampilkan di sidebar).

#### 4.3.2 Buat Materi AI

**1. Nama Fitur:** Buat Materi dengan AI
**2. Lokasi Fitur:** `/materi-belajar/buat` (tombol **Buat Materi AI** di katalog materi lama).
**3. Fungsi:** Membuat materi belajar baru dari topik menggunakan Gemini.
**4. Cara Kerja:** Siswa mengisi judul/topik, mata pelajaran/kategori, jenjang, dan tingkat kesulitan. Server (route `materials.store`, throttle `ai-generate`, wajib email terverifikasi) meminta `MaterialAiService` menyusun materi via Gemini, lalu menyimpan hasilnya sebagai `study_materials` milik siswa beserta kategori. Siswa diarahkan ke halaman detail materi.
**5. Elemen dan Tombol:** Input topik/judul, pilih kategori, jenjang, kesulitan, tombol **Buat Materi**, tombol Batal.
**6. Data yang Diproses:** Input topik, profil preferensi belajar siswa, hasil AI, `study_materials`, `material_categories`.
**7. Hasil:** Materi AI baru tersimpan dan tampil di katalog serta dapat dipelajari.
**8. Kalimat Penjelasan:** "Kamu cukup menulis topik yang ingin dipelajari, lalu AI menyusun materi lengkap dan menyimpannya ke daftar materi pribadimu."
**Status:** Aktif (butuh `GEMINI_API_KEY` dan email terverifikasi; halaman tidak ditautkan di sidebar saat ini).

#### 4.3.3 Detail Materi dan Aksi Materi Lama

**1. Nama Fitur:** Detail Materi dengan Ringkasan, Tanya AI, Kuis AI, dan Tambah ke Planner
**2. Lokasi Fitur:** `/materi-belajar/{type}/{material}`.
**3. Fungsi:** Membaca materi, menandai progres/favorit, meminta ringkasan, bertanya ke AI, membuat kuis AI, dan menambah jadwal belajar.
**4. Cara Kerja:** Halaman menampilkan isi materi. Aksi tersedia melalui `MaterialActionController`: **Favorit** (`POST .../favorit`), **Progres** (`POST .../progres`, status dipelajari/selesai), **Ringkasan** (`POST .../ringkasan`, menyimpan `material_summaries`), **Tanya** (`POST .../tanya`, AI Tutor JSON dengan riwayat `material_tutor_messages`), **Kuis** (`POST .../kuis`, `MaterialQuizService` membuat soal AI lalu menyimpannya sebagai kuis untuk dikerjakan), dan **Tambah ke Planner** (`POST .../planner`, membuat `study_tasks` dengan tenggat besok sekaligus membuat/menghubungkan mata pelajaran lewat `StudySubjectResolver`). Semua aksi tanya/ringkasan/kuis butuh `GEMINI_API_KEY` dan email terverifikasi; beberapa dibatasi throttle `ai-generate`/`ai-assist`.
**5. Elemen dan Tombol:** Judul, isi materi, tombol Favorit, tombol tandai progres, tombol Ringkasan, panel Tanya AI + kirim, tombol Buat Kuis, tombol Tambah ke Planner.
**6. Data yang Diproses:** `learning_materials`/`study_materials`, `material_progress`, `material_favorites`, `material_summaries`, `material_tutor_messages`, kuis hasil AI, `study_tasks`, `study_subjects`.
**7. Hasil:** Progres/favorit/ringkasan tersimpan, jawaban AI tampil, kuis AI siap dikerjakan, tugas belajar dibuat di Study Planner.
**8. Kalimat Penjelasan:** "Di halaman detail materi kamu bisa menandai favorit dan progres, minta ringkasan, bertanya ke AI, membuat kuis dari materi, atau langsung menambahkannya sebagai tugas di Study Planner."
**Status:** Sebagian Aktif (fungsi berjalan, tetapi alur ini tidak ditautkan di sidebar; fitur AI butuh kunci Gemini).

### 4.4 Rangkuman AI

#### 4.4.1 Halaman Rangkuman AI (Buat dan Riwayat)

**1. Nama Fitur:** Rangkuman AI
**2. Lokasi Fitur:** Menu **Rangkuman** di sidebar (halaman `/rangkuman`, route `summaries.index`).
**3. Fungsi:** Membuat rangkuman terstruktur dari teks materi atau file PDF/TXT.
**4. Cara Kerja:** Siswa mengisi judul materi, memilih mata pelajaran (daftar mapel kuis atau daftar bawaan), memilih panjang rangkuman (**singkat**, **sedang**, **lengkap**), lalu memilih sumber **Teks** (tempel materi minimal 200 karakter) atau **File** (PDF/TXT maksimal 5 MB; PDF harus berisi teks, bukan hasil scan). Submit `POST /rangkuman` (throttle `ai-generate`, wajib email terverifikasi) memakai `DocumentTextExtractor` untuk membaca teks file lalu `AiSummaryGenerator` meminta Gemini (JSON schema) menghasilkan: ringkasan umum, poin penting, konsep utama, istilah, dan kesimpulan, dengan konteks profil belajar siswa. Bila file diunggah, isi kotak teks diabaikan. Hasil disimpan ke `ai_summaries`. Riwayat rangkuman ditampilkan dengan paginasi.
**5. Elemen dan Tombol:** Input judul, dropdown mata pelajaran, pilihan sumber Teks/File, pilihan panjang rangkuman, textarea materi, input file, tombol **Buat Rangkuman** (berubah "Memproses..." saat loading), daftar riwayat (tautan ke detail), navigasi halaman.
**6. Data yang Diproses:** Judul, mapel, panjang, teks materi/isi file, profil belajar siswa, hasil AI, `ai_summaries` milik user.
**7. Hasil:** Rangkuman baru tersimpan dan ditampilkan di detail; muncul di riwayat.
**8. Kalimat Penjelasan:** "Di menu Rangkuman kamu tinggal menempel teks materi atau mengunggah file PDF/TXT, memilih panjang rangkuman, lalu klik Buat Rangkuman; AI menyusun ringkasan terstruktur dan menyimpannya di riwayat akunmu."
**Status:** Aktif (wajib email terverifikasi dan `GEMINI_API_KEY`; unggah PDF membutuhkan ekstensi/parser yang terpasang di server).

#### 4.4.2 Detail Rangkuman, Unduh PDF, dan Hapus

**1. Nama Fitur:** Halaman Detail Rangkuman AI
**2. Lokasi Fitur:** `/rangkuman/{summary}` (klik item di Riwayat Rangkuman).
**3. Fungsi:** Menampilkan, menyalin, mengunduh, dan menghapus rangkuman.
**4. Cara Kerja:** Halaman menampilkan semua bagian: ringkasan umum, poin-poin penting, konsep utama beserta penjelasan, daftar istilah dan artinya, serta kesimpulan. Bagian-bagian bisa disalin. Tombol unduh memanggil `GET /rangkuman/{summary}/unduh` yang merender PDF memakai DomPDF (`ai-summary.pdf`). Tombol hapus menghapus data rangkuman milik user. Hanya pemilik rangkuman yang bisa mengakses.
**5. Elemen dan Tombol:** Judul, mapel, tanggal, bagian-bagian rangkuman, tombol **Salin**, tombol **Unduh PDF**, tombol **Hapus** dengan konfirmasi, tombol kembali.
**6. Data yang Diproses:** `ai_summaries` (JSON isi rangkuman) milik user.
**7. Hasil:** Rangkuman tampil; PDF terunduh; data terhapus bila dihapus.
**8. Kalimat Penjelasan:** "Di halaman detail kamu bisa membaca seluruh bagian rangkuman, menyalin bagian tertentu, mengunduh versi PDF, atau menghapusnya."
**Status:** Aktif (unduh PDF membutuhkan paket DomPDF terpasang; pengecekan render PDF belum dilakukan dalam audit ini).

### 4.5 Latihan Soal (Kuis)

#### 4.5.1 Halaman Utama Latihan Soal

**1. Nama Fitur:** Beranda Latihan Soal
**2. Lokasi Fitur:** Menu **Latihan Soal** di sidebar (halaman `/quiz`, route `quiz.index`).
**3. Fungsi:** Menampilkan statistik kuis, katalog bank soal, tren nilai, dan riwayat terakhir.
**4. Cara Kerja:** Halaman menampilkan ringkasan statistik kuis siswa, katalog mata pelajaran/topik yang memiliki bank soal aktif dengan soal pilihan ganda, grafik tren nilai delapan percobaan terakhir, dan lima riwayat percobaan terbaru. Katalog hanya memuat kuis aktif dengan soal pilihan ganda.
**5. Elemen dan Tombol:** Kartu statistik, grafik tren (`trend-chart`), katalog mapel/topik, tombol **Mulai Latihan** ke halaman setup, tautan **Riwayat**, daftar percobaan terbaru.
**6. Data yang Diproses:** `quiz_subjects`, `quiz_topics`, `quizzes`, `questions`, `quiz_attempts` milik user.
**7. Hasil:** Siswa memilih topik untuk dilatih atau membuka riwayat.
**8. Kalimat Penjelasan:** "Halaman Latihan Soal menampilkan statistik, katalog topik yang tersedia, tren nilaimu, dan riwayat latihan terakhir."
**Status:** Aktif.

#### 4.5.2 Setup Latihan Soal (Mulai Kuis)

**1. Nama Fitur:** Mulai Latihan Soal Baru
**2. Lokasi Fitur:** `/quiz/start` (tombol mulai di katalog atau tautan langsung).
**3. Fungsi:** Memilih kombinasi mapel, topik, tingkat kesulitan, jumlah soal, dan mode waktu.
**4. Cara Kerja:** Siswa memilih mata pelajaran, topik, dan tingkat kesulitan; sistem menampilkan bank soal yang tersedia. Siswa memilih jumlah soal dari opsi `QuizAttempt::QUESTION_COUNTS` dan mode tanpa batas waktu atau dengan waktu (batas waktu per soal dihitung di server sebagai tenggat). Submit `POST /quiz/start` membuat attempt dan mengarahkan ke halaman pengerjaan. Jika tidak ada kuis aktif yang cocok, pilihan tidak tersedia.
**5. Elemen dan Tombol:** Dropdown mapel, topik, kesulitan; pilihan jumlah soal; pilihan mode waktu; tombol **Mulai**. 
**6. Data yang Diproses:** `quizzes` aktif, `questions` pilihan ganda, opsi jumlah soal, `quiz_attempts` baru.
**7. Hasil:** Attempt dibuat dan siswa masuk ke halaman pengerjaan soal.
**8. Kalimat Penjelasan:** "Di halaman mulai, kamu pilih mapel, topik, tingkat kesulitan, jumlah soal, dan apakah pakai batas waktu; lalu klik Mulai untuk masuk ke soal."
**Status:** Aktif.

#### 4.5.3 Halaman Pengerjaan Kuis

**1. Nama Fitur:** Pengerjaan Kuis
**2. Lokasi Fitur:** `/quiz/attempts/{attempt}`.
**3. Fungsi:** Menjawab soal satu per satu hingga selesai.
**4. Cara Kerja:** Halaman menampilkan satu soal pilihan ganda pada satu waktu, navigator nomor soal, dan opsi menandai soal (ragu-ragu). Status jawaban disimpan sehingga siswa bisa berpindah soal. Jika mode berwaktu, timernya memakai tenggat dari server; saat waktu habis, `QuizGrader::expireIfNeeded` mengumpulkan jawaban otomatis. Tombol **Kumpulkan** meminta konfirmasi, lalu `POST /quiz/attempts/{attempt}/submit` menilai jawaban dan mengarahkan ke hasil. Hanya pemilik attempt yang dapat mengakses.
**5. Elemen dan Tombol:** Teks soal, pilihan jawaban (radio), tombol sebelumnya/berikutnya, navigator grid nomor, tombol **Tandai**, timer (bila berwaktu), tombol **Kumpulkan** dengan konfirmasi.
**6. Data yang Diproses:** `questions`, `question_options`, `quiz_attempts`, `quiz_answers` (jawaban terpilih per soal), tenggat waktu.
**7. Hasil:** Attempt selesai dinilai; skor tersimpan.
**8. Kalimat Penjelasan:** "Saat mengerjakan kuis, soal tampil satu per satu; kamu bisa berpindah nomor, menandai soal yang ragu, dan menekan Kumpulkan setelah selesai; kalau waktunya habis, jawaban otomatis dikumpulkan."
**Status:** Aktif.

#### 4.5.4 Hasil Kuis

**1. Nama Fitur:** Halaman Hasil Kuis
**2. Lokasi Fitur:** `/quiz/attempts/{attempt}/result`.
**3. Fungsi:** Menampilkan skor akhir dan ringkasan hasil kuis.
**4. Cara Kerja:** Menampilkan skor, akurasi, jumlah jawaban benar/salah, durasi pengerjaan, dan tautan **Review** ke pembahasan, tautan **Ulangi** (bila jumlah soal masih valid untuk bank soal tersebut), serta tautan **Riwayat**.
**5. Elemen dan Tombol:** Kartu skor/akurasi/jumlah/durasi, tombol Review, tombol Ulangi, tautan Riwayat.
**6. Data yang Diproses:** `quiz_attempts`, `quiz_answers` milik user.
**7. Hasil:** Siswa melihat skor dan memilih langkah berikutnya.
**8. Kalimat Penjelasan:** "Setelah kuis selesai, halaman hasil menampilkan skor, akurasi, jumlah benar-salah, dan durasi, serta tombol untuk melihat pembahasan atau mengulang."
**Status:** Aktif.

#### 4.5.5 Review Pembahasan

**1. Nama Fitur:** Review Jawaban Kuis
**2. Lokasi Fitur:** `/quiz/attempts/{attempt}/review` (dari halaman hasil).
**3. Fungsi:** Menampilkan pembahasan tiap soal.
**4. Cara Kerja:** Halaman menampilkan setiap soal beserta jawaban yang dipilih siswa, jawaban benar, status benar/salah, dan teks pembahasan dari bank soal.
**5. Elemen dan Tombol:** Daftar soal dengan penanda benar/salah, jawaban terpilih, kunci jawaban, pembahasan, tombol kembali ke hasil.
**6. Data yang Diproses:** `quiz_answers`, `questions` (kunci dan pembahasan).
**7. Hasil:** Siswa memahami letak kesalahan dan pembahasannya.
**8. Kalimat Penjelasan:** "Di halaman review kamu bisa melihat setiap soal, jawaban yang kamu pilih, jawaban benar, dan pembahasannya."
**Status:** Aktif.

#### 4.5.6 Riwayat Kuis

**1. Nama Fitur:** Riwayat Latihan Soal
**2. Lokasi Fitur:** `/quiz/history` (tautan Riwayat di halaman Latihan Soal).
**3. Fungsi:** Menampilkan daftar percobaan kuis yang sudah dikerjakan.
**4. Cara Kerja:** Menampilkan attempt milik user dengan paginasi 10 per halaman, lengkap dengan judul kuis, mapel, skor, status, tanggal, dan tautan ke hasil.
**5. Elemen dan Tombol:** Daftar riwayat, tautan hasil, paginasi, `empty-state` bila kosong.
**6. Data yang Diproses:** `quiz_attempts` dan relasi kuis/mapel.
**7. Hasil:** Siswa bisa membuka kembali hasil kuis lama.
**8. Kalimat Penjelasan:** "Menu Riwayat menyimpan semua kuis yang sudah kamu kerjakan dengan skornya, dan kamu bisa membuka hasilnya lagi."
**Status:** Aktif.

### 4.6 Study Planner

Halaman utama `/study-planner` dengan tab **Jadwal**, **Tugas**, **Target**, dan **Aktivitas**, serta tombol aksi cepat **Tambah Jadwal**, **Tambah Tugas**, **Tambah Target**, dan **Catat Aktivitas**. Semua data dibatasi milik user yang login (akses data user lain menghasilkan 404).

#### 4.6.1 Halaman Utama Study Planner, Ringkasan, dan Aksi Cepat

**1. Nama Fitur:** Beranda Study Planner
**2. Lokasi Fitur:** Menu **Study Planner** di sidebar (`/study-planner`).
**3. Fungsi:** Mengatur jadwal, tugas, target, dan aktivitas belajar dalam satu halaman.
**4. Cara Kerja:** Halaman menampilkan empat kartu ringkasan (**Jadwal Hari Ini**, **Tugas Belum Selesai**, **Tugas Selesai**, **Target Belajar**), tombol aksi cepat, dan tab konten. Tab aktif disimpan lewat parameter `tab`; tampilan tab memakai Alpine.js `x-show`. Tersedia tautan ke **Statistik Belajar**.
**5. Elemen dan Tombol:** Breadcrumb, tombol **Statistik Belajar**, tombol **Tambah Jadwal**, **Tambah Tugas**, **Tambah Target**, **Catat Aktivitas**, empat kartu ringkasan, tab Jadwal/Tugas/Target/Aktivitas (dengan jumlah item).
**6. Data yang Diproses:** `study_schedules`, `study_tasks`, `study_goals`, `study_sessions` milik user.
**7. Hasil:** Pengguna memilih tab atau aksi cepat untuk mengelola data.
**8. Kalimat Penjelasan:** "Di Study Planner ada empat kartu ringkasan dan tombol cepat untuk menambah jadwal, tugas, target, atau mencatat aktivitas; di bawahnya ada tab untuk masing-masing jenis."
**Status:** Aktif.

#### 4.6.2 Tab Jadwal (Kalender Bulanan)

**1. Nama Fitur:** Jadwal Belajar (Kalender)
**2. Lokasi Fitur:** Tab **Jadwal** di `/study-planner`.
**3. Fungsi:** Menampilkan dan mengelola jadwal belajar per hari dalam tampilan kalender bulanan.
**4. Cara Kerja:** Kalender menampilkan bulan berjalan dengan tombol bulan sebelumnya, berikutnya, dan **Hari Ini**. Klik tanggal memilih hari dan menampilkan daftar jadwal hari itu. Tiap jadwal memiliki detail (judul, mapel, jam mulai/selesai, catatan/prioritas) dalam modal detail. Tombol tambah membuat jadwal pada tanggal terpilih (`/study-planner/schedules/create`), tombol edit membuka form edit, tombol hapus memakai modal konfirmasi lalu mengirim DELETE. Form menyediakan sinkronisasi otomatis jam mulai/selesai dengan durasi.
**5. Elemen dan Tombol:** Navigasi bulan (sebelumnya/berikutnya), tombol Hari Ini, grid kalender, daftar jadwal hari terpilih, modal detail jadwal, tombol **Tambah Jadwal**, tombol Edit, tombol Hapus + modal konfirmasi.
**6. Data yang Diproses:** `study_schedules` (judul, mapel, tanggal, jam, deskripsi, kategori/prioritas), `study_subjects` (dibuat otomatis lewat resolver bila belum ada).
**7. Hasil:** Jadwal tersimpan/diubah/dihapus dan tampil di kalender serta kartu Jadwal Hari Ini.
**8. Kalimat Penjelasan:** "Di tab Jadwal ada kalender bulanan; klik tanggal untuk melihat jadwal hari itu, klik jadwalnya untuk detail, atau tekan tombol tambah untuk membuat jadwal baru."
**Status:** Aktif.

#### 4.6.3 Tab Tugas (Papan Kanban)

**1. Nama Fitur:** Manajemen Tugas Belajar
**2. Lokasi Fitur:** Tab **Tugas** di `/study-planner`.
**3. Fungsi:** Mencatat dan memantau tugas belajar sampai selesai.
**4. Cara Kerja:** Tugas ditampilkan dalam tiga kolom kanban berdasarkan status `StudyTask::STATUSES`: **todo** (belum dikerjakan), **in_progress** (sedang dikerjakan), dan **done** (selesai). Setiap tugas punya prioritas (`StudyTask::PRIORITIES`), tenggat, dan mapel. Tombol **Mulai** memindahkan tugas ke sedang dikerjakan, tombol **Tandai Selesai** menandai selesai, tombol **Buka Lagi** mengembalikan ke belum selesai (`POST /study-planner/tasks/{task}/status`). Tombol edit membuka form, tombol hapus memakai konfirmasi. Tombol **Tambah tugas** tersedia di tiap kolom.
**5. Elemen dan Tombol:** Kolom status, kartu tugas (judul, mapel, prioritas, tenggat), tombol Mulai, Tandai Selesai, Buka Lagi, Edit, Hapus, Tambah tugas.
**6. Data yang Diproses:** `study_tasks` (judul, deskripsi, mapel, status, prioritas, tenggat), `study_subjects`.
**7. Hasil:** Status tugas berubah; ringkasan Tugas Belum Selesai/Selesai diperbarui; progres target tipe tugas ikut dihitung.
**8. Kalimat Penjelasan:** "Di tab Tugas ada papan tiga kolom: belum dikerjakan, sedang dikerjakan, dan selesai; kamu bisa klik Mulai, Tandai Selesai, edit, atau hapus tugas."
**Status:** Aktif.

#### 4.6.4 Tab Target Belajar

**1. Nama Fitur:** Target Belajar
**2. Lokasi Fitur:** Tab **Target** di `/study-planner`.
**3. Fungsi:** Menetapkan target belajar dengan progres otomatis.
**4. Cara Kerja:** Target memiliki tipe `duration` (durasi belajar) atau `task` (jumlah tugas), dan periode `harian`, `mingguan`, atau `bulanan`. Nilai capaian dihitung otomatis oleh `StudyGoalProgress::sync` berdasarkan sesi belajar dan tugas pada periode tersebut, lalu ditampilkan sebagai teks progres dan bar kemajuan. Tombol tambah/edit/hapus tersedia.
**5. Elemen dan Tombol:** Daftar target dengan label tipe/periode, bar progres, tombol **Tambah Target**, Edit, Hapus + konfirmasi.
**6. Data yang Diproses:** `study_goals` dan agregasi `study_sessions`/`study_tasks`.
**7. Hasil:** Target tampil dengan progres terbaru.
**8. Kalimat Penjelasan:** "Di tab Target kamu bisa membuat target harian, mingguan, atau bulanan, baik berdasarkan durasi belajar maupun jumlah tugas; progresnya dihitung otomatis."
**Status:** Aktif.

#### 4.6.5 Tab Aktivitas dan Focus Timer

**1. Nama Fitur:** Aktivitas Belajar dan Focus Timer
**2. Lokasi Fitur:** Tab **Aktivitas** di `/study-planner`.
**3. Fungsi:** Mencatat sesi belajar dan menjalankan timer fokus.
**4. Cara Kerja:** Di sisi kiri ada **Focus Timer**: siswa mengisi mata pelajaran (dengan saran dari daftar mapel) dan catatan, lalu menekan **Mulai Belajar**. Timer menghitung waktu di browser (Alpine.js) tanpa disimpan di server sampai siswa menekan **Selesaikan Sesi**; form lalu dikirim ke `POST /study-planner/sessions/store` dengan tanggal, jam mulai, jam selesai, dan durasi. Tombol **Batal** menghentikan timer tanpa menyimpan. Tautan **Catat aktivitas yang sudah selesai** membuka form manual `/study-planner/sessions/create`. Di sisi kanan ada **Riwayat Aktivitas** berisi sesi yang sudah tersimpan (mapel, catatan, durasi, waktu), total durasi, dan tombol hapus dengan konfirmasi. Sesi fokus tersimpan menjadi sumber data Statistik Belajar.
**5. Elemen dan Tombol:** Input Mata Pelajaran, textarea Catatan, tombol **Mulai Belajar**, tampilan timer berjalan, tombol **Selesaikan Sesi**, tombol **Batal**, tautan Catat aktivitas manual, daftar Riwayat Aktivitas, tombol Hapus.
**6. Data yang Diproses:** `study_sessions` (`study_subject`, `notes`, `study_date`, `start_time`, `end_time`, `duration_minutes`, `type` fokus/sesi), `study_subjects`.
**7. Hasil:** Sesi belajar tersimpan, muncul di riwayat, dan menambah statistik durasi serta progres target durasi.
**8. Kalimat Penjelasan:** "Di tab Aktivitas ada Focus Timer: isi mapel dan catatan, tekan Mulai Belajar, lalu Selesaikan Sesi; sesinya tersimpan di riwayat dan dihitung di statistik."
**Status:** Aktif (catatan: perhitungan waktu timer berjalan di browser; jika halaman di-reload sebelum sesi diselesaikan, timer hilang dan sesi tidak tersimpan).

#### 4.6.6 Form Tambah/Edit (Jadwal, Tugas, Target, Sesi)

**1. Nama Fitur:** Formulir Data Study Planner
**2. Lokasi Fitur:** `/study-planner/schedules/create|{id}/edit`, `/study-planner/tasks/create|{id}/edit`, `/study-planner/goals/create|{id}/edit`, `/study-planner/sessions/create`.
**3. Fungsi:** Mengisi atau mengubah data jadwal, tugas, target, dan sesi belajar.
**4. Cara Kerja:** Setiap form memvalidasi input di server lalu menyimpan data ke tabel masing-masing. Nama mapel bebas diketik dan otomatis dibuat/dicocokkan di `study_subjects` lewat `StudySubjectResolver`. Form jadwal menyinkronkan jam mulai/selesai dan durasi secara otomatis. Form tugas memuat judul, deskripsi, mapel, status, prioritas, dan tenggat. Form target memuat judul, tipe, periode, target nilai, tanggal mulai/selesai. Setelah simpan atau batal, pengguna kembali ke Study Planner dengan pesan status.
**5. Elemen dan Tombol:** Input teks/angka/tanggal/waktu, dropdown, tombol **Simpan**, tombol **Batal**.
**6. Data yang Diproses:** Input form yang divalidasi, `study_subjects`, tabel terkait.
**7. Hasil:** Data baru/ubahan tersimpan dan tampil di tab masing-masing.
**8. Kalimat Penjelasan:** "Setiap tombol tambah atau edit membuka formulir; isi datanya, lalu klik Simpan dan kamu kembali ke Study Planner dengan data yang sudah diperbarui."
**Status:** Aktif.

### 4.7 Statistik Belajar

**1. Nama Fitur:** Statistik Belajar
**2. Lokasi Fitur:** Menu **Statistik Belajar** di sidebar (halaman `/study-analytics`, juga tautan dari Study Planner).
**3. Fungsi:** Menampilkan grafik dan angka ringkasan aktivitas belajar.
**4. Cara Kerja:** Pengguna memilih rentang waktu **Harian** (14 hari), **Mingguan** (12 minggu), atau **Bulanan** (12 bulan), lalu memilih indikator grafik: **Aktivitas Belajar**, **Distribusi Mata Pelajaran**, **Penyelesaian Tugas**, atau **Pencapaian Target**. Setiap pilihan menampilkan grafik dan angka statistik dari data Study Planner milik user. Halaman juga menampilkan panel **Progres Materi Belajar** berisi empat penghitung: materi selesai, sedang dipelajari, total dibuka, dan favorit, dari data perpustakaan dan materi. Bila data kosong, tampil `empty-state` dengan tautan ke Study Planner. Bila terjadi kesalahan data, controller mengembalikan data kosong.
**5. Elemen dan Tombol:** Pilihan rentang (Harian/Mingguan/Bulanan), empat tombol/pilihan indikator, grafik, kartu angka statistik, panel Progres Materi Belajar, tautan ke Study Planner.
**6. Data yang Diproses:** `study_sessions`, `study_tasks`, `study_goals`, `study_schedules`, `material_progress`, `material_favorites` milik user.
**7. Hasil:** Grafik dan angka berubah sesuai rentang dan indikator yang dipilih.
**8. Kalimat Penjelasan:** "Di Statistik Belajar kamu bisa memilih tampilan harian, mingguan, atau bulanan dan memilih grafik aktivitas, distribusi mapel, tugas, atau target, lalu di bawahnya ada ringkasan progres materi."
**Status:** Aktif.

### 4.8 Notifikasi

**1. Nama Fitur:** Notifikasi dalam Aplikasi
**2. Lokasi Fitur:** Lonceng notifikasi di navbar aplikasi; route `/notifikasi/{notification}` (buka), `/notifikasi/{notification}/baca` (tandai dibaca), `/notifikasi/baca-semua` (tandai semua dibaca).
**3. Fungsi:** Menampilkan pemberitahuan aktivitas dan membuka halaman terkait.
**4. Cara Kerja:** `NotificationService` membuat notifikasi in-app bertipe info, materi, kuis, dan pengingat, termasuk broadcast ke siswa aktif saat admin mempublikasikan materi atau saat scheduler mengirim pengingat belajar. Navbar menampilkan daftar notifikasi terbaru dan jumlah belum dibaca. Klik notifikasi membuka tujuannya sekaligus menandai dibaca; tombol **Tandai semua dibaca** menandai seluruh notifikasi user. Notifikasi baru bersifat in-app (tidak dikirim lewat push atau email).
**5. Elemen dan Tombol:** Lonceng + badge jumlah, dropdown daftar notifikasi, tombol **Tandai semua dibaca**, tautan buka notifikasi.
**6. Data yang Diproses:** `user_notifications` (tipe, judul, isi, url, status dibaca) milik user.
**7. Hasil:** Notifikasi ditandai dibaca dan pengguna diarahkan ke halaman terkait.
**8. Kalimat Penjelasan:** "Notifikasi muncul di lonceng navbar; klik salah satunya untuk membuka halamannya dan otomatis menandainya sudah dibaca, atau tekan Tandai semua dibaca."
**Status:** Aktif (hanya in-app; push/email belum tersedia).

### 4.9 Profil Pengguna dan Foto Profil

**1. Nama Fitur:** Profil Pengguna
**2. Lokasi Fitur:** Menu **Profil Pengguna** di sidebar (halaman `/profile`).
**3. Fungsi:** Melihat dan mengubah data akun serta foto profil.
**4. Cara Kerja:** Pengguna dapat mengubah nama dan email. Mengubah email akan mereset status verifikasi (`email_verified_at`) dan mengirim tautan verifikasi baru ke email baru. Foto profil dapat diunggah (JPG/PNG/WEBP, maksimal 2 MB) lewat `POST /profile/avatar`; sistem menyimpan file dan membuat thumbnail memakai GD bila ekstensi GD tersedia (bila tidak tersedia, file asli dipakai). Foto dapat dihapus. Foto profil publik diakses lewat `/avatars/{user}`. Halaman juga menautkan ke Pengaturan.
**5. Elemen dan Tombol:** Input nama, input email, tombol **Simpan**, input unggah foto, tombol **Hapus foto**, tautan ke Pengaturan.
**6. Data yang Diproses:** `users` (name, email, email_verified_at, profile_photo_path), file gambar di storage publik.
**7. Hasil:** Data profil dan foto diperbarui; perubahan email memicu verifikasi ulang.
**8. Kalimat Penjelasan:** "Di halaman Profil kamu bisa mengganti nama, email, dan foto profil; kalau email diubah, kamu perlu verifikasi ulang alamat email yang baru."
**Status:** Aktif (thumbnail foto membutuhkan ekstensi GD; tanpa GD dipakai gambar asli).

### 4.10 Pengaturan Aplikasi

**1. Nama Fitur:** Pengaturan Akun dan Aplikasi
**2. Lokasi Fitur:** Menu **Pengaturan** di sidebar (halaman `/settings`).
**3. Fungsi:** Mengatur tampilan, notifikasi, pengingat, preferensi belajar, bahasa, keamanan, dan informasi aplikasi.
**4. Cara Kerja:** Halaman dibagi menjadi beberapa bagian:
- **Tampilan:** pilihan tema **Gelap**, **Terang**, atau **Sistem**; disimpan di browser (`localStorage` key `edumind-theme`) dan preferensi user di database.
- **Notifikasi:** sakelar notifikasi belajar, jadwal, dan aktivitas. Semua hanya mengatur notifikasi in-app di lonceng; tidak ada push/email.
- **Pengingat Belajar:** sakelar aktif, waktu pengingat, zona waktu (WIB/WITA/WIT/UTC), dan hari pengingat. Dipakai `StudyReminderService` dan scheduler.
- **Preferensi Pembelajaran:** pilih mata pelajaran (`UserPreference::SUBJECTS`), jenjang, tingkat kesulitan, dan gaya penjelasan; digunakan AI Assistant, AI Tutor, dan Rangkuman AI untuk menyesuaikan jawaban.
- **Bahasa:** hanya **Bahasa Indonesia** yang didukung (`SetLocale::SUPPORTED = ['id']`); form bahasa tetap ada tetapi validasi `in:id`.
- **Email & Password:** status verifikasi email dan tombol kirim ulang verifikasi; form ganti password yang meminta password saat ini, password baru minimal 8 karakter dan aturan kuat, konfirmasi password, lalu mencatat `ActivityLog` `password.changed`.
- **Tentang:** versi aplikasi, email dukungan (dari AppSettings bila diisi), dan informasi teknologi. Catatan di halaman: "Daftar perangkat dan pencabutan sesi lain belum didukung".
- Tombol **Keluar**.
**5. Elemen dan Tombol:** Pilihan tema, sakelar notifikasi, sakelar + waktu + zona waktu + hari pengingat, checkbox mapel, dropdown jenjang/kesulitan/gaya, pilihan bahasa, tombol kirim ulang verifikasi, form ganti password, info versi, tombol **Keluar**.
**6. Data yang Diproses:** `user_preferences` (tema, notifikasi, pengingat, subjek, level, difficulty, explanation_style), `users.password`, status verifikasi, `activity_logs`, versi aplikasi dari `AppVersion`.
**7. Hasil:** Preferensi tersimpan dan langsung memengaruhi tampilan, pengingat, dan gaya jawaban AI; password diperbarui.
**8. Kalimat Penjelasan:** "Di halaman Pengaturan kamu bisa mengatur tema gelap atau terang, notifikasi, pengingat belajar beserta waktunya, preferensi mata pelajaran dan gaya penjelasan untuk AI, mengganti password, dan melihat versi aplikasi."
**Status:** Aktif (bahasa selain Indonesia belum tersedia; daftar perangkat/sesi siswa belum tersedia; notifikasi hanya in-app).

---

## 5. Dashboard Super Admin

Seluruh halaman admin memakai prefix `/admin`, layout `layouts/admin`, dan middleware `auth`, `active`, `admin` (user harus role admin atau super admin dan aktif). Sebagian menu khusus (Perpustakaan) memakai middleware `super_admin` (role `super_admin` dan aktif).

### 5.1 Layout Admin: Sidebar dan Header

**1. Nama Fitur:** Layout Admin (Sidebar Admin)
**2. Lokasi Fitur:** Seluruh halaman `/admin/*` (komponen `components/admin/sidebar.blade.php`, layout `layouts/admin`).
**3. Fungsi:** Navigasi utama panel admin.
**4. Cara Kerja:** Sidebar menampilkan menu utama: **Dashboard**, **Manajemen Pengguna**, **Materi Belajar** (`/admin/materi-belajar`), **Latihan Soal** (`/admin/quizzes`), **Kategori Materi**, **Pengaturan Sistem**, dan **Cyber Security**. Sidebar dapat diciutkan. Menu admin lain (materi lama, AI Assistant, Perpustakaan Materi, WhatsApp CS) tidak tercantum di sidebar utama dan diakses lewat kartu/tautan di halaman terkait atau URL langsung. Bagian bawah sidebar menampilkan avatar admin (tautan Akun Admin) dan tombol **Keluar**.
**5. Elemen dan Tombol:** Logo EduMindAI Admin Panel, item menu dengan ikon, tombol Ciutkan, tombol buka/tutup sidebar mobile, avatar ke Akun Admin, tombol Keluar.
**6. Data yang Diproses:** Route aktif, data admin login.
**7. Hasil:** Admin berpindah ke halaman menu yang dipilih.
**8. Kalimat Penjelasan:** "Di panel admin ada sidebar berisi Dashboard, Manajemen Pengguna, Materi Belajar, Latihan Soal, Kategori Materi, Pengaturan Sistem, dan Cyber Security, serta tombol untuk akun admin dan keluar."
**Status:** Aktif.

### 5.2 Dashboard Admin

**1. Nama Fitur:** Dashboard Admin
**2. Lokasi Fitur:** `/admin` (menu **Dashboard** di sidebar admin).
**3. Fungsi:** Menampilkan ringkasan kondisi platform.
**4. Cara Kerja:** `DashboardController` menghitung statistik: jumlah pengguna, pengguna aktif, jumlah admin, jumlah materi (perpustakaan), jumlah soal, jumlah kuis, percobaan kuis gagal hari ini, dan IP mencurigakan; materi terpublikasi/draf; pengguna baru minggu ini; pengguna aktif hari ini. Halaman juga menampilkan grafik **Pertumbuhan Pengguna** (total pengguna kumulatif 14 hari terakhir, `trend-chart`), grafik **Aktivitas Platform** (percobaan kuis dan sesi belajar 7 hari terakhir, `stats-chart`), tabel **Pengguna Terbaru** (5 terakhir) dengan tautan ke Manajemen Pengguna dan detail pengguna, serta daftar **Aktivitas Admin Terbaru** (7 `ActivityLog` terakhir) dengan tautan ke halaman keamanan.
**5. Elemen dan Tombol:** Kartu statistik, grafik Pertumbuhan Pengguna, grafik Aktivitas Platform, tabel Pengguna Terbaru (tautan Lihat semua dan tautan ke detail), daftar Aktivitas Admin Terbaru (tautan Lihat riwayat keamanan), `empty-state` bila kosong.
**6. Data yang Diproses:** `users`, `library_materials`, `library_questions`, `quizzes`, `quiz_attempts`, `study_sessions`, `login_attempts`, `activity_logs`.
**7. Hasil:** Admin melihat kondisi platform secara ringkas.
**8. Kalimat Penjelasan:** "Dashboard admin merangkum jumlah pengguna, materi, soal, dan kuis, menampilkan grafik pertumbuhan pengguna 14 hari dan aktivitas platform 7 hari, serta daftar pengguna dan aktivitas admin terbaru."
**Status:** Aktif.

---

## 6. Seluruh Fitur dan Menu Super Admin

### 6.1 Manajemen Pengguna

#### 6.1.1 Daftar Pengguna, Pencarian, dan Filter

**1. Nama Fitur:** Manajemen Pengguna (Daftar)
**2. Lokasi Fitur:** Menu **Manajemen Pengguna** di sidebar admin (`/admin/pengguna`).
**3. Fungsi:** Mengelola akun siswa dan admin.
**4. Cara Kerja:** Halaman menampilkan empat kartu ringkasan pengguna, form pencarian (nama/email), filter role (`User::ROLES`), filter status (`User::STATUSES`), tombol **Terapkan**, tautan reset filter, dan tabel pengguna dengan paginasi 10 per halaman. Tiap baris menampilkan nama, email, role, status, tanggal terdaftar, login terakhir, serta tombol aksi: lihat detail, edit, ubah status (dengan konfirmasi), dan hapus (dengan konfirmasi).
**5. Elemen dan Tombol:** Tombol **Tambah Pengguna**, input Cari nama atau email, dropdown Semua role, dropdown Semua status, tombol Terapkan, tombol reset filter, aksi Lihat detail, Edit, Ubah status, Hapus, paginasi, `empty-state`.
**6. Data yang Diproses:** `users` (name, email, role, status, created_at, last_login_at) terfilter.
**7. Hasil:** Daftar pengguna tampil sesuai filter; aksi mengubah status/menghapus akun.
**8. Kalimat Penjelasan:** "Di Manajemen Pengguna kamu bisa mencari nama atau email, memfilter berdasarkan role dan status, lalu melihat detail, mengedit, menonaktifkan, atau menghapus akun."
**Status:** Aktif.

#### 6.1.2 Tambah dan Edit Pengguna

**1. Nama Fitur:** Tambah/Edit Pengguna
**2. Lokasi Fitur:** `/admin/pengguna/create` dan `/admin/pengguna/{user}/edit`.
**3. Fungsi:** Membuat akun baru atau mengubah data akun.
**4. Cara Kerja:** Form berisi nama, email, role (`user`, `admin`, `super_admin`), status (`active`, `inactive`), dan password + konfirmasi (wajib saat membuat, opsional saat edit). Validasi memastikan email unik. Aturan pengaman: admin tidak dapat mengubah role/status akunnya sendiri; hanya super admin yang dapat mengatur role admin/super admin; sistem mencegah penghapusan/penonaktifan super admin atau admin terakhir. Saat pengguna dinonaktifkan, seluruh sesinya dicabut. Setiap perubahan dicatat di `ActivityLog`. Pengguna baru langsung terverifikasi dan menerima notifikasi selamat datang.
**5. Elemen dan Tombol:** Input nama, email, dropdown Role, dropdown Status, input password dan konfirmasi, tombol **Simpan**, tombol **Batal**, peringatan untuk akun sendiri.
**6. Data yang Diproses:** `users`, `user_notifications`, `activity_logs`, sesi database.
**7. Hasil:** Akun baru dibuat atau akun diperbarui; sesi pengguna nonaktif dicabut.
**8. Kalimat Penjelasan:** "Form ini dipakai untuk menambah atau mengedit pengguna; isi nama, email, role, status, dan password, lalu klik Simpan; admin tidak bisa mengubah role dan status akunnya sendiri agar tidak terkunci."
**Status:** Aktif.

#### 6.1.3 Detail Pengguna, Ubah Status, dan Hapus

**1. Nama Fitur:** Detail Pengguna dan Aksi Akun
**2. Lokasi Fitur:** `/admin/pengguna/{user}` (detail), `POST /admin/pengguna/{user}/status` (ubah status), `DELETE /admin/pengguna/{user}` (hapus).
**3. Fungsi:** Melihat ringkasan belajar dan aktivitas pengguna serta mengelola status/penghapusan.
**4. Cara Kerja:** Halaman detail menampilkan informasi akun (nama, email, role, status, terdaftar, login terakhir), ringkasan belajar (jumlah latihan/percobaan, rata-rata nilai, jumlah sesi), daftar lima latihan terakhir (kuis dan latihan perpustakaan), delapan aktivitas akun terbaru, serta tombol **Edit**, **Ubah status**, dan **Hapus** dengan modal konfirmasi. Password tidak pernah ditampilkan. Menghapus pengguna ikut menghapus riwayat latihannya (dengan konfirmasi).
**5. Elemen dan Tombol:** Breadcrumb, tombol Edit, Kembali, Ubah status, Hapus + modal konfirmasi, daftar latihan, daftar aktivitas.
**6. Data yang Diproses:** `users`, `quiz_attempts`, `library_attempts`, `study_sessions`, `activity_logs`, `user_notifications`.
**7. Hasil:** Status akun berubah (sesi dicabut bila nonaktif) atau akun beserta riwayatnya dihapus.
**8. Kalimat Penjelasan:** "Di halaman detail pengguna kamu bisa melihat data akun, ringkasan belajar, riwayat latihan, dan aktivitasnya, serta mengubah status atau menghapus akun bila diperlukan."
**Status:** Aktif.

### 6.2 Manajemen Materi Belajar Terpadu (`/admin/materi-belajar`)

#### 6.2.1 Daftar Materi Belajar

**1. Nama Fitur:** Materi Belajar (Kelola Konten Perpustakaan)
**2. Lokasi Fitur:** Menu **Materi Belajar** di sidebar admin (`/admin/materi-belajar`).
**3. Fungsi:** Mengelola seluruh materi belajar (`library_materials`) yang tampil di halaman Materi Belajar siswa.
**4. Cara Kerja:** Halaman menampilkan daftar materi dengan pencarian (judul, deskripsi, kategori) dan filter kategori, serta status publikasi; paginasi. Materi yang dipublikasikan otomatis tampil di `/perpustakaan`. Aksi per materi: Edit dan Hapus (konfirmasi). Tombol **Tambah Materi** membuka form create.
**5. Elemen dan Tombol:** Tombol **Tambah Materi**, input Cari materi, dropdown Semua kategori, tombol Cari, tautan Reset pencarian, tombol Edit, tombol Hapus + konfirmasi, `empty-state`.
**6. Data yang Diproses:** `library_materials`, `library_chapters`, `library_subjects`, `material_categories`.
**7. Hasil:** Daftar materi terfilter; perubahan langsung memengaruhi konten siswa setelah dipublikasikan.
**8. Kalimat Penjelasan:** "Di menu Materi Belajar admin bisa mencari materi, memfilter kategorinya, lalu mengedit atau menghapusnya; materi yang dipublikasikan langsung tampil di halaman siswa."
**Status:** Aktif.

#### 6.2.2 Form Materi Belajar dan Bantuan AI

**1. Nama Fitur:** Tambah/Edit Materi Belajar dengan Bantuan AI
**2. Lokasi Fitur:** `/admin/materi-belajar/create` dan `/admin/materi-belajar/{material}/edit`.
**3. Fungsi:** Menyusun konten materi terstruktur, mengatur kategori/publikasi, dan memakai draf AI.
**4. Cara Kerja:** Form memakai field `LibraryContentForm` (identitas materi: judul, deskripsi, gambar pendukung; isi materi terstruktur; kategori & publikasi). Kategori (mata pelajaran/bab) bisa dipilih atau dibuat baru lewat input `new_category` dan `chapter_title` (resolve-or-create). Gambar diunggah ke storage publik. Ada fitur **Bantuan AI**: admin menuliskan topik lalu endpoint `/admin/materi-belajar/bantuan-ai` (JSON, throttle `ai-generate`) meminta Gemini membuat draf isi materi yang bisa disunting sebelum disimpan. Saat materi disimpan dalam keadaan terbit, `NotificationService` mengirim notifikasi ke siswa aktif. Setiap simpan/perubahan dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Input judul, deskripsi, unggah gambar, field isi materi, dropdown/input kategori dan bab, checkbox Publikasi, panel **Bantuan AI** (input topik + tombol **Buat dengan AI**), tombol **Simpan**, tombol **Batal**.
**6. Data yang Diproses:** `library_materials`, `library_subjects`, `library_chapters`, gambar, `activity_logs`, notifikasi siswa, hasil Gemini.
**7. Hasil:** Materi baru/ubahan tersimpan dan tampil ke siswa bila dipublikasikan.
**8. Kalimat Penjelasan:** "Form ini dipakai menyusun materi: isi judul, gambar, dan bagian-bagian materinya, atau tulis topik lalu klik Buat dengan AI untuk draf otomatis; centang Publikasi agar materinya tampil di siswa."
**Status:** Aktif (Bantuan AI butuh `GEMINI_API_KEY` dan email admin terverifikasi).

### 6.3 Materi Pembelajaran Versi Lama (`/admin/materi`)

**1. Nama Fitur:** Materi Pembelajaran Lama (LearningMaterial)
**2. Lokasi Fitur:** `/admin/materi` dan turunannya (route `admin.materials.*`; tidak lagi tercantum di sidebar admin).
**3. Fungsi:** Mengelola materi resmi lama (`learning_materials`) yang dipakai katalog `/materi-belajar` siswa.
**4. Cara Kerja:** Daftar materi dengan filter pencarian, mapel, kategori (`material_categories`), dan status, serta paginasi. Form tambah/edit mengisi judul, deskripsi singkat, mata pelajaran, tingkat kelas, kategori (memungkinkan membuat kategori baru dari nama kategori lama), isi materi teks, dokumen pendukung (PDF/DOC/DOCX/PPT/PPTX maks 10 MB, dicek tipe dan ukuran di server), status publikasi, dan slug unik otomatis. Halaman detail menampilkan informasi, isi, dokumen (tautan buka), serta tombol Edit dan Hapus (dokumen ikut dihapus dari storage). Semua aksi tercatat di `ActivityLog`.
**5. Elemen dan Tombol:** Tombol **Tambah Materi**, filter (cari, mapel, kategori, status, reset), aksi Lihat detail, Edit, Hapus + konfirmasi, di form: input teks/dropdown/unggah dokumen, tombol **Simpan**, Batal.
**6. Data yang Diproses:** `learning_materials`, `material_categories`, file dokumen di storage, `activity_logs`.
**7. Hasil:** Materi resmi lama tersimpan/diubah/dihapus; tampil di `/materi-belajar` siswa.
**8. Kalimat Penjelasan:** "Menu materi lama ini masih berfungsi untuk mengelola materi resmi beserta dokumen PDF, DOC, atau PPT; meskipun tidak ada di sidebar, halaman ini bisa dibuka lewat alamat /admin/materi."
**Status:** Sebagian Aktif (rute berjalan, tetapi menu tidak ditampilkan di sidebar admin; jalur ini terpisah dari Materi Belajar siswa yang baru).

### 6.4 Kategori Materi

**1. Nama Fitur:** Kategori Materi
**2. Lokasi Fitur:** Menu **Kategori Materi** di sidebar admin (`/admin/kategori`).
**3. Fungsi:** Mengelola kategori pengelompokan materi.
**4. Cara Kerja:** Daftar kategori menampilkan nama, slug, status, urutan, dan aksi Edit/Hapus. Form tambah/edit berisi nama, deskripsi singkat, nama ikon Lucide, urutan, dan status aktif/nonaktif; slug dibuat unik. Mengganti nama kategori ikut menyinkronkan kolom teks `category` pada materi lama. Kategori yang masih dipakai oleh `study_materials` atau `learning_materials` tidak dapat dihapus. Setiap aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Tombol **Tambah Kategori**, aksi Edit, Hapus + konfirmasi, form (nama, deskripsi, ikon, urutan, status), tombol **Simpan**, Batal.
**6. Data yang Diproses:** `material_categories`, relasi ke materi, `activity_logs`.
**7. Hasil:** Kategori tersimpan/diubah/dihapus dan dipakai di form materi serta katalog siswa.
**8. Kalimat Penjelasan:** "Di Kategori Materi admin bisa menambah, mengedit, dan menghapus kategori; kategori yang masih dipakai materi tidak bisa dihapus."
**Status:** Aktif.

### 6.5 Latihan Soal (Bank Soal dan Soal)

#### 6.5.1 Daftar Bank Soal

**1. Nama Fitur:** Bank Soal (Latihan Soal Admin)
**2. Lokasi Fitur:** Menu **Latihan Soal** di sidebar admin (`/admin/kuis`).
**3. Fungsi:** Mengelola bank soal kuis siswa.
**4. Cara Kerja:** Halaman menampilkan ringkasan bank soal, pencarian, filter mata pelajaran, kesulitan, dan status, serta tabel bank soal dengan paginasi. Aksi per bank soal: lihat detail, edit, hapus. Penghapusan ditolak bila sudah ada attempt siswa yang memakai bank soal tersebut, agar riwayat latihan tidak berubah. Semua aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Tombol **Buat Bank Soal**, input Cari judul/deskripsi, filter mapel/kesulitan/status, tombol Filter, Reset filter, aksi Lihat bank soal, Edit, Hapus + konfirmasi, `empty-state`.
**6. Data yang Diproses:** `quizzes`, `quiz_subjects`, `quiz_topics`, `quiz_attempts`.
**7. Hasil:** Daftar bank soal tampil; bank soal baru/ubahan siap dipakai siswa.
**8. Kalimat Penjelasan:** "Di Latihan Soal admin bisa mengelola bank soal per mapel, topik, dan tingkat kesulitan, serta memfilter dan mencari bank soal."
**Status:** Aktif.

#### 6.5.2 Form Bank Soal

**1. Nama Fitur:** Tambah/Edit Bank Soal
**2. Lokasi Fitur:** `/admin/kuis/create` dan `/admin/kuis/{quiz}/edit`.
**3. Fungsi:** Mendefinisikan bank soal.
**4. Cara Kerja:** Form berisi judul, deskripsi, mata pelajaran, kategori/topik, tingkat kesulitan, durasi per soal (detik), dan sakelar aktif/nonaktif. Satu bank soal mewakili satu topik pada satu tingkat kesulitan. Bank soal nonaktif tetap tersimpan tetapi tidak dipakai untuk latihan baru. Setelah disimpan, admin diarahkan ke halaman detail untuk menambah soal.
**5. Elemen dan Tombol:** Input judul, deskripsi, dropdown mapel, dropdown topik, dropdown kesulitan, input durasi, checkbox Aktifkan bank soal, tombol **Simpan**, Batal.
**6. Data yang Diproses:** `quizzes`, `quiz_subjects`, `quiz_topics`, `activity_logs`.
**7. Hasil:** Bank soal tersimpan dan siap diisi soal.
**8. Kalimat Penjelasan:** "Form ini membuat bank soal dengan judul, mapel, topik, tingkat kesulitan, durasi per soal, dan status aktif; setelah disimpan kamu bisa menambahkan soal di halaman detailnya."
**Status:** Aktif.

#### 6.5.3 Detail Bank Soal, Tambah/Edit/Hapus Soal

**1. Nama Fitur:** Detail Bank Soal dan Manajemen Soal
**2. Lokasi Fitur:** `/admin/kuis/{quiz}` (detail), `/admin/kuis/{quiz}/soal/create`, `/admin/soal/{question}/edit`.
**3. Fungsi:** Melihat daftar soal dalam bank soal serta menambah, mengubah, dan menghapus soal.
**4. Cara Kerja:** Halaman detail menampilkan daftar soal (nomor, pertanyaan, jenis, pilihan, kunci, dan pembahasan) dengan aksi Edit/Hapus. Form soal memilih jenis **Soal Pilihan Ganda** atau **Soal Esai**. Soal pilihan ganda wajib punya 4 opsi terisi dan tepat satu kunci jawaban; validasi dijalankan di server dan opsi disimpan lewat sinkronisasi `question_options`. Soal esai tidak memerlukan pilihan/kunci otomatis. Soal esai tersimpan di bank soal tetapi tidak dimasukkan ke latihan otomatis siswa karena butuh koreksi manual. Edit/hapus soal ditolak bila soal sudah punya jawaban siswa (`quiz_answers`). Semua aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Tombol **Tambah Soal**, tabel daftar soal, aksi Edit, Hapus + konfirmasi, form: dropdown Jenis soal, textarea Pertanyaan, empat input Pilihan Jawaban + radio Kunci Jawaban (untuk pilihan ganda), textarea Pembahasan, tombol **Simpan**, Batal.
**6. Data yang Diproses:** `questions`, `question_options`, `quiz_answers`, `activity_logs`.
**7. Hasil:** Soal tersimpan/diubah/dihapus dan dipakai latihan siswa.
**8. Kalimat Penjelasan:** "Di halaman detail bank soal admin bisa menambah soal pilihan ganda empat opsi dengan satu kunci dan pembahasan, atau soal esai; soal yang sudah punya jawaban siswa tidak bisa dihapus."
**Status:** Aktif.

### 6.6 Perpustakaan Materi (Khusus Super Admin)

Seluruh route `/admin/perpustakaan/*` memakai middleware `super_admin` (hanya role `super_admin` aktif). Menu ini tidak tampil di sidebar admin utama.

#### 6.6.1 Daftar Mata Pelajaran Perpustakaan

**1. Nama Fitur:** Mata Pelajaran Perpustakaan
**2. Lokasi Fitur:** `/admin/perpustakaan` (route `admin.library.subjects.*`).
**3. Fungsi:** Mengelola mata pelajaran, bab, materi, soal latihan, urutan, dan status publikasi perpustakaan.
**4. Cara Kerja:** Halaman menampilkan ringkasan perpustakaan (jumlah mapel, bab, materi, soal, siswa) dan tabel mapel dengan kolom bab, materi, soal, siswa, urutan, status, serta aksi Kelola bab, Edit, Hapus. Status publikasi bisa diubah cepat dengan klik (toggle), sama untuk urutan tampilan. Form mapel berisi nama, deskripsi, ikon (default `book-open`), dan urutan; slug dibuat unik. Menghapus mapel memakai konfirmasi. Semua aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Tombol **Tambah Mata Pelajaran**, tautan Kelola bab, toggle status, tombol Edit, Hapus + konfirmasi, form mapel (nama, deskripsi, ikon, urutan), tombol Simpan, Batal, `empty-state` (menyebut perintah `php artisan library:import` untuk memuat konten awal).
**6. Data yang Diproses:** `library_subjects`, `library_chapters`, `library_materials`, `library_questions`, `library_attempts`, `activity_logs`.
**7. Hasil:** Mapel tersimpan/diubah/dihapus dan tampil ke siswa bila dipublikasikan.
**8. Kalimat Penjelasan:** "Di menu Perpustakaan Materi, Super Admin mengelola mata pelajaran beserta bab dan materinya; dia bisa mengubah urutan, menyembunyikan atau mempublikasikan mapel, lalu masuk ke Kelola bab."
**Status:** Aktif (khusus `super_admin`).

#### 6.6.2 Daftar dan Form Bab

**1. Nama Fitur:** Bab Perpustakaan
**2. Lokasi Fitur:** `/admin/perpustakaan/mapel/{subject}` dan turunannya (`admin.library.chapters.*`).
**3. Fungsi:** Mengelola bab di dalam satu mata pelajaran.
**4. Cara Kerja:** Halaman daftar bab menampilkan jumlah materi, soal, siswa, urutan, dan status per bab dengan aksi Kelola materi dan soal, Edit, Hapus, toggle publikasi, serta tombol Tambah Bab. Form bab berisi judul, deskripsi, dan urutan; slug unik per mapel. Halaman detail bab menampilkan statistik bab (siswa, jumlah attempt, rata-rata skor), daftar **Materi Bab**, dan daftar **Soal Latihan Bab** beserta aksi Edit/Hapus serta tombol **Tambah Materi** dan **Tambah Soal**. Semua aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Tombol **Tambah Bab**, aksi Kelola materi dan soal, Edit, Hapus + konfirmasi, toggle publikasi, di halaman bab: tautan **Lihat di perpustakaan siswa**, tombol **Tambah Materi**, **Tambah Soal**, Edit materi, Edit soal, Hapus.
**6. Data yang Diproses:** `library_chapters`, `library_materials`, `library_questions`, `library_attempts`, `activity_logs`.
**7. Hasil:** Bab dan isinya terkelola; perubahan memengaruhi halaman mapel siswa.
**8. Kalimat Penjelasan:** "Setelah memilih mapel, Super Admin bisa mengatur daftar bab; di halaman bab ada statistik, daftar materi, dan daftar soal latihan yang bisa ditambah, diedit, atau dihapus."
**Status:** Aktif (khusus `super_admin`).

#### 6.6.3 Materi dan Soal Perpustakaan (Form Admin)

**1. Nama Fitur:** Tambah/Edit Materi dan Soal Perpustakaan
**2. Lokasi Fitur:** `/admin/perpustakaan/bab/{chapter}/materi/create`, `/admin/perpustakaan/materi/{material}/edit`, `/admin/perpustakaan/bab/{chapter}/soal/create`, `/admin/perpustakaan/soal/{question}/edit`.
**3. Fungsi:** Mengisi konten materi terstruktur dan bank soal latihan bab.
**4. Cara Kerja:** Form materi memuat identitas materi (judul, deskripsi, gambar pendukung), isi materi terstruktur (`LibraryContentForm`), publikasi, dan urutan; slug unik per bab; gambar disimpan di storage publik dan gambar lama dihapus saat diganti. Form soal memilih tipe di `LibraryQuestion::TYPES` (pilihan ganda, benar/salah, isian singkat, uraian, studi kasus, penerapan), pertanyaan, pilihan (khusus pilihan ganda), kunci jawaban (indeks untuk pilihan ganda, teks untuk lainnya), dan pembahasan; tipe benar/salah menormalkan kunci ke huruf kecil. Tiap perubahan menandai bab `is_customized`. Semua aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Form materi: input judul, deskripsi, unggah gambar, field isi terstruktur, checkbox Publikasi, input urutan, tombol **Simpan**, Batal. Form soal: dropdown Jenis, pertanyaan, opsi, kunci, pembahasan, tombol **Simpan**, Batal.
**6. Data yang Diproses:** `library_materials`, `library_questions`, gambar, `activity_logs`.
**7. Hasil:** Materi dan soal tersimpan dan tersedia di halaman siswa (latihan bab).
**8. Kalimat Penjelasan:** "Form ini dipakai menambah materi perpustakaan dan soal latihan bab; untuk soal kamu pilih jenisnya, isi pertanyaan, kunci, dan pembahasan."
**Status:** Aktif (khusus `super_admin`).

### 6.7 Knowledge Base AI

**1. Nama Fitur:** Knowledge Base AI
**2. Lokasi Fitur:** `/admin/ai-assistant/knowledge` (route `admin.ai-assistant.knowledge.*`; tidak tercantum di sidebar admin utama).
**3. Fungsi:** Mengelola fakta resmi EduMindAI yang menjadi sumber jawaban AI Assistant.
**4. Cara Kerja:** Halaman daftar menampilkan statistik (total entri, aktif, kategori, pencarian 30 hari), pencarian judul/isi, filter kategori dan status, serta daftar entri dengan aksi tambah, edit, hapus, dan toggle aktif. Form berisi judul, isi pengetahuan (maks 20.000 karakter), kata kunci pencarian dipisah koma (membantu pencarian RAG), kategori (default Umum), prioritas 0–100 (yang tinggi diurutkan lebih dulu), sumber, dan checkbox aktif. Slug dibuat unik. Hanya entri aktif yang dipakai sebagai konteks jawaban AI. Setiap aksi dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Kotak Cari pengetahuan, filter kategori/status, tombol **Tambah Pengetahuan**, aksi Edit/Hapus/toggle, form: input Judul, textarea Isi, input Kata kunci, dropdown Kategori, input Prioritas, input Sumber, checkbox Aktifkan entri, tombol **Simpan Pengetahuan/Simpan Perubahan**, Batal.
**6. Data yang Diproses:** `ai_knowledge_entries`, `ai_knowledge_categories`, `ai_knowledge_searches`, `activity_logs`.
**7. Hasil:** Entri tersimpan dan menjadi sumber jawaban AI Assistant (web dan WhatsApp).
**8. Kalimat Penjelasan:** "Di Knowledge Base AI admin menulis fakta resmi tentang EduMindAI; AI hanya memakai entri aktif di sini sebagai sumber jawaban, dan kata kuncinya membantu pencarian."
**Status:** Aktif.

### 6.8 Pengaturan AI Assistant

**1. Nama Fitur:** Pengaturan AI Assistant
**2. Lokasi Fitur:** `/admin/ai-assistant/settings` (tidak tercantum di sidebar admin utama).
**3. Fungsi:** Mengatur perilaku AI Assistant dan eskalasi ke admin.
**4. Cara Kerja:** Halaman menampilkan status konfigurasi Gemini (terkonfigurasi/tidak, nama model), label WhatsApp admin, dan statistik, serta form pengaturan yang disimpan di tabel `ai_settings` lewat `AiAssistantSettings`: `ai_enabled` (default aktif), `knowledge_base_enabled` (default aktif), nama admin, nomor WhatsApp admin, pesan pengalihan (handoff), dan tingkat keyakinan minimum AI (default 60; jawaban dengan keyakinan di bawah batas dialihkan ke admin). Setiap perubahan dicatat di `ActivityLog`.
**5. Elemen dan Tombol:** Input Nama admin, Nomor WhatsApp admin, textarea Pesan pengalihan, input Tingkat keyakinan minimum, toggle AI aktif/Knowledge Base, tombol **Simpan**.
**6. Data yang Diproses:** `ai_settings`, `activity_logs`.
**7. Hasil:** Pengaturan berlaku untuk AI Assistant web dan eskalasi.
**8. Kalimat Penjelasan:** "Di halaman Pengaturan AI Assistant admin mengatur apakah AI aktif, nama dan nomor WhatsApp admin, pesan pengalihan saat AI tidak yakin, dan batas keyakinan minimum AI."
**Status:** Aktif.

### 6.9 Riwayat Percakapan AI Assistant

**1. Nama Fitur:** Riwayat AI Assistant (Admin)
**2. Lokasi Fitur:** `/admin/ai-assistant/conversations` dan `/admin/ai-assistant/conversations/{conversation}`.
**3. Fungsi:** Memantau percakapan siswa dengan AI Assistant, termasuk yang dieskalasi.
**4. Cara Kerja:** Daftar percakapan dengan pencarian judul dan filter status (Semua, Normal, Dialihkan), paginasi 20; menampilkan statistik total, eskalasi, dan pelanggan WhatsApp yang menunggu. Halaman detail menampilkan seluruh pesan percakapan berurutan. Modul ini terpisah dari inbox WhatsApp CS.
**5. Elemen dan Tombol:** Kotak Cari percakapan, filter status, daftar percakapan (tautan detail), statistik; halaman detail berisi daftar pesan dan tautan kembali.
**6. Data yang Diproses:** `conversations`, `messages` milik siswa (role user/assistant).
**7. Hasil:** Admin dapat membaca percakapan dan melihat mana yang perlu ditindaklanjuti.
**8. Kalimat Penjelasan:** "Di Riwayat AI Assistant admin bisa mencari dan melihat percakapan siswa, termasuk percakapan yang dialihkan ke admin."
**Status:** Aktif.

### 6.10 WhatsApp Customer Service

Modul WhatsApp membutuhkan konfigurasi Meta WhatsApp Cloud API di `.env` (`WHATSAPP_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`, `WHATSAPP_VERIFY_TOKEN`, `WHATSAPP_APP_SECRET`, `WHATSAPP_CS_NUMBER`, `WHATSAPP_AI_ENABLED`, `WHATSAPP_AUTO_REPLY_ENABLED`), URL webhook publik HTTPS, serta queue worker dan scheduler. Tanpa konfigurasi, halaman tetap terbuka tetapi status menunjukkan belum terhubung dan pengiriman/penerimaan pesan tidak berjalan.

#### 6.10.1 Dashboard WhatsApp CS

**1. Nama Fitur:** Dashboard Customer Service WhatsApp
**2. Lokasi Fitur:** `/admin/whatsapp` (route `admin.whatsapp.dashboard`).
**3. Fungsi:** Memantau percakapan WhatsApp, antrean admin, dan aktivitas AI.
**4. Cara Kerja:** Halaman menampilkan empat kartu statistik (Total Percakapan, Pesan Masuk hari ini, Percakapan Aktif, Menunggu Admin), daftar **Antrean Menunggu Admin** (percakapan berstatus `waiting`) dengan tautan Balas ke percakapan, serta aktivitas terbaru dan status koneksi. Tombol **Status Koneksi** ke halaman pengaturan WhatsApp dan **Buka Inbox** ke inbox. Data dibaca lewat `WhatsAppInboxData`.
**5. Elemen dan Tombol:** Kartu statistik, tombol **Status Koneksi**, **Buka Inbox**, daftar antrean (tautan ke percakapan), `empty-state`.
**6. Data yang Diproses:** `whatsapp_contacts`, `whatsapp_conversations`, `whatsapp_messages`, status koneksi.
**7. Hasil:** Admin melihat antrean dan membuka percakapan yang perlu dibalas.
**8. Kalimat Penjelasan:** "Dashboard WhatsApp CS menampilkan jumlah percakapan, pesan masuk hari ini, percakapan aktif, dan antrean yang menunggu admin, serta tombol untuk membuka inbox."
**Status:** Sebagian Aktif (tampilan dan data lokal berjalan; data nyata hanya masuk bila webhook Meta terhubung).

#### 6.10.2 Inbox Percakapan

**1. Nama Fitur:** Inbox Percakapan WhatsApp
**2. Lokasi Fitur:** `/admin/whatsapp/inbox` (route `admin.whatsapp.inbox`).
**3. Fungsi:** Menampilkan dan menyaring seluruh percakapan WhatsApp.
**4. Cara Kerja:** Halaman menampilkan daftar percakapan (kontak, cuplikan pesan, status, jumlah belum dibaca) dengan filter status (`WhatsappConversation::STATUSES`) dan pencarian, jumlah belum dibaca, serta penanda sinkron tiap 10 detik (halaman dimuat ulang oleh `resources/js/whatsapp-inbox.js` untuk memperbarui tampilan). Klik percakapan membuka halaman percakapan.
**5. Elemen dan Tombol:** Input Cari percakapan, dropdown Filter status (Semua status), daftar percakapan, tautan ke percakapan, `empty-state`.
**6. Data yang Diproses:** `whatsapp_conversations`, `whatsapp_contacts`, `whatsapp_messages`.
**7. Hasil:** Admin memilih percakapan untuk dibalas.
**8. Kalimat Penjelasan:** "Di Inbox admin bisa mencari percakapan dan memfilter statusnya; daftar percakapan diperbarui otomatis tiap sepuluh detik, lalu klik percakapan untuk membalas."
**Status:** Sebagian Aktif (butuh webhook Meta untuk menerima pesan).

#### 6.10.3 Halaman Percakapan dan Balasan Admin

**1. Nama Fitur:** Percakapan WhatsApp dan Balasan Admin
**2. Lokasi Fitur:** `/admin/whatsapp/percakapan/{conversation}` (route `admin.whatsapp.conversation`) serta API JSON `/admin/whatsapp/api/*`.
**3. Fungsi:** Membaca riwayat pesan, membalas sebagai admin, mengambil alih dari AI, mengubah status, dan menutup percakapan.
**4. Cara Kerja:** Membuka percakapan menandai pesan pelanggan sudah dibaca admin (`unread_for_admin = 0`). Panel kiri menampilkan daftar percakapan; panel kanan menampilkan header kontak, riwayat pesan (`admin.whatsapp.partials.messages`), dan form balasan. Balasan dikirim lewat API JSON `POST /admin/whatsapp/api/conversations/{conversation}/reply` (validasi `WhatsAppReplyRequest`, maks 1024 karakter); server menolak bila percakapan sudah ditutup (`conversation_closed`) atau jendela layanan 24 jam berakhir (`window_expired`), lalu memeriksa status koneksi WhatsApp (bila token/kredensial bermasalah mengembalikan `whatsapp_unavailable`). Pesan dikirim lewat antrean `WhatsAppMessenger`/`SendWhatsAppMessage` (dengan pemecahan pesan panjang oleh `WhatsAppFormatter`). Balasan admin pertama mengubah status menjadi `handled`, menetapkan `assigned_admin_id`, memperbarui `last_message_at` dan cuplikan pesan, serta dicatat di `ActivityLog`. Aksi mode `POST .../mode` mengambil alih percakapan (`admin`, AI berhenti membalas) atau mengembalikan ke AI (`bot`), dan `POST .../status` mengubah status percakapan (`waiting`, `handled`, `closed`) disertai catatan sistem. Polling riwayat memakai endpoint `messages` dengan parameter `after_id` dan `limit`.
**5. Elemen dan Tombol:** Daftar percakapan, header kontak, riwayat pesan, textarea balasan (Enter kirim, Shift+Enter baris baru, batas 1024 karakter), tombol **Kirim pesan**, tombol geser ke pesan terbaru, tombol ambil alih/ubah mode, tombol ubah status/tutup.
**6. Data yang Diproses:** `whatsapp_messages` (arah, pengirim admin/bot/pelanggan, status kirim), `whatsapp_conversations` (status, admin penanggung jawab, jendela 24 jam), `activity_logs`.
**7. Hasil:** Pesan terkirim ke pelanggan lewat WhatsApp Cloud API bila koneksi aktif; status percakapan diperbarui.
**8. Kalimat Penjelasan:** "Di halaman percakapan admin bisa membaca riwayat pesan pelanggan lalu mengetik balasan dan menekan Kirim; balasan pertama otomatis mengambil alih percakapan dari AI, dan admin juga bisa mengembalikannya ke mode AI atau menutup percakapan."
**Status:** Sebagian Aktif (pengiriman bergantung konfigurasi WhatsApp Cloud API, token valid, jendela 24 jam, dan queue worker).

#### 6.10.4 Pengaturan WhatsApp

**1. Nama Fitur:** Pengaturan dan Status Koneksi WhatsApp
**2. Lokasi Fitur:** `/admin/whatsapp/pengaturan` (route `admin.whatsapp.settings`).
**3. Fungsi:** Menampilkan status koneksi WhatsApp Cloud API, webhook Meta, dan Gemini.
**4. Cara Kerja:** Halaman menampilkan tiga kartu status: **WhatsApp Business** (state, ID pengirim disamarkan, nama tampilan, Graph API, petunjuk), **Webhook Meta** (URL callback `/api/webhooks/whatsapp`, verifikasi signature `X-Hub-Signature-256`, status verify token), dan **Gemini API** (status kunci AI). Tombol **Periksa ulang** memuat ulang status dengan parameter `refresh=1` (`WhatsAppInboxData::connection`). Jika token ditolak Meta, muncul peringatan bahwa balasan admin tidak dapat dikirim beserta langkah memperbarui `WHATSAPP_TOKEN` dan menjalankan `php artisan config:clear`. Token rahasia tidak pernah ditampilkan. Endpoint JSON `GET /admin/whatsapp/api/settings` mengembalikan status non-rahasia (nomor disamarkan, batas AI harian/per jam, jendela layanan, panjang pesan maksimal).
**5. Elemen dan Tombol:** Kartu status, tombol **Periksa ulang**, URL callback, peringatan koneksi.
**6. Data yang Diproses:** Konfigurasi `services.whatsapp` dan `services.gemini`, cache status koneksi.
**7. Hasil:** Admin mengetahui apakah WhatsApp, webhook, dan Gemini siap dipakai.
**8. Kalimat Penjelasan:** "Halaman Pengaturan WhatsApp menunjukkan status koneksi WhatsApp Business, webhook Meta beserta URL callback-nya, dan Gemini; tombol Periksa ulang memeriksa kondisi terbaru tanpa menampilkan token rahasia."
**Status:** Aktif (status dan diagnosa berjalan; fungsi pengiriman tetap butuh konfigurasi Meta).

#### 6.10.5 API JSON Inbox dan Statistik WhatsApp

**1. Nama Fitur:** API Inbox WhatsApp untuk AJAX Frontend
**2. Lokasi Fitur:** `/admin/whatsapp/api/conversations` (daftar, filter status, search, pagination), `/admin/whatsapp/api/conversations/{conversation}` (detail + tandai dibaca), `/admin/whatsapp/api/conversations/{conversation}/messages` (riwayat, `after_id`, `limit`), `/admin/whatsapp/api/stats` (statistik ringkas), `/admin/whatsapp/api/settings` (status non-rahasia).
**3. Fungsi:** Melayani pembaruan data inbox tanpa muat ulang halaman penuh.
**4. Cara Kerja:** Semua rute berada di balik middleware auth + active + admin. Daftar percakapan mengembalikan resource `WhatsappConversationResource` dengan filter status (menerima status lama untuk riwayat) dan pencarian kontak (`wa_id`/`profile_name`), `per_page` 5–50. Statistik menghitung total kontak, percakapan, status (bot/waiting/handled/closed), belum dibaca, jendela layanan terbuka, pesan masuk/keluar hari ini, balasan AI/admin hari ini, selesai hari ini, gagal hari ini, dan `avg_first_response` (masih `null`).
**5. Elemen dan Tombol:** Tidak ada tombol langsung; dipanggil oleh JavaScript halaman inbox/percakapan.
**6. Data yang Diproses:** Tabel WhatsApp dan agregasi statistik.
**7. Hasil:** Data JSON untuk polling dan pembaruan tampilan.
**8. Kalimat Penjelasan:** "Endpoint JSON ini dipakai halaman inbox untuk mengambil daftar percakapan, pesan baru, dan statistik tanpa memuat ulang seluruh halaman."
**Status:** Aktif (data bergantung isi tabel WhatsApp; `avg_first_response` belum dihitung).

#### 6.10.6 Webhook WhatsApp Cloud API

**1. Nama Fitur:** Webhook WhatsApp (Penerimaan Pesan dan Status)
**2. Lokasi Fitur:** `/api/webhooks/whatsapp` (route `routes/api.php`, middleware `VerifyWhatsAppSignature` + throttle; GET verifikasi, POST event).
**3. Fungsi:** Menerima pesan masuk dan pembaruan status pengiriman dari Meta.
**4. Cara Kerja:** GET dipakai Meta saat pendaftaran webhook: server memeriksa `hub_mode=subscribe` dan `hub_verify_token` sama dengan `WHATSAPP_VERIFY_TOKEN`, lalu mengembalikan `hub_challenge` atau 403. POST diverifikasi tanda tangan `X-Hub-Signature-256` dengan App Secret, lalu payload diperiksa: hanya event WhatsApp, `phone_number_id` harus cocok dengan konfigurasi. Setiap pesan disimpan sebagai `WhatsappWebhookEvent` unik berdasarkan `wamid` (mencegah duplikat) lalu diantrikan ke job `ProcessIncomingWhatsAppMessage`. Di job, kontak dan percakapan dibuat/diperbarui, pesan disimpan, status pesan diantarai; jika AI diaktifkan dan kuota tidak terlampaui, `CustomerServiceResponder` menjawab via Gemini dengan Knowledge Base; bila AI tidak yakin atau pelanggan minta admin, percakapan dialihkan (`waiting`) dan pesan pengalihan dikirim. Pesan non-teks dibalas pesan bahwa AI baru bisa membaca teks. Pembaruan status `sent`, `delivered`, `read`, `failed` memperbarui `whatsapp_messages`. Server selalu membalas 200 agar Meta tidak mengulang event.
**5. Elemen dan Tombol:** Tidak ada UI; dijalankan oleh Meta.
**6. Data yang Diproses:** Payload webhook Meta, `whatsapp_webhook_events`, `whatsapp_contacts`, `whatsapp_conversations`, `whatsapp_messages`, Knowledge Base, hasil Gemini.
**7. Hasil:** Pesan pelanggan masuk ke inbox dan dibalas otomatis (bila AI aktif) atau masuk antrean admin.
**8. Kalimat Penjelasan:** "Webhook ini menerima pesan WhatsApp dari Meta; pesan disimpan dan diantrekan, lalu AI membalas otomatis atau meneruskannya ke admin bila perlu."
**Status:** Sebagian Aktif (butuh URL publik HTTPS, kredensial Meta, queue worker; AI WhatsApp nonaktif secara default lewat `WHATSAPP_AI_ENABLED=false`).

### 6.11 Pengaturan Sistem

**1. Nama Fitur:** Pengaturan Sistem (Pengumuman dan Kontak Dukungan)
**2. Lokasi Fitur:** Menu **Pengaturan Sistem** di sidebar admin (`/admin/pengaturan`).
**3. Fungsi:** Mengatur pengumuman dashboard siswa dan email dukungan yang tampil di halaman Pengaturan siswa.
**4. Cara Kerja:** Form berisi sakelar **Aktifkan pengumuman**, input Judul pengumuman, textarea Isi pengumuman, dan input Email dukungan. Data disimpan ke tabel `app_settings` lewat `AppSettings` (`announcement_enabled`, `announcement_title`, `announcement_message`, `support_email`) dan dicatat di `ActivityLog`. Halaman menjelaskan bahwa nilai rahasia (`APP_KEY`, `GEMINI_API_KEY`, `WHATSAPP_TOKEN`, `GOOGLE_CLIENT_SECRET`, password database) tetap dikelola di `.env`, bukan di halaman ini.
**5. Elemen dan Tombol:** Checkbox Aktifkan pengumuman, input Judul pengumuman, textarea Isi pengumuman, input Email dukungan, tombol **Simpan Pengaturan**.
**6. Data yang Diproses:** `app_settings`, `activity_logs`.
**7. Hasil:** Pengumuman tampil di dashboard siswa yang login bila diaktifkan; email dukungan tampil di halaman Pengaturan siswa.
**8. Kalimat Penjelasan:** "Di Pengaturan Sistem admin bisa mengaktifkan pengumuman yang muncul di dashboard siswa, menulis judul dan isinya, serta mengisi email dukungan yang tampil di halaman Pengaturan."
**Status:** Aktif.

### 6.12 Cyber Security

**1. Nama Fitur:** Cyber Security (Pemantauan Keamanan)
**2. Lokasi Fitur:** Menu **Cyber Security** di sidebar admin (`/admin/keamanan`).
**3. Fungsi:** Memantau kesehatan keamanan aplikasi, login gagal, IP mencurigakan, login admin, perubahan data penting, dan sesi aktif.
**4. Cara Kerja:** Halaman menampilkan **Pemeriksaan Keamanan** yang dibaca dari konfigurasi Laravel dan kondisi server: status `APP_DEBUG`, `APP_ENV`, HTTPS, rate limit login (5 percobaan per email+IP), session driver, secure cookie, hashing driver, mailer, dan storage link. Halaman juga menampilkan **Ringkasan keamanan**, percobaan login gagal 24 jam terakhir, **Indikasi Login Berulang** (IP dengan minimal 5 login gagal dalam 24 jam), riwayat login gagal terbaru, **Riwayat Login Admin** (login berhasil oleh akun admin), **Riwayat Perubahan Data Penting** dari `ActivityLog`, dan **Status Sesi Pengguna** (sesi aktif dikelompokkan per pengguna dari tabel `sessions`). Admin dapat mengakhiri sesi pengguna lain dengan `DELETE /admin/keamanan/pengguna/{user}/sesi` (semua sesi user tersebut dihapus, kecuali tampang sesi sendiri sesuai implementasi; aktivitas dicatat di `ActivityLog`).
**5. Elemen dan Tombol:** Daftar pemeriksaan konfigurasi berstatus, kartu ringkasan, daftar IP mencurigakan, daftar login gagal, daftar login admin, daftar perubahan data, daftar sesi pengguna, tombol **Akhiri sesi lain**, penanda "Sesi ini".
**6. Data yang Diproses:** `login_attempts`, `activity_logs`, `sessions`, konfigurasi aplikasi.
**7. Hasil:** Admin mengetahui risiko keamanan dan bisa mencabut sesi pengguna.
**8. Kalimat Penjelasan:** "Halaman Cyber Security memeriksa konfigurasi keamanan seperti debug mode, HTTPS, dan rate limit, lalu menampilkan login gagal, IP yang mencurigakan, login admin, perubahan data penting, dan daftar sesi yang bisa diakhiri."
**Status:** Aktif (status pemeriksaan mengikuti konfigurasi server saat ini, misalnya `APP_DEBUG` atau HTTPS yang belum aktif akan ditandai sebagai peringatan).

### 6.13 Akun Admin

**1. Nama Fitur:** Akun Admin dan Ganti Password Admin
**2. Lokasi Fitur:** `/admin/akun` (klik avatar admin di sidebar).
**3. Fungsi:** Menampilkan informasi akun admin dan mengganti password admin.
**4. Cara Kerja:** Halaman menampilkan informasi akun (nama, email, role, status, login terakhir) dan form ganti password yang meminta password saat ini, password baru (minimal 8 karakter dan berbeda dari password saat ini), dan konfirmasi password. Setelah berhasil, sesi diregenerasi dan dicatat di `ActivityLog`. Hanya admin aktif yang dapat mengakses.
**5. Elemen dan Tombol:** Kartu informasi akun, input Password saat ini, Password baru, Konfirmasi password baru, tombol **Simpan Password Baru**.
**6. Data yang Diproses:** `users` (password hash), sesi, `activity_logs`.
**7. Hasil:** Password admin diperbarui dan sesi tetap aktif dengan token baru.
**8. Kalimat Penjelasan:** "Di halaman Akun Admin kamu bisa melihat data akunmu dan mengganti password dengan memasukkan password lama, password baru, dan konfirmasinya."
**Status:** Aktif.

---

## 7. Fitur Tambahan yang Ditemukan

### 7.1 Middleware dan Kontrol Akses

**1. Nama Fitur:** Middleware Peran dan Status Akun
**2. Lokasi Fitur:** `bootstrap/app.php` (alias `admin`, `super_admin`, `active`, `email.verified`) dan `app/Http/Middleware`.
**3. Fungsi:** Membatasi akses berdasarkan peran, status aktif, dan verifikasi email.
**4. Cara Kerja:** Middleware `admin` mensyaratkan user berstatus admin/super admin dan aktif; `super_admin` hanya untuk super admin aktif; `active` memaksa logout pengguna nonaktif; `email.verified` memblokir fitur AI dengan pesan/redirect verifikasi. Middleware `SetLocale` ditambahkan ke grup web dan hanya mendukung locale `id`.
**5. Elemen dan Tombol:** Tidak ada UI; menghasilkan 403/redirect.
**6. Data yang Diproses:** Role dan status user, `email_verified_at`, sesi.
**7. Hasil:** Halaman terlindungi sesuai hak akses.
**8. Kalimat Penjelasan:** "Sistem memeriksa peran, status aktif, dan verifikasi email sebelum memberi akses; pengguna nonaktif langsung dikeluarkan dan akun yang belum verifikasi tidak bisa memakai fitur AI."
**Status:** Aktif.

### 7.2 Pencatatan Aktivitas (Activity Log) dan Login Attempt

**1. Nama Fitur:** Log Aktivitas dan Percobaan Login
**2. Lokasi Fitur:** Dicatat otomatis di database oleh model `ActivityLog` dan `LoginAttempt`; ditampilkan di Dashboard Admin dan Cyber Security.
**3. Fungsi:** Merekam tindakan penting admin/pengguna dan percobaan login.
**4. Cara Kerja:** `ActivityLog::record` dipanggil saat admin membuat/mengubah/menghapus data (pengguna, materi, kategori, kuis, soal, perpustakaan, knowledge base, AI settings, pengaturan, WhatsApp, password). `LoginAttempt` mencatat login berhasil/gagal beserta IP dan email untuk analisis keamanan.
**5. Elemen dan Tombol:** Tidak ada UI langsung; data tampil di daftar aktivitas dan keamanan.
**6. Data yang Diproses:** User, aksi, deskripsi, subjek, IP, waktu.
**7. Hasil:** Jejak audit tersimpan.
**8. Kalimat Penjelasan:** "Setiap tindakan penting seperti login, perubahan data, dan pengelolaan konten tercatat otomatis, lalu bisa dilihat admin di dashboard dan halaman Cyber Security."
**Status:** Aktif.

### 7.3 Scheduler Pengingat Belajar

**1. Nama Fitur:** Pengingat Belajar Terjadwal
**2. Lokasi Fitur:** Route console `study-reminders:dispatch` setiap menit di `routes/console.php`; dijalankan lewat cron `* * * * * php artisan schedule:run`.
**3. Fungsi:** Mengirim notifikasi in-app kepada siswa saat waktunya pengingat belajar.
**4. Cara Kerja:** Command memanggil `StudyReminderService` untuk user aktif yang mengaktifkan pengingat, mencocokkan waktu (zona waktu masing-masing) dan hari pengingat, lalu membuat notifikasi in-app sekali per hari.
**5. Elemen dan Tombol:** Tidak ada tombol; pengaturan ada di halaman Pengaturan siswa.
**6. Data yang Diproses:** `user_preferences`, `user_notifications`, jadwal belajar.
**7. Hasil:** Notifikasi pengingat muncul di lonceng siswa.
**8. Kalimat Penjelasan:** "Scheduler setiap menit memeriksa preferensi pengingat siswa dan mengirim notifikasi pengingat belajar di aplikasi pada waktu yang sudah diatur."
**Status:** Sebagian Aktif (hanya berjalan bila cron scheduler di server aktif; notifikasi hanya in-app).

### 7.4 Perintah Artisan (Console Commands)

**1. Nama Fitur:** Perintah Artisan Pengelolaan Data
**2. Lokasi Fitur:** `app/Console/Commands`.
**3. Fungsi:** Menyediakan perintah CLI untuk impor konten, data uji, dan diagnosa WhatsApp.
**4. Cara Kerja:** Perintah yang tersedia: `library:import {--subject=}` (impor konten perpustakaan dari `database/content/perpustakaan` secara aman dan idempoten), `dummy:seed` (buat data dummy untuk pengujian Admin Panel, khusus development/testing), `dummy:clear` (hapus hanya data dummy `is_dummy = true`), `study-reminders:dispatch`, `whatsapp:diagnose {--url=}` (periksa konfigurasi, token Meta, nomor pengirim, webhook, Gemini, antrean, kegagalan kirim), dan `whatsapp:test-send {to} {--text=}` (kirim pesan uji langsung via Cloud API).
**5. Elemen dan Tombol:** Tidak ada UI; dijalankan di terminal.
**6. Data yang Diproses:** Konten perpustakaan, data dummy, konfigurasi WhatsApp/Gemini, pesan uji.
**7. Hasil:** Konten/diagnosa selesai diproses dan dilaporkan di output terminal.
**8. Kalimat Penjelasan:** "Ada perintah artisan untuk mengimpor konten perpustakaan, membuat atau menghapus data dummy pengujian, mengirim pengingat belajar, serta mendiagnosa dan menguji kirim WhatsApp."
**Status:** Aktif.

### 7.5 Endpoint Versi Aplikasi (`/app/version`)

**1. Nama Fitur:** Informasi Versi dan Catatan Rilis
**2. Lokasi Fitur:** `GET /app/version` (route `app.version`, JSON).
**3. Fungsi:** Menyediakan informasi versi build dan tautan unduhan APK Android.
**4. Cara Kerja:** `AppVersionController` mengembalikan `AppVersion::info()` (versi, build, commit, `released_at`), `config('app.apk_url')` sebagai `download_url`, dan `ReleaseNotes::all()` sebagai catatan rilis, dengan header `no-cache`. Bukan halaman yang ditautkan di menu; dipakai untuk kebutuhan integrasi/APK.
**5. Elemen dan Tombol:** Tidak ada UI.
**6. Data yang Diproses:** Konfigurasi versi aplikasi, `apk_url`, catatan rilis.
**7. Hasil:** Respons JSON berisi versi, build, commit, tanggal rilis, URL unduhan, dan catatan rilis.
**8. Kalimat Penjelasan:** "Alamat /app/version mengembalikan informasi versi aplikasi dalam format JSON, termasuk tautan unduh APK dan catatan rilis."
**Status:** Aktif (tautan unduhan hanya terisi bila `APP_APK_URL` dikonfigurasi).

### 7.6 Tema Terang/Gelap dan Ikon Lucide

**1. Nama Fitur:** Tema Terang/Gelap/Sistem dan Ikon Lucide
**2. Lokasi Fitur:** Seluruh halaman (script tema di `partials/theme-script`, `resources/js/app.js`) dan pilihan tema di halaman Pengaturan.
**3. Fungsi:** Menyesuaikan tampilan terang/gelap dan merender ikon antarmuka.
**4. Cara Kerja:** Tema disimpan di `localStorage` (`edumind-theme`), default gelap, menerapkan class `.light`/`.dark` pada `<html>`. Pilihan tema di Pengaturan menyimpan preferensi ke database sekaligus browser. Ikon `data-lucide` dirender oleh `EduMindIcons = { refresh: renderIcons }` dan dirender ulang saat konten dinamis berubah.
**5. Elemen dan Tombol:** Pilihan tema di Pengaturan; ikon di seluruh antarmuka.
**6. Data yang Diproses:** Preferensi tema browser dan `user_preferences`.
**7. Hasil:** Tampilan situs mengikuti tema pilihan.
**8. Kalimat Penjelasan:** "Tampilan bisa diganti antara mode gelap, terang, atau mengikuti sistem, dan pilihannya tersimpan di browser serta di akunmu."
**Status:** Aktif.

### 7.7 Tombol WhatsApp Customer Service Mengambang

**1. Nama Fitur:** Tombol Kontak Customer Service WhatsApp
**2. Lokasi Fitur:** Komponen `x-app.whatsapp-button` di layout aplikasi siswa.
**3. Fungsi:** Memberi pintasan chat WhatsApp ke tim customer service.
**4. Cara Kerja:** Tombol hanya dirender bila `WHATSAPP_CS_NUMBER` di `.env` terisi; tautan membuka WhatsApp (`wa.me`) dengan pesan dari `WHATSAPP_CS_MESSAGE`. Bila env kosong, tombol tidak tampil.
**5. Elemen dan Tombol:** Tombol mengambang ikon WhatsApp.
**6. Data yang Diproses:** Nomor CS dan pesan pembuka dari konfigurasi.
**7. Hasil:** Browser membuka percakapan WhatsApp dengan nomor CS.
**8. Kalimat Penjelasan:** "Kalau nomor WhatsApp CS sudah diatur di server, akan ada tombol WhatsApp mengambang di halaman siswa yang langsung membuka chat ke tim customer service."
**Status:** Sebagian Aktif (hanya tampil bila `WHATSAPP_CS_NUMBER` dikonfigurasi).

### 7.8 Integrasi Gemini dengan Model Cadangan

**1. Nama Fitur:** Klien AI Gemini Terpusat
**2. Lokasi Fitur:** `app/Services/GeminiClient.php`, konfigurasi di `config/services.php`.
**3. Fungsi:** Menghubungkan semua fitur AI (AI Assistant, Rangkuman, AI Tutor, kuis AI, materi AI, chatbot tamu, AI WhatsApp) ke Gemini.
**4. Cara Kerja:** Kunci dibaca dari `GEMINI_API_KEY`. Model utama `gemini-3.5-flash-lite`, cadangan `gemini-3.1-flash-lite`; saat provider sibuk (429/5xx/timeout) sistem mencoba model cadangan dan menandai model sibuk dengan cooldown (default 120 detik). Kegagalan diterjemahkan menjadi pesan yang ramah pengguna (kunci ditolak, kuota penuh, timeout, layanan bermasalah). Semua permintaan dicatat di log dan tidak pernah menampilkan kunci di sumber atau respons.
**5. Elemen dan Tombol:** Tidak ada UI langsung; pesan kesalahan tampil di fitur AI terkait.
**6. Data yang Diproses:** Prompt, konteks, konfigurasi model, log.
**7. Hasil:** Jawaban AI atau pesan kesalahan yang jelas.
**8. Kalimat Penjelasan:** "Semua fitur AI memakai satu klien Gemini yang sama; kalau model utama sedang sibuk, sistem otomatis mencoba model cadangan."
**Status:** Sebagian Aktif (semua fitur AI bergantung pada `GEMINI_API_KEY`; tanpa kunci fitur AI menampilkan pesan belum dikonfigurasi).

### 7.9 Data Awal dan Seeder

**1. Nama Fitur:** Seeder dan Konten Perpustakaan Awal
**2. Lokasi Fitur:** `database/seeders` (`DatabaseSeeder`, `AdminSeeder`, `MaterialSeeder`, `QuizSeeder`, `LibrarySeeder`, `DemoDataSeeder`, `DummyDataSeeder`) dan `database/content/perpustakaan`.
**3. Fungsi:** Mengisi data awal aplikasi.
**4. Cara Kerja:** `AdminSeeder` membuat akun admin awal dari env `ADMIN_INITIAL_EMAIL` dan `ADMIN_INITIAL_PASSWORD` (idempoten, tanpa password bawaan). `DatabaseSeeder` memanggil Admin, Quiz, Material, dan Library; akun `test@example.com` hanya dibuat di luar produksi. Konten perpustakaan berasal dari 12 file di `database/content/perpustakaan` dan dapat diimpor ulang dengan `php artisan library:import`.
**5. Elemen dan Tombol:** Tidak ada UI; dijalankan via `php artisan db:seed`.
**6. Data yang Diproses:** User admin, mapel/bab/materi/soal perpustakaan, bank soal, kategori, data demo/dummy.
**7. Hasil:** Database terisi data awal untuk menjalankan aplikasi.
**8. Kalimat Penjelasan:** "Data awal seperti akun admin, bank soal, dan konten perpustakaan disiapkan oleh seeder; akun admin awal dibuat dari variabel lingkungan, bukan password bawaan."
**Status:** Aktif.

---

## 8. Daftar Fitur yang Belum Aktif atau Masih Memerlukan Penyelesaian

1. **Login dengan Google** — tombol ada di halaman login/daftar, tetapi hanya berfungsi bila `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` sudah diisi di `.env` serta redirect URI terdaftar di Google Cloud Console.
2. **Pengiriman email verifikasi dan reset password** — kode pengiriman memakai mailer Laravel. Bila SMTP belum dikonfigurasi, tautan verifikasi/reset hanya tercatat di log dan tidak sampai ke inbox. Perlu konfigurasi SMTP yang valid.
3. **Notifikasi push dan email** — sakelar notifikasi di Pengaturan hanya mengatur notifikasi in-app (lonceng). Belum ada pengiriman push notification atau email notifikasi.
4. **Daftar perangkat dan pencabutan sesi siswa** — halaman Pengaturan menyatakan secara eksplisit "Daftar perangkat dan pencabutan sesi lain belum didukung". Pencabutan sesi baru tersedia untuk admin melalui Cyber Security.
5. **Bahasa selain Indonesia** — hanya locale `id` yang didukung (`SetLocale::SUPPORTED = ['id']`, validasi `LanguageController` `in:id`); pilihan bahasa Inggris belum aktif.
6. **Fitur AI (AI Assistant, Rangkuman AI, AI Tutor, kuis AI, materi AI, chatbot tamu, AI WhatsApp)** — semuanya membutuhkan `GEMINI_API_KEY` yang valid. Tanpa kunci, fitur AI menampilkan pesan belum dikonfigurasi. Fitur AI siswa juga mewajibkan email terverifikasi.
7. **Fitur WhatsApp CS** — membutuhkan konfigurasi Meta WhatsApp Cloud API (`WHATSAPP_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`, `WHATSAPP_VERIFY_TOKEN`, `WHATSAPP_APP_SECRET`), URL webhook publik HTTPS, queue worker untuk job `ProcessIncomingWhatsAppMessage`/`SendWhatsAppMessage`, dan scheduler. AI WhatsApp nonaktif secara default (`WHATSAPP_AI_ENABLED=false`). Balasan manual admin hanya bisa dikirim dalam jendela layanan 24 jam. Statistik `avg_first_response` di API WhatsApp masih `null` (belum dihitung).
8. **Tombol WhatsApp CS mengambang di halaman siswa** — hanya tampil bila `WHATSAPP_CS_NUMBER` diisi di `.env`.
9. **Menu Materi Pembelajaran Lama (`/materi-belajar` siswa dan `/admin/materi` admin)** — rute dan fungsi masih berjalan, tetapi menunya tidak lagi ditampilkan di sidebar siswa maupun sidebar admin. Kedua alur lama ini berdampingan dengan alur Materi Belajar/Perpustakaan yang baru dan perlu diputuskan apakah akan dipertahankan, digabung, atau dihentikan.
10. **Soal esai pada bank soal admin** — dapat disimpan di bank soal, tetapi tidak dimasukkan ke latihan otomatis siswa karena membutuhkan koreksi manual; belum ada alur penilaian esai otomatis.
11. **Soal uraian/terbuka pada latihan perpustakaan** — tidak dinilai otomatis; hanya ditandai "Terjawab" tanpa skor.
12. **Thumbnail foto profil** — pembuatan thumbnail memerlukan ekstensi PHP GD. Pada lingkungan server saat ini (tanpa GD), foto profil memakai file asli dan pengujian thumbnail gagal.
13. **Unduh PDF Rangkuman AI** — bergantung pada paket DomPDF; perlu dipastikan paket terpasang dan lolos pengecekan tampilan PDF di server produksi.
14. **Unggah PDF Rangkuman AI** — PDF harus berisi teks (bukan hasil scan) dan ukuran maksimal 5 MB; PDF hasil scan tidak dapat dibaca.
15. **Focus Timer Study Planner** — waktu timer berjalan di browser dan baru tersimpan saat tombol Selesaikan Sesi ditekan. Jika halaman di-reload/ditutup sebelum selesai, sesi tidak tersimpan.
16. **Scheduler pengingat belajar** — hanya berjalan bila cron server menjalankan `php artisan schedule:run` setiap menit; tanpa cron, pengingat terjadwal tidak terkirim (pengingat di dashboard tetap tampil saat siswa membuka dashboard).
17. **Pemeriksaan Cyber Security** — beberapa status bergantung konfigurasi server (misalnya `APP_DEBUG` harus nonaktif di produksi, HTTPS aktif, `session.secure` aktif, dan `storage:link` dibuat); peringatan akan muncul selama konfigurasi belum sesuai.
18. **Konten perpustakaan** — hanya tampil ke siswa setelah diimpor (`php artisan library:import` atau `LibrarySeeder`) dan mapel/bab/materi dipublikasikan.
19. **Data dummy dan akun demo** — perintah `dummy:seed`, `dummy:clear`, dan seeder demo ditujukan untuk pengujian/development, bukan data produksi.
20. **Endpoint `/app/version`** — tautan unduhan APK hanya berisi URL bila `APP_APK_URL` dikonfigurasi; belum ada build APK yang disertakan dalam repositori.
21. **Pengumuman dan email dukungan di footer landing** — footer memakai email statis `halo@edumindai.id`, belum terhubung ke nilai `support_email` di Pengaturan Sistem (nilai tersebut dipakai di halaman Pengaturan siswa).

