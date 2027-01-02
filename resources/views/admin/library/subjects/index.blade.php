@extends('layouts.admin')

@section('title', __('Perpustakaan Materi'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $iconButton = 'grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Perpustakaan Materi') }}</h2>
            <p class="mt-1 max-w-3xl text-sm text-muted">
                {{ __('Kelola mata pelajaran, bab, materi, soal latihan, urutan, dan status publikasi perpustakaan. Hanya Super Admin yang dapat mengakses halaman ini.') }}
            </p>
        </div>
        <a href="{{ route('admin.library.subjects.create') }}" class="{{ $primary }}">
            <i data-lucide="plus" class="size-4"></i>
            {{ __('Tambah Mata Pelajaran') }}
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan perpustakaan') }}">
        @foreach ([
            ['Mata pelajaran', $stats['subjects'], 'library', 'text-brand-200'],
            ['Bab', $stats['chapters'], 'layers', 'text-sky-200'],
            ['Materi', $stats['materials'], 'book-open-text', 'text-emerald-200'],
            ['Siswa belajar', $stats['students'], 'users', 'text-amber-200'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ number_format((int) $value, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-label="{{ __('Daftar mata pelajaran') }}">
        @if ($subjects->isEmpty())
            <x-app.empty-state icon="library" title="{{ __('Belum ada mata pelajaran') }}" description="{{ __('Tambahkan mata pelajaran pertama, atau jalankan php artisan library:import untuk memuat konten awal.') }}" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[68rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-3 py-3">{{ __('Mata Pelajaran') }}</th>
                            <th class="px-3 py-3">{{ __('Bab') }}</th>
                            <th class="px-3 py-3">{{ __('Materi') }}</th>
                            <th class="px-3 py-3">{{ __('Soal') }}</th>
                            <th class="px-3 py-3">{{ __('Siswa') }}</th>
                            <th class="px-3 py-3">{{ __('Urutan') }}</th>
                            <th class="px-3 py-3">{{ __('Status') }}</th>
                            <th class="px-3 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($subjects as $subject)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-3 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                            <i data-lucide="{{ $subject->icon }}" class="size-3.5"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-ink">{{ $subject->name }}</p>
                                            <p class="text-[0.66rem] text-muted/70">{{ $subject->slug }} @if ($subject->is_customized) · diedit admin @endif</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 text-muted">{{ $subject->chapters_count }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ $subject->materials_count }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ (int) ($questionCounts[$subject->id] ?? 0) }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ (int) ($studentCounts[$subject->id] ?? 0) }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ $subject->sort_order }}</td>
                                <td class="px-3 py-3.5">
                                    <form method="POST" action="{{ route('admin.library.subjects.publish', $subject) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="{{ __('Klik untuk mengubah status publikasi') }}" class="inline-flex rounded-full border px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] transition {{ $subject->is_published ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/15' : 'border-amber-400/20 bg-amber-400/10 text-amber-200 hover:bg-amber-400/15' }}">
                                            {{ $subject->is_published ? 'Terbit' : 'Disembunyikan' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-3 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.library.chapters.index', $subject) }}" title="{{ __('Kelola bab') }}" class="{{ $iconButton }}">
                                            <i data-lucide="layers" class="size-3.5"></i>
                                            <span class="sr-only">Kelola bab {{ $subject->name }}</span>
                                        </a>
                                        <a href="{{ route('admin.library.subjects.edit', $subject) }}" title="{{ __('Edit mapel') }}" class="{{ $iconButton }}">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                            <span class="sr-only">Edit {{ $subject->name }}</span>
                                        </a>
                                        <x-admin.confirm-modal
                                            :action="route('admin.library.subjects.destroy', $subject)"
                                            title="{{ __('Hapus mata pelajaran ini?') }}"
                                            :description="'Mapel \''.$subject->name.'\' beserta seluruh bab, materi, soal, dan riwayat latihannya akan dihapus permanen.'"
                                            label="{{ __('Hapus') }}"
                                            icon-only
                                            button-class="{{ $iconButton }}"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
