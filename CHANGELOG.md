# Catatan Pembaruan

Semua perubahan penting pada EduMindAI dicatat di sini. Nomor versi mengikuti
`major.minor.patch`; nomor versi di aplikasi dihitung otomatis dari riwayat git.

## [1.0.2] - 2026-11-27

### Ditambahkan
- Nomor versi aplikasi kini dihitung otomatis dari riwayat git, sehingga ikut naik setiap kali ada pembaruan tanpa perlu diisi manual.
- Bagian Catatan Pembaruan di halaman Pengaturan untuk melihat riwayat pengembangan aplikasi.
- Endpoint `/app/version` agar aplikasi Android dapat memeriksa versi terbaru.

### Diperbaiki
- Foto profil tidak lagi tampil blur karena disajikan dalam ukuran yang sesuai dengan tempat tampilnya.

## [1.0.1] - 2026-11-25

### Diperbaiki
- Foto profil baru langsung tampil setelah diganti, tidak lagi tertahan cache browser.
- Foto profil dapat dibuka dari perangkat lain tanpa bergantung pada symlink storage di komputer pengembang.

## [1.0.0] - 2026-11-24

### Ditambahkan
- Rilis pertama EduMindAI: autentikasi, dashboard, study planner (jadwal, tugas, target, sesi), dan analitik belajar.
- Halaman profil dengan unggah, ganti, dan hapus foto profil.
