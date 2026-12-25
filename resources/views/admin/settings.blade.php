@extends('layouts.admin')

@section('title', __('Pengaturan Sistem'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Pengaturan Sistem') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Pengaturan aplikasi yang aman disimpan di database. API key dan password tidak disimpan di sini.') }}</p>
        </div>
    </div>

    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-300/20 bg-amber-400/[0.06] px-4 py-3.5">
        <i data-lucide="shield-check" class="mt-0.5 size-4.5 shrink-0 text-amber-300"></i>
        <p class="text-xs leading-relaxed text-amber-100/80">
            {{ __('Nilai rahasia seperti APP_KEY, GEMINI_API_KEY, WHATSAPP_TOKEN, GOOGLE_CLIENT_SECRET, dan password database tetap dikelola di file .env server, bukan di halaman ini. Perubahan di sini tidak mengubah konfigurasi environment.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-5 {{ $card }} max-w-3xl space-y-5">
        @csrf
        @method('PUT')

        <div>
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Pengumuman Siswa') }}</h3>
            <p class="mt-1 text-xs text-muted">{{ __('Pengumuman tampil di dashboard siswa yang sedang login bila diaktifkan.') }}</p>
        </div>

        <label class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
            <span class="min-w-0">
                <span class="block text-sm font-medium text-ink">{{ __('Aktifkan pengumuman') }}</span>
                <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ __('Sembunyikan atau tampilkan banner pengumuman di dashboard siswa.') }}</span>
            </span>
            <span class="relative mt-0.5 inline-flex shrink-0 cursor-pointer items-center">
                <input type="checkbox" name="announcement_enabled" value="1" class="peer sr-only" aria-label="{{ __('Aktifkan pengumuman') }}" @checked(old('announcement_enabled', $settings['announcement_enabled']))>
                <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60"></span>
                <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
            </span>
        </label>

        <x-app.input name="announcement_title" label="{{ __('Judul pengumuman') }}" :value="$settings['announcement_title']" optional maxlength="120" />
        <div>
            <label for="announcement_message" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Isi pengumuman') }}</label>
            <textarea id="announcement_message" name="announcement_message" rows="4" maxlength="1000" class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30">{{ old('announcement_message', $settings['announcement_message']) }}</textarea>
            @error('announcement_message')
                <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-white/5 pt-5">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Kontak Dukungan') }}</h3>
            <p class="mt-1 text-xs text-muted">{{ __('Email dukungan ditampilkan di halaman Pengaturan siswa bila diisi.') }}</p>
        </div>

        <x-app.input name="support_email" label="{{ __('Email dukungan') }}" type="email" :value="$settings['support_email']" optional maxlength="255" />

        <div class="flex justify-end">
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ __('Simpan Pengaturan') }}
            </button>
        </div>
    </form>
@endsection
