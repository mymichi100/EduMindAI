@extends('layouts.app')

@section('title', __('Study Planner'))

@php
    $formatMinutes = function (int $minutes): string {
        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0) {
            return $remaining > 0 ? "{$hours}j {$remaining}m" : "{$hours}j";
        }

        return "{$remaining}m";
    };

    $priorityStyles = [
        'high' => 'border-rose-400/20 bg-rose-400/10 text-rose-300',
        'medium' => 'border-amber-300/20 bg-amber-400/[0.08] text-amber-200',
        'low' => 'border-sky-400/20 bg-sky-400/10 text-sky-300',
    ];

    $deadlineMeta = function ($task) use ($today): array {
        if (! $task->due_date) {
            return ['label' => 'Tanpa deadline', 'class' => 'text-muted/70'];
        }

        if ($task->due_date->lt($today)) {
            $daysLate = (int) $task->due_date->diffInDays($today);

            return ['label' => 'Lewat '.$daysLate.' hari', 'class' => 'text-rose-300'];
        }

        if ($task->due_date->isToday()) {
            return ['label' => 'Deadline hari ini', 'class' => 'text-amber-200'];
        }

        if ($task->due_date->isTomorrow()) {
            return ['label' => 'Deadline besok', 'class' => 'text-sky-300'];
        }

        return ['label' => 'Deadline '.$task->due_date->locale(app()->getLocale())->translatedFormat('d M Y'), 'class' => 'text-muted'];
    };

    $goalState = function ($goal) use ($today): array {
        if ($goal->isComplete()) {
            return ['label' => 'Tercapai', 'class' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300'];
        }

        if ($goal->end_date->lt($today)) {
            return ['label' => 'Berakhir', 'class' => 'border-rose-400/20 bg-rose-400/10 text-rose-300'];
        }

        if ($goal->start_date->gt($today)) {
            return ['label' => 'Akan Datang', 'class' => 'border-sky-400/20 bg-sky-400/10 text-sky-300'];
        }

        return ['label' => 'Berjalan', 'class' => 'border-brand-400/20 bg-brand-500/10 text-brand-200'];
    };

    $typeStyles = [
        \App\Models\StudyGoal::TYPE_DURATION => 'border-brand-400/20 bg-brand-500/10 text-brand-200',
        \App\Models\StudyGoal::TYPE_TASK => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
    ];

    $tabs = [
        ['key' => 'jadwal', 'label' => 'Jadwal Belajar', 'icon' => 'calendar-days', 'count' => $monthScheduleCount],
        ['key' => 'tugas', 'label' => 'Tugas', 'icon' => 'list-checks', 'count' => $tasks->count()],
        ['key' => 'target', 'label' => 'Target Belajar', 'icon' => 'target', 'count' => $goals->count()],
        ['key' => 'aktivitas', 'label' => 'Aktivitas', 'icon' => 'timer', 'count' => $sessions->count()],
    ];

    $maxDailyMinutes = max(1, (int) $weeklyDays->max('minutes'));

    $secondaryButton = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $iconButton = 'grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $smallIconButton = 'grid size-7 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
@endphp

@section('content')
    <div
        x-data="studyPlanner({{ json_encode(['tab' => $tab]) }})"
        x-on:keydown.escape.window="detail = null; deleteTarget = null"
    >
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
            <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <span aria-current="page" class="text-brand-200">{{ __('Study Planner') }}</span>
        </nav>

        <header class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Study Planner') }}</h1>
                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                    {{ __('Atur jadwal, tugas, target, dan aktivitas belajarmu dalam satu tempat.') }}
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

        {{-- Tombol tambah utama --}}
        <section aria-label="{{ __('Aksi cepat') }}" class="mt-5 flex flex-wrap gap-2.5">
            <a
                href="{{ route('study-planner.schedules.create', ['date' => $selectedDate->toDateString()]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_18px_40px_-18px_rgba(124,58,237,0.9)] transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
            >
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Jadwal') }}
            </a>
            <a href="{{ route('study-planner.tasks.create') }}" class="{{ $secondaryButton }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Tugas') }}
            </a>
            <a href="{{ route('study-planner.goals.create') }}" class="{{ $secondaryButton }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Tambah Target') }}
            </a>
            <a href="{{ route('study-planner.sessions.create') }}" class="{{ $secondaryButton }}">
                <i data-lucide="plus" class="size-4"></i>
                {{ __('Catat Aktivitas') }}
            </a>
        </section>

        {{-- Ringkasan --}}
        <section aria-label="{{ __('Ringkasan Study Planner') }}" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-app.stat-card
                label="{{ __('Jadwal Hari Ini') }}"
                :value="$summary['today_schedules']"
                unit="jadwal"
                icon="calendar-days"
                hint="{{ __('Jadwal belajar pada hari ini') }}"
                hint-icon="clock"
                tone="brand"
                :badge="null"
            />

            <x-app.stat-card
                label="{{ __('Tugas Belum Selesai') }}"
                :value="$summary['pending_tasks']"
                unit="tugas"
                icon="list-checks"
                hint="{{ __('Termasuk tugas yang sedang dikerjakan') }}"
                hint-icon="list-checks"
                tone="amber"
                :badge="null"
            />

            <x-app.stat-card
                label="{{ __('Tugas Selesai') }}"
                :value="$summary['completed_tasks']"
                unit="tugas"
                icon="circle-check"
                hint="{{ __('Total tugas yang sudah tuntas') }}"
                hint-icon="circle-check"
                tone="emerald"
                :badge="null"
            />

            <x-app.stat-card
                label="{{ __('Target Belajar') }}"
                :value="$summary['active_goals']"
                unit="target"
                icon="target"
                hint="{{ __('Target aktif yang sedang berjalan') }}"
                hint-icon="target"
                tone="sky"
                :badge="null"
            />
        </section>

        {{-- Tab --}}
        <div role="tablist" aria-label="{{ __('Bagian Study Planner') }}" class="mt-6 flex flex-wrap gap-1.5 rounded-2xl border border-white/10 bg-night-800/40 p-1.5 backdrop-blur-xl">
            @foreach ($tabs as $item)
                <button
                    type="button"
                    role="tab"
                    x-on:click="setTab('{{ $item['key'] }}')"
                    x-bind:aria-selected="tab === '{{ $item['key'] }}' ? 'true' : 'false'"
                    x-bind:class="tab === '{{ $item['key'] }}' ? 'border-brand-400/30 bg-brand-500/20 text-brand-100' : 'border-transparent text-muted hover:bg-white/5 hover:text-ink'"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border px-3 py-2.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:text-sm"
                >
                    <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                    <span>{{ $item['label'] }}</span>
                    <span class="rounded-full bg-white/10 px-1.5 py-0.5 text-[0.6rem] font-semibold tabular-nums text-muted">{{ $item['count'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Panel: Jadwal --}}
        <div
            x-show="tab === 'jadwal'"
            role="tabpanel"
            aria-label="{{ __('Jadwal belajar') }}"
            @if ($tab !== 'jadwal') x-cloak @endif
            class="mt-5"
        >
            <div class="grid gap-5 lg:grid-cols-5">
                <section class="rounded-3xl border border-white/10 bg-night-800/50 p-4 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-5 lg:col-span-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-semibold tracking-tight text-ink">{{ $monthLabel }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ $monthScheduleCount }} jadwal pada bulan ini</p>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('study-planner', ['tab' => 'jadwal', 'month' => $previousMonth]) }}" class="{{ $iconButton }}" aria-label="{{ __('Bulan sebelumnya') }}">
                                <i data-lucide="chevron-left" class="size-4"></i>
                            </a>
                            <a
                                href="{{ route('study-planner', ['tab' => 'jadwal', 'month' => $today->format('Y-m'), 'date' => $today->toDateString()]) }}"
                                class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-[0.68rem] font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                {{ __('Hari ini') }}
                            </a>
                            <a href="{{ route('study-planner', ['tab' => 'jadwal', 'month' => $nextMonth]) }}" class="{{ $iconButton }}" aria-label="{{ __('Bulan berikutnya') }}">
                                <i data-lucide="chevron-right" class="size-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-7 gap-1 text-center text-[0.6rem] font-semibold uppercase tracking-[0.08em] text-muted/60">
                        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
                            <span class="py-1">{{ $dayName }}</span>
                        @endforeach
                    </div>

                    <div class="space-y-1">
                        @foreach ($calendarWeeks as $week)
                            <div class="grid grid-cols-7 gap-1">
                                @foreach ($week as $day)
                                    @php
                                        $dayClass = $day['is_selected']
                                            ? 'border-brand-400/60 bg-brand-500/20 text-white'
                                            : ($day['is_today']
                                                ? 'border-brand-400/30 bg-brand-500/10 text-brand-100'
                                                : 'border-white/5 bg-white/[0.02] text-muted hover:border-white/15 hover:bg-white/[0.05] hover:text-ink');
                                    @endphp

                                    <a
                                        href="{{ $day['link'] }}"
                                        @if ($day['is_selected']) aria-current="date" @endif
                                        class="relative flex h-14 flex-col items-center justify-center rounded-xl border text-xs font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:h-16 {{ $dayClass }} {{ $day['in_month'] ? '' : 'opacity-40' }}"
                                    >
                                        <span class="tabular-nums">{{ $day['day'] }}</span>

                                        @if ($day['count'] > 0)
                                            <span class="mt-1 flex items-center gap-0.5">
                                                @for ($dot = 0; $dot < min(3, $day['count']); $dot++)
                                                    <span aria-hidden="true" class="size-1 rounded-full {{ $day['is_selected'] ? 'bg-white' : 'bg-brand-300' }}"></span>
                                                @endfor
                                            </span>
                                            <span class="sr-only">{{ $day['count'] }} jadwal</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl lg:col-span-2">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Jadwal Tanggal') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ $selectedDate->locale(app()->getLocale())->translatedFormat('l, d F Y') }}</p>
                        </div>

                        <a href="{{ route('study-planner.schedules.create', ['date' => $selectedDate->toDateString()]) }}" class="{{ $iconButton }}" aria-label="{{ __('Tambah jadwal pada tanggal ini') }}">
                            <i data-lucide="plus" class="size-4"></i>
                        </a>
                    </div>

                    @if ($daySchedules->isEmpty())
                        <x-app.empty-state
                            icon="calendar-days"
                            title="{{ __('Belum ada jadwal') }}"
                            description="{{ __('Tambahkan jadwal belajar untuk tanggal ini agar harimu lebih terarah.') }}"
                        />
                    @else
                        <ol class="mt-4 space-y-3">
                            @foreach ($daySchedules as $schedule)
                                <li class="rounded-2xl border border-white/5 bg-white/[0.03] p-3.5 transition hover:border-white/15">
                                    <div class="flex gap-3">
                                        <div class="flex w-[4.25rem] shrink-0 flex-col items-center justify-center rounded-xl border border-white/5 bg-night-950/40 px-2 py-2 text-center">
                                            <span class="text-sm font-semibold tabular-nums text-ink">{{ $schedule->startTimeLabel() }}</span>
                                            <span class="mt-0.5 text-[0.62rem] tabular-nums text-muted">{{ $schedule->endTimeLabel() }}</span>
                                            <span class="mt-1 rounded-full bg-white/5 px-1.5 py-0.5 text-[0.56rem] font-medium tabular-nums text-muted/80">
                                                {{ $schedule->durationMinutes() }}m
                                            </span>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <span class="inline-flex max-w-full items-center gap-1 rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] text-brand-200">
                                                <i data-lucide="book-open" class="size-2.5 shrink-0"></i>
                                                <span class="truncate">{{ $schedule->subject?->name ?? 'Umum' }}</span>
                                            </span>

                                            <h3 class="mt-1.5 truncate text-sm font-semibold text-ink">{{ $schedule->title }}</h3>

                                            @if ($schedule->description)
                                                <p class="mt-0.5 line-clamp-2 text-[0.7rem] leading-relaxed text-muted">{{ $schedule->description }}</p>
                                            @endif

                                            <div class="mt-2 flex items-center gap-1">
                                                <button
                                                    type="button"
                                                    x-on:click="detail = {{ json_encode($scheduleDetails[$schedule->id]) }}"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-[0.65rem] font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                                >
                                                    <i data-lucide="eye" class="size-3"></i>
                                                    {{ __('Detail') }}
                                                </button>
                                                <a
                                                    href="{{ route('study-planner.schedules.edit', $schedule) }}"
                                                    class="{{ $smallIconButton }}"
                                                    aria-label="Edit jadwal {{ $schedule->title }}"
                                                >
                                                    <i data-lucide="pencil" class="size-3.5"></i>
                                                </a>
                                                <button
                                                    type="button"
                                                    x-on:click="confirmDelete({{ json_encode('Jadwal "'.$schedule->title.'"') }}, {{ json_encode(route('study-planner.schedules.destroy', $schedule)) }})"
                                                    class="{{ $smallIconButton }} hover:border-rose-400/30 hover:bg-rose-400/10 hover:text-rose-300"
                                                    aria-label="Hapus jadwal {{ $schedule->title }}"
                                                >
                                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            </div>

            <section class="mt-5 grid gap-5 rounded-3xl border border-brand-400/20 bg-linear-to-br from-brand-700/20 via-night-800/70 to-night-900/80 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 lg:grid-cols-2 lg:items-center">
                <div>
                    <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="chart-column" class="size-4.5 text-brand-300"></i>
                        {{ __('Progress Mingguan') }}
                    </h2>
                    <p class="mt-1 text-xs text-muted">{{ __('Waktu belajar dibandingkan jadwal minggu ini.') }}</p>

                    <div class="mt-4 flex items-end justify-between gap-3">
                        <p class="text-4xl font-semibold tracking-tight text-white tabular-nums">
                            {{ $summary['weekly_progress'] }}<span class="ml-0.5 text-xl font-medium text-brand-200">%</span>
                        </p>
                        <p class="text-right text-xs leading-relaxed text-muted">
                            @if ($summary['weekly_scheduled_minutes'] > 0)
                                {{ $formatMinutes($summary['weekly_minutes']) }} dari {{ $formatMinutes($summary['weekly_scheduled_minutes']) }} jadwal
                            @else
                                Belum ada jadwal minggu ini
                            @endif
                        </p>
                    </div>

                    <div
                        role="progressbar"
                        aria-label="{{ __('Progress waktu belajar minggu ini') }}"
                        aria-valuenow="{{ $summary['weekly_progress'] }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        class="mt-3 h-2 overflow-hidden rounded-full bg-white/10"
                    >
                        <div class="h-full rounded-full bg-linear-to-r from-brand-300 via-brand-400 to-brand-600 transition-[width] duration-500" style="width: {{ $summary['weekly_progress'] }}%"></div>
                    </div>
                </div>

                <div role="img" aria-label="{{ __('Durasi belajar harian selama minggu ini') }}">
                    <div class="grid grid-cols-7 items-end gap-1.5">
                        @foreach ($weeklyDays as $day)
                            @php
                                $barHeight = $day['minutes'] > 0
                                    ? max(8, (int) round(($day['minutes'] / $maxDailyMinutes) * 100))
                                    : 3;
                            @endphp

                            <div class="flex min-w-0 flex-col items-center gap-2">
                                <div class="flex h-20 w-full items-end rounded-lg bg-white/[0.03] p-1">
                                    <div
                                        class="w-full rounded-md transition-all duration-500 {{ $day['is_today'] ? 'bg-linear-to-t from-brand-600 to-brand-300' : 'bg-brand-500/35' }}"
                                        style="height: {{ $barHeight }}%"
                                        title="{{ $day['label'] }}: {{ $day['minutes'] }} menit"
                                    ></div>
                                </div>
                                <span class="text-[0.6rem] font-medium uppercase tracking-[0.08em] {{ $day['is_today'] ? 'text-brand-200' : 'text-muted/60' }}">
                                    {{ $day['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        {{-- Panel: Tugas --}}
        <div
            x-show="tab === 'tugas'"
            role="tabpanel"
            aria-label="{{ __('Manajemen tugas') }}"
            @if ($tab !== 'tugas') x-cloak @endif
            class="mt-5"
        >
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($taskColumns as $column)
                    @php
                        $columnTasks = $tasksByStatus[$column['status']];
                        $toneTile = match ($column['tone']) {
                            'emerald' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
                            'amber' => 'border-amber-300/20 bg-amber-400/[0.08] text-amber-200',
                            default => 'border-sky-400/20 bg-sky-400/10 text-sky-300',
                        };
                    @endphp

                    <section class="flex flex-col rounded-3xl border border-white/10 bg-night-800/40 p-4 backdrop-blur-xl sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="grid size-9 place-items-center rounded-xl border {{ $toneTile }}">
                                    <i data-lucide="{{ $column['icon'] }}" class="size-4"></i>
                                </span>
                                <div>
                                    <h2 class="text-sm font-semibold tracking-tight text-ink">{{ $column['label'] }}</h2>
                                    <p class="text-[0.65rem] text-muted">{{ $columnTasks->count() }} tugas</p>
                                </div>
                            </div>
                        </div>

                        @if ($columnTasks->isEmpty())
                            <div class="mt-4 rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-6 text-center">
                                <p class="text-xs text-muted/70">{{ __('Belum ada tugas di kolom ini.') }}</p>
                            </div>
                        @else
                            <ul class="mt-4 space-y-3">
                                @foreach ($columnTasks as $task)
                                    @php
                                        $deadline = $deadlineMeta($task);
                                        $priorityClass = $priorityStyles[$task->priority] ?? $priorityStyles['medium'];
                                    @endphp

                                    <li class="rounded-2xl border border-white/5 bg-white/[0.03] p-3.5 transition hover:border-white/15">
                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <h3 class="min-w-0 flex-1 text-sm font-semibold leading-snug text-ink {{ $task->isDone() ? 'line-through decoration-white/30' : '' }}">
                                                {{ $task->title }}
                                            </h3>
                                            <span class="shrink-0 rounded-full border px-2 py-0.5 text-[0.56rem] font-semibold uppercase tracking-[0.1em] {{ $priorityClass }}">
                                                {{ $task->priorityLabel() }}
                                            </span>
                                        </div>

                                        <div class="mt-1.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[0.66rem] text-muted">
                                            <span class="inline-flex min-w-0 items-center gap-1">
                                                <i data-lucide="book-open" class="size-3 shrink-0 text-muted/60"></i>
                                                <span class="truncate">{{ $task->subject?->name ?? 'Umum' }}</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1 {{ $deadline['class'] }}">
                                                <i data-lucide="calendar-days" class="size-3 shrink-0"></i>
                                                {{ $deadline['label'] }}
                                            </span>
                                        </div>

                                        @if ($task->assigned_date)
                                            <p class="mt-1 text-[0.62rem] text-muted/60">
                                                Diberikan {{ $task->assigned_date->locale(app()->getLocale())->translatedFormat('d M Y') }}
                                            </p>
                                        @endif

                                        @if ($task->description)
                                            <p class="mt-1.5 line-clamp-2 text-[0.68rem] leading-relaxed text-muted">{{ $task->description }}</p>
                                        @endif

                                        <div class="mt-2.5 flex flex-wrap items-center gap-1 border-t border-white/5 pt-2.5">
                                            @if ($task->status !== \App\Models\StudyTask::STATUS_DONE)
                                                <form method="POST" action="{{ route('study-planner.tasks.status', $task) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ \App\Models\StudyTask::STATUS_DONE }}">
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-400/20 bg-emerald-400/10 px-2 py-1 text-[0.64rem] font-medium text-emerald-300 transition hover:bg-emerald-400/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400/50"
                                                    >
                                                        <i data-lucide="check" class="size-3"></i>
                                                        {{ __('Tandai Selesai') }}
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('study-planner.tasks.status', $task) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ \App\Models\StudyTask::STATUS_TODO }}">
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-[0.64rem] font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                                    >
                                                        <i data-lucide="square" class="size-3"></i>
                                                        {{ __('Buka Lagi') }}
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($task->status === \App\Models\StudyTask::STATUS_TODO)
                                                <form method="POST" action="{{ route('study-planner.tasks.status', $task) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ \App\Models\StudyTask::STATUS_IN_PROGRESS }}">
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-[0.64rem] font-medium text-muted transition hover:border-amber-300/30 hover:text-amber-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400/50"
                                                    >
                                                        <i data-lucide="play" class="size-3"></i>
                                                        {{ __('Mulai') }}
                                                    </button>
                                                </form>
                                            @endif

                                            <a
                                                href="{{ route('study-planner.tasks.edit', $task) }}"
                                                class="{{ $smallIconButton }} ml-auto"
                                                aria-label="Edit tugas {{ $task->title }}"
                                            >
                                                <i data-lucide="pencil" class="size-3.5"></i>
                                            </a>

                                            <button
                                                type="button"
                                                x-on:click="confirmDelete({{ json_encode('Tugas "'.$task->title.'"') }}, {{ json_encode(route('study-planner.tasks.destroy', $task)) }})"
                                                class="{{ $smallIconButton }} hover:border-rose-400/30 hover:bg-rose-400/10 hover:text-rose-300"
                                                aria-label="Hapus tugas {{ $task->title }}"
                                            >
                                                <i data-lucide="trash-2" class="size-3.5"></i>
                                            </button>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ route('study-planner.tasks.create') }}" class="mt-auto inline-flex items-center justify-center gap-1.5 pt-4 text-[0.7rem] font-medium text-brand-200 transition hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                            <i data-lucide="plus" class="size-3.5"></i>
                            {{ __('Tambah tugas') }}
                        </a>
                    </section>
                @endforeach
            </div>
        </div>

        {{-- Panel: Target --}}
        <div
            x-show="tab === 'target'"
            role="tabpanel"
            aria-label="{{ __('Target belajar') }}"
            @if ($tab !== 'target') x-cloak @endif
            class="mt-5"
        >
            <div class="flex flex-wrap items-start justify-between gap-3 rounded-3xl border border-white/10 bg-night-800/40 p-5 backdrop-blur-xl">
                <div>
                    <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Target Belajar') }}</h2>
                    <p class="mt-1 max-w-2xl text-xs leading-relaxed text-muted">
                        {{ __('Progres dihitung otomatis dari durasi sesi belajar atau tugas yang selesai pada periode target.') }}
                    </p>
                </div>

                <a href="{{ route('study-planner.goals.create') }}" class="{{ $secondaryButton }}">
                    <i data-lucide="plus" class="size-4"></i>
                    {{ __('Tambah Target') }}
                </a>
            </div>

            @if ($goals->isEmpty())
                <div class="mt-5">
                    <x-app.empty-state
                        icon="target"
                        title="{{ __('Belum ada target belajar') }}"
                        description="{{ __('Tentukan target durasi belajar atau jumlah tugas agar progresmu terukur.') }}"
                    />
                </div>
            @else
                <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($goals as $goal)
                        @php
                            $progress = $goal->progressPercentage();
                            $state = $goalState($goal);
                            $typeClass = $typeStyles[$goal->type] ?? $typeStyles[\App\Models\StudyGoal::TYPE_DURATION];
                        @endphp

                        <article class="flex flex-col rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] {{ $typeClass }}">
                                    {{ $goal->typeLabel() }}
                                </span>
                                <span class="rounded-full border px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] {{ $state['class'] }}">
                                    {{ $state['label'] }}
                                </span>
                            </div>

                            <h3 class="mt-3 text-base font-semibold tracking-tight text-ink">{{ $goal->title }}</h3>

                            <p class="mt-1 flex items-center gap-1.5 text-[0.7rem] text-muted">
                                <i data-lucide="book-open" class="size-3.5 shrink-0 text-muted/60"></i>
                                <span class="truncate">{{ $goal->subject?->name ?? 'Semua mata pelajaran' }}</span>
                            </p>

                            @if ($goal->description)
                                <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-muted">{{ $goal->description }}</p>
                            @endif

                            <div class="mt-4">
                                <div class="flex items-end justify-between gap-2">
                                    <p class="text-2xl font-semibold tracking-tight text-white tabular-nums">
                                        {{ $progress }}<span class="text-sm font-medium text-brand-200">%</span>
                                    </p>
                                    <p class="text-[0.7rem] text-muted tabular-nums">
                                        {{ number_format($goal->current_value, 0, ',', '.') }} / {{ number_format($goal->target_value, 0, ',', '.') }} {{ $goal->unitForType() }}
                                    </p>
                                </div>

                                <div
                                    role="progressbar"
                                    aria-label="Progress target {{ $goal->title }}"
                                    aria-valuenow="{{ $progress }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    class="mt-2 h-2 overflow-hidden rounded-full bg-white/10"
                                >
                                    <div class="h-full rounded-full bg-linear-to-r from-brand-300 via-brand-400 to-brand-600 transition-[width] duration-500" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>

                            <dl class="mt-4 space-y-1.5 border-t border-white/5 pt-3 text-[0.68rem] text-muted">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="inline-flex items-center gap-1.5">
                                        <i data-lucide="filter" class="size-3.5 text-muted/60"></i>
                                        {{ __('Periode') }}
                                    </dt>
                                    <dd class="font-medium text-ink">{{ $goal->periodLabel() }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="inline-flex items-center gap-1.5">
                                        <i data-lucide="calendar-days" class="size-3.5 text-muted/60"></i>
                                        {{ __('Rentang') }}
                                    </dt>
                                    <dd class="font-medium text-ink">
                                        {{ $goal->start_date->locale(app()->getLocale())->translatedFormat('d M') }} – {{ $goal->end_date->locale(app()->getLocale())->translatedFormat('d M Y') }}
                                    </dd>
                                </div>
                            </dl>

                            <div class="mt-auto flex items-center justify-end gap-1 pt-4">
                                <a
                                    href="{{ route('study-planner.goals.edit', $goal) }}"
                                    class="{{ $iconButton }}"
                                    aria-label="Edit target {{ $goal->title }}"
                                >
                                    <i data-lucide="pencil" class="size-3.5"></i>
                                </a>
                                <button
                                    type="button"
                                    x-on:click="confirmDelete({{ json_encode('Target "'.$goal->title.'"') }}, {{ json_encode(route('study-planner.goals.destroy', $goal)) }})"
                                    class="{{ $iconButton }} hover:border-rose-400/30 hover:bg-rose-400/10 hover:text-rose-300"
                                    aria-label="Hapus target {{ $goal->title }}"
                                >
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Panel: Aktivitas --}}
        <div
            x-show="tab === 'aktivitas'"
            role="tabpanel"
            aria-label="{{ __('Aktivitas belajar') }}"
            @if ($tab !== 'aktivitas') x-cloak @endif
            class="mt-5"
        >
            <div class="grid gap-5 lg:grid-cols-5">
                <section class="rounded-3xl border border-brand-400/25 bg-linear-to-br from-brand-700/25 via-night-800/70 to-night-900/80 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 lg:col-span-2">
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
                                list="planner-subjects"
                                x-model="timer.subject"
                                :disabled="timer.running"
                                placeholder="{{ __('Contoh: Matematika') }}"
                                class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30 disabled:opacity-60"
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
                                class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30 disabled:opacity-60"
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

                <section class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 lg:col-span-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                                <i data-lucide="history" class="size-4.5 text-brand-300"></i>
                                {{ __('Riwayat Aktivitas') }}
                            </h2>
                            <p class="mt-1 text-xs text-muted">{{ __('Sesi fokus yang tersimpan menjadi sumber data statistik.') }}</p>
                        </div>

                        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                            {{ $formatMinutes($summary['total_minutes']) }} total
                        </span>
                    </div>

                    @if ($sessions->isEmpty())
                        <x-app.empty-state
                            icon="timer"
                            title="{{ __('Belum ada aktivitas belajar') }}"
                            description="{{ __('Mulai Focus Timer atau catat aktivitas yang sudah selesai untuk mengisi riwayat.') }}"
                        />
                    @else
                        <ul class="mt-4 divide-y divide-white/5">
                            @foreach ($sessions as $session)
                                <li class="flex gap-3 py-3.5 first:pt-0">
                                    <div class="flex w-[4rem] shrink-0 flex-col items-center justify-center rounded-xl border border-white/5 bg-night-950/40 px-2 py-2 text-center">
                                        <span class="text-[0.62rem] font-medium uppercase tracking-[0.08em] text-muted/70">{{ $session->started_at->locale(app()->getLocale())->translatedFormat('d M') }}</span>
                                        <span class="mt-0.5 text-sm font-semibold tabular-nums text-ink">{{ $session->startTimeLabel() }}</span>
                                        <span class="mt-0.5 text-[0.6rem] tabular-nums text-muted">{{ $session->endTimeLabel() }}</span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex max-w-full items-center gap-1 rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] text-brand-200">
                                                <i data-lucide="book-open" class="size-2.5 shrink-0"></i>
                                                <span class="truncate">{{ $session->subject?->name ?? 'Umum' }}</span>
                                            </span>
                                            <span class="text-[0.65rem] font-medium tabular-nums text-muted">{{ $formatMinutes($session->duration_minutes) }}</span>
                                        </div>

                                        <p class="mt-1 text-xs leading-relaxed {{ $session->notes ? 'text-muted' : 'text-muted/50 italic' }}">
                                            {{ $session->notes ?: 'Tanpa catatan.' }}
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        x-on:click="confirmDelete({{ json_encode('Aktivitas '.$session->started_at->locale(app()->getLocale())->translatedFormat('d M Y').' '.$session->startTimeLabel()) }}, {{ json_encode(route('study-planner.sessions.destroy', $session)) }})"
                                        class="{{ $iconButton }} shrink-0 self-center hover:border-rose-400/30 hover:bg-rose-400/10 hover:text-rose-300"
                                        aria-label="Hapus aktivitas {{ $session->started_at->locale(app()->getLocale())->translatedFormat('d M Y') }}"
                                    >
                                        <i data-lucide="trash-2" class="size-3.5"></i>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </div>

        {{-- Modal detail jadwal --}}
        <div
            x-show="detail !== null"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-end justify-center bg-night-950/80 p-4 backdrop-blur-sm sm:items-center"
        >
            <div
                x-on:click.outside="detail = null"
                role="dialog"
                aria-modal="true"
                aria-label="{{ __('Detail jadwal belajar') }}"
                class="w-full max-w-lg rounded-3xl border border-white/10 bg-night-800 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.9)] sm:p-6"
            >
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-300">{{ __('Detail Jadwal') }}</p>
                        <h2 class="mt-1 text-lg font-semibold tracking-tight text-ink" x-text="detail?.title"></h2>
                    </div>
                    <button type="button" x-on:click="detail = null" class="{{ $iconButton }}" aria-label="{{ __('Tutup detail') }}">
                        <i data-lucide="x" class="size-4"></i>
                    </button>
                </div>

                <dl class="mt-5 space-y-2.5 border-y border-white/5 py-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="inline-flex items-center gap-2 text-xs text-muted"><i data-lucide="book-open" class="size-4 text-muted/60"></i>{{ __('Mata Pelajaran') }}</dt>
                        <dd class="font-medium text-ink" x-text="detail?.subject"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="inline-flex items-center gap-2 text-xs text-muted"><i data-lucide="calendar-days" class="size-4 text-muted/60"></i>{{ __('Tanggal') }}</dt>
                        <dd class="text-right font-medium text-ink" x-text="detail?.date"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="inline-flex items-center gap-2 text-xs text-muted"><i data-lucide="clock" class="size-4 text-muted/60"></i>{{ __('Waktu') }}</dt>
                        <dd class="font-medium text-ink" x-text="detail?.time"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="inline-flex items-center gap-2 text-xs text-muted"><i data-lucide="timer" class="size-4 text-muted/60"></i>{{ __('Durasi') }}</dt>
                        <dd class="font-medium text-ink" x-text="detail?.duration"></dd>
                    </div>
                </dl>

                <div class="mt-4">
                    <p class="text-xs font-medium text-muted">{{ __('Catatan') }}</p>
                    <p class="mt-1.5 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 text-xs leading-relaxed text-muted" x-text="detail?.description"></p>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-end gap-2">
                    <button
                        type="button"
                        x-on:click="confirmDelete(detail.title, detail.delete); detail = null"
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-400/20 bg-rose-400/10 px-3.5 py-2 text-sm font-medium text-rose-300 transition hover:bg-rose-400/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/50"
                    >
                        <i data-lucide="trash-2" class="size-4"></i>
                        {{ __('Hapus') }}
                    </button>
                    <a
                        x-bind:href="detail?.edit"
                        class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-3.5 py-2 text-sm font-semibold text-white transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
                    >
                        <i data-lucide="pencil" class="size-4"></i>
                        {{ __('Edit Jadwal') }}
                    </a>
                </div>
            </div>
        </div>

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

                <h2 class="mt-4 text-base font-semibold tracking-tight text-ink">{{ __('Hapus data ini?') }}</h2>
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

        <datalist id="planner-subjects">
            @foreach ($subjects as $subject)
                <option value="{{ $subject }}"></option>
            @endforeach
        </datalist>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('studyPlanner', (options) => ({
                tab: options.tab,
                detail: null,
                deleteTarget: null,
                startedAt: null,
                intervalId: null,
                timer: { running: false, elapsed: 0, subject: '', notes: '' },
                payload: { study_date: '', start_time: '', end_time: '', duration_minutes: '' },

                pad(value) {
                    return String(value).padStart(2, '0');
                },
                localDate(date) {
                    return date.getFullYear() + '-' + this.pad(date.getMonth() + 1) + '-' + this.pad(date.getDate());
                },
                localTime(date) {
                    return this.pad(date.getHours()) + ':' + this.pad(date.getMinutes());
                },
                elapsedLabel() {
                    const hours = Math.floor(this.timer.elapsed / 3600);
                    const minutes = Math.floor((this.timer.elapsed % 3600) / 60);
                    const seconds = this.timer.elapsed % 60;

                    return (hours > 0 ? hours + 'j ' : '') + this.pad(minutes) + ':' + this.pad(seconds);
                },
                startTimer() {
                    this.startedAt = new Date();
                    this.timer.elapsed = 0;
                    this.timer.running = true;

                    clearInterval(this.intervalId);
                    this.intervalId = setInterval(() => {
                        this.timer.elapsed = Math.floor((Date.now() - this.startedAt.getTime()) / 1000);
                    }, 1000);
                },
                cancelTimer() {
                    clearInterval(this.intervalId);
                    this.timer.running = false;
                    this.timer.elapsed = 0;
                    this.startedAt = null;
                },
                finishTimer() {
                    if (! this.startedAt) {
                        return;
                    }

                    clearInterval(this.intervalId);

                    const minutes = Math.max(1, Math.round(this.timer.elapsed / 60));
                    const start = this.startedAt;
                    const end = new Date(start.getTime() + minutes * 60000);

                    this.payload = {
                        study_date: this.localDate(start),
                        start_time: this.localTime(start),
                        end_time: this.localTime(end),
                        duration_minutes: minutes,
                    };
                    this.timer.running = false;

                    this.$nextTick(() => this.$refs.sessionForm.submit());
                },
                setTab(value) {
                    this.tab = value;

                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', value);
                    window.history.replaceState({}, '', url);
                },
                confirmDelete(title, action) {
                    this.deleteTarget = { title, action };
                },
                runDelete() {
                    this.$refs.deleteForm.action = this.deleteTarget.action;
                    this.$refs.deleteForm.submit();
                },
            }));
        });
    </script>
@endsection
