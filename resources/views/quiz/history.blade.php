@extends('layouts.app')

@section('title', __('Riwayat Latihan'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $pager = 'inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $pagerOff = 'inline-flex items-center gap-2 rounded-xl border border-white/5 bg-white/[0.02] px-4 py-2 text-xs font-medium text-muted/40';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('quiz.index') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Riwayat') }}</span>
    </nav>

    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Riwayat Latihan') }}</h1>
            <p class="mt-1.5 text-sm text-muted">{{ __('Semua latihan yang sudah kamu selesaikan, tersimpan di akunmu.') }}</p>
        </div>

        <a href="{{ route('quiz.create') }}" class="{{ $primary }} shrink-0">
            <i data-lucide="play" class="size-4"></i>
            {{ __('Latihan Baru') }}
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-app.stat-card label="{{ __('Total Selesai') }}" :value="$attemptCount" icon="list-checks" badge="" hint="{{ __('Latihan yang sudah dikumpulkan') }}" />
        <x-app.stat-card label="{{ __('Rata-rata Nilai') }}" :value="$averageScore" icon="chart-line" tone="emerald" badge="" hint="{{ __('Dari seluruh latihan selesai') }}" />
        <x-app.stat-card label="{{ __('Nilai Tertinggi') }}" :value="$bestScore" icon="trophy" tone="amber" badge="" hint="{{ __('Pencapaian terbaikmu') }}" />
    </div>

    <section class="{{ $card }} mt-6" aria-labelledby="daftar-riwayat">
        <h2 id="daftar-riwayat" class="text-base font-semibold tracking-tight text-ink">{{ __('Daftar Riwayat') }}</h2>
        <p class="mt-0.5 text-xs text-muted">{{ __('Klik detail untuk melihat hasil dan pembahasan latihan.') }}</p>

        @if ($attempts->isEmpty())
            <x-app.empty-state icon="history" title="{{ __('Belum ada riwayat latihan') }}" description="{{ __('Selesaikan latihan pertamamu, hasilnya akan otomatis tersimpan di sini.') }}" />
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[46rem] border-separate border-spacing-y-2 text-left text-sm">
                    <thead>
                        <tr class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th scope="col" class="px-3 pb-1">{{ __('Mata pelajaran') }}</th>
                            <th scope="col" class="px-3 pb-1">{{ __('Materi') }}</th>
                            <th scope="col" class="px-3 pb-1">{{ __('Tanggal') }}</th>
                            <th scope="col" class="px-3 pb-1 text-center">{{ __('Soal') }}</th>
                            <th scope="col" class="px-3 pb-1 text-center">{{ __('Nilai') }}</th>
                            <th scope="col" class="px-3 pb-1">{{ __('Durasi') }}</th>
                            <th scope="col" class="px-3 pb-1 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attempts as $attempt)
                            @php
                                $minutes = intdiv((int) $attempt->duration_seconds, 60);
                                $seconds = (int) $attempt->duration_seconds % 60;
                            @endphp
                            <tr class="bg-white/[0.03] align-middle">
                                <td class="rounded-l-xl px-3 py-3 font-medium text-ink">{{ $attempt->quiz->subject?->name ?? '—' }}</td>
                                <td class="px-3 py-3 text-muted">{{ $attempt->quiz->topic?->name ?? '—' }}</td>
                                <td class="px-3 py-3 text-muted">{{ $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—' }}</td>
                                <td class="px-3 py-3 text-center text-muted">{{ $attempt->question_count }}</td>
                                <td class="px-3 py-3 text-center">
                                    <span class="inline-flex min-w-9 justify-center rounded-md bg-brand-500/15 px-2 py-0.5 text-sm font-semibold text-brand-100">{{ $attempt->score }}</span>
                                </td>
                                <td class="px-3 py-3 tabular-nums text-muted">{{ $minutes }}m {{ $seconds }}s</td>
                                <td class="rounded-r-xl px-3 py-3 text-right">
                                    <a
                                        href="{{ route('quiz.attempt.result', $attempt) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted outline-none transition hover:border-brand-400/40 hover:text-brand-100 focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                    >
                                        {{ __('Detail') }}
                                        <i data-lucide="chevron-right" class="size-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($attempts->hasPages())
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-white/5 pt-4">
                    @if ($attempts->onFirstPage())
                        <span class="{{ $pagerOff }}"><i data-lucide="chevron-left" class="size-3.5"></i> {{ __('Sebelumnya') }}</span>
                    @else
                        <a href="{{ $attempts->previousPageUrl() }}" class="{{ $pager }}"><i data-lucide="chevron-left" class="size-3.5"></i> {{ __('Sebelumnya') }}</a>
                    @endif

                    <span class="text-xs text-muted/70">Halaman {{ $attempts->currentPage() }} dari {{ $attempts->lastPage() }}</span>

                    @if ($attempts->hasMorePages())
                        <a href="{{ $attempts->nextPageUrl() }}" class="{{ $pager }}">{{ __('Selanjutnya') }} <i data-lucide="chevron-right" class="size-3.5"></i></a>
                    @else
                        <span class="{{ $pagerOff }}">{{ __('Selanjutnya') }} <i data-lucide="chevron-right" class="size-3.5"></i></span>
                    @endif
                </div>
            @endif
        @endif
    </section>
@endsection
