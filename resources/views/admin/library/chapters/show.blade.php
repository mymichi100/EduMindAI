@extends('layouts.admin')

@section('title', $chapter->title)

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
        <a href="{{ route('admin.library.chapters.index', $subject) }}" class="transition hover:text-ink">{{ $subject->name }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="truncate text-brand-200">{{ $chapter->title }}</span>
    </nav>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $chapter->title }}</h2>
            <p class="mt-1 max-w-2xl text-sm text-muted">{{ $chapter->description }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.library.chapters.edit', $chapter) }}" class="{{ $secondary }}">
                <i data-lucide="pencil" class="size-4"></i>
                {{ __('Edit Bab') }}
            </a>
            <a href="{{ route('admin.library.materials.create', $chapter) }}" class="{{ $primary }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Materi') }}
            </a>
            <a href="{{ route('admin.library.questions.create', $chapter) }}" class="{{ $primary }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Soal') }}
            </a>
        </div>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-5" aria-label="{{ __('Statistik bab') }}">
        @foreach ([
            ['Materi', $chapter->materials->count(), 'book-open-text', 'text-brand-200'],
            ['Soal latihan', $chapter->questions->count(), 'list-checks', 'text-sky-200'],
            ['Siswa mempelajari', $students, 'users', 'text-amber-200'],
            ['Latihan dikerjakan', $attemptCount, 'clipboard-check', 'text-emerald-200'],
            ['Rata-rata nilai', $averageScore, 'award', 'text-rose-200'],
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

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-labelledby="daftar-materi-bab">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/5 pb-4">
            <div>
                <h3 id="daftar-materi-bab" class="text-base font-semibold tracking-tight text-ink">{{ __('Materi Bab') }}</h3>
                <p class="mt-0.5 text-xs text-muted">Atur urutan, unggah gambar pendukung, publikasikan, atau sembunyikan materi.</p>
            </div>
        </div>

        @if ($chapter->materials->isEmpty())
            <div class="pt-4">
                <x-app.empty-state icon="book-open" title="{{ __('Belum ada materi') }}" description="{{ __('Klik Tambah Materi untuk mengisi tujuan pembelajaran, teori, contoh soal, dan bagian lainnya.') }}" />
            </div>
        @else
            <div class="mt-2 divide-y divide-white/5">
                @foreach ($chapter->materials as $material)
                    <div class="flex flex-wrap items-start justify-between gap-3 py-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-medium text-ink">{{ $material->title }}</p>
                                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.6rem] text-muted">Urutan {{ $material->sort_order }}</span>
                                @if ($material->is_published)
                                    <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-emerald-200">Terbit</span>
                                @else
                                    <span class="rounded-full border border-amber-400/20 bg-amber-400/10 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-amber-200">Draf</span>
                                @endif
                                @if ($material->is_customized)
                                    <span class="text-[0.62rem] text-muted/60">diedit admin</span>
                                @endif
                            </div>
                            <p class="mt-1 line-clamp-2 max-w-3xl text-xs leading-relaxed text-muted">{{ $material->description }}</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                            @if ($material->is_published)
                                <a href="{{ route('library.material', $material) }}" target="_blank" rel="noopener" title="{{ __('Lihat di perpustakaan siswa') }}" class="{{ $iconButton }}">
                                    <i data-lucide="external-link" class="size-3.5"></i>
                                    <span class="sr-only">Lihat {{ $material->title }}</span>
                                </a>
                            @endif
                            <form method="POST" action="{{ route('admin.library.materials.publish', $material) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" title="{{ $material->is_published ? 'Sembunyikan dari siswa' : 'Publikasikan ke siswa' }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-2.5 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink">
                                    <i data-lucide="{{ $material->is_published ? 'eye-off' : 'eye' }}" class="size-3.5"></i>
                                    {{ $material->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.library.materials.edit', $material) }}" title="{{ __('Edit materi') }}" class="{{ $iconButton }}">
                                <i data-lucide="pencil" class="size-3.5"></i>
                                <span class="sr-only">Edit {{ $material->title }}</span>
                            </a>
                            <x-admin.confirm-modal
                                :action="route('admin.library.materials.destroy', $material)"
                                title="{{ __('Hapus materi ini?') }}"
                                :description="'Materi \''.$material->title.'\' dan gambarnya akan dihapus permanen.'"
                                label="{{ __('Hapus') }}"
                                icon-only
                                button-class="{{ $iconButton }}"
                            />
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-labelledby="daftar-soal-bab">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/5 pb-4">
            <div>
                <h3 id="daftar-soal-bab" class="text-base font-semibold tracking-tight text-ink">{{ __('Soal Latihan Bab') }}</h3>
                <p class="mt-0.5 text-xs text-muted">Minimal 10 soal per bab disarankan, mencakup pilihan ganda, benar/salah, isian singkat, uraian, studi kasus, dan penerapan.</p>
            </div>
            <a href="{{ route('admin.library.questions.create', $chapter) }}" class="{{ $secondary }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Soal') }}
            </a>
        </div>

        @if ($chapter->questions->isEmpty())
            <div class="pt-4">
                <x-app.empty-state icon="list-checks" title="{{ __('Belum ada soal') }}" description="{{ __('Tambahkan soal latihan agar siswa dapat mengerjakan latihan bab dan nilainya tersimpan.') }}" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="mt-2 w-full min-w-[52rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-3 py-3">{{ __('No.') }}</th>
                            <th class="px-3 py-3">{{ __('Jenis') }}</th>
                            <th class="px-3 py-3">{{ __('Pertanyaan') }}</th>
                            <th class="px-3 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($chapter->questions as $index => $question)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-3 py-3.5 text-muted">{{ $index + 1 }}</td>
                                <td class="px-3 py-3.5">
                                    <span class="rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.62rem] text-muted">{{ $question->typeLabel() }}</span>
                                </td>
                                <td class="px-3 py-3.5">
                                    <p class="max-w-[34rem] truncate text-sm text-ink">{{ $question->question }}</p>
                                </td>
                                <td class="px-3 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.library.questions.edit', $question) }}" title="{{ __('Edit soal') }}" class="{{ $iconButton }}">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                            <span class="sr-only">Edit soal {{ $index + 1 }}</span>
                                        </a>
                                        <x-admin.confirm-modal
                                            :action="route('admin.library.questions.destroy', $question)"
                                            title="{{ __('Hapus soal ini?') }}"
                                            description="Soal akan dihapus dari latihan bab. Riwayat latihan siswa yang sudah tersimpan tetap utuh."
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
