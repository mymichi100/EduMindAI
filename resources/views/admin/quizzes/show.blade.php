@extends('layouts.admin')

@section('title', __('Detail Bank Soal'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110';
    $fmt = fn ($value) => $value?->copy()->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—';
    $essayCount = $quiz->questions->where('type', \App\Models\Question::TYPE_ESSAY)->count();
    $multipleChoiceCount = $quiz->questions->where('type', \App\Models\Question::TYPE_MULTIPLE_CHOICE)->count();
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.quizzes.index') }}" class="rounded transition hover:text-ink">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="truncate text-brand-200">{{ $quiz->title }}</span>
    </nav>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-brand-200">{{ $quiz->subject?->name ?? '—' }}</span>
                <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted">{{ $quiz->topic?->name ?? '—' }}</span>
                <span class="inline-flex rounded-full border px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] {{ $quiz->is_active ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-rose-400/20 bg-rose-400/10 text-rose-300' }}">{{ $quiz->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            <h2 class="mt-2 text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $quiz->title }}</h2>
            <p class="mt-1 text-sm text-muted">
                {{ $quiz->difficultyLabel() }} &middot; {{ $quiz->seconds_per_question }} detik/soal &middot; {{ $attemptCount }} percobaan pengguna
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.quizzes.index') }}" class="{{ $secondary }}">
                <i data-lucide="arrow-left" class="size-4"></i>
                {{ __('Kembali') }}
            </a>
            <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="{{ $secondary }}">
                <i data-lucide="pencil" class="size-4"></i>
                {{ __('Edit') }}
            </a>
            <a href="{{ route('admin.questions.create', $quiz) }}" class="{{ $primary }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Soal') }}
            </a>
        </div>
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-4">
        <div class="grid gap-3 sm:grid-cols-3 lg:col-span-3 lg:grid-cols-3">
            @foreach ([
                ['Total soal', $quiz->questions->count(), 'list-checks', 'text-brand-200'],
                ['Pilihan ganda', $multipleChoiceCount, 'circle-check', 'text-emerald-200'],
                ['Esai', $essayCount, 'file-text', 'text-amber-200'],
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
        </div>

        <div class="{{ $card }} flex flex-col justify-center gap-3 py-4">
            <p class="text-xs leading-relaxed text-muted">Dibuat {{ $fmt($quiz->created_at) }}</p>
            <x-admin.confirm-modal
                :action="route('admin.quizzes.destroy', $quiz)"
                title="{{ __('Hapus bank soal ini?') }}"
                :description="'Bank soal \"'.$quiz->title.'\" akan dihapus. Sistem menolak penghapusan bila sudah ada percobaan pengguna.'"
                label="{{ __('Hapus bank soal') }}"
                button-class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs font-medium text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
            />
        </div>
    </div>

    @if ($essayCount > 0)
        <div class="mt-4 flex items-start gap-3 rounded-2xl border border-amber-300/20 bg-amber-400/[0.06] px-4 py-3.5">
            <i data-lucide="triangle-alert" class="mt-0.5 size-4.5 shrink-0 text-amber-300"></i>
            <p class="text-xs leading-relaxed text-amber-100/80">
                {{ __('Soal esai tersimpan di bank soal, tetapi tidak dimasukkan ke latihan otomatis pengguna karena penilaian esai membutuhkan koreksi manual.') }}
            </p>
        </div>
    @endif

    <section class="mt-5 space-y-3" aria-label="{{ __('Daftar soal') }}">
        @forelse ($quiz->questions->sortBy('position') as $index => $question)
            <article class="{{ $card }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-sm font-semibold text-brand-200">
                            {{ $index + 1 }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex rounded-full border px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] {{ $question->type === \App\Models\Question::TYPE_ESSAY ? 'border-amber-400/20 bg-amber-400/10 text-amber-200' : 'border-sky-400/20 bg-sky-400/10 text-sky-300' }}">
                                    {{ $question->typeLabel() }}
                                </span>
                                <span class="text-[0.62rem] text-muted/60">{{ $question->options->count() }} pilihan</span>
                            </div>
                            <p class="mt-2 whitespace-pre-line break-words text-sm font-medium leading-relaxed text-ink">{{ $question->body }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('admin.questions.edit', [$quiz, $question]) }}" title="{{ __('Edit soal') }}" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink">
                            <i data-lucide="pencil" class="size-3.5"></i>
                            <span class="sr-only">Edit soal {{ $index + 1 }}</span>
                        </a>
                        <x-admin.confirm-modal
                            :action="route('admin.questions.destroy', [$quiz, $question])"
                            title="{{ __('Hapus soal ini?') }}"
                            :description="'Soal nomor '.($index + 1).' akan dihapus. Soal yang sudah dijawab pengguna tidak dapat dihapus.'"
                            label="{{ __('Hapus') }}"
                            button-class="grid size-8 place-items-center rounded-lg border border-rose-400/20 bg-rose-400/5 text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
                        />
                    </div>
                </div>

                @if ($question->type === \App\Models\Question::TYPE_MULTIPLE_CHOICE && $question->options->isNotEmpty())
                    <div class="mt-4 grid gap-2 pl-0 sm:grid-cols-2 sm:pl-12">
                        @foreach ($question->options as $option)
                            <div class="flex items-start gap-2.5 rounded-xl border px-3 py-2 text-sm {{ $option->is_correct ? 'border-emerald-400/30 bg-emerald-400/[0.07]' : 'border-white/5 bg-white/[0.02]' }}">
                                <span class="grid size-5 shrink-0 place-items-center rounded-md text-[0.62rem] font-semibold {{ $option->is_correct ? 'bg-emerald-400/20 text-emerald-200' : 'bg-white/5 text-muted' }}">{{ $option->label }}</span>
                                <span class="min-w-0 break-words leading-relaxed {{ $option->is_correct ? 'text-emerald-100' : 'text-muted' }}">{{ $option->body }}</span>
                                @if ($option->is_correct)
                                    <i data-lucide="circle-check" class="ml-auto mt-0.5 size-3.5 shrink-0 text-emerald-300"></i>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($question->explanation)
                    <div class="mt-3 rounded-xl border border-white/5 bg-white/[0.03] px-3 py-2.5 sm:ml-12">
                        <p class="text-[0.62rem] font-semibold uppercase tracking-[0.1em] text-muted/60">{{ __('Pembahasan') }}</p>
                        <p class="mt-1 whitespace-pre-line break-words text-xs leading-relaxed text-muted">{{ $question->explanation }}</p>
                    </div>
                @endif
            </article>
        @empty
            <div class="{{ $card }}">
                <x-app.empty-state icon="list-checks" title="{{ __('Bank soal masih kosong') }}" description="{{ __('Tambahkan soal pilihan ganda atau esai pertama untuk bank soal ini.') }}" />
                <div class="mt-4 flex justify-center">
                    <a href="{{ route('admin.questions.create', $quiz) }}" class="{{ $primary }}">
                        <i data-lucide="plus" class="size-4"></i>
                        {{ __('Tambah Soal Pertama') }}
                    </a>
                </div>
            </div>
        @endforelse
    </section>
@endsection
