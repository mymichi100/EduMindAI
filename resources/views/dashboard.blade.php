@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
    {{-- Welcome --}}
    <section class="relative overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-6 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-8 lg:p-10">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute inset-0 bg-linear-to-br from-brand-700/30 via-night-900/10 to-transparent"></div>
            <div class="absolute -right-24 -top-24 size-72 rounded-full bg-brand-500/20 blur-[90px]"></div>
            <div class="absolute inset-x-16 top-0 h-px bg-linear-to-r from-transparent via-brand-400/70 to-transparent"></div>
            <div class="absolute -bottom-32 -right-20 size-80 rounded-full border border-white/5"></div>
            <div class="absolute -bottom-24 -right-12 size-64 rounded-full border border-dashed border-white/10"></div>
        </div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[0.68rem] font-semibold uppercase tracking-[0.18em] text-brand-200">
                    <i data-lucide="sparkles" class="size-3.5"></i>
                    {{ __('EduMindAI') }}
                </span>

                <h1 class="text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl lg:text-[2.1rem]">
                    {{ __('Selamat Datang di EduMindAI!') }}
                </h1>

                <p class="max-w-lg text-sm leading-relaxed text-brand-100/75 sm:text-[0.95rem]">
                    {{ __('Teman belajar cerdas yang siap membantu kamu memahami materi, meningkatkan kemampuan, dan mencapai tujuan pembelajaran.') }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ route('library.index') }}"
                        class="group inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900"
                    >
                        <i data-lucide="graduation-cap" class="size-4"></i>
                        {{ __('Mulai Belajar') }}
                        <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
                    </a>

                    <span class="text-xs text-muted/70">{{ __('Belajar sesuai ritmemu, kapan saja.') }}</span>
                </div>
            </div>

            <div aria-hidden="true" class="relative hidden size-44 shrink-0 select-none sm:block lg:size-52">
                <div class="absolute inset-0 rounded-full bg-brand-500/15 blur-2xl"></div>
                <div class="absolute inset-4 rounded-full border border-white/10"></div>
                <div class="absolute inset-10 rounded-full border border-dashed border-white/15"></div>

                <div class="absolute left-1/2 top-1/2 grid size-20 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-3xl border border-white/15 bg-white/[0.08] shadow-2xl shadow-black/40 backdrop-blur-xl">
                    <svg viewBox="0 0 24 24" fill="none" class="size-9 text-white/90">
                        <path
                            d="M12 2.4c.72 4.62 3.26 6.9 7.6 7.6-4.34.7-6.88 2.98-7.6 7.6-.72-4.62-3.26-6.9-7.6-7.6 4.34-.7 6.88-2.98 7.6-7.6Z"
                            fill="currentColor"
                        />
                    </svg>
                </div>

                <span class="absolute left-[6%] top-[18%] grid size-9 place-items-center rounded-xl border border-white/10 bg-white/[0.07] text-brand-200 backdrop-blur-md">
                    <i data-lucide="book-open" class="size-4"></i>
                </span>
                <span class="absolute bottom-[12%] right-[8%] grid size-9 place-items-center rounded-xl border border-white/10 bg-white/[0.07] text-brand-200 backdrop-blur-md">
                    <i data-lucide="check" class="size-4"></i>
                </span>
                <span class="absolute right-[12%] top-[24%] size-2 rounded-full bg-brand-300/70 shadow-[0_0_18px_4px_rgba(167,139,250,0.4)]"></span>
                <span class="absolute bottom-[28%] left-[14%] size-1.5 rounded-full bg-brand-200/60"></span>
            </div>
        </div>
    </section>

    @if ($announcement ?? null)
        <section class="mt-6 flex items-start gap-3 rounded-2xl border border-brand-400/25 bg-brand-500/10 px-4 py-3.5" aria-label="{{ __('Pengumuman') }}">
            <i data-lucide="megaphone" class="mt-0.5 size-4.5 shrink-0 text-brand-200"></i>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-ink">{{ $announcement['title'] }}</p>
                <p class="mt-0.5 whitespace-pre-line text-xs leading-relaxed text-ink/80">{{ $announcement['message'] }}</p>
            </div>
        </section>
    @endif

    @if ($studyReminder ?? null)
        <section class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-300/25 bg-amber-400/10 px-4 py-3.5" aria-label="{{ __('Pengingat belajar') }}">
            <div class="flex items-start gap-3">
                <i data-lucide="bell-ring" class="mt-0.5 size-4.5 shrink-0 text-amber-200"></i>
                <div>
                    <p class="text-sm font-semibold text-ink">{{ $studyReminder['title'] }} &middot; {{ $studyReminder['time'] }}</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-ink/80">{{ $studyReminder['message'] }}</p>
                </div>
            </div>
            <a href="{{ route('library.index') }}" class="rounded-xl border border-amber-300/30 bg-amber-400/10 px-3 py-2 text-xs font-semibold text-amber-100 transition hover:bg-amber-400/20">
                {{ __('Mulai belajar') }}
            </a>
        </section>
    @endif

    {{-- Statistik --}}
    <section class="mt-8" aria-labelledby="ringkasan-aktivitas">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="ringkasan-aktivitas" class="text-lg font-semibold tracking-tight text-ink">{{ __('Ringkasan Aktivitas') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Angka dihitung dari aktivitas belajarmu sendiri di EduMindAI.') }}</p>
            </div>
        </div>

        @unless ($hasAnyActivity)
            <div class="mt-4">
                <x-app.empty-state icon="sparkles" title="{{ __('Belum ada aktivitas belajar') }}" description="{{ __('Mulai pelajari materi di Perpustakaan atau kerjakan latihan. Statistik akan terisi otomatis dari aktivitasmu.') }}" />
            </div>
        @endunless

        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-app.stat-card
                label="{{ __('Materi Dipelajari') }}"
                value="{{ $stats['materialsStudied'] }}"
                unit="materi"
                icon="book-open"
                hint="{{ $stats['materialsStudied'] > 0 ? $stats['materialsCompleted'].' selesai dari '.$stats['materialsAvailable'].' materi tersedia' : __('Belum ada materi dipelajari') }}"
                tone="brand"
            />

            <x-app.stat-card
                label="{{ __('Percakapan AI') }}"
                value="{{ $stats['conversationsCount'] }}"
                unit="sesi"
                icon="message-circle"
                hint="{{ $stats['conversationsCount'] > 0 ? __('Riwayat percakapan dengan AI Assistant') : __('Belum ada percakapan') }}"
                tone="sky"
            />

            <x-app.stat-card
                label="{{ __('Rata-rata Nilai') }}"
                value="{{ $stats['attemptsCompleted'] > 0 ? $stats['averageScore'] : '—' }}"
                unit="/ 100"
                icon="target"
                hint="{{ $stats['attemptsCompleted'] > 0 ? $stats['attemptsCompleted'].' latihan selesai' : __('Belum ada latihan selesai') }}"
                tone="amber"
            />

            <x-app.stat-card
                label="{{ __('Waktu Belajar') }}"
                value="{{ $stats['studyValue'] }}"
                unit="{{ $stats['studyUnit'] }}"
                icon="clock"
                hint="{{ $stats['totalStudySeconds'] > 0 ? __('Sesi fokus dan waktu membaca materi') : __('Belum ada waktu belajar tercatat') }}"
                tone="emerald"
            />
        </div>
    </section>

    {{-- Aktivitas belajar --}}
    <section class="mt-8 grid gap-4 lg:grid-cols-3" aria-labelledby="aktivitas-belajar">
        <div class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6 lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="aktivitas-belajar" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="trending-up" class="size-4.5 text-brand-300"></i>
                        {{ __('Perkembangan Belajar') }}
                    </h2>
                    <p class="mt-1 text-xs text-muted">{{ __('Aktivitas 7 hari terakhir berdasarkan riwayat belajarmu.') }}</p>
                </div>
            </div>

            <div class="mt-5">
                @if ($hasChartActivity)
                    <svg viewBox="0 0 640 210" class="h-44 w-full sm:h-52" role="img" aria-label="{{ __('Grafik perkembangan belajar selama tujuh hari terakhir') }}">
                        <defs>
                            <linearGradient id="activity-area" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#a78bfa" stop-opacity="0.35" />
                                <stop offset="100%" stop-color="#a78bfa" stop-opacity="0" />
                            </linearGradient>
                            <linearGradient id="activity-line" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#c4b5fd" />
                                <stop offset="100%" stop-color="#7c3aed" />
                            </linearGradient>
                        </defs>

                        @foreach ([35, 80, 125, 170] as $y)
                            <line x1="8" y1="{{ $y }}" x2="632" y2="{{ $y }}" stroke="rgba(148,163,184,0.12)" stroke-width="1" stroke-dasharray="4 8" />
                        @endforeach

                        <path d="{{ $chartArea }}" fill="url(#activity-area)" />
                        <path
                            d="{{ $chartLine }}"
                            fill="none"
                            stroke="url(#activity-line)"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            vector-effect="non-scaling-stroke"
                        />

                        @foreach ($activityBuckets as $point)
                            @if ($point['count'] > 0)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="3.5" fill="#c4b5fd" stroke="#0b1120" stroke-width="2" />
                            @endif
                        @endforeach
                    </svg>

                    <div class="mt-2 flex justify-between text-[0.65rem] font-medium uppercase tracking-[0.1em] text-muted/60">
                        @foreach ($activityBuckets as $point)
                            <span>{{ $point['label'] }}</span>
                        @endforeach
                    </div>
                @else
                    <x-app.empty-state icon="trending-up" title="{{ __('Belum ada aktivitas 7 hari terakhir') }}" description="{{ __('Grafik akan muncul setelah kamu mempelajari materi, mengerjakan latihan, atau bercakap dengan AI Assistant.') }}" />
                @endif
            </div>

            <div class="mt-6 grid gap-3 border-t border-white/5 pt-5 sm:grid-cols-3">
                <div>
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">{{ __('Total belajar') }}</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $stats['studyDurationLabel'] }}</p>
                </div>
                <div>
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">{{ __('Materi selesai') }}</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $stats['materialsCompleted'] }}</p>
                </div>
                <div>
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">{{ __('Latihan dan kuis selesai') }}</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $stats['attemptsCompleted'] }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Progress Pembelajaran') }}</h2>
                <i data-lucide="book-open-check" class="size-4.5 text-brand-300"></i>
            </div>

            <p class="mt-1 text-xs text-muted">{{ __('Capaianmu per mata pelajaran berdasarkan materi yang dipelajari.') }}</p>

            @if ($subjectProgress->isEmpty())
                <x-app.empty-state icon="book-open-check" title="{{ __('Belum ada progres materi') }}" description="{{ __('Selesaikan materi atau latihan bab untuk melihat progres per mata pelajaran.') }}" />
            @else
                <div class="mt-5 space-y-5">
                    @foreach ($subjectProgress as $item)
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="flex items-center gap-2 text-ink">
                                    <i data-lucide="{{ $item['icon'] }}" class="size-4 {{ $item['iconClass'] }}"></i>
                                    {{ $item['name'] }}
                                </span>
                                <span class="text-xs font-semibold text-muted">{{ $item['percent'] }}%</span>
                            </div>
                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10">
                                <div class="h-full rounded-full bg-linear-to-r {{ $item['barClass'] }}" style="width: {{ max(0, min(100, $item['percent'])) }}%"></div>
                            </div>
                            <p class="mt-1 text-[0.68rem] text-muted/60">{{ $item['completed'] }} dari {{ $item['total'] }} materi selesai</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Aktivitas terbaru --}}
    <section class="mt-8" aria-labelledby="aktivitas-terbaru">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="aktivitas-terbaru" class="text-lg font-semibold tracking-tight text-ink">{{ __('Aktivitas Terbaru') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Riwayat aktivitas belajar milikmu.') }}</p>
            </div>
        </div>

        @if ($recentActivities->isEmpty())
            <div class="mt-4">
                <x-app.empty-state icon="history" title="{{ __('Belum ada aktivitas') }}" description="{{ __('Aktivitas belajar yang kamu lakukan akan muncul di sini.') }}" />
            </div>
        @else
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
        @endif
    </section>

    {{-- Materi terbaru --}}
    <section class="mt-8" aria-labelledby="materi-terbaru">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="materi-terbaru" class="text-lg font-semibold tracking-tight text-ink">{{ __('Materi Terbaru') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Materi yang sudah dipublikasikan. Lanjutkan belajar atau mulai materi baru.') }}</p>
            </div>

            <a
                href="{{ route('library.index') }}"
                class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-sm font-medium text-brand-300 transition hover:text-brand-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
            >
                {{ __('Lihat semua') }}
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>

        @if ($latestMaterials->isEmpty())
            <div class="mt-4">
                <x-app.empty-state icon="book-open" title="{{ __('Belum ada materi tersedia') }}" description="{{ __('Materi yang dipublikasikan akan muncul di sini.') }}" />
            </div>
        @else
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($latestMaterials as $item)
                    @php
                        $material = $item['material'];
                        $subject = $material->chapter?->subject;
                    @endphp
                    <x-app.material-card
                        :title="$material->title"
                        :category="$subject?->name ?? __('Materi Belajar')"
                        :description="$material->description ?: $material->introduction()"
                        :progress="$item['progress']"
                        :icon="$subject?->icon ?: 'book-open'"
                        :href="$item['url'] ?? route('library.material', $material)"
                    />
                @endforeach
            </div>
        @endif
    </section>

@endsection
