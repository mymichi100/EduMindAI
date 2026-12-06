@extends('layouts.admin')

@section('title', __('Latihan Soal'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $difficultyTone = [
        \App\Models\Quiz::DIFFICULTY_EASY => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200',
        \App\Models\Quiz::DIFFICULTY_MEDIUM => 'border-amber-400/20 bg-amber-400/10 text-amber-200',
        \App\Models\Quiz::DIFFICULTY_HARD => 'border-rose-400/20 bg-rose-400/10 text-rose-300',
    ];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Latihan Soal') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Kelola bank soal EduMindAI tanpa mengubah riwayat latihan pengguna.') }}</p>
        </div>
        <a href="{{ route('admin.quizzes.create') }}" class="{{ $primary }}">
            <i data-lucide="plus" class="size-4"></i>
            {{ __('Buat Bank Soal') }}
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan bank soal') }}">
        @foreach ([
            ['Set bank soal', $stats['sets'], 'layers', 'text-brand-200'],
            ['Bank aktif', $stats['active'], 'circle-check', 'text-emerald-200'],
            ['Total soal', $stats['questions'], 'list-checks', 'text-sky-300'],
            ['Soal esai', $stats['essay'], 'file-text', 'text-amber-200'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 {{ $card }}" aria-label="{{ __('Daftar bank soal') }}">
        <div class="border-b border-white/5 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.quizzes.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-4">
                    <label for="quiz-search" class="sr-only">{{ __('Cari bank soal') }}</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                        <i data-lucide="search" class="size-4"></i>
                    </span>
                    <input id="quiz-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('Cari judul atau deskripsi...') }}" class="{{ $input }} pl-10">
                </div>

                <div class="md:col-span-2">
                    <label for="quiz-subject-filter" class="sr-only">{{ __('Filter mata pelajaran') }}</label>
                    <select id="quiz-subject-filter" name="subject" class="{{ $input }}">
                        <option value="">{{ __('Semua mapel') }}</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((int) ($filters['subject'] ?? 0) === $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="quiz-difficulty-filter" class="sr-only">{{ __('Filter kesulitan') }}</label>
                    <select id="quiz-difficulty-filter" name="difficulty" class="{{ $input }}">
                        <option value="">{{ __('Semua tingkat') }}</option>
                        @foreach (\App\Models\Quiz::DIFFICULTIES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['difficulty'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="quiz-status-filter" class="sr-only">{{ __('Filter status') }}</label>
                    <select id="quiz-status-filter" name="status" class="{{ $input }}">
                        <option value="">{{ __('Semua status') }}</option>
                        <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>{{ __('Aktif') }}</option>
                        <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>{{ __('Nonaktif') }}</option>
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-2">
                    <button type="submit" class="{{ $primary }} flex-1">
                        <i data-lucide="filter" class="size-4"></i>
                        {{ __('Filter') }}
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('admin.quizzes.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="{{ __('Reset filter') }}">
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($quizzes->isEmpty())
            <div class="p-5">
                <x-app.empty-state icon="list-checks" title="{{ __('Belum ada bank soal') }}" description="{{ __('Buat bank soal pertama, atau sesuaikan filter pencarian.') }}" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[48rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-4 py-3 font-semibold sm:px-5">{{ __('Bank Soal') }}</th>
                            <th class="px-3 py-3 font-semibold">Mapel &amp; Kategori</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Kesulitan') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Soal') }}</th>
                            <th class="hidden px-3 py-3 font-semibold md:table-cell">{{ __('Dibuat') }}</th>
                            <th class="sticky right-0 z-10 border-l border-white/5 bg-night-900/95 px-4 py-3 text-right font-semibold backdrop-blur sm:px-5">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($quizzes as $quiz)
                            <tr class="group transition hover:bg-white/[0.03]">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <a href="{{ route('admin.quizzes.show', $quiz) }}" class="block max-w-[18rem] truncate font-medium text-ink transition hover:text-brand-200">{{ $quiz->title }}</a>
                                    <p class="flex items-center gap-1.5 text-xs {{ $quiz->is_active ? 'text-emerald-200' : 'text-rose-300' }}">
                                        <span class="size-1.5 rounded-full {{ $quiz->is_active ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                        {{ $quiz->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </p>
                                </td>
                                <td class="px-3 py-3.5">
                                    <p class="max-w-[11rem] truncate text-sm text-ink" title="{{ $quiz->subject?->name }}">{{ $quiz->subject?->name ?? '—' }}</p>
                                    <p class="max-w-[11rem] truncate text-xs text-muted" title="{{ $quiz->topic?->name }}">{{ $quiz->topic?->name ?? 'Tanpa kategori' }}</p>
                                </td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex whitespace-nowrap rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.08em] {{ $difficultyTone[$quiz->difficulty] ?? 'border-white/10 bg-white/5 text-muted' }}">
                                        {{ $quiz->difficultyLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5">
                                    <p class="font-semibold text-ink">{{ $quiz->questions_count }}</p>
                                    <p class="whitespace-nowrap text-xs text-muted">
                                        {{ $quiz->multiple_choice_questions_count }} PG &middot; {{ $quiz->essay_questions_count }} esai
                                    </p>
                                </td>
                                <td class="hidden whitespace-nowrap px-3 py-3.5 text-xs text-muted md:table-cell">{{ $quiz->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</td>
                                <td class="sticky right-0 border-l border-white/5 bg-night-900/95 px-4 py-3.5 transition group-hover:bg-night-800/95 sm:px-5">
                                    <div class="ml-auto flex w-fit items-center gap-0.5 rounded-xl border border-white/10 bg-night-950/40 p-1">
                                        <a href="{{ route('admin.quizzes.show', $quiz) }}" title="{{ __('Lihat bank soal') }}" aria-label="Lihat bank soal {{ $quiz->title }}" class="grid size-8 place-items-center rounded-lg text-muted transition hover:bg-white/10 hover:text-ink">
                                            <i data-lucide="eye" class="size-3.5"></i>
                                        </a>
                                        <a href="{{ route('admin.quizzes.edit', $quiz) }}" title="{{ __('Edit bank soal') }}" aria-label="Edit bank soal {{ $quiz->title }}" class="grid size-8 place-items-center rounded-lg text-muted transition hover:bg-white/10 hover:text-ink">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                        </a>
                                        <x-admin.confirm-modal
                                            :action="route('admin.quizzes.destroy', $quiz)"
                                            title="{{ __('Hapus bank soal ini?') }}"
                                            :description="'Bank soal \"'.$quiz->title.'\" beserta seluruh soalnya akan dihapus. Bank yang sudah dipakai pengguna akan ditolak oleh sistem.'"
                                            label="{{ __('Hapus') }}"
                                            icon-only
                                            button-class="grid size-8 place-items-center rounded-lg text-rose-300/90 transition hover:bg-rose-400/10 hover:text-rose-200"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/5 px-4 py-3 sm:px-5">
                {{ $quizzes->links() }}
            </div>
        @endif
    </section>
@endsection
