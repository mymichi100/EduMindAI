@extends('layouts.app')

@section('title', __('Riwayat Latihan Perpustakaan'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('library.index') }}" class="transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">{{ __('Riwayat Latihan') }}</span>
    </nav>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Riwayat Latihan') }}</h1>
            <p class="mt-1 max-w-2xl text-sm text-muted">{{ __('Semua nilai latihan bab yang pernah kamu kerjakan dari Materi Belajar. Tersimpan di akunmu.') }}</p>
        </div>
        <a href="{{ route('library.index') }}" class="{{ $secondary }}">
            <i data-lucide="library" class="size-4"></i>
            {{ __('Buka Perpustakaan') }}
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-3" aria-label="{{ __('Ringkasan latihan') }}">
        @foreach ([
            ['Total latihan selesai', $stats['count'], 'list-checks', 'text-brand-200'],
            ['Rata-rata nilai', $stats['average'], 'chart-column', 'text-sky-200'],
            ['Nilai terbaik', $stats['best'], 'award', 'text-emerald-200'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ $value }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-label="{{ __('Daftar latihan') }}">
        @if ($attempts->isEmpty())
            <x-app.empty-state icon="history" title="{{ __('Belum ada riwayat latihan') }}" description="{{ __('Buka Materi Belajar, pilih bab, lalu kerjakan latihan agar nilai dan riwayatmu tersimpan di sini.') }}" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[46rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-3 py-3">{{ __('Materi / Bab') }}</th>
                            <th class="px-3 py-3">{{ __('Dikumpulkan') }}</th>
                            <th class="px-3 py-3">{{ __('Benar') }}</th>
                            <th class="px-3 py-3">{{ __('Nilai') }}</th>
                            <th class="px-3 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($attempts as $attempt)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-3 py-3.5">
                                    <p class="text-sm font-medium text-ink">{{ $attempt->chapter->title }}</p>
                                    <p class="text-xs text-muted">{{ $attempt->chapter->subject?->name }}</p>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-3 py-3.5 text-sm text-muted">{{ $attempt->correct_count }}/{{ $attempt->question_count }}</td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $attempt->score >= 75 ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200' : ($attempt->score >= 60 ? 'border-amber-400/25 bg-amber-400/10 text-amber-200' : 'border-rose-400/25 bg-rose-400/10 text-rose-200') }}">
                                        {{ $attempt->score }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 text-right">
                                    <a href="{{ route('library.practice.result', $attempt) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted transition hover:border-brand-400/30 hover:text-ink">
                                        Lihat pembahasan
                                        <i data-lucide="arrow-right" class="size-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 border-t border-white/5 pt-4">
                {{ $attempts->links() }}
            </div>
        @endif
    </section>
@endsection
