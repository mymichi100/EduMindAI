@extends('layouts.app')

@section('title', __('Hasil Latihan'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-5 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $minutes = intdiv((int) $attempt->duration_seconds, 60);
    $seconds = (int) $attempt->duration_seconds % 60;
    $tone = match (true) {
        $attempt->score >= 80 => ['ring' => 'text-emerald-300', 'chip' => 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200'],
        $attempt->score >= 60 => ['ring' => 'text-brand-300', 'chip' => 'border-brand-400/25 bg-brand-500/10 text-brand-100'],
        default => ['ring' => 'text-amber-300', 'chip' => 'border-amber-400/25 bg-amber-400/10 text-amber-200'],
    };
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('quiz.index') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Hasil Latihan') }}</span>
    </nav>

    <header class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Hasil Latihan') }}</h1>
        <p class="mt-1.5 text-sm text-muted">
            {{ $attempt->quiz->subject?->name }} &middot; {{ $attempt->quiz->topic?->name }} &middot;
            {{ $attempt->quiz->difficultyLabel() }} &middot; {{ $attempt->question_count }} soal
        </p>
    </header>

    <div class="mt-6 grid gap-5 lg:grid-cols-12 lg:items-start">
        {{-- Nilai akhir --}}
        <section class="{{ $card }} lg:col-span-5" aria-labelledby="nilai-akhir">
            <h2 id="nilai-akhir" class="text-sm font-semibold uppercase tracking-[0.14em] text-muted/70">{{ __('Nilai Akhir') }}</h2>

            <div class="mt-4 flex items-center gap-5">
                <div class="relative grid size-28 shrink-0 place-items-center rounded-full" style="background: conic-gradient(#a78bfa {{ $attempt->score }}%, rgba(255,255,255,0.08) 0);">
                    <div class="grid size-[5.5rem] place-items-center rounded-full bg-night-900">
                        <span class="text-3xl font-semibold tracking-tight {{ $tone['ring'] }}">{{ $attempt->score }}</span>
                        <span class="sr-only">{{ __('dari 100') }}</span>
                    </div>
                </div>

                <div class="min-w-0">
                    <p class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.1em] {{ $tone['chip'] }}">
                        <i data-lucide="sparkles" class="size-3"></i>
                        {{ $attempt->accuracy() }}% benar
                    </p>
                    <p class="mt-2.5 text-xs leading-relaxed text-muted">{{ $motivation }}</p>
                </div>
            </div>

            <dl class="mt-5 space-y-2.5 border-t border-white/5 pt-4 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><i data-lucide="check" class="size-4 text-emerald-300"></i> {{ __('Jawaban benar') }}</dt>
                    <dd class="font-semibold text-ink">{{ $attempt->correct_count }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><i data-lucide="x" class="size-4 text-rose-300"></i> {{ __('Jawaban salah') }}</dt>
                    <dd class="font-semibold text-ink">{{ $attempt->wrong_count }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><i data-lucide="minus" class="size-4 text-muted/70"></i> {{ __('Tidak dijawab') }}</dt>
                    <dd class="font-semibold text-ink">{{ $attempt->unanswered_count }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><i data-lucide="percent" class="size-4 text-brand-300"></i> {{ __('Persentase keberhasilan') }}</dt>
                    <dd class="font-semibold text-ink">{{ $attempt->accuracy() }}%</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><i data-lucide="timer" class="size-4 text-sky-300"></i> {{ __('Durasi pengerjaan') }}</dt>
                    <dd class="font-semibold text-ink">{{ $minutes }} menit {{ $seconds }} detik</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted"><i data-lucide="calendar-days" class="size-4 text-muted/70"></i> {{ __('Dikumpulkan') }}</dt>
                    <dd class="text-right font-medium text-ink">{{ $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') }}</dd>
                </div>
            </dl>
        </section>

        {{-- Aksi --}}
        <section class="{{ $card }} lg:col-span-7" aria-labelledby="langkah-berikutnya">
            <h2 id="langkah-berikutnya" class="text-base font-semibold tracking-tight text-ink">{{ __('Langkah berikutnya') }}</h2>
            <p class="mt-1 text-xs leading-relaxed text-muted">
                {{ __('Pelajari pembahasan untuk memahami soal yang salah, atau ulangi latihan dengan soal yang diacak kembali.') }}
            </p>

            <div class="mt-5 grid gap-2.5 sm:grid-cols-2">
                <a href="{{ route('quiz.attempt.review', $attempt) }}" class="{{ $primary }}">
                    <i data-lucide="book-open-check" class="size-4"></i>
                    {{ __('Lihat Pembahasan') }}
                </a>

                @if (in_array($attempt->question_count, \App\Models\QuizAttempt::QUESTION_COUNTS, true))
                    <form method="POST" action="{{ route('quiz.store') }}">
                        @csrf
                        <input type="hidden" name="quiz_id" value="{{ $attempt->quiz_id }}">
                        <input type="hidden" name="question_count" value="{{ $attempt->question_count }}">
                        <input type="hidden" name="mode" value="{{ $attempt->isTimed() ? 'timed' : 'untimed' }}">
                        <button type="submit" class="{{ $secondary }} w-full">
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                            {{ __('Ulangi Latihan') }}
                        </button>
                    </form>
                @endif

                <a href="{{ route('quiz.history') }}" class="{{ $secondary }}">
                    <i data-lucide="history" class="size-4"></i>
                    {{ __('Riwayat Latihan') }}
                </a>

                <a href="{{ route('quiz.index') }}" class="{{ $secondary }}">
                    <i data-lucide="arrow-left" class="size-4"></i>
                    {{ __('Kembali ke Latihan Soal') }}
                </a>
            </div>

            <p class="mt-4 flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 text-[0.7rem] leading-relaxed text-muted/70">
                <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                {{ __('Hasil ini tersimpan di akunmu dan ikut dihitung pada statistik latihan.') }}
            </p>
        </section>
    </div>
@endsection
