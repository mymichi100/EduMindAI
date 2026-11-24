@extends('layouts.app')

@section('title', 'Study Planner')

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

    $priorityBars = [
        'high' => 'bg-rose-400/70',
        'medium' => 'bg-amber-300/70',
        'low' => 'bg-sky-400/70',
    ];

    $maxDailyMinutes = max(1, (int) $weeklyDays->max('minutes'));
@endphp

@section('content')
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">Dashboard</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">Study Planner</span>
    </nav>

    <header class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">Study Planner</h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                Pantau jadwal, tugas, target, dan waktu belajarmu dalam satu ringkasan.
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-muted">
            <i data-lucide="calendar-days" class="size-3.5 text-brand-300"></i>
            {{ $today->locale('id')->translatedFormat('l, d F Y') }}
        </span>
    </header>

    {{-- Ringkasan --}}
    <section aria-label="Ringkasan Study Planner" class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-app.stat-card
            label="Jadwal Hari Ini"
            :value="$summary['today_schedules']"
            unit="jadwal"
            icon="calendar-days"
            hint="Jadwal belajar pada hari ini"
            hint-icon="clock"
            tone="brand"
            badge="Hari Ini"
        />

        <x-app.stat-card
            label="Tugas Belum Selesai"
            :value="$summary['pending_tasks']"
            unit="tugas"
            icon="list-checks"
            hint="Termasuk tugas yang sedang dikerjakan"
            hint-icon="list-checks"
            tone="amber"
            badge=""
        />

        <x-app.stat-card
            label="Tugas Selesai"
            :value="$summary['completed_tasks']"
            unit="tugas"
            icon="circle-check"
            hint="Total tugas yang sudah tuntas"
            hint-icon="circle-check"
            tone="emerald"
            badge=""
        />

        <x-app.stat-card
            label="Target Belajar"
            :value="$summary['active_goals']"
            unit="target"
            icon="target"
            hint="Target aktif yang sedang berjalan"
            hint-icon="target"
            tone="sky"
            badge=""
        />
    </section>

    {{-- Jadwal hari ini dan progress mingguan --}}
    <section aria-label="Jadwal dan progress belajar" class="mt-6 grid gap-5 lg:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                        <i data-lucide="calendar-days" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold tracking-tight text-ink">Jadwal Hari Ini</h2>
                        <p class="mt-0.5 text-xs text-muted">
                            {{ $today->locale('id')->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                    {{ $summary['today_schedules'] }} jadwal
                </span>
            </div>

            @if ($todaySchedules->isEmpty())
                <x-app.empty-state
                    icon="calendar-days"
                    title="Belum ada jadwal hari ini"
                    description="Jadwal belajar yang kamu tambahkan akan muncul di sini."
                />
            @else
                <ol class="mt-5 space-y-3">
                    @foreach ($todaySchedules as $schedule)
                        <li class="group flex gap-4 rounded-2xl border border-white/5 bg-white/[0.03] p-4 transition duration-200 hover:border-white/15 hover:bg-white/[0.05]">
                            <div class="flex w-[4.5rem] shrink-0 flex-col items-center justify-center rounded-xl border border-white/5 bg-night-950/40 px-2 py-2.5 text-center">
                                <span class="text-sm font-semibold tabular-nums text-ink">{{ $schedule->startTimeLabel() }}</span>
                                <span class="mt-0.5 text-[0.65rem] tabular-nums text-muted">{{ $schedule->endTimeLabel() }}</span>
                                <span class="mt-1.5 rounded-full bg-white/5 px-1.5 py-0.5 text-[0.58rem] font-medium tabular-nums text-muted/80">
                                    {{ $schedule->durationMinutes() }}m
                                </span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex max-w-full items-center gap-1 rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-brand-200">
                                        <i data-lucide="book-open" class="size-3 shrink-0"></i>
                                        <span class="truncate">{{ $schedule->subject?->name ?? 'Umum' }}</span>
                                    </span>
                                </div>

                                <h3 class="mt-2 truncate text-sm font-semibold text-ink sm:text-[0.95rem]">{{ $schedule->title }}</h3>

                                @if ($schedule->description)
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-muted">{{ $schedule->description }}</p>
                                @endif
                            </div>

                            <span aria-hidden="true" class="hidden size-9 shrink-0 place-items-center self-center rounded-xl border border-white/5 bg-white/[0.03] text-muted/50 transition group-hover:text-brand-200 sm:grid">
                                <i data-lucide="clock" class="size-4"></i>
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <div class="relative overflow-hidden rounded-3xl border border-brand-400/20 bg-linear-to-br from-brand-700/25 via-night-800/70 to-night-900/80 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
            <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-16 size-52 rounded-full bg-brand-500/20 blur-[70px]"></div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-10 top-0 h-px bg-linear-to-r from-transparent via-brand-300/50 to-transparent"></div>

            <div class="relative">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                            <i data-lucide="chart-column" class="size-4.5 text-brand-300"></i>
                            Progress Mingguan
                        </h2>
                        <p class="mt-1 text-xs text-muted">Waktu belajar dibanding jadwal minggu ini.</p>
                    </div>
                </div>

                <div class="mt-6 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-4xl font-semibold tracking-tight text-white tabular-nums">
                            {{ $summary['weekly_progress'] }}<span class="ml-0.5 text-xl font-medium text-brand-200">%</span>
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-muted">
                            @if ($summary['weekly_scheduled_minutes'] > 0)
                                {{ $formatMinutes($summary['weekly_minutes']) }} dari {{ $formatMinutes($summary['weekly_scheduled_minutes']) }} jadwal
                            @else
                                Belum ada jadwal untuk minggu ini
                            @endif
                        </p>
                    </div>

                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl border border-white/10 bg-white/5 text-brand-200">
                        <i data-lucide="clock" class="size-5"></i>
                    </span>
                </div>

                <div
                    role="progressbar"
                    aria-label="Progress waktu belajar minggu ini"
                    aria-valuenow="{{ $summary['weekly_progress'] }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    class="mt-4 h-2 overflow-hidden rounded-full bg-white/10"
                >
                    <div class="h-full rounded-full bg-linear-to-r from-brand-300 via-brand-400 to-brand-600 transition-[width] duration-500" style="width: {{ $summary['weekly_progress'] }}%"></div>
                </div>

                <div class="mt-6" role="img" aria-label="Durasi belajar harian selama minggu ini">
                    <div class="grid grid-cols-7 items-end gap-1.5">
                        @foreach ($weeklyDays as $day)
                            @php
                                $barHeight = $day['minutes'] > 0
                                    ? max(8, (int) round(($day['minutes'] / $maxDailyMinutes) * 100))
                                    : 3;
                            @endphp

                            <div class="flex min-w-0 flex-col items-center gap-2">
                                <div class="flex h-24 w-full items-end rounded-lg bg-white/[0.03] p-1">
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

                <dl class="mt-5 space-y-2.5 border-t border-white/5 pt-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="flex items-center gap-2 text-xs text-muted">
                            <i data-lucide="clock" class="size-4 text-muted/60"></i>
                            Total waktu belajar
                        </dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $formatMinutes($summary['total_minutes']) }}</dd>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <dt class="flex items-center gap-2 text-xs text-muted">
                            <i data-lucide="calendar-days" class="size-4 text-muted/60"></i>
                            Minggu ini
                        </dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $formatMinutes($summary['weekly_minutes']) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Tugas terdekat dan target belajar --}}
    <section aria-label="Tugas dan target belajar" class="mt-6 grid gap-5 lg:grid-cols-2">
        <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-amber-300/20 bg-amber-400/[0.08] text-amber-200">
                        <i data-lucide="list-checks" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold tracking-tight text-ink">Tugas Terdekat</h2>
                        <p class="mt-0.5 text-xs text-muted">Diurutkan berdasarkan deadline dan prioritas.</p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                    {{ $summary['pending_tasks'] }} aktif
                </span>
            </div>

            @if ($upcomingTasks->isEmpty())
                <x-app.empty-state
                    icon="list-checks"
                    title="Belum ada tugas aktif"
                    description="Tugas yang belum selesai akan tampil di sini."
                />
            @else
                <ul class="mt-5 divide-y divide-white/5">
                    @foreach ($upcomingTasks as $task)
                        @php
                            $priorityClass = $priorityStyles[$task->priority] ?? $priorityStyles['medium'];
                            $priorityBar = $priorityBars[$task->priority] ?? $priorityBars['medium'];
                            $deadlineLabel = 'Tanpa deadline';
                            $deadlineTone = 'text-muted/70';

                            if ($task->due_date) {
                                if ($task->due_date->lt($today)) {
                                    $daysLate = (int) $task->due_date->diffInDays($today);
                                    $deadlineLabel = $daysLate > 0 ? 'Lewat '.$daysLate.' hari' : 'Lewat deadline';
                                    $deadlineTone = 'text-rose-300';
                                } elseif ($task->due_date->isToday()) {
                                    $deadlineLabel = 'Deadline hari ini';
                                    $deadlineTone = 'text-amber-200';
                                } elseif ($task->due_date->isTomorrow()) {
                                    $deadlineLabel = 'Deadline besok';
                                    $deadlineTone = 'text-sky-300';
                                } else {
                                    $deadlineLabel = 'Deadline '.$task->due_date->locale('id')->translatedFormat('d M');
                                }
                            }
                        @endphp

                        <li class="flex gap-3 py-3.5 first:pt-0 last:pb-0">
                            <span aria-hidden="true" class="mt-1 h-10 w-1 shrink-0 rounded-full {{ $priorityBar }}"></span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <h3 class="min-w-0 flex-1 truncate text-sm font-medium text-ink">{{ $task->title }}</h3>
                                    <span class="inline-flex shrink-0 items-center rounded-full border px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] {{ $priorityClass }}">
                                        {{ $task->priorityLabel() }}
                                    </span>
                                </div>

                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[0.68rem] text-muted">
                                    <span class="inline-flex min-w-0 items-center gap-1">
                                        <i data-lucide="book-open" class="size-3.5 shrink-0 text-muted/60"></i>
                                        <span class="truncate">{{ $task->subject?->name ?? 'Umum' }}</span>
                                    </span>

                                    <span class="inline-flex items-center gap-1 {{ $deadlineTone }}">
                                        <i data-lucide="calendar-days" class="size-3.5 shrink-0"></i>
                                        {{ $deadlineLabel }}
                                    </span>

                                    @if ($task->status === \App\Models\StudyTask::STATUS_IN_PROGRESS)
                                        <span class="inline-flex items-center gap-1 text-brand-200">
                                            <i data-lucide="clock" class="size-3.5 shrink-0"></i>
                                            Sedang dikerjakan
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-sky-400/20 bg-sky-400/10 text-sky-300">
                        <i data-lucide="target" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold tracking-tight text-ink">Target Belajar</h2>
                        <p class="mt-0.5 text-xs text-muted">Target yang sedang berjalan saat ini.</p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                    {{ $summary['active_goals'] }} aktif
                </span>
            </div>

            @if ($activeGoals->isEmpty())
                <x-app.empty-state
                    icon="target"
                    title="Belum ada target berjalan"
                    description="Target belajar aktif akan tampil di sini beserta progresnya."
                />
            @else
                <ul class="mt-5 space-y-3">
                    @foreach ($activeGoals as $goal)
                        @php
                            $progress = $goal->progressPercentage();
                        @endphp

                        <li class="rounded-2xl border border-white/5 bg-white/[0.03] p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-medium text-ink">{{ $goal->title }}</h3>
                                    <p class="mt-1 flex items-center gap-1.5 text-[0.68rem] text-muted">
                                        <i data-lucide="book-open" class="size-3.5 shrink-0 text-muted/60"></i>
                                        <span class="truncate">{{ $goal->subject?->name ?? 'Umum' }}</span>
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.65rem] font-semibold tabular-nums text-brand-200">
                                    {{ $progress }}%
                                </span>
                            </div>

                            <div
                                role="progressbar"
                                aria-label="Progress target {{ $goal->title }}"
                                aria-valuenow="{{ $progress }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10"
                            >
                                <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600 transition-[width] duration-500" style="width: {{ $progress }}%"></div>
                            </div>

                            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[0.68rem] text-muted">
                                <span class="tabular-nums">{{ number_format($goal->current_value, 0, ',', '.') }} / {{ number_format($goal->target_value, 0, ',', '.') }} {{ $goal->unit }}</span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar-days" class="size-3.5 shrink-0 text-muted/60"></i>
                                    {{ $goal->end_date->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection
