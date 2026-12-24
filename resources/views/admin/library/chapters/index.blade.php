@extends('layouts.admin')

@section('title', 'Bab: '.$subject->name)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $iconButton = 'grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.library.subjects.index') }}" class="transition hover:text-ink">{{ __('Perpustakaan Materi') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">{{ $subject->name }}</span>
    </nav>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $subject->name }} — Daftar Bab</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Atur urutan bab, tambah bab baru, lalu kelola materi dan soal di dalam setiap bab.') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.library.subjects.index') }}" class="{{ $secondary }}">
                <i data-lucide="arrow-left" class="size-4"></i>
                {{ __('Kembali') }}
            </a>
            <a href="{{ route('admin.library.chapters.create', $subject) }}" class="{{ $primary }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Bab') }}
            </a>
        </div>
    </div>

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-label="{{ __('Daftar bab') }}">
        @if ($chapters->isEmpty())
            <x-app.empty-state icon="layers" title="{{ __('Belum ada bab') }}" description="{{ __('Tambahkan bab pertama untuk mata pelajaran ini.') }}" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[56rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-3 py-3">{{ __('Urutan') }}</th>
                            <th class="px-3 py-3">{{ __('Bab') }}</th>
                            <th class="px-3 py-3">{{ __('Materi') }}</th>
                            <th class="px-3 py-3">{{ __('Soal') }}</th>
                            <th class="px-3 py-3">{{ __('Siswa') }}</th>
                            <th class="px-3 py-3">{{ __('Status') }}</th>
                            <th class="px-3 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($chapters as $chapter)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-3 py-3.5 text-muted">{{ $chapter->sort_order }}</td>
                                <td class="px-3 py-3.5">
                                    <a href="{{ route('admin.library.chapters.show', $chapter) }}" class="block max-w-[24rem] truncate font-medium text-ink transition hover:text-brand-200">{{ $chapter->title }}</a>
                                    <p class="max-w-[24rem] truncate text-xs text-muted">{{ $chapter->description }}</p>
                                </td>
                                <td class="px-3 py-3.5 text-muted">{{ $chapter->materials_count }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ $chapter->questions_count }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ (int) ($studentCounts[$chapter->id] ?? 0) }}</td>
                                <td class="px-3 py-3.5">
                                    <form method="POST" action="{{ route('admin.library.chapters.publish', $chapter) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="{{ __('Klik untuk mengubah status publikasi') }}" class="inline-flex rounded-full border px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] transition {{ $chapter->is_published ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/15' : 'border-amber-400/20 bg-amber-400/10 text-amber-200 hover:bg-amber-400/15' }}">
                                            {{ $chapter->is_published ? 'Terbit' : 'Disembunyikan' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-3 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.library.chapters.show', $chapter) }}" title="{{ __('Kelola materi dan soal') }}" class="{{ $iconButton }}">
                                            <i data-lucide="settings-2" class="size-3.5"></i>
                                            <span class="sr-only">Kelola {{ $chapter->title }}</span>
                                        </a>
                                        <a href="{{ route('admin.library.chapters.edit', $chapter) }}" title="{{ __('Edit bab') }}" class="{{ $iconButton }}">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                            <span class="sr-only">Edit {{ $chapter->title }}</span>
                                        </a>
                                        <x-admin.confirm-modal
                                            :action="route('admin.library.chapters.destroy', $chapter)"
                                            title="{{ __('Hapus bab ini?') }}"
                                            :description="'Bab \''.$chapter->title.'\' beserta materi dan soalnya akan dihapus permanen.'"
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
