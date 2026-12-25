@extends('layouts.app')

@section('title', __('Kerjakan Latihan'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $total = $attempt->answers->count();
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('quiz.index') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Kerjakan Latihan') }}</span>
    </nav>

    <div
        x-data="{
            total: {{ $total }},
            ids: @js($attempt->answers->pluck('question_id')->values()),
            current: 0,
            answers: {},
            marked: [],
            deadline: @js($deadline),
            remaining: null,
            timerId: null,
            submitting: false,
            init() {
                if (this.deadline) {
                    this.tick();
                    this.timerId = setInterval(() => this.tick(), 1000);
                }
            },
            get answeredCount() { return Object.keys(this.answers).length; },
            get progress() { return this.total > 0 ? Math.round(this.answeredCount / this.total * 100) : 0; },
            get isLast() { return this.current === this.total - 1; },
            isAnswered(index) { return this.answers[String(this.questionIdAt(index))] !== undefined && this.answers[String(this.questionIdAt(index))] !== null; },
            isMarked(index) { return this.marked.includes(this.questionIdAt(index)); },
            toggleMark(index) {
                const id = this.questionIdAt(index);
                const at = this.marked.indexOf(id);
                at === -1 ? this.marked.push(id) : this.marked.splice(at, 1);
            },
            questionIdAt(index) { return this.ids[index]; },
            goTo(index) { this.current = Math.min(this.total - 1, Math.max(0, index)); },
            formatTime(seconds) {
                const minutes = Math.floor(seconds / 60);
                const rest = seconds % 60;
                return String(minutes).padStart(2, '0') + ':' + String(rest).padStart(2, '0');
            },
            tick() {
                const diff = this.deadline - Math.floor(Date.now() / 1000);
                this.remaining = Math.max(0, diff);
                if (diff <= 0) {
                    clearInterval(this.timerId);
                    this.submit();
                }
            },
            confirmSubmit() {
                const unanswered = this.total - this.answeredCount;
                const message = unanswered > 0
                    ? 'Masih ada ' + unanswered + ' soal yang belum dijawab. Kumpulkan jawaban sekarang?'
                    : 'Kumpulkan seluruh jawaban sekarang?';
                if (window.confirm(message)) {
                    this.submit();
                }
            },
            submit() {
                if (this.submitting) return;
                this.submitting = true;
                this.$refs.form.submit();
            },
            // Dilepas Alpine saat Turbo mengganti halaman, agar hitung mundur
            // tidak berjalan di halaman lain.
            destroy() {
                clearInterval(this.timerId);
            },
        }"
        class="mt-3"
    >
        <header class="{{ $card }} p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">
                        {{ $attempt->quiz->subject?->name }} &middot; {{ $attempt->quiz->topic?->name }}
                    </p>
                    <h1 class="mt-1 text-xl font-semibold tracking-tight text-white sm:text-2xl">
                        {{ $attempt->quiz->title }}
                    </h1>
                    <p class="mt-1 text-xs text-muted">
                        {{ $total }} soal &middot; {{ $attempt->quiz->difficultyLabel() }} &middot;
                        {{ $attempt->isTimed() ? 'dengan batas waktu' : 'tanpa batas waktu' }}
                    </p>
                </div>

                @if ($deadline)
                    <div class="flex items-center gap-2.5 rounded-xl border px-3.5 py-2.5" x-bind:class="remaining !== null && remaining <= 60 ? 'border-rose-400/30 bg-rose-400/10 text-rose-200' : 'border-white/10 bg-white/5 text-ink'">
                        <i data-lucide="timer" class="size-4.5"></i>
                        <div class="leading-tight">
                            <p class="text-[0.6rem] font-medium uppercase tracking-[0.12em] text-muted/70">{{ __('Sisa waktu') }}</p>
                            <p class="text-lg font-semibold tabular-nums" x-text="remaining === null ? '--:--' : formatTime(remaining)">--:--</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-4">
                <div class="flex items-center justify-between text-xs text-muted/80">
                    <span><span x-text="answeredCount">0</span> dari {{ $total }} soal terjawab</span>
                    <span x-text="progress + '%'">0%</span>
                </div>
                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/10">
                    <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600 transition-all duration-300" x-bind:style="'width: ' + progress + '%'"></div>
                </div>
            </div>
        </header>

        <div class="mt-5 grid gap-5 lg:grid-cols-12 lg:items-start">
            <form x-ref="form" method="POST" action="{{ route('quiz.attempt.submit', $attempt) }}" class="lg:col-span-8">
                @csrf
                @foreach ($attempt->answers as $index => $answer)
                    <section
                        x-show="current === {{ $index }}"
                        x-cloak
                        class="{{ $card }} p-5 sm:p-6"
                        aria-labelledby="question-{{ $answer->question_id }}"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-200">Soal {{ $index + 1 }}</p>
                            <button
                                type="button"
                                x-on:click="toggleMark({{ $index }})"
                                x-bind:class="isMarked({{ $index }}) ? 'border-amber-300/40 bg-amber-400/10 text-amber-200' : 'border-white/10 bg-white/5 text-muted hover:text-ink'"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1 text-[0.65rem] font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                <i data-lucide="bookmark" class="size-3.5"></i>
                                <span x-text="isMarked({{ $index }}) ? __t('Ditandai') : __t('Tandai')">{{ __('Tandai') }}</span>
                            </button>
                        </div>

                        <p id="question-{{ $answer->question_id }}" class="mt-3 text-sm leading-relaxed text-ink sm:text-base">
                            {{ $answer->question->body }}
                        </p>

                        <div class="mt-5 space-y-2.5">
                            @foreach ($answer->question->options as $option)
                                <label
                                    class="flex cursor-pointer items-start gap-3 rounded-xl border px-3.5 py-3 transition"
                                    x-bind:class="answers[{{ $answer->question_id }}] == {{ $option->id }} ? 'border-brand-400/60 bg-brand-500/10' : 'border-white/10 bg-white/[0.03] hover:border-white/20'"
                                >
                                    <input
                                        type="radio"
                                        name="answers[{{ $answer->question_id }}]"
                                        value="{{ $option->id }}"
                                        x-model.number="answers[{{ $answer->question_id }}]"
                                        class="sr-only"
                                    >
                                    <span
                                        class="grid size-7 shrink-0 place-items-center rounded-lg border text-xs font-semibold"
                                        x-bind:class="answers[{{ $answer->question_id }}] == {{ $option->id }} ? 'border-brand-300/60 bg-brand-500/30 text-white' : 'border-white/15 bg-white/5 text-muted'"
                                    >{{ $option->label }}</span>
                                    <span class="min-w-0 text-sm leading-relaxed text-ink">{{ $option->body }}</span>
                                </label>
                            @endforeach
                        </div>

                        <input type="checkbox" name="marked[]" value="{{ $answer->question_id }}" x-model="marked" class="sr-only" tabindex="-1" aria-hidden="true">
                    </section>
                @endforeach

                <div class="mt-4 flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-between">
                    <button
                        type="button"
                        x-on:click="goTo(current - 1)"
                        x-bind:disabled="current === 0"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        <i data-lucide="chevron-left" class="size-4"></i>
                        {{ __('Sebelumnya') }}
                    </button>

                    <div class="flex flex-col gap-2.5 sm:flex-row">
                        <button
                            type="button"
                            x-on:click="goTo(current + 1)"
                            x-bind:disabled="isLast"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60 disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            {{ __('Selanjutnya') }}
                            <i data-lucide="chevron-right" class="size-4"></i>
                        </button>

                        <button
                            type="button"
                            x-on:click="confirmSubmit()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-emerald-500 to-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-900/30 ring-1 ring-white/10 outline-none transition hover:brightness-110 focus-visible:ring-2 focus-visible:ring-emerald-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900"
                        >
                            <i data-lucide="check-check" class="size-4"></i>
                            {{ __('Kumpulkan Jawaban') }}
                        </button>
                    </div>
                </div>
            </form>

            <aside class="lg:col-span-4 lg:sticky lg:top-24">
                <section class="{{ $card }} p-5">
                    <h2 class="text-sm font-semibold tracking-tight text-ink">{{ __('Navigasi Soal') }}</h2>
                    <p class="mt-0.5 text-[0.7rem] text-muted">{{ __('Nomor bertanda berarti sudah dijawab.') }}</p>

                    <div class="mt-3.5 grid grid-cols-5 gap-2">
                        @for ($i = 0; $i < $total; $i++)
                            <button
                                type="button"
                                x-on:click="goTo({{ $i }})"
                                x-bind:class="[
                                    current === {{ $i }} ? 'ring-2 ring-brand-300 ring-offset-2 ring-offset-night-800' : '',
                                    isAnswered({{ $i }}) ? 'border-brand-400/40 bg-brand-500/20 text-brand-100' : 'border-white/10 bg-white/[0.03] text-muted',
                                    isMarked({{ $i }}) ? 'border-amber-300/50! text-amber-200!' : '',
                                ]"
                                class="relative grid h-9 place-items-center rounded-lg border text-xs font-semibold transition hover:border-white/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                {{ $i + 1 }}
                                <span x-show="isMarked({{ $i }})" class="absolute right-1 top-1 size-1.5 rounded-full bg-amber-300" aria-hidden="true"></span>
                                <span class="sr-only" x-text="isAnswered({{ $i }}) ? __t('sudah dijawab') : __t('belum dijawab')"></span>
                            </button>
                        @endfor
                    </div>

                    <dl class="mt-4 space-y-2 border-t border-white/5 pt-3.5 text-[0.7rem]">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-muted"><span class="size-2.5 rounded-sm border border-brand-400/40 bg-brand-500/20"></span>{{ __('Sudah dijawab') }}</dt>
                            <dd class="font-medium text-ink" x-text="answeredCount">0</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-muted"><span class="size-2.5 rounded-sm border border-white/10 bg-white/[0.03]"></span>{{ __('Belum dijawab') }}</dt>
                            <dd class="font-medium text-ink" x-text="total - answeredCount">0</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-muted"><span class="size-2.5 rounded-full bg-amber-300"></span>{{ __('Ditandai') }}</dt>
                            <dd class="font-medium text-ink" x-text="marked.length">0</dd>
                        </div>
                    </dl>

                    <button
                        type="button"
                        x-on:click="confirmSubmit()"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-2.5 text-sm font-semibold text-emerald-200 outline-none transition hover:bg-emerald-400/15 focus-visible:ring-2 focus-visible:ring-emerald-300/70"
                    >
                        <i data-lucide="check-check" class="size-4"></i>
                        {{ __('Kumpulkan Jawaban') }}
                    </button>
                </section>
            </aside>
        </div>

    </div>
@endsection
