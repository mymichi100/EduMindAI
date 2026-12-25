@extends('layouts.admin')

@section('title', __('Materi Pembelajaran'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Materi Pembelajaran') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Kelola materi, kategori, tingkat kelas, dan status publikasinya.') }}</p>
        </div>
        <a href="{{ route('admin.materials.create') }}" class="{{ $primary }}">
            <i data-lucide="plus" class="size-4"></i>
            {{ __('Tambah Materi') }}
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan materi') }}">
        @foreach ([
            ['Total materi', $stats['total'], 'book-open-text', 'text-brand-200'],
            ['Terbit', $stats['published'], 'circle-check', 'text-emerald-200'],
            ['Draf', $stats['draft'], 'file-text', 'text-amber-200'],
            ['Dengan dokumen', $stats['withDocument'], 'folder-open', 'text-sky-300'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 {{ $card }}" aria-label="{{ __('Daftar materi') }}">
        <div class="border-b border-white/5 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.materials.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-4">
                    <label for="material-search" class="sr-only">{{ __('Cari materi') }}</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                        <i data-lucide="search" class="size-4"></i>
                    </span>
                    <input id="material-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('Cari judul, deskripsi, atau kategori...') }}" class="{{ $input }} pl-10">
                </div>

                <div class="md:col-span-2">
                    <label for="material-subject" class="sr-only">{{ __('Filter mata pelajaran') }}</label>
                    <select id="material-subject" name="subject" class="{{ $input }}">
                        <option value="">{{ __('Semua mapel') }}</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((int) ($filters['subject'] ?? 0) === $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="material-category" class="sr-only">{{ __('Filter kategori') }}</label>
                    <select id="material-category" name="category_id" class="{{ $input }}">
                        <option value="">{{ __('Semua kategori') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) ($filters['category_id'] ?? 0) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="material-status" class="sr-only">{{ __('Filter status') }}</label>
                    <select id="material-status" name="status" class="{{ $input }}">
                        <option value="">{{ __('Semua status') }}</option>
                        @foreach (\App\Models\LearningMaterial::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-2">
                    <button type="submit" class="{{ $primary }} flex-1">
                        <i data-lucide="filter" class="size-4"></i>
                        {{ __('Filter') }}
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('admin.materials.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="{{ __('Reset filter') }}">
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($materials->isEmpty())
            <div class="p-5">
                <x-app.empty-state icon="book-open" title="{{ __('Belum ada materi') }}" description="{{ __('Tambahkan materi pertama, atau ubah filter pencarian bila materi sudah ada.') }}" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[60rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-4 py-3 font-semibold sm:px-5">{{ __('Materi') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Mata Pelajaran') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Kategori') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Kelas') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Status') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Dibuat') }}</th>
                            <th class="px-4 py-3 text-right font-semibold sm:px-5">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($materials as $material)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <a href="{{ route('admin.materials.show', $material) }}" class="block max-w-[22rem] truncate font-medium text-ink transition hover:text-brand-200">{{ $material->title }}</a>
                                    <p class="flex items-center gap-1.5 text-xs text-muted">
                                        @if ($material->document_path)
                                            <i data-lucide="paperclip" class="size-3"></i>
                                            Dokumen terlampir
                                        @else
                                            Tanpa dokumen
                                        @endif
                                    </p>
                                </td>
                                <td class="px-3 py-3.5 text-sm text-muted">{{ $material->subject?->name ?? '—' }}</td>
                                <td class="px-3 py-3.5 text-sm text-muted">{{ $material->materialCategory?->name ?: ($material->category ?: '—') }}</td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $material->grade_level ? $material->gradeLevelLabel() : '—' }}</td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] {{ $material->status === \App\Models\LearningMaterial::STATUS_PUBLISHED ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-amber-400/20 bg-amber-400/10 text-amber-200' }}">
                                        {{ $material->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $material->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.materials.show', $material) }}" title="{{ __('Lihat detail') }}" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink">
                                            <i data-lucide="eye" class="size-3.5"></i>
                                            <span class="sr-only">Lihat {{ $material->title }}</span>
                                        </a>
                                        <a href="{{ route('admin.materials.edit', $material) }}" title="{{ __('Edit materi') }}" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                            <span class="sr-only">Edit {{ $material->title }}</span>
                                        </a>
                                        <x-admin.confirm-modal
                                            :action="route('admin.materials.destroy', $material)"
                                            title="{{ __('Hapus materi ini?') }}"
                                            :description="'Materi \"'.$material->title.'\" dan dokumennya akan dihapus permanen.'"
                                            label="{{ __('Hapus') }}"
                                            icon-only
                                            button-class="grid size-8 place-items-center rounded-lg border border-rose-400/20 bg-rose-400/5 text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/5 px-4 py-3 sm:px-5">
                {{ $materials->links() }}
            </div>
        @endif
    </section>
@endsection
