@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Mata Pelajaran' : 'Edit Mata Pelajaran')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.library.subjects.index') }}" class="transition hover:text-ink">{{ __('Perpustakaan Materi') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">{{ $mode === 'create' ? 'Tambah' : 'Edit' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Tambah Mata Pelajaran' : 'Edit Mata Pelajaran' }}</h2>
        <p class="mt-1 text-sm text-muted">{{ __('Isi nama, deskripsi, ikon, dan urutan tampilan mata pelajaran.') }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.library.subjects.store') : route('admin.library.subjects.update', $subject) }}" class="mt-5 {{ $card }} max-w-3xl space-y-4">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <x-app.input name="name" label="Nama mata pelajaran" :value="$subject->name" required maxlength="100" />

        <x-app.input name="description" label="Deskripsi singkat" type="textarea" :value="$subject->description" rows="4" maxlength="2000" hint="Tampil pada kartu mata pelajaran di perpustakaan siswa." />

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-app.input name="icon" label="Ikon (nama ikon Lucide)" :value="$subject->icon ?: 'book-open'" maxlength="40" hint="Contoh: calculator, book-open, languages, cpu, flask-conical, dna, landmark, scale, trending-up, palette." />
            </div>
            <div>
                <x-app.input name="sort_order" label="Urutan tampilan" type="number" :value="$subject->sort_order ?? 0" min="0" max="999" hint="Angka kecil tampil lebih dulu." />
            </div>
        </div>

        <label class="flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-3 text-sm text-muted">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" class="size-4 accent-brand-500" @checked(old('is_published', $subject->is_published))>
            <span>Publikasikan mata pelajaran (terlihat oleh siswa)</span>
        </label>

        <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.library.subjects.index') }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Mata Pelajaran' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
