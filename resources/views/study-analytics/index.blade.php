@extends('layouts.app')

@section('title', 'Statistik Belajar')

@php
    $formatMinutes = function (int $minutes): string {
        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0) {
            return $remaining > 0 ? "{$hours}j {$remaining}m" : "{$hours}j";
        }

        return "{$remaining}m";
    };

    $subjectBars = [
        'brand' => 'bg-linear-to-r from-brand-400 to-brand-600',
        'sky' => 'bg-linear-to-r from-sky-400 to-sky-500',
        'amber' => 'bg-linear-to-r from-amber-300 to-amber-500',
        'emerald' => 'bg-linear-to-r from-emerald-400 to-emerald-500',
        'rose' => 'bg-linear-to-r from-rose-400 to-rose-500',
    ];

    $historyMeta = [
        'focus' => ['label' => 'Sesi Fokus', 'icon' => 'timer', 'class' => 'border-sky-400/20 bg-sky-400/10 text-sky-300'],
        'task' => ['label' => 'Tugas Selesai', 'icon' => 'circle-check', 'class' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300'],
        'goal' => ['label' => 'Target Diperbarui', 'icon' => 'target', 'class' => 'border-brand-400/20 bg-brand-500/10 text-brand-200'],
    ];

    $insightTones = [
        'brand' => 'border-brand-400/20 bg-brand-500/10 text-brand-200',
        'emerald' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
        'sky' => 'border-sky-400/20 bg-sky-400/10 text-sky-300',
        'amber' => 'border-amber-300/20 bg-amber-400/[0.08] text-amber-200',
        'rose' => 'border-rose-400/20 bg-rose-400/10 text-rose-300',
    ];

    $goalStatuses = [
        'achieved' => ['label' => 'Tercapai', 'class' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300'],
        'running' => ['label' => 'Berjalan', 'class' => 'border-sky-400/20 bg-sky-400/10 text-sky-300'],
        'missed' => ['label' => 'Belum Tercapai', 'class' => 'border-amber-300/20 bg-amber-400/[0.08] text-amber-200'],
    ];

    $averagePerSession = $summary['total_sessions'] > 0
        ? (int) round($summary['total_minutes'] / $summary['total_sessions'])
        : 0;

    $completedTrendTotal = collect($taskChart['series'])->sum('value');
@endphp

@section('content')
    <div x-data="{ loading: false }" x-on:pageshow.window="loading = false" x-on:page-loading.window="loading = true">
        <div x-show="loading" x-cloak aria-hidden="true" class="fixed inset-x-0 top-0 z-[70] h-0.5 overflow-hidden bg-brand-500/20">
            <div class="h-full w-full animate-pulse bg-linear-to-r from-brand-400 via-brand-300 to-brand-400"></div>
        </div>

        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-muted/70">
            <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">Dashboard</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <span aria-current="page" class="text-brand-200">Statistik Belajar</span>
        </nav>

        <header class="mt-3 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">Statistik Belajar</h1>
                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                    Ringkasan perkembangan, kebiasaan, produktivitas, dan pencapaian belajarmu berdasarkan aktivitas yang tercatat di Study Planner.
                </p>
                <p class="mt-2 inline-flex items-center gap-1.5 text-xs text-muted/70">
                    <i data-lucide="calendar-days" class="size-3.5 text-brand-300"></i>
                    {{ $rangeLabel }}
                </p>
            </div>

            <nav aria-label="Filter periode statistik" class="inline-flex w-fit max-w-full flex-wrap gap-1 rounded-2xl border border-white/10 bg-night-800/60 p-1 backdrop-blur-xl">
                @foreach ($periods as $value => $label)
                    <a
                        href="{{ route('study-analytics', ['period' => $value]) }}"
                        x-on:click="$dispatch('page-loading')"
                        @if ($value === $period) aria-current="true" @endif
                        class="rounded-xl px-3 py-2 text-xs font-medium transition outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:text-[0.8rem] {{ $value === $period ? 'bg-linear-to-r from-brand-500/25 via-brand-500/15 to-brand-500/5 text-ink ring-1 ring-brand-400/25' : 'text-muted hover:bg-white/5 hover:text-ink' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </header>

        @if ($error)
            <div role="alert" class="mt-6 flex items-start gap-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                <i data-lucide="circle-alert" class="mt-0.5 size-4 shrink-0"></i>
                <p class="leading-relaxed">{{ $error }}</p>
            </div>
        @endif

        @if (! $hasActivity && ! $error)
            <section aria-label="Belum ada aktivitas belajar" class="mt-6 flex flex-col gap-4 rounded-3xl border border-brand-400/20 bg-brand-500/[0.06] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                        <i data-lucide="sparkles" class="size-5"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Statistik masih kosong</h2>
                        <p class="mt-1 max-w-xl text-xs leading-relaxed text-muted">
                            Belum ada sesi fokus, tugas, atau target pada periode ini. Tambahkan aktivitas di Study Planner agar statistik mulai terisi.
                        </p>
                    </div>
                </div>

                <a href="{{ route('study-planner') }}" class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                    Buka Study Planner
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </section>
        @endif

        {{-- Ringkasan --}}
        <section aria-label="Ringkasan statistik belajar" class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <x-app.stat-card
                label="Total Waktu Belajar"
                :value="$formatMinutes($summary['total_minutes'])"
                icon="clock"
                hint="Akumulasi sesi fokus pada periode ini"
                hint-icon="clock"
                tone="brand"
                badge=""
            />

            <x-app.stat-card
                label="Total Sesi Belajar"
                :value="number_format($summary['total_sessions'], 0, ',', '.')"
                unit="sesi"
                icon="chart-column"
                hint="Sesi fokus yang tercatat"
                hint-icon="timer"
                tone="sky"
                badge=""
            />

            <x-app.stat-card
                label="Tugas Selesai"
                :value="number_format($summary['completed_tasks'], 0, ',', '.')"
                unit="tugas"
                icon="circle-check"
                hint="Tugas yang diselesaikan pada periode ini"
                hint-icon="circle-check"
                tone="emerald"
                badge=""
            />

            <x-app.stat-card
                label="Tugas Belum Selesai"
                :value="number_format($summary['pending_tasks'], 0, ',', '.')"
                unit="tugas"
                icon="list-checks"
                hint="Tugas periode ini yang masih terbuka"
                hint-icon="list-checks"
                tone="amber"
                badge=""
            />

            <x-app.stat-card
                label="Target Tercapai"
                :value="number_format($summary['goal_achievement'], 0, ',', '.')"
                unit="%"
                icon="target"
                :hint="$goalStats['total'] > 0
                    ? $goalStats['achieved'].' dari '.$goalStats['total'].' target tercapai'
                    : 'Belum ada target pada periode ini'"
                hint-icon="target"
                tone="brand"
                badge=""
            />

            <x-app.stat-card
                label="Hari Aktif Belajar"
                :value="number_format($summary['active_days'], 0, ',', '.')"
                unit="hari"
                icon="calendar-days"
                :hint="$windowDays !== null ? 'dari '.$windowDays.' hari pada periode ini' : 'Hari dengan sesi belajar'"
                hint-icon="calendar-days"
                tone="emerald"
                badge=""
            />
        </section>

        {{-- Grafik aktivitas --}}
        <section aria-labelledby="grafik-aktivitas" class="mt-6">
            <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                            <i data-lucide="chart-column" class="size-5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="grafik-aktivitas" class="text-base font-semibold tracking-tight text-ink">Grafik Aktivitas Belajar</h2>
                            <p class="mt-0.5 text-xs text-muted">
                                Durasi belajar per {{ $chartGranularity }} · {{ $periodLabel }}
                            </p>
                        </div>
                    </div>

                    @if ($trend['delta'] !== null)
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.1em] {{ $trend['delta'] >= 0 ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300' : 'border-rose-400/20 bg-rose-400/10 text-rose-300' }}">
                            <i data-lucide="{{ $trend['delta'] >= 0 ? 'trending-up' : 'trending-down' }}" class="size-3.5"></i>
                            {{ $trend['delta'] > 0 ? '+' : '' }}{{ $trend['delta'] }}% vs periode sebelumnya
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.1em] text-muted/70">
                            <i data-lucide="info" class="size-3.5"></i>
                            Belum ada pembanding
                        </span>
                    @endif
                </div>

                @if ($summary['total_sessions'] === 0)
                    <x-app.empty-state
                        icon="chart-column"
                        title="Belum ada sesi belajar pada periode ini"
                        description="Grafik akan terisi setelah ada sesi fokus yang tercatat di Study Planner."
                    />
                @else
                    <div class="mt-6">
                        <x-app.trend-chart
                            :series="$activityChart['series']"
                            unit="menit"
                            tone="brand"
                            id="activity-trend"
                            aria-label="Grafik durasi belajar per {{ $chartGranularity }} pada {{ $periodLabel }}"
                        />
                    </div>

                    <dl class="mt-6 grid gap-3 border-t border-white/5 pt-5 sm:grid-cols-3">
                        <div>
                            <dt class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">Total periode</dt>
                            <dd class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $formatMinutes($summary['total_minutes']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">{{ $chartGranularity === 'bulan' ? 'Puncak bulanan' : 'Puncak harian' }}</dt>
                            <dd class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $formatMinutes($activityChart['peak']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">Rata-rata per sesi</dt>
                            <dd class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $formatMinutes($averagePerSession) }}</dd>
                        </div>
                    </dl>
                @endif
            </div>
        </section>

        {{-- Statistik mata pelajaran --}}
        <section aria-labelledby="statistik-mapel" class="mt-6">
            <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-sky-400/20 bg-sky-400/10 text-sky-300">
                            <i data-lucide="book-open" class="size-5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="statistik-mapel" class="text-base font-semibold tracking-tight text-ink">Statistik Mata Pelajaran</h2>
                            <p class="mt-0.5 text-xs text-muted">Perbandingan waktu belajar dan jumlah sesi per mata pelajaran.</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                        {{ count($subjects) }} mata pelajaran
                    </span>
                </div>

                @if (count($subjects) === 0)
                    <x-app.empty-state
                        icon="book-open"
                        title="Belum ada data mata pelajaran"
                        description="Sesi belajar yang dihubungkan dengan mata pelajaran akan tampil di sini."
                    />
                @else
                    <div class="mt-5 flex items-center gap-3 rounded-2xl border border-brand-400/20 bg-brand-500/[0.07] px-4 py-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                            <i data-lucide="award" class="size-4.5"></i>
                        </span>
                        <p class="text-xs leading-relaxed text-muted">
                            Paling sering dipelajari:
                            <span class="font-semibold text-ink">{{ $subjects[0]['name'] }}</span>
                            · {{ $formatMinutes($subjects[0]['minutes']) }}
                            dari {{ $subjects[0]['sessions'] }} sesi
                        </p>
                    </div>

                    <ul class="mt-5 space-y-4">
                        @foreach ($subjects as $subject)
                            <li>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="flex min-w-0 items-center gap-2 text-sm font-medium text-ink">
                                        <span aria-hidden="true" class="size-2 shrink-0 rounded-full {{ $subjectBars[$subject['color']] ?? $subjectBars['brand'] }}"></span>
                                        <span class="truncate">{{ $subject['name'] }}</span>
                                    </span>
                                    <span class="shrink-0 text-xs tabular-nums text-muted">
                                        {{ $formatMinutes($subject['minutes']) }} · {{ $subject['sessions'] }} sesi
                                    </span>
                                </div>

                                <div
                                    role="progressbar"
                                    aria-label="Perbandingan waktu belajar {{ $subject['name'] }}"
                                    aria-valuenow="{{ $subject['bar'] }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    class="mt-2 h-2 overflow-hidden rounded-full bg-white/10"
                                >
                                    <div class="h-full rounded-full {{ $subjectBars[$subject['color']] ?? $subjectBars['brand'] }}" style="width: {{ max(2, $subject['bar']) }}%"></div>
                                </div>

                                <p class="mt-1 text-[0.68rem] text-muted/60">{{ $subject['share'] }}% dari total waktu belajar</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        {{-- Statistik penyelesaian tugas --}}
        <section aria-labelledby="statistik-tugas" class="mt-6">
            <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-amber-300/20 bg-amber-400/[0.08] text-amber-200">
                            <i data-lucide="list-checks" class="size-5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="statistik-tugas" class="text-base font-semibold tracking-tight text-ink">Statistik Penyelesaian Tugas</h2>
                            <p class="mt-0.5 text-xs text-muted">Status tugas dan perkembangan penyelesaiannya.</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                        {{ number_format($taskStats['total'], 0, ',', '.') }} tugas
                    </span>
                </div>

                <p class="mt-4 rounded-xl border border-white/5 bg-white/[0.03] px-3 py-2.5 text-[0.68rem] leading-relaxed text-muted/70">
                    Tugas selesai dihitung dari tanggal penyelesaian, sedangkan tugas yang sedang dikerjakan, belum dikerjakan, dan terlambat dihitung dari tugas yang dibuat pada periode ini.
                </p>

                @if ($taskStats['total'] === 0)
                    <x-app.empty-state
                        icon="list-checks"
                        title="Belum ada tugas pada periode ini"
                        description="Statistik tugas akan muncul setelah kamu membuat tugas di Study Planner."
                    />
                @else
                    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,15rem)_minmax(0,1fr)] lg:items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="relative size-40 shrink-0" role="img" aria-label="Komposisi status tugas: {{ $taskStats['done'] }} selesai, {{ $taskStats['in_progress'] }} sedang dikerjakan, {{ $taskStats['todo'] }} belum dikerjakan">
                                <div class="absolute inset-0 rounded-full" style="background: {{ $taskStats['donut'] }};"></div>
                                <div class="absolute inset-[1.1rem] grid place-items-center rounded-full border border-white/5 bg-night-800">
                                    <div class="text-center">
                                        <p class="text-2xl font-semibold tracking-tight text-ink tabular-nums">{{ $taskStats['completion'] }}%</p>
                                        <p class="mt-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.14em] text-muted/70">Selesai</p>
                                    </div>
                                </div>
                            </div>

                            <ul class="w-full space-y-2 text-xs">
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2 text-muted"><span class="size-2 rounded-full bg-emerald-400"></span>Selesai</span>
                                    <span class="font-semibold text-ink tabular-nums">{{ $taskStats['done'] }}</span>
                                </li>
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2 text-muted"><span class="size-2 rounded-full bg-sky-400"></span>Sedang dikerjakan</span>
                                    <span class="font-semibold text-ink tabular-nums">{{ $taskStats['in_progress'] }}</span>
                                </li>
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2 text-muted"><span class="size-2 rounded-full bg-amber-400"></span>Belum dikerjakan</span>
                                    <span class="font-semibold text-ink tabular-nums">{{ $taskStats['todo'] }}</span>
                                </li>
                                <li class="flex items-center justify-between gap-3 border-t border-white/5 pt-2">
                                    <span class="flex items-center gap-2 text-rose-300"><span class="size-2 rounded-full bg-rose-400"></span>Terlambat</span>
                                    <span class="font-semibold text-rose-300 tabular-nums">{{ $taskStats['overdue'] }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="min-w-0">
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-2xl border border-white/5 bg-white/[0.03] px-4 py-3">
                                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">Total tugas</p>
                                    <p class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $taskStats['total'] }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/5 bg-white/[0.03] px-4 py-3">
                                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">Persentase selesai</p>
                                    <p class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $taskStats['completion'] }}%</p>
                                </div>
                            </div>

                            <div class="mt-5">
                                <p class="flex items-center gap-2 text-xs font-medium text-muted">
                                    <i data-lucide="trending-up" class="size-4 text-emerald-300"></i>
                                    Perkembangan penyelesaian tugas ({{ $chartGranularity === 'bulan' ? 'per bulan' : 'per hari' }})
                                </p>

                                @if ($completedTrendTotal === 0)
                                    <div class="mt-3 rounded-xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-6 text-center text-xs text-muted">
                                        Belum ada tugas yang diselesaikan pada periode ini.
                                    </div>
                                @else
                                    <div class="mt-3">
                                        <x-app.trend-chart
                                            :series="$taskChart['series']"
                                            unit="tugas"
                                            tone="emerald"
                                            id="task-trend"
                                            aria-label="Grafik penyelesaian tugas per {{ $chartGranularity }} pada {{ $periodLabel }}"
                                        />
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Statistik target belajar --}}
        <section aria-labelledby="statistik-target" class="mt-6">
            <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                            <i data-lucide="target" class="size-5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="statistik-target" class="text-base font-semibold tracking-tight text-ink">Statistik Target Belajar</h2>
                            <p class="mt-0.5 text-xs text-muted">Pencapaian dan progres setiap target pada periode ini.</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                        {{ $goalStats['total'] }} target
                    </span>
                </div>

                @if ($goalStats['total'] === 0)
                    <x-app.empty-state
                        icon="target"
                        title="Belum ada target belajar"
                        description="Target yang kamu buat di Study Planner akan tampil di sini beserta progresnya."
                    />
                @else
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-2xl border border-white/5 bg-white/[0.03] px-4 py-3">
                            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">Total target</p>
                            <p class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $goalStats['total'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-emerald-400/15 bg-emerald-400/[0.06] px-4 py-3">
                            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-emerald-300/80">Tercapai</p>
                            <p class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $goalStats['achieved'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-sky-400/15 bg-sky-400/[0.06] px-4 py-3">
                            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-sky-300/80">Berjalan</p>
                            <p class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $goalStats['running'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-amber-300/15 bg-amber-400/[0.05] px-4 py-3">
                            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-amber-200/80">Belum tercapai</p>
                            <p class="mt-1 text-lg font-semibold text-ink tabular-nums">{{ $goalStats['missed'] }}</p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl border border-white/5 bg-white/[0.03] px-4 py-4">
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="font-medium text-muted">Progres keseluruhan seluruh target</span>
                            <span class="font-semibold text-ink tabular-nums">{{ $goalStats['progress'] }}%</span>
                        </div>
                        <div
                            role="progressbar"
                            aria-label="Progres keseluruhan target belajar"
                            aria-valuenow="{{ $goalStats['progress'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            class="mt-2 h-2 overflow-hidden rounded-full bg-white/10"
                        >
                            <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600 transition-[width] duration-500" style="width: {{ $goalStats['progress'] }}%"></div>
                        </div>
                        <p class="mt-2 text-[0.68rem] text-muted/60">
                            Dihitung dari nilai tercapai dibanding total nilai target. {{ $goalStats['achievement'] }}% target sudah tuntas sepenuhnya.
                        </p>
                    </div>

                    <ul class="mt-5 space-y-3">
                        @foreach ($goalStats['rows'] as $goal)
                            @php $status = $goalStatuses[$goal['status']] ?? $goalStatuses['running']; @endphp

                            <li class="rounded-2xl border border-white/5 bg-white/[0.03] p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-medium text-ink">{{ $goal['title'] }}</h3>
                                        <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[0.68rem] text-muted">
                                            <span class="inline-flex items-center gap-1">
                                                <i data-lucide="book-open" class="size-3.5 shrink-0 text-muted/60"></i>
                                                {{ $goal['subject'] }}
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <i data-lucide="calendar-days" class="size-3.5 shrink-0 text-muted/60"></i>
                                                {{ $goal['end_date']->locale('id')->translatedFormat('d M Y') }}
                                            </span>
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="rounded-full border px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.1em] {{ $status['class'] }}">
                                            {{ $status['label'] }}
                                        </span>
                                        <span class="rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.65rem] font-semibold tabular-nums text-brand-200">
                                            {{ $goal['progress'] }}%
                                        </span>
                                    </div>
                                </div>

                                <div
                                    role="progressbar"
                                    aria-label="Progres target {{ $goal['title'] }}"
                                    aria-valuenow="{{ $goal['progress'] }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10"
                                >
                                    <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600 transition-[width] duration-500" style="width: {{ $goal['progress'] }}%"></div>
                                </div>

                                <p class="mt-2 text-[0.68rem] tabular-nums text-muted">
                                    {{ number_format($goal['current_value'], 0, ',', '.') }} / {{ number_format($goal['target_value'], 0, ',', '.') }} {{ $goal['unit'] }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        {{-- Riwayat aktivitas --}}
        <section aria-labelledby="riwayat-aktivitas" class="mt-6">
            <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-sky-400/20 bg-sky-400/10 text-sky-300">
                            <i data-lucide="history" class="size-5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="riwayat-aktivitas" class="text-base font-semibold tracking-tight text-ink">Riwayat Aktivitas Belajar</h2>
                            <p class="mt-0.5 text-xs text-muted">Sesi fokus, tugas selesai, dan target yang diperbarui.</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                        {{ number_format($history['count'], 0, ',', '.') }} aktivitas
                    </span>
                </div>

                <form
                    method="GET"
                    action="{{ route('study-analytics') }}"
                    x-on:submit="loading = true"
                    class="mt-5 grid gap-3 rounded-2xl border border-white/5 bg-white/[0.02] p-4 sm:grid-cols-2 lg:grid-cols-[repeat(3,minmax(0,1fr))_auto]"
                >
                    <input type="hidden" name="period" value="{{ $period }}">

                    <x-app.form-field label="Dari tanggal" for="history_from" :optional="true">
                        <input
                            id="history_from"
                            name="history_from"
                            type="date"
                            value="{{ $history['from'] }}"
                            class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                        >
                    </x-app.form-field>

                    <x-app.form-field label="Sampai tanggal" for="history_to" :optional="true">
                        <input
                            id="history_to"
                            name="history_to"
                            type="date"
                            value="{{ $history['to'] }}"
                            class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                        >
                    </x-app.form-field>

                    <x-app.form-field label="Jenis aktivitas" for="history_type">
                        <select
                            id="history_type"
                            name="history_type"
                            class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                        >
                            @foreach ($historyTypes as $value => $label)
                                <option value="{{ $value }}" @selected($history['type'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-app.form-field>

                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <i data-lucide="filter" class="size-4"></i>
                            Terapkan
                        </button>

                        <a
                            href="{{ route('study-analytics', ['period' => $period]) }}"
                            x-on:click="$dispatch('page-loading')"
                            class="inline-flex items-center justify-center rounded-xl px-3 py-2.5 text-sm font-medium text-muted transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            Reset
                        </a>
                    </div>
                </form>

                @if (count($history['events']) === 0)
                    <x-app.empty-state
                        icon="history"
                        title="Belum ada aktivitas pada filter ini"
                        description="Coba ubah rentang tanggal atau jenis aktivitas untuk melihat riwayat lainnya."
                    />
                @else
                    <ol class="mt-4 space-y-2">
                        @foreach ($history['events'] as $event)
                            @php $meta = $historyMeta[$event['type']]; @endphp

                            <li class="flex items-start gap-3 rounded-2xl border border-white/5 bg-white/[0.03] p-3.5 transition hover:border-white/15">
                                <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-xl border {{ $meta['class'] }}">
                                    <i data-lucide="{{ $meta['icon'] }}" class="size-4"></i>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="min-w-0 truncate text-sm font-medium text-ink">{{ $event['title'] }}</p>
                                        <span class="rounded-full border px-2 py-0.5 text-[0.55rem] font-semibold uppercase tracking-[0.1em] {{ $meta['class'] }}">
                                            {{ $meta['label'] }}
                                        </span>
                                    </div>

                                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[0.68rem] text-muted">
                                        <span class="inline-flex items-center gap-1">
                                            <i data-lucide="book-open" class="size-3.5 shrink-0 text-muted/60"></i>
                                            {{ $event['subject'] }}
                                        </span>
                                        <span class="inline-flex items-center gap-1">
                                            <i data-lucide="clock" class="size-3.5 shrink-0 text-muted/60"></i>
                                            {{ $event['at']->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                        <span>{{ $event['detail'] }}</span>
                                    </p>
                                </div>

                                <div class="shrink-0 self-center text-right">
                                    @if ($event['minutes'] !== null)
                                        <p class="text-sm font-semibold tabular-nums text-ink">{{ $formatMinutes($event['minutes']) }}</p>
                                        <p class="text-[0.6rem] uppercase tracking-[0.1em] text-muted/60">durasi</p>
                                    @else
                                        <span class="text-muted/40">—</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    @if ($history['truncated'])
                        <p class="mt-3 text-center text-[0.68rem] text-muted/60">
                            Menampilkan 50 aktivitas terbaru. Persempit rentang tanggal untuk melihat aktivitas lainnya.
                        </p>
                    @endif
                @endif
            </div>
        </section>

        {{-- Insight --}}
        <section aria-labelledby="insight-belajar" class="mt-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="insight-belajar" class="text-lg font-semibold tracking-tight text-ink">Evaluasi dan Insight Belajar</h2>
                    <p class="mt-1 max-w-2xl text-sm text-muted">
                        Ringkasan otomatis berdasarkan data aktivitasmu. Bukan hasil analisis AI.
                    </p>
                </div>
            </div>

            @if (count($insights) === 0)
                <x-app.empty-state
                    icon="sparkles"
                    title="Insight belum tersedia"
                    description="Insight akan muncul setelah ada data aktivitas belajar yang bisa dianalisis."
                />
            @else
                <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($insights as $insight)
                        <article class="flex h-full flex-col rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition hover:border-white/20">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl border {{ $insightTones[$insight['tone']] ?? $insightTones['brand'] }}">
                                <i data-lucide="{{ $insight['icon'] }}" class="size-4.5"></i>
                            </span>

                            <h3 class="mt-3.5 text-sm font-semibold text-ink">{{ $insight['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $insight['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
