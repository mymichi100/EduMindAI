@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Kategori' : 'Edit Kategori')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/80 p-5 shadow-panel sm:p-6';
    $primary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white  ring-1 ring-white/10 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.categories.index') }}" class="rounded transition hover:text-ink">{{ __('Kategori Materi') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $mode === 'create' ? 'Tambah' : 'Edit' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">
            {{ $mode === 'create' ? 'Tambah Kategori Baru' : 'Edit Kategori' }}
        </h2>
        <p class="mt-1 text-sm text-muted">{{ __('Kategori dipakai untuk mengelompokkan materi belajar AI milik siswa.') }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.categories.store') : route('admin.categories.update', $category) }}" class="mt-5 {{ $card }} space-y-4 max-w-2xl">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <x-app.input name="name" label="{{ __('Nama kategori') }}" :value="$category->name" required maxlength="80" />
        <x-app.input name="description" label="{{ __('Deskripsi singkat') }}" :value="$category->description" optional maxlength="255" />
        <x-app.input name="icon" label="{{ __('Nama ikon Lucide') }}" :value="$category->icon" optional maxlength="40" hint="{{ __('Contoh: book-open, calculator, languages.') }}" />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-app.input name="sort_order" label="{{ __('Urutan') }}" type="number" :value="$category->sort_order" min="0" max="255" />
            <div>
                <label for="is_active" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Status') }}</label>
                <select id="is_active" name="is_active" class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-base text-ink outline-none transition hover:border-white/20 sm:text-sm focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30">
                    <option value="1" @selected((string) old('is_active', (int) $category->is_active) === '1')>{{ __('Aktif') }}</option>
                    <option value="0" @selected((string) old('is_active', (int) $category->is_active) === '0')>{{ __('Nonaktif') }}</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.categories.index') }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Kategori' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
