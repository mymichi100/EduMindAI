@extends('layouts.app')

@section('title', __('Aktivitas Belajar'))

@php
    $formatMinutes = function (int $minutes): string {
        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0) {
            return $remaining > 0 ? "{$hours}j {$remaining}m" : "{$hours}j";
        }

        return "{$remaining}m";
    };

    $tabs = [
        ['key' => 'jadwal', 'label' => 'Jadwal Belajar', 'icon' => 'calendar-days'],
        ['key' => 'tugas', 'label' => 'Tugas', 'icon' => 'list-checks'],
        ['key' => 'target', 'label' => 'Target Belajar', 'icon' => 'target'],
        ['key' => 'aktivitas', 'label' => 'Aktivitas', 'icon' => 'timer'],
    ];

    $secondaryButton = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $iconButton = 'grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $fieldClass = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $activeFiltersCount = (int) ($filters['subject'] !== '') + (int) ($filters['from'] !== null) + (int) ($filters['to'] !== null);
@endphp

@section('content')
    <div
        x-data="activityPlanner()"
        x-on:keydown.escape.window="deleteTarget = null"
    >
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
            <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <a href="{{ route('study-planner') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Study Planner') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <span aria-current="page" class="text-brand-200">{{ __('Aktivitas') }}</span>
        </nav>

        <header class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Aktivitas Belajar') }}</h1>
                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                    {{ __('Pantau riwayat sesi fokus, total waktu belajar, dan aktivitas harianmu di satu tempat.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-muted">
                    <i data-lucide="calendar-days" class="size-3.5 text-brand-300"></i>
                    {{ $today->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                </span>
                <a
                    href="{{ route('study-analytics') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-muted transition hover:border-brand-400/40 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                >
                    <i data-lucide="chart-column" class="size-3.5 text-brand-300"></i>
                    {{ __('Statistik Belajar') }}
                </a>
            </div>
        </header>

        @if ($demoMode)
            <div class="mt-4 flex items-start gap-2.5 rounded-2xl border border-brand-400/25 bg-brand-500/10 px-4 py-3 text-xs leading-relaxed text-brand-100">
                <i data-lucide="sparkles" class="mt-0.5 size-4 shrink-0 text-brand-200"></i>
                <p>{{ __('Mode demo Super Admin: halaman ini menampilkan data contoh. Data contoh tidak disimpan ke database dan tidak memengaruhi data siswa.') }}</p>
            </div>
        @endif

        {{-- Navigasi tab planner --}}
        <nav aria-label="{{ __('Bagian Study Planner') }}" class="mt-5 flex flex-wrap gap-1.5 rounded-2xl border border-white/10 bg-night-800/40 p-1.5 backdrop-blur-xl">
            @foreach ($tabs as $item)
                <a
                    href="{{ route('study-planner', ['tab' => $item['key']]) }}"
                    @if ($item['key'] === 'aktivitas') aria-current="page" @endif
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border px-3 py-2.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:text-sm {{ $item['key'] === 'aktivitas' ? 'border-brand-400/30 bg-brand-500/20 text-brand-100' : 'border-transparent text-muted hover:bg-white/5 hover:text-ink' }}"
                >
                    <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                    <span>{{ __($item['label']) }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Ringkasan aktivitas --}}
        <section aria-label="{{ __('Ringkasan aktivitas belajar') }}" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <x-app.stat-card
                label="{{ __('Total Waktu Belajar') }}"
                :value="$formatMinutes($totalMinutes)"
                icon="hourglass"
                hint="{{ __('Akumulasi seluruh sesi fokus') }}"
                hint-icon="history"
                tone="brand"
                :badge="null"
            />

            <x-app.stat-card
                label="{{ __('Jumlah Aktivitas') }}"
                :value="$totalSessionsCount"
                unit="sesi"
                icon="timer"
                hint="{{ __('Sesi fokus yang tercatat') }}"
                hint-icon="list-checks"
                tone="sky"
                :badge="null"
            />

            <x-app.stat-card
                label="{{ __('Minggu Ini') }}"
                :value="$formatMinutes((int) $summary['weekly_minutes'])"
                icon="calendar-check"
                hint="{{ __('Total waktu belajar minggu berjalan') }}"
                hint-icon="trending-up"
                tone="emerald"
                :badge="null"
            />
        </section>

        {{-- Filter --}}
        <section aria-label="{{ __('Filter riwayat aktivitas') }}" class="mt-5 rounded-3xl border border-white/10 bg-night-800/50 p-4 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="grid size-9 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200">
                        <i data-lucide="sliders-horizontal" class="size-4"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold tracking-tight text-ink">{{ __('Filter Aktivitas') }}</h2>
                        <p class="text-xs text-muted">{{ __('Saring riwayat berdasarkan mapel dan tanggal.') }}</p>
                    </div>
                </div>

                @if ($hasActiveFilters)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-400/25 bg-brand-500/10 px-2.5 py-1 text-[0.65rem] font-semibold text-brand-200">
                        <i data-lucide="filter" class="size-3"></i>
                        {{ $activeFiltersCount }} filter aktif
                    </span>
                @endif
            </div>

            <form method="GET" action="{{ route('study-planner') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <input type="hidden" name="tab" value="aktivitas">

                <div class="lg:col-span-4">
                    <label for="filter-subject" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Mata Pelajaran') }}</label>
                    <select id="filter-subject" name="subject" class="{{ $fieldClass }}">
                        <option value="">{{ __('Semua Mapel') }}</option>
                        @foreach ($subjectOptions as $subjectName)
                            <option value="{{ $subjectName }}" @selected($filters['subject'] === $subjectName)>{{ $subjectName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="filter-from" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Dari Tanggal') }}</label>
                    <input id="filter-from" name="from" type="date" value="{{ $filters['from'] }}" class="{{ $fieldClass }} [color-scheme:dark]">
                </div>

                <div class="lg:col-span-3">
                    <label for="filter-to" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Sampai Tanggal') }}</label>
                    <input id="filter-to" name="to" type="date" value="{{ $filters['to'] }}" class="{{ $fieldClass }} [color-scheme:dark]">
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:col-span-2 lg:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
                    >
                        <i data-lucide="search" class="size-4"></i>
                        {{ __('Terapkan') }}
                    </button>
                    @if ($hasActiveFilters)
                        <a
                            href="{{ route('study-planner', ['tab' => 'aktivitas']) }}"
                            class="{{ $iconButton }} size-10"
                            aria-label="{{ __('Reset filter') }}"
                            title="{{ __('Reset filter') }}"
                        >
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <div class="mt-5 grid gap-5 lg:grid-cols-5">
            @unless ($demoMode)
                {{-- Focus Timer --}}
                <section class="min-w-0 rounded-3xl border border-brand-400/25 bg-linear-to-br from-brand-700/25 via-night-800/70 to-night-900/80 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 lg:col-span-2">
                    <div class="flex items-center gap-2.5">
                        <span class="grid size-10 place-items-center rounded-xl border border-brand-400/25 bg-brand-500/15 text-brand-200">
                            <i data-lucide="timer" class="size-5"></i>
                        </span>
                        <div>
                            <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Focus Timer') }}</h2>
                            <p class="text-xs text-muted">{{ __('Mulai belajar dan selesaikan sesi.') }}</p>
                        </div>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('study-planner.sessions.store') }}"
                        x-ref="sessionForm"
                        x-on:submit.prevent="if (payload.study_date) { $refs.sessionForm.submit() }"
                        class="mt-5 space-y-3"
                    >
                        @csrf
                        <input type="hidden" name="study_date" x-bind:value="payload.study_date">
                        <input type="hidden" name="start_time" x-bind:value="payload.start_time">
                        <input type="hidden" name="end_time" x-bind:value="payload.end_time">
                        <input type="hidden" name="duration_minutes" x-bind:value="payload.duration_minutes">

                        <div>
                            <label for="timer-subject" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Mata Pelajaran') }}</label>
                            <input
                                id="timer-subject"
                                name="study_subject"
                                type="text"
                                list="activity-subjects"
                                x-model="timer.subject"
                                :disabled="timer.running"
                                placeholder="{{ __('Contoh: Matematika') }}"
                                class="{{ $fieldClass }} disabled:opacity-60"
                            >
                        </div>

                        <div>
                            <label for="timer-notes" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Catatan Aktivitas') }}</label>
                            <textarea
                                id="timer-notes"
                                name="notes"
                                rows="2"
                                x-model="timer.notes"
                                :disabled="timer.running"
                                placeholder="{{ __('Apa yang kamu pelajari?') }}"
                                class="{{ $fieldClass }} disabled:opacity-60"
                            ></textarea>
                        </div>

                        <div x-show="! timer.running">
                            <button
                                type="button"
                                x-on:click="startTimer()"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
                            >
                                <i data-lucide="play" class="size-4"></i>
                                {{ __('Mulai Belajar') }}
                            </button>
                            <a href="{{ route('study-planner.sessions.create') }}" class="mt-2 flex items-center justify-center gap-1.5 text-[0.7rem] font-medium text-brand-200 transition hover:text-brand-100">
                                <i data-lucide="plus" class="size-3.5"></i>
                                {{ __('Catat aktivitas yang sudah selesai') }}
                            </a>
                        </div>

                        <div x-show="timer.running" x-cloak class="rounded-2xl border border-white/10 bg-night-950/40 p-4 text-center">
                            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.16em] text-muted/70">{{ __('Sedang berjalan') }}</p>
                            <p class="mt-1 text-3xl font-semibold tabular-nums tracking-tight text-white" x-text="elapsedLabel()">00:00</p>

                            <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                                <button
                                    type="button"
                                    x-on:click="finishTimer()"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-emerald-400/25 bg-emerald-400/15 px-3 py-2 text-sm font-semibold text-emerald-200 transition hover:bg-emerald-400/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400/60"
                                >
                                    <i data-lucide="square" class="size-3.5"></i>
                                    {{ __('Selesaikan Sesi') }}
                                </button>
                                <button
                                    type="button"
                                    x-on:click="cancelTimer()"
                                    class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                >
                                    {{ __('Batal') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </section>
            @endunless

            {{-- Riwayat Aktivitas --}}
            <section class="min-w-0 rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 {{ $demoMode ? 'lg:col-span-5' : 'lg:col-span-3' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                            <i data-lucide="history" class="size-4.5 shrink-0 text-brand-300"></i>
                            {{ __('Riwayat Aktivitas') }}
                        </h2>
                        <p class="mt-1 text-xs text-muted">{{ __('Sesi fokus yang tersimpan menjadi sumber data statistik.') }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-400/20 bg-brand-500/10 px-2.5 py-1 text-[0.65rem] font-semibold tabular-nums text-brand-200">
                            <i data-lucide="hourglass" class="size-3"></i>
                            {{ $formatMinutes($filteredMinutes) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.65rem] font-semibold tabular-nums text-muted">
                            <i data-lucide="list" class="size-3"></i>
                            {{ $sessionCount }} aktivitas
                        </span>
                    </div>
                </div>

                @if ($groups->isEmpty())
                    @if ($hasActiveFilters)
                        <x-app.empty-state
                            icon="search-x"
                            title="{{ __('Aktivitas tidak ditemukan') }}"
                            description="{{ __('Tidak ada sesi belajar yang cocok dengan filter yang dipilih. Coba ubah mapel atau rentang tanggal, lalu reset filter.') }}"
                        />
                        <div class="mt-4 flex justify-center">
                            <a href="{{ route('study-planner', ['tab' => 'aktivitas']) }}" class="{{ $secondaryButton }}">
                                <i data-lucide="rotate-ccw" class="size-4"></i>
                                {{ __('Reset Filter') }}
                            </a>
                        </div>
                    @else
                        <x-app.empty-state
                            icon="timer"
                            title="{{ __('Belum ada aktivitas belajar') }}"
                            description="{{ __('Mulai Focus Timer atau catat aktivitas yang sudah selesai untuk mengisi riwayat.') }}"
                        />
                    @endif
                @else
                    <div class="mt-5 space-y-5">
                        @foreach ($groups as $group)
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-2">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="grid size-7 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                            <i data-lucide="calendar" class="size-3.5"></i>
                                        </span>
                                        <p class="truncate text-xs font-semibold text-ink">{{ $group['label'] }}</p>
                                        @if ($group['date']->isToday())
                                            <span class="shrink-0 rounded-full border border-brand-400/25 bg-brand-500/10 px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] text-brand-200">{{ __('Hari Ini') }}</span>
                                        @endif
                                    </div>
                                    <p class="inline-flex items-center gap-1.5 text-[0.65rem] font-medium tabular-nums text-muted">
                                        {{ $group['sessions']->count() }} sesi
                                        <span aria-hidden="true" class="text-muted/40">·</span>
                                        {{ $formatMinutes($group['total_minutes']) }}
                                    </p>
                                </div>

                                <ul class="space-y-2.5">
                                    @foreach ($group['sessions'] as $session)
                                        @php
                                            $subjectName = $session->subject?->name ?? 'Umum';
                                            $subjectIcon = $subjectIcons[$subjectName] ?? 'book-open';
                                            $title = $session->notes ?: 'Sesi belajar '.$subjectName;
                                        @endphp
                                        <li class="group flex min-w-0 items-start gap-3 rounded-2xl border border-white/10 bg-night-900/40 p-3.5 transition hover:border-white/20 sm:gap-3.5">
                                            <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                                                <i data-lucide="{{ $subjectIcon }}" class="size-4.5"></i>
                                            </span>

                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <span class="inline-flex max-w-full items-center gap-1 rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] text-brand-200">
                                                        <span class="truncate">{{ $subjectName }}</span>
                                                    </span>
                                                    <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.62rem] font-medium tabular-nums text-muted">
                                                        <i data-lucide="timer" class="size-2.5"></i>
                                                        {{ $formatMinutes((int) $session->duration_minutes) }}
                                                    </span>
                                                </div>

                                                <p class="mt-1.5 break-words text-sm font-medium leading-snug {{ $session->notes ? 'text-ink' : 'text-muted' }}">{{ $title }}</p>

                                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[0.68rem] text-muted">
                                                    <span class="inline-flex items-center gap-1">
                                                        <i data-lucide="calendar" class="size-3 text-muted/60"></i>
                                                        {{ $session->started_at->locale(app()->getLocale())->translatedFormat('d M Y') }}
                                                    </span>
                                                    <span class="inline-flex items-center gap-1 tabular-nums">
                                                        <i data-lucide="clock" class="size-3 text-muted/60"></i>
                                                        {{ $session->startTimeLabel() }} – {{ $session->endTimeLabel() }}
                                                    </span>
                                                </div>
                                            </div>

                                            @unless ($demoMode)
                                                <button
                                                    type="button"
                                                    x-on:click="confirmDelete({{ json_encode('Aktivitas '.$session->started_at->locale(app()->getLocale())->translatedFormat('d M Y').' '.$session->startTimeLabel()) }}, {{ json_encode(route('study-planner.sessions.destroy', $session)) }})"
                                                    class="{{ $iconButton }} self-center hover:border-rose-400/30 hover:bg-rose-400/10 hover:text-rose-300"
                                                    aria-label="Hapus aktivitas {{ $session->started_at->locale(app()->getLocale())->translatedFormat('d M Y') }}"
                                                >
                                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                                </button>
                                            @endunless
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        @unless ($demoMode)
            {{-- Modal konfirmasi hapus --}}
            <div
                x-show="deleteTarget !== null"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center bg-night-950/80 p-4 backdrop-blur-sm"
            >
                <div
                    x-on:click.outside="deleteTarget = null"
                    role="alertdialog"
                    aria-modal="true"
                    aria-label="{{ __('Konfirmasi hapus') }}"
                    class="w-full max-w-sm rounded-3xl border border-white/10 bg-night-800 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.9)] sm:p-6"
                >
                    <span class="grid size-11 place-items-center rounded-xl border border-rose-400/20 bg-rose-400/10 text-rose-300">
                        <i data-lucide="trash-2" class="size-5"></i>
                    </span>

                    <h2 class="mt-4 text-base font-semibold tracking-tight text-ink">{{ __('Hapus aktivitas ini?') }}</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-muted">
                        <span x-text="deleteTarget?.title"></span> {{ __('akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.') }}
                    </p>

                    <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            x-on:click="deleteTarget = null"
                            class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            {{ __('Batal') }}
                        </button>
                        <button
                            type="button"
                            x-on:click="runDelete()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/70"
                        >
                            <i data-lucide="trash-2" class="size-4"></i>
                            {{ __('Ya, Hapus') }}
                        </button>
                    </div>
                </div>
            </div>

            <form method="POST" x-ref="deleteForm" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endunless

        <datalist id="activity-subjects">
            @foreach ($subjects as $subject)
                <option value="{{ $subject }}"></option>
            @endforeach
        </datalist>
    </div>
@endsection
