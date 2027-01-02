@extends('layouts.app')

@section('title', __('Statistik Belajar'))

@php
    $indicatorOrder = array_keys($indicators);

    $activeTabs = [
        'brand' => 'bg-brand-500/15 text-ink ring-1 ring-brand-400/30',
        'sky' => 'bg-sky-400/15 text-ink ring-1 ring-sky-400/30',
        'emerald' => 'bg-emerald-400/15 text-ink ring-1 ring-emerald-400/30',
        'amber' => 'bg-amber-400/15 text-ink ring-1 ring-amber-400/30',
    ];

    $tileTones = [
        'brand' => 'border-brand-400/20 bg-brand-500/10 text-brand-200',
        'sky' => 'border-sky-400/20 bg-sky-400/10 text-sky-300',
        'emerald' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
        'amber' => 'border-amber-300/20 bg-amber-400/[0.08] text-amber-200',
    ];

    $indicatorIcons = [
        'brand' => 'text-brand-200',
        'sky' => 'text-sky-300',
        'emerald' => 'text-emerald-300',
        'amber' => 'text-amber-200',
    ];
@endphp

@section('content')
    <div
        x-data="{
            indicator: '{{ $indicatorOrder[0] }}',
            loading: false,
            panelHeight: null,
            init() {
                this.syncPanelHeight();
                this.$watch('indicator', () => this.syncPanelHeight());
                // Disimpan agar bisa dilepas saat halaman ditinggalkan (Turbo).
                this.handleResize = () => this.syncPanelHeight();
                window.addEventListener('resize', this.handleResize);
            },
            destroy() {
                window.removeEventListener('resize', this.handleResize);
            },
            syncPanelHeight() {
                this.$nextTick(() => {
                    const heights = Array.from(this.$el.querySelectorAll('[data-chart-panel]'))
                        .map((el) => {
                            // Panel masih memakai [x-cloak] (display: none !important)
                            // saat init berjalan, jadi lepaskan dulu agar bisa diukur.
                            el.removeAttribute('x-cloak');

                            const previousDisplay = el.style.display;
                            const previousVisibility = el.style.visibility;
                            el.style.display = 'block';
                            el.style.visibility = 'hidden';
                            const height = el.offsetHeight;
                            el.style.display = previousDisplay;
                            el.style.visibility = previousVisibility;
                            return height;
                        });

                    if (heights.length > 0) {
                        this.panelHeight = Math.max(...heights);
                    }
                });
            },
        }"
        x-on:pageshow.window="loading = false"
        x-on:page-loading.window="loading = true"
    >
        <div x-show="loading" x-cloak aria-hidden="true" class="fixed inset-x-0 top-0 z-[70] h-0.5 overflow-hidden bg-brand-500/20">
            <div class="h-full w-full animate-pulse bg-linear-to-r from-brand-400 via-brand-300 to-brand-400"></div>
        </div>

        <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
            <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <span aria-current="page" class="text-brand-200">{{ __('Statistik Belajar') }}</span>
        </nav>

        <header class="mt-3 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Statistik Belajar') }}</h1>
                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                    {{ __('Satu grafik untuk aktivitas belajar, mata pelajaran, tugas, dan target belajar. Pilih indikator dan rentang waktu tanpa berpindah halaman.') }}
                </p>
                <p class="mt-2 inline-flex items-center gap-1.5 text-xs text-muted/70">
                    <i data-lucide="calendar-days" class="size-3.5 text-brand-300"></i>
                    {{ $windowLabel }} · {{ $rangeDescription }}
                </p>
                @if ($demoMode ?? false)
                    <p class="mt-2 inline-flex items-center gap-1.5 rounded-full border border-brand-400/25 bg-brand-500/10 px-3 py-1 text-[0.68rem] font-medium text-brand-200">
                        <i data-lucide="sparkles" class="size-3.5"></i>
                        {{ __('Mode demo Super Admin: data contoh tidak disimpan ke database.') }}
                    </p>
                @endif
            </div>

            <nav aria-label="{{ __('Filter waktu statistik') }}" class="inline-flex w-fit max-w-full flex-wrap gap-1 rounded-2xl border border-white/10 bg-night-800/60 p-1 backdrop-blur-xl">
                @foreach ($rangeNavigations as $navigation)
                    <a
                        href="{{ route('study-analytics', ['range' => $navigation['value']]) }}"
                        x-on:click="$dispatch('page-loading')"
                        @if ($navigation['active']) aria-current="true" @endif
                        class="rounded-xl px-3.5 py-2 text-xs font-medium transition outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:text-[0.8rem] {{ $navigation['active'] ? 'bg-linear-to-r from-brand-500/25 via-brand-500/15 to-brand-500/5 text-ink ring-1 ring-brand-400/25' : 'text-muted hover:bg-white/5 hover:text-ink' }}"
                    >
                        {{ $navigation['label'] }}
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
            <section aria-label="{{ __('Belum ada aktivitas belajar') }}" class="mt-6 flex flex-col gap-4 rounded-3xl border border-brand-400/20 bg-brand-500/[0.06] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                        <i data-lucide="sparkles" class="size-5"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-ink">{{ __('Statistik masih kosong') }}</h2>
                        <p class="mt-1 max-w-xl text-xs leading-relaxed text-muted">
                            {{ __('Belum ada sesi fokus, tugas selesai, atau target pada rentang ini. Tambahkan aktivitas di Study Planner agar statistik mulai terisi.') }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('study-planner') }}" class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                    {{ __('Buka Study Planner') }}
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </section>
        @endif

        {{-- Grafik utama --}}
        <section aria-labelledby="grafik-statistik" class="mt-6">
            <div class="rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                            <i data-lucide="chart-column" class="size-5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="grafik-statistik" class="text-base font-semibold tracking-tight text-ink">{{ __('Grafik Statistik Belajar') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ $rangeLabel }} · {{ $rangeDescription }}</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                        <i data-lucide="filter" class="size-3.5"></i>
                        {{ count($indicators) }} indikator
                    </span>
                </div>

                <div role="group" aria-label="{{ __('Pilih indikator grafik') }}" class="mt-5 grid grid-cols-2 gap-2 rounded-2xl border border-white/10 bg-night-900/50 p-1.5 sm:grid-cols-4">
                    @foreach ($indicators as $key => $indicator)
                        <button
                            type="button"
                            x-on:click="indicator = '{{ $key }}'"
                            x-bind:aria-pressed="indicator === '{{ $key }}' ? 'true' : 'false'"
                            class="flex items-center justify-center gap-2 rounded-xl px-2.5 py-2.5 text-center text-[0.7rem] font-medium text-muted transition-colors duration-150 ease-out outline-none hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:text-xs"
                            x-bind:class="indicator === '{{ $key }}' ? '{{ $activeTabs[$indicator['tone']] }}' : 'hover:bg-white/5'"
                        >
                            <i data-lucide="{{ $indicator['icon'] }}" class="size-4 shrink-0 {{ $indicatorIcons[$indicator['tone']] }}"></i>
                            <span class="truncate">{{ $indicator['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div
                    class="relative mt-5"
                    x-bind:style="panelHeight !== null ? 'height: ' + panelHeight + 'px' : null"
                >
                    @foreach ($indicators as $key => $indicator)
                        <div
                            x-show="indicator === '{{ $key }}'"
                            data-chart-panel
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            role="tabpanel"
                            aria-label="{{ $indicator['label'] }}"
                            class="absolute inset-x-0 top-0"
                        >
                        <p class="text-xs leading-relaxed text-muted">{{ $indicator['description'] }}</p>

                        <x-app.stats-chart
                            :series="$indicator['series']"
                            :unit="$indicator['unit']"
                            :tone="$indicator['tone']"
                            :max="$indicator['max']"
                            :id="'chart-'.$key"
                            :aria-label="$indicator['label'].' per '.$indicator['unit'].' pada '.$rangeDescription"
                            :empty="$indicator['empty']"
                        />

                        @if (count($indicator['stats']) > 0)
                            <dl class="mt-5 grid gap-3 border-t border-white/5 pt-4 sm:grid-cols-2">
                                @foreach ($indicator['stats'] as $stat)
                                    <div class="flex items-baseline justify-between gap-3">
                                        <dt class="text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-muted/60">{{ $stat['label'] }}</dt>
                                        <dd class="text-sm font-semibold text-ink tabular-nums">{{ $stat['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if (($practiceStats ?? null) !== null)
            {{-- Ringkasan hasil latihan (mode demo Super Admin) --}}
            <section class="mt-6 grid gap-4 sm:grid-cols-2" aria-label="{{ __('Ringkasan Hasil Latihan') }}">
                <x-app.stat-card
                    label="{{ __('Latihan Selesai') }}"
                    :value="$practiceStats['attemptsCompleted']"
                    unit="latihan"
                    icon="list-checks"
                    :hint="$practiceStats['quizzesCompleted'].' kuis dan '.($practiceStats['attemptsCompleted'] - $practiceStats['quizzesCompleted']).' latihan bab selesai'"
                    tone="emerald"
                />

                <x-app.stat-card
                    label="{{ __('Rata-rata Hasil Latihan') }}"
                    :value="$practiceStats['averageScore']"
                    unit="/ 100"
                    icon="target"
                    :hint="__('Dari '.$practiceStats['attemptsCompleted'].' latihan yang diselesaikan')"
                    tone="amber"
                />
            </section>
        @endif

        {{-- Progres Materi Belajar --}}
        <section class="mt-6 rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl" aria-labelledby="progres-materi">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 id="progres-materi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="book-open" class="size-4 text-brand-300"></i>
                        {{ __('Progres Materi Belajar') }}
                    </h2>
                    <p class="mt-1 text-xs text-muted">{{ __('Materi yang kamu buka, selesaikan, dan simpan dari halaman Materi Belajar.') }}</p>
                </div>
                <a href="{{ route('materials.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink">
                    {{ __('Buka Materi Belajar') }}
                    <i data-lucide="arrow-right" class="size-3.5"></i>
                </a>
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Selesai dipelajari', $materialStats['completed'], 'circle-check', 'text-emerald-200'],
                    ['Sedang dipelajari', $materialStats['inProgress'], 'clock', 'text-amber-200'],
                    ['Total dibuka', $materialStats['total'], 'history', 'text-sky-200'],
                    ['Favorit', $materialStats['favorites'], 'star', 'text-brand-200'],
                ] as [$label, $value, $icon, $tone])
                    <div class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-night-950/40 {{ $tone }}">
                            <i data-lucide="{{ $icon }}" class="size-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted/60">{{ $label }}</p>
                            <p class="text-base font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        @if (($recentActivities ?? collect())->isNotEmpty())
            {{-- Ringkasan aktivitas terbaru (mode demo Super Admin) --}}
            <section class="mt-6" aria-labelledby="aktivitas-terbaru-statistik">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 id="aktivitas-terbaru-statistik" class="text-lg font-semibold tracking-tight text-ink">{{ __('Aktivitas Terbaru') }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ __('Ringkasan aktivitas belajar terakhir dari data contoh.') }}</p>
                    </div>
                </div>

                <div class="mt-4 overflow-hidden rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl">
                    <ul class="divide-y divide-white/5">
                        @foreach ($recentActivities as $activity)
                            <li>
                                @if ($activity['url'])
                                    <a href="{{ $activity['url'] }}" class="flex items-start gap-3 px-4 py-3.5 transition hover:bg-white/5 sm:px-5">
                                @else
                                    <div class="flex items-start gap-3 px-4 py-3.5 sm:px-5">
                                @endif
                                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200">
                                        <i data-lucide="{{ $activity['icon'] }}" class="size-4"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-medium text-ink">{{ $activity['title'] }}</span>
                                        <span class="mt-0.5 block truncate text-xs text-muted">{{ $activity['description'] }}</span>
                                    </span>
                                    <span class="shrink-0 text-[0.68rem] text-muted/60">{{ $activity['at']->locale(app()->getLocale())->diffForHumans() }}</span>
                                @if ($activity['url'])
                                    </a>
                                @else
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    </div>
@endsection
