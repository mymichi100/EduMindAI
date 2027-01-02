@extends('layouts.app')

@section('title', __('Pembahasan Latihan'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('quiz.index') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('quiz.attempt.result', $attempt) }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Hasil Latihan') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Pembahasan') }}</span>
    </nav>

    <header class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Pembahasan Jawaban') }}</h1>
            <p class="mt-1.5 text-sm text-muted">
                {{ $attempt->quiz->subject?->name }} &middot; {{ $attempt->quiz->topic?->name }} &middot;
                nilai {{ $attempt->score }} &middot; {{ $attempt->correct_count }} dari {{ $attempt->question_count }} benar
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('quiz.attempt.result', $attempt) }}" class="{{ $secondary }}">
                <i data-lucide="arrow-left" class="size-4"></i>
                {{ __('Hasil') }}
            </a>
            <a href="{{ route('quiz.index') }}" class="{{ $secondary }}">
                <i data-lucide="list-checks" class="size-4"></i>
                {{ __('Latihan Soal') }}
            </a>
        </div>
    </header>

    <div class="mt-6 space-y-4">
        @foreach ($attempt->answers as $index => $answer)
            @php
                $question = $answer->question;
                $correctOption = $question->options->firstWhere('is_correct', true);
                $selectedOption = $answer->option;
                $status = $answer->is_correct === true ? 'benar' : ($answer->is_correct === false ? 'salah' : 'kosong');
            @endphp

            <section class="{{ $card }}" aria-labelledby="review-question-{{ $question->id }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-200">Soal {{ $index + 1 }}</p>

                    <div class="flex items-center gap-2">
                        @if ($answer->marked_for_review)
                            <span class="inline-flex items-center gap-1 rounded-full border border-amber-300/25 bg-amber-400/10 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-amber-200">
                                <i data-lucide="bookmark" class="size-3"></i>
                                {{ __('Ditandai') }}
                            </span>
                        @endif

                        @if ($status === 'benar')
                            <span class="inline-flex items-center gap-1 rounded-full border border-emerald-300/25 bg-emerald-400/10 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-emerald-200">
                                <i data-lucide="check" class="size-3"></i>
                                {{ __('Benar') }}
                            </span>
                        @elseif ($status === 'salah')
                            <span class="inline-flex items-center gap-1 rounded-full border border-rose-300/25 bg-rose-400/10 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-rose-200">
                                <i data-lucide="x" class="size-3"></i>
                                {{ __('Salah') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted">
                                <i data-lucide="minus" class="size-3"></i>
                                {{ __('Tidak dijawab') }}
                            </span>
                        @endif
                    </div>
                </div>

                <p id="review-question-{{ $question->id }}" class="mt-3 text-sm leading-relaxed text-ink sm:text-base">
                    {{ $question->body }}
                </p>

                <ul class="mt-4 space-y-2">
                    @foreach ($question->options as $option)
                        @php
                            $isSelected = $selectedOption && $selectedOption->id === $option->id;
                            $isCorrect = $correctOption && $correctOption->id === $option->id;
                            $rowClass = $isCorrect
                                ? 'border-emerald-400/40 bg-emerald-400/[0.08]'
                                : ($isSelected ? 'border-rose-400/40 bg-rose-400/[0.08]' : 'border-white/10 bg-white/[0.03]');
                        @endphp

                        <li class="flex items-start gap-3 rounded-xl border px-3.5 py-2.5 {{ $rowClass }}">
                            <span class="grid size-7 shrink-0 place-items-center rounded-lg border border-white/15 bg-white/5 text-xs font-semibold text-muted">{{ $option->label }}</span>
                            <span class="min-w-0 flex-1 text-sm leading-relaxed text-ink">{{ $option->body }}</span>

                            <span class="flex shrink-0 items-center gap-1.5 text-[0.62rem] font-semibold uppercase tracking-[0.08em]">
                                @if ($isCorrect)
                                    <span class="text-emerald-300">{{ __('Jawaban benar') }}</span>
                                @endif
                                @if ($isSelected && ! $isCorrect)
                                    <span class="text-rose-300">{{ __('Pilihanmu') }}</span>
                                @endif
                                @if ($isSelected && $isCorrect)
                                    <span class="text-emerald-200">{{ __('Pilihanmu') }}</span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4 rounded-xl border border-white/5 bg-white/[0.03] px-4 py-3.5">
                    <p class="flex items-center gap-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                        <i data-lucide="lightbulb" class="size-3.5 text-amber-300"></i>
                        {{ __('Pembahasan') }}
                    </p>
                    <p class="mt-1.5 text-sm leading-relaxed text-muted">
                        {{ $question->explanation ?: 'Pembahasan belum tersedia untuk soal ini.' }}
                    </p>
                </div>
            </section>
        @endforeach
    </div>
@endsection
