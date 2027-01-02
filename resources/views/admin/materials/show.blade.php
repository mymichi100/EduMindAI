@extends('layouts.admin')

@section('title', __('Detail Materi'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $fmt = fn ($value) => $value?->copy()->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.materials.index') }}" class="rounded transition hover:text-ink">{{ __('Materi Pembelajaran') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="truncate text-brand-200">{{ $material->title }}</span>
    </nav>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-brand-200">
                    {{ $material->subject?->name ?? 'Mata pelajaran dihapus' }}
                </span>
                <span class="inline-flex rounded-full border px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] {{ $material->status === \App\Models\LearningMaterial::STATUS_PUBLISHED ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-amber-400/20 bg-amber-400/10 text-amber-200' }}">
                    {{ $material->statusLabel() }}
                </span>
            </div>
            <h2 class="mt-2 text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $material->title }}</h2>
            <p class="mt-1 text-sm text-muted">
                {{ $material->materialCategory?->name ?: ($material->category ?: 'Tanpa kategori') }}
                @if ($material->grade_level)
                    &middot; {{ $material->gradeLevelLabel() }}
                @endif
                &middot; Dibuat {{ $fmt($material->created_at) }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.materials.index') }}" class="{{ $secondary }}">
                <i data-lucide="arrow-left" class="size-4"></i>
                {{ __('Kembali') }}
            </a>
            <a href="{{ route('admin.materials.edit', $material) }}" class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110">
                <i data-lucide="pencil" class="size-4"></i>
                {{ __('Edit Materi') }}
            </a>
        </div>
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-3">
        <div class="{{ $card }} lg:col-span-2">
            @if ($material->description)
                <p class="text-sm leading-relaxed text-muted">{{ $material->description }}</p>
                <hr class="my-4 border-white/5">
            @endif

            @if ($material->content)
                <div class="whitespace-pre-line break-words text-sm leading-7 text-ink/90">{{ $material->content }}</div>
            @else
                <x-app.empty-state icon="file-text" title="{{ __('Isi materi masih kosong') }}" description="{{ __('Edit materi untuk menambahkan konten pembelajaran.') }}" />
            @endif
        </div>

        <div class="space-y-4">
            <div class="{{ $card }}">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Informasi') }}</h3>
                <dl class="mt-3 divide-y divide-white/5 text-sm">
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Mata pelajaran') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $material->subject?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Kategori') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $material->materialCategory?->name ?: ($material->category ?: '—') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Tingkat kelas') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $material->grade_level ? $material->gradeLevelLabel() : '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Status') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $material->statusLabel() }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Penulis') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $material->author?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Diperbarui') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $fmt($material->updated_at) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="{{ $card }}">
                <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="paperclip" class="size-4 text-brand-300"></i>
                    {{ __('Dokumen Pendukung') }}
                </h3>

                @if ($material->document_path)
                    <a href="{{ $material->documentUrl() }}" target="_blank" rel="noopener" class="mt-3 flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-white/[0.03] p-3 text-sm text-muted transition hover:border-white/20 hover:text-ink">
                        <span class="flex min-w-0 items-center gap-2">
                            <i data-lucide="file-text" class="size-4 shrink-0 text-brand-300"></i>
                            <span class="truncate">{{ __('Buka dokumen materi') }}</span>
                        </span>
                        <i data-lucide="download" class="size-4 shrink-0"></i>
                    </a>
                @else
                    <p class="mt-2 text-xs leading-relaxed text-muted">{{ __('Materi ini belum memiliki dokumen terlampir.') }}</p>
                @endif
            </div>

            <div class="{{ $card }}">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Zona Hati-hati') }}</h3>
                <p class="mt-1 text-xs leading-relaxed text-muted">{{ __('Hapus materi bila sudah tidak digunakan. File dokumen ikut dihapus dari storage.') }}</p>
                <div class="mt-3">
                    <x-admin.confirm-modal
                        :action="route('admin.materials.destroy', $material)"
                        title="{{ __('Hapus materi ini?') }}"
                        :description="'Materi \"'.$material->title.'\" akan dihapus permanen.'"
                        label="{{ __('Hapus materi') }}"
                        button-class="inline-flex items-center gap-1.5 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs font-medium text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
                    />
                </div>
            </div>
        </div>
    </div>
@endsection
