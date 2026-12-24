@extends('layouts.app')

@section('title', 'Latihan: '.$chapter->title)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-wait disabled:opacity-70';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('library.index') }}" class="transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('library.subject', $subject) }}" class="transition hover:text-ink">{{ $subject->name }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="truncate text-brand-200">Latihan {{ $chapter->title }}</span>
    </nav>

    <header class="relative mt-3 overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-7">
        <div class="relative flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-200/80">{{ $subject->name }} · Latihan bab</p>
                <h1 class="mt-1 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">{{ $chapter->title }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-brand-100/75">
                    Kerjakan {{ $questions->count() }} soal berikut. Urutan soal diacak. Jawaban dinilai setelah kamu menekan tombol kumpulkan, lalu pembahasan setiap soal akan ditampilkan.
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted">
                <i data-lucide="list-checks" class="size-3.5 text-brand-300"></i>
                {{ $questions->count() }} soal
            </span>
        </div>
    </header>

    <form method="POST" action="{{ route('library.practice.submit', $attempt) }}" class="mt-5 space-y-4" x-data="{ submitting: false }" x-on:submit="submitting = true">
        @csrf

        @foreach ($questions as $index => $question)
            @php
                $fieldName = 'answers['.$question->id.']';
                $selected = (string) old('answers.'.$question->id, '');
            @endphp
            <section class="{{ $card }}" aria-labelledby="soal-{{ $question->id }}">
                <div class="flex items-start gap-3">
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-brand-400/20 bg-brand-500/10 text-xs font-semibold text-brand-200">{{ $index + 1 }}</span>
                    <div class="min-w-0 flex-1">
                        <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted">
                            {{ $questionTypes[$question->type] ?? $question->type }}
                        </span>
                        <h2 id="soal-{{ $question->id }}" class="mt-2 whitespace-pre-line text-sm font-medium leading-relaxed text-ink">{{ $question->question }}</h2>

                        <div class="mt-4 space-y-2">
                            @if ($question->type === \App\Models\LibraryQuestion::TYPE_MULTIPLE_CHOICE)
                                @foreach ($question->optionsList() as $optionIndex => $option)
                                    <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-white/10 bg-night-900/40 px-3.5 py-2.5 text-sm text-muted transition hover:border-brand-400/30 hover:text-ink">
                                        <input type="radio" name="{{ $fieldName }}" value="{{ $optionIndex }}" class="mt-0.5 size-4 accent-brand-500" @checked($selected === (string) $optionIndex)>
                                        <span><span class="font-semibold text-ink">{{ chr(65 + $optionIndex) }}.</span> {{ $option }}</span>
                                    </label>
                                @endforeach
                            @elseif ($question->type === \App\Models\LibraryQuestion::TYPE_TRUE_FALSE)
                                @foreach (['benar' => 'Benar', 'salah' => 'Salah'] as $value => $label)
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-white/10 bg-night-900/40 px-3.5 py-2.5 text-sm text-muted transition hover:border-brand-400/30 hover:text-ink">
                                        <input type="radio" name="{{ $fieldName }}" value="{{ $value }}" class="size-4 accent-brand-500" @checked($selected === $value)>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            @elseif ($question->type === \App\Models\LibraryQuestion::TYPE_SHORT_ANSWER)
                                <label for="jawaban-{{ $question->id }}" class="sr-only">Jawaban singkat</label>
                                <input id="jawaban-{{ $question->id }}" type="text" name="{{ $fieldName }}" value="{{ $selected }}" maxlength="255" placeholder="{{ __('Tulis jawaban singkatmu di sini...') }}" class="{{ $input }}" autocomplete="off">
                            @else
                                <label for="jawaban-{{ $question->id }}" class="sr-only">Jawaban uraian</label>
                                <textarea id="jawaban-{{ $question->id }}" name="{{ $fieldName }}" rows="4" placeholder="{{ __('Tulis jawabanmu lengkap dengan langkah atau alasan...') }}" class="{{ $input }}">{{ $selected }}</textarea>
                                <p class="text-[0.68rem] leading-relaxed text-muted/70">Jawaban terbuka: tulis jawabanmu sendiri. Setelah dikumpulkan, bandingkan dengan contoh jawaban dan pembahasan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('library.subject', $subject) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
                <i data-lucide="arrow-left" class="size-4"></i>
                {{ __('Kembali ke mapel') }}
            </a>
            <button type="submit" class="{{ $primary }}" x-bind:disabled="submitting">
                <i data-lucide="send" class="size-4"></i>
                <span x-text="submitting ? __t('Menilai jawaban...') : __t('Kumpulkan jawaban')">{{ __('Kumpulkan jawaban') }}</span>
            </button>
        </div>
    </form>
@endsection
