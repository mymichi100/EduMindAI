@extends('layouts.app')

@section('title', $subject->name)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $firstMaterial = $chapters->first()['next'] ?? null;
    $totalMaterials = $chapters->sum('total');
    $totalQuestions = $chapters->sum('questions');
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('library.index') }}" class="rounded transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $subject->name }}</span>
    </nav>

    <header class="relative mt-3 overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-7">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -right-20 -top-24 size-64 rounded-full bg-brand-500/15 blur-[90px]"></div>
            <div class="absolute inset-x-10 top-0 h-px bg-linear-to-r from-transparent via-brand-400/60 to-transparent"></div>
        </div>

        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <span class="inline-flex size-11 items-center justify-center rounded-2xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                    <i data-lucide="{{ $subject->icon }}" class="size-5"></i>
                </span>
                <h1 class="mt-3 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">{{ $subject->name }}</h1>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-brand-100/75">{{ $subject->description }}</p>

                <div class="mt-4 flex flex-wrap gap-2 text-[0.68rem] text-muted">
                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2.5 py-1"><i data-lucide="layers" class="size-3"></i> {{ $chapters->count() }} bab</span>
                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2.5 py-1"><i data-lucide="book-open" class="size-3"></i> {{ $totalMaterials }} materi</span>
                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2.5 py-1"><i data-lucide="list-checks" class="size-3"></i> {{ $totalQuestions }} soal latihan</span>
                </div>
            </div>

            <div class="w-full max-w-sm shrink-0 rounded-2xl border border-white/10 bg-night-900/50 p-4">
                <div class="flex items-center justify-between text-xs text-muted">
                    <span>{{ __('Progres mapel') }}</span>
                    <span class="font-semibold text-ink">{{ $progress['percent'] }}%</span>
                </div>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuenow="{{ $progress['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600" style="width: {{ $progress['percent'] }}%"></div>
                </div>
                <p class="mt-2 text-[0.7rem] text-muted">{{ $progress['completed'] }} dari {{ $progress['total'] }} materi selesai · {{ $progress['in_progress'] }} sedang dipelajari</p>

                @if ($firstMaterial)
                    <a href="{{ route('library.material', $firstMaterial) }}" class="{{ $primary }} mt-3 w-full">
                        <i data-lucide="play" class="size-4"></i>
                        {{ $progress['completed'] > 0 ? 'Lanjutkan belajar' : 'Mulai belajar' }}
                    </a>
                @endif
            </div>
        </div>
    </header>

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-label="{{ __('Cari di mata pelajaran ini') }}">
        <form method="GET" action="{{ route('library.subject', $subject) }}" class="flex flex-col gap-2 sm:flex-row">
            <div class="relative flex-1">
                <label for="subject-search" class="sr-only">{{ __('Cari bab atau materi') }}</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                    <i data-lucide="search" class="size-4"></i>
                </span>
                <input id="subject-search" name="q" type="search" value="{{ $search }}" placeholder="{{ __('Cari bab atau materi di '.$subject->name.'...') }}" class="w-full rounded-xl border border-white/10 bg-night-900/60 py-2.5 pl-10 pr-3 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="{{ $primary }}">{{ __('Cari') }}</button>
                @if ($search !== '')
                    <a href="{{ route('library.subject', $subject) }}" class="{{ $secondary }}">{{ __('Reset') }}</a>
                @endif
            </div>
        </form>
    </section>

    <div class="mt-6 grid gap-5 lg:grid-cols-3">
        <section class="space-y-4 lg:col-span-2" aria-labelledby="daftar-bab">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 id="daftar-bab" class="text-lg font-semibold tracking-tight text-ink">{{ __('Daftar Bab') }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ __('Pelajari materi secara berurutan, lalu uji pemahaman dengan latihan bab.') }}</p>
                </div>
            </div>

            @if ($chapters->isEmpty())
                <x-app.empty-state icon="book-open" title="{{ __('Belum ada bab yang cocok') }}" description="{{ __('Coba ubah kata kunci pencarianmu.') }}" />
            @else
                @foreach ($chapters as $index => $chapter)
                    @php
                        /** @var \App\Models\LibraryChapter $model */
                        $model = $chapter['model'];
                    @endphp
                    <article class="{{ $card }} p-5" aria-labelledby="bab-{{ $model->id }}">
                        <div class="flex items-start gap-4">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-sm font-semibold text-brand-200">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 id="bab-{{ $model->id }}" class="text-base font-semibold tracking-tight text-ink">{{ $model->title }}</h3>
                                    @if ($chapter['percent'] === 100 && $chapter['total'] > 0)
                                        <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-emerald-200">
                                            <i data-lucide="check" class="size-3"></i> Selesai
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm leading-relaxed text-muted">{{ $model->description }}</p>

                                <div class="mt-3 flex flex-wrap gap-2 text-[0.68rem] text-muted">
                                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 px-2 py-0.5"><i data-lucide="book-open" class="size-3"></i> {{ $chapter['total'] }} materi</span>
                                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 px-2 py-0.5"><i data-lucide="list-checks" class="size-3"></i> {{ $chapter['questions'] }} soal</span>
                                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 px-2 py-0.5"><i data-lucide="chart-column" class="size-3"></i> {{ $chapter['percent'] }}% selesai</span>
                                </div>

                                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuenow="{{ $chapter['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600" style="width: {{ $chapter['percent'] }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2 border-t border-white/5 pt-4">
                            @foreach ($chapter['materials'] as $item)
                                @php
                                    $material = $item['model'];
                                    $materialProgress = $item['progress'];
                                @endphp
                                <a href="{{ route('library.material', $material) }}" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-night-900/40 px-3.5 py-3 transition hover:border-brand-400/30 hover:bg-white/[0.04]">
                                    <span class="flex min-w-0 items-center gap-2.5">
                                        <span class="grid size-7 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 {{ $materialProgress?->isCompleted() ? 'text-emerald-300' : 'text-brand-200' }}">
                                            <i data-lucide="{{ $materialProgress?->isCompleted() ? 'circle-check' : 'book-open' }}" class="size-3.5"></i>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-medium text-ink">{{ $material->title }}</span>
                                            <span class="block text-[0.68rem] text-muted">
                                                {{ $materialProgress?->isCompleted() ? 'Selesai dipelajari' : ($materialProgress ? 'Sedang dipelajari' : 'Belum dibuka') }}
                                            </span>
                                        </span>
                                    </span>
                                    <i data-lucide="arrow-right" class="size-4 shrink-0 text-muted"></i>
                                </a>
                            @endforeach

                            @if ($chapter['questions'] > 0)
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-brand-400/15 bg-brand-500/[0.06] px-3.5 py-3">
                                    <p class="text-xs leading-relaxed text-muted">
                                        Uji pemahamanmu dengan {{ $chapter['questions'] }} soal latihan (pilihan ganda, benar/salah, isian, uraian, studi kasus, penerapan).
                                    </p>
                                    <a href="{{ route('library.practice.start', $model) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-brand-400/30 bg-brand-500/15 px-3 py-2 text-xs font-semibold text-brand-100 transition hover:bg-brand-500/25">
                                        <i data-lucide="list-checks" class="size-3.5"></i>
                                        Kerjakan latihan
                                    </a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            @endif
        </section>

        <aside class="space-y-5">
            <section class="{{ $card }} p-5" aria-labelledby="riwayat-mapel">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="riwayat-mapel" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="history" class="size-4 text-brand-300"></i>
                        {{ __('Latihan terakhir') }}
                    </h2>
                    <a href="{{ route('library.history') }}" class="text-xs text-brand-300 transition hover:text-brand-200">{{ __('Semua') }}</a>
                </div>

                @if ($attempts->isEmpty())
                    <p class="mt-3 text-xs leading-relaxed text-muted">{{ __('Belum ada latihan yang dikerjakan untuk mapel ini.') }}</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($attempts as $attempt)
                            <li>
                                <a href="{{ route('library.practice.result', $attempt) }}" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-night-900/40 px-3 py-2.5 text-xs transition hover:border-brand-400/30">
                                    <span class="min-w-0">
                                        <span class="block truncate font-medium text-ink">{{ $attempt->chapter->title }}</span>
                                        <span class="block text-[0.66rem] text-muted">{{ $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}</span>
                                    </span>
                                    <span class="shrink-0 rounded-full border {{ $attempt->score >= 75 ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200' : ($attempt->score >= 60 ? 'border-amber-400/25 bg-amber-400/10 text-amber-200' : 'border-rose-400/25 bg-rose-400/10 text-rose-200') }} px-2 py-0.5 text-[0.68rem] font-semibold">
                                        {{ $attempt->score }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="{{ $card }} p-5" aria-labelledby="tips-belajar">
                <h2 id="tips-belajar" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="lightbulb" class="size-4 text-amber-200"></i>
                    {{ __('Cara belajar yang disarankan') }}
                </h2>
                <ol class="mt-3 space-y-2.5 text-xs leading-relaxed text-muted">
                    <li class="flex gap-2"><span class="font-semibold text-brand-200">1.</span> Baca tujuan pembelajaran dan pengantar bab agar tahu arah belajarmu.</li>
                    <li class="flex gap-2"><span class="font-semibold text-brand-200">2.</span> Pelajari teori, istilah penting, dan contoh soal beserta pembahasannya.</li>
                    <li class="flex gap-2"><span class="font-semibold text-brand-200">3.</span> Kerjakan latihan bab. Pelajari pembahasan soal yang belum tepat.</li>
                    <li class="flex gap-2"><span class="font-semibold text-brand-200">4.</span> Tanyakan bagian yang sulit kepada AI Tutor di halaman materi.</li>
                </ol>
            </section>
        </aside>
    </div>
@endsection
