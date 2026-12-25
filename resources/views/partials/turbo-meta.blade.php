{{--
    Status Turbo Drive untuk halaman ini.

    "on"  : tautan di halaman memakai Turbo Drive (perpindahan tanpa muat ulang
            dokumen). Dipakai pada halaman aplikasi yang sudah login.
    "off" : muat ulang penuh seperti biasa. Dipakai pada halaman auth dan
            landing.

    Prefetch hanya memakai satu sistem per halaman:
    - Halaman Turbo: prefetch bawaan Turbo (snapshot halaman di memori) aktif,
      dan prefetch <link rel="prefetch"> lama dimatikan di navigation.js.
    - Halaman non-Turbo: prefetch lama tetap dipakai, prefetch Turbo tidak
      relevan karena Turbo Drive tidak mengambil alih tautan.
--}}
@php($drive = $drive ?? 'off')
<meta name="turbo-drive" content="{{ $drive }}">
@if ($drive === 'on')
    <meta name="turbo-prefetch" content="true">
@endif
