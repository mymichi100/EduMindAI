@extends('layouts.app')

@section('title', __('Atur Latihan Soal'))

@php
    $preselectSubject = (int) request('subject');
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $label = 'mb-1.5 block text-xs font-medium text-muted';
    $primary = 'inline-flex w-full items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('quiz.index') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Atur Latihan') }}</span>
    </nav>

    <header class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Atur Latihan') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
            {{ __('Tentukan mata pelajaran, materi, tingkat kesulitan, jumlah soal, dan mode pengerjaan. Hanya pilihan yang memiliki soal tersedia yang ditampilkan.') }}
        </p>
    </header>

    @if ($catalog->isEmpty())
        <x-app.empty-state icon="list-checks" title="{{ __('Belum ada soal tersedia') }}" description="{{ __('Bank soal masih kosong, jadi latihan belum bisa dimulai.') }}" />
    @else
        <form
            method="POST"
            action="{{ route('quiz.store') }}"
            class="mt-6 grid gap-5 lg:grid-cols-12 lg:items-start"
            x-data="{
                catalog: @js($catalog),
                subjectId: @js($preselectSubject ?: null),
                topicId: null,
                quizId: null,
                count: null,
                mode: 'untimed',
                counts: @js($questionCounts),
                get subject() { return this.catalog.find((item) => item.id === this.subjectId) ?? null; },
                get topics() { return this.subject ? this.subject.topics : []; },
                get topic() { return this.topics.find((item) => item.id === this.topicId) ?? null; },
                get quizzes() { return this.topic ? this.topic.quizzes : []; },
                get quiz() { return this.quizzes.find((item) => item.id === this.quizId) ?? null; },
                get availableCounts() { return this.counts.filter((value) => {{ __('value') }} <= (this.quiz ? this.quiz.questions : 0)); },
                init() {
                    if (this.subjectId) {
                        this.pickSubject(this.subjectId);
                    }
                },
                pickSubject(id) {
                    this.subjectId = id;
                    this.topicId = this.topics[0] ? this.topics[0].id : null;
                    this.pickTopic(this.topicId);
                },
                pickTopic(id) {
                    this.topicId = id;
                    this.quizId = this.quizzes[0] ? this.quizzes[0].id : null;
                    this.syncCount();
                },
                pickQuiz(id) {
                    this.quizId = id;
                    this.syncCount();
                },
                syncCount() {
                    if (! this.availableCounts.includes(this.count)) {
                        this.count = this.availableCounts[0] ?? null;
                    }
                },
            }"
        >
            @csrf
            <input type="hidden" name="quiz_id" :value="quizId">

            <div class="space-y-5 lg:col-span-7">
                <section class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                    <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Materi Latihan') }}</h2>
                    <p class="mt-0.5 text-xs text-muted">{{ __('Pilih kategori, materi, lalu tingkat kesulitan.') }}</p>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="quiz-subject" class="{{ $label }}">{{ __('Mata pelajaran') }} <span class="text-rose-300" aria-hidden="true">*</span></label>
                            <select
                                id="quiz-subject"
                                x-model.number="subjectId"
                                x-on:change="pickSubject($event.target.valueAsNumber)"
                                class="{{ $input }}"
                            >
                                <option value="" disabled>{{ __('Pilih mata pelajaran') }}</option>
                                <template x-for="item in catalog" :key="item.id">
                                    <option :value="item.id" x-text="item.name + ' (' + item.questions + ' ' + __t('soal') + ')'"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label for="quiz-topic" class="{{ $label }}">{{ __('Materi / topik') }} <span class="text-rose-300" aria-hidden="true">*</span></label>
                            <select
                                id="quiz-topic"
                                x-model.number="topicId"
                                x-on:change="pickTopic($event.target.valueAsNumber)"
                                x-bind:disabled="topics.length === 0"
                                class="{{ $input }} disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <option value="" disabled>{{ __('Pilih materi') }}</option>
                                <template x-for="item in topics" :key="item.id">
                                    <option :value="item.id" x-text="item.name"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label for="quiz-difficulty" class="{{ $label }}">{{ __('Tingkat kesulitan') }} <span class="text-rose-300" aria-hidden="true">*</span></label>
                            <select
                                id="quiz-difficulty"
                                x-model.number="quizId"
                                x-on:change="pickQuiz($event.target.valueAsNumber)"
                                x-bind:disabled="quizzes.length === 0"
                                class="{{ $input }} disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <option value="" disabled>{{ __('Pilih tingkat kesulitan') }}</option>
                                <template x-for="item in quizzes" :key="item.id">
                                    <option :value="item.id" x-text="item.label + ' · ' + item.questions + ' ' + __t('soal')"></option>
                                </template>
                            </select>
                            <p class="mt-1.5 text-[0.7rem] text-muted/70" x-show="quizzes.length === 0">
                                {{ __('Materi ini belum memiliki varian tingkat kesulitan.') }}
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="quiz-count" class="{{ $label }}">{{ __('Jumlah soal') }} <span class="text-rose-300" aria-hidden="true">*</span></label>
                                <select
                                    id="quiz-count"
                                    name="question_count"
                                    x-model.number="count"
                                    x-bind:disabled="availableCounts.length === 0"
                                    class="{{ $input }} disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <option value="" disabled>{{ __('Pilih jumlah soal') }}</option>
                                    <template x-for="value in availableCounts" :key="value">
                                        <option :value="value" x-text="value + ' ' + __t('soal')"></option>
                                    </template>
                                </select>
                                <p class="mt-1.5 text-[0.7rem] text-muted/70" x-show="quiz">
                                    {{ __('Tersedia') }} <span x-text="quiz ? quiz.questions : 0"></span> {{ __('soal; hanya jumlah yang muat yang bisa dipilih.') }}
                                </p>
                            </div>

                            <div>
                                <span class="{{ $label }}">{{ __('Mode pengerjaan') }} <span class="text-rose-300" aria-hidden="true">*</span></span>
                                <div class="grid gap-2">
                                    <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-2.5 transition has-[:checked]:border-brand-400/60 has-[:checked]:bg-brand-500/10">
                                        <input type="radio" name="mode" value="untimed" x-model="mode" class="mt-0.5 size-4 accent-brand-500">
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-ink">{{ __('Tanpa batas waktu') }}</span>
                                            <span class="block text-[0.68rem] text-muted">{{ __('Kerjakan dengan tenang.') }}</span>
                                        </span>
                                    </label>
                                    <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-2.5 transition has-[:checked]:border-brand-400/60 has-[:checked]:bg-brand-500/10">
                                        <input type="radio" name="mode" value="timed" x-model="mode" class="mt-0.5 size-4 accent-brand-500">
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-ink">{{ __('Dengan batas waktu') }}</span>
                                            <span class="block text-[0.68rem] text-muted">{{ __('Waktu dihitung dari server.') }}</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        @error('quiz_id')
                            <p class="text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                        @error('question_count')
                            <p class="text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                        @error('mode')
                            <p class="text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <aside class="lg:sticky lg:top-24 lg:col-span-5">
                <section class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                    <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Ringkasan Latihan') }}</h2>

                    <dl class="mt-4 space-y-2.5 border-t border-white/5 pt-4 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">{{ __('Mata pelajaran') }}</dt>
                            <dd class="text-right font-medium text-ink" x-text="subject ? subject.name : '—'">—</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">{{ __('Materi') }}</dt>
                            <dd class="text-right font-medium text-ink" x-text="topic ? topic.name : '—'">—</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">{{ __('Kesulitan') }}</dt>
                            <dd class="text-right font-medium text-ink" x-text="quiz ? quiz.label : '—'">—</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">{{ __('Jumlah soal') }}</dt>
                            <dd class="text-right font-medium text-ink" x-text="count ? count + ' ' + __t('soal') : '—'">—</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">{{ __('Mode') }}</dt>
                            <dd class="text-right font-medium text-ink" x-text="mode === 'timed' ? __t('Dengan batas waktu') : __t('Tanpa batas waktu')">{{ __('Tanpa batas waktu') }}</dd>
                        </div>
                    </dl>

                    <p class="mt-4 flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 text-[0.7rem] leading-relaxed text-muted/70">
                        <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                        {{ __('Kunci jawaban tidak ditampilkan saat mengerjakan. Nilai dihitung otomatis setelah kamu mengumpulkan jawaban.') }}
                    </p>

                    <button type="submit" class="{{ $primary }} mt-4" x-bind:disabled="! quizId || ! count">
                        <i data-lucide="play" class="size-4"></i>
                        {{ __('Mulai Latihan') }}
                    </button>

                    <a href="{{ route('quiz.index') }}" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                        {{ __('Batal') }}
                    </a>
                </section>
            </aside>
        </form>
    @endif
@endsection
