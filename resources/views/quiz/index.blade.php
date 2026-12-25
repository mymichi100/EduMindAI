@extends('layouts.app')

@section('title', __('Latihan Soal'))

@php
    $demoMode = $demoMode ?? false;
    $recentTag = $demoMode ? 'div' : 'a';
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $tones = [
        'brand' => 'bg-brand-500/15 text-brand-200 ring-brand-400/20',
        'sky' => 'bg-sky-400/10 text-sky-300 ring-sky-400/20',
        'amber' => 'bg-amber-400/10 text-amber-300 ring-amber-400/20',
        'emerald' => 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/20',
    ];
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Latihan Soal') }}</span>
    </nav>

    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Latihan Soal') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                {{ __('Uji pemahamanmu dengan latihan interaktif, dapatkan nilai otomatis, lalu pelajari pembahasan setiap soal.') }}
            </p>
        </div>

        <a href="{{ route('quiz.create') }}" class="{{ $primary }} shrink-0">
            <i data-lucide="play" class="size-4"></i>
            {{ __('Mulai Latihan') }}
        </a>
    </div>

    @if ($demoMode)
        <div class="mt-4 flex items-start gap-2.5 rounded-2xl border border-brand-400/25 bg-brand-500/10 px-4 py-3 text-xs leading-relaxed text-brand-100">
            <i data-lucide="sparkles" class="mt-0.5 size-4 shrink-0 text-brand-200"></i>
            <p>{{ __('Mode demo Super Admin: halaman ini menampilkan data contoh. Data contoh tidak disimpan ke database dan tidak memengaruhi data siswa.') }}</p>
        </div>
    @endif

    {{-- Statistik ringkas --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-app.stat-card label="{{ __('Total Latihan') }}" :value="$attemptCount" icon="list-checks" badge="" hint="{{ $totalQuestions }} soal tersedia di bank soal" hint-icon="database" />
        <x-app.stat-card label="{{ __('Rata-rata Nilai') }}" :value="$averageScore" icon="chart-line" tone="emerald" badge="" hint="{{ __('Dihitung dari semua latihan selesai') }}" />
        <x-app.stat-card label="{{ __('Nilai Tertinggi') }}" :value="$bestScore" icon="trophy" tone="amber" badge="" hint="{{ __('Pencapaian terbaikmu sejauh ini') }}" />
        <x-app.stat-card
            label="{{ __('Nilai Terakhir') }}"
            :value="$lastAttempt?->score ?? '—'"
            icon="history"
            tone="sky"
            badge=""
            :hint="$lastAttempt ? 'Dikerjakan '.$lastAttempt->completed_at?->locale(app()->getLocale())->translatedFormat('d F Y') : 'Belum ada latihan yang selesai'"
        />
    </div>

    {{-- Kategori mata pelajaran --}}
    <section class="mt-6" aria-labelledby="kategori-latihan">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 id="kategori-latihan" class="text-base font-semibold tracking-tight text-ink">{{ __('Kategori Mata Pelajaran') }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ __('Pilih kategori, lalu atur materi, tingkat kesulitan, dan jumlah soal.') }}</p>
            </div>
            <span class="text-xs text-muted/70">{{ $catalog->count() }} kategori &middot; {{ $totalQuestions }} soal</span>
        </div>

        @if ($catalog->isEmpty())
            <x-app.empty-state icon="list-checks" title="{{ __('Belum ada soal tersedia') }}" description="{{ __('Bank soal belum diisi. Jalankan seeder kuis untuk menambahkan soal latihan.') }}" />
        @else
            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($catalog as $subject)
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition duration-300 hover:border-white/20">
                        <div class="flex items-start gap-3">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl ring-1 {{ $tones[$subject['color']] ?? $tones['brand'] }}">
                                <i data-lucide="{{ $subject['icon'] }}" class="size-5"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-sm font-semibold tracking-tight text-ink">{{ $subject['name'] }}</h3>
                                <p class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-muted">{{ $subject['description'] }}</p>
                            </div>
                        </div>

                        <p class="mt-3.5 flex items-center gap-1.5 text-xs text-muted/80">
                            <i data-lucide="file-question" class="size-3.5 text-brand-300"></i>
                            {{ $subject['questions'] }} soal tersedia
                        </p>

                        <a
                            href="{{ route('quiz.create', ['subject' => $subject['id']]) }}"
                            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <i data-lucide="play" class="size-4"></i>
                            {{ __('Mulai latihan') }}
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <div class="mt-6 grid gap-5 lg:grid-cols-12 lg:items-start">
        {{-- Grafik perkembangan --}}
        <section class="{{ $card }} lg:col-span-7" aria-labelledby="perkembangan-nilai">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="perkembangan-nilai" class="text-base font-semibold tracking-tight text-ink">{{ __('Perkembangan Nilai') }}</h2>
                    <p class="mt-0.5 text-xs text-muted">{{ __('Grafik nilai 8 latihan terakhir yang kamu selesaikan. Lihat naik turunnya untuk tahu materi yang perlu diulang.') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($favoriteSubject)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted/80">
                            <i data-lucide="star" class="size-3 text-amber-300"></i>
                            Sering dilatih: {{ $favoriteSubject }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted/80">
                        {{ count($trend) }} latihan &middot; rata-rata {{ $averageScore }}
                    </span>
                </div>
            </div>

            <div class="mt-4">
                @if (count($trend) === 0)
                    <x-app.empty-state
                        icon="chart-line"
                        title="{{ __('Belum ada perkembangan nilai') }}"
                        description="{{ __('Grafik perkembangan nilai akan muncul di sini setelah kamu menyelesaikan latihan pertama. Setiap latihan yang selesai menambah satu titik pada grafik.') }}"
                    />
                @else
                    <x-app.trend-chart :series="$trend" unit="poin" tone="brand" id="quiz-trend" aria-label="{{ __('Grafik perkembangan nilai latihan soal') }}" />
                @endif
            </div>
        </section>

        {{-- Riwayat terbaru --}}
        <section class="{{ $card }} lg:col-span-5" aria-labelledby="riwayat-terbaru">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="riwayat-terbaru" class="text-base font-semibold tracking-tight text-ink">{{ __('Riwayat Terbaru') }}</h2>
                    <p class="mt-0.5 text-xs text-muted">{{ __('Lima latihan terakhir yang kamu selesaikan, lengkap dengan nilai dan jumlah soal.') }}</p>
                    <p class="mt-1 text-[0.68rem] text-muted/70">{{ $recentAttempts->count() }} latihan ditampilkan &middot; {{ $attemptCount }} latihan selesai</p>
                </div>
                @unless ($demoMode)
                    <a href="{{ route('quiz.history') }}" class="shrink-0 rounded text-xs font-medium text-brand-200 outline-none transition hover:text-brand-100 focus-visible:ring-2 focus-visible:ring-brand-400/60">
                        {{ __('Lihat semua') }}
                    </a>
                @endunless
            </div>

            @if ($recentAttempts->isEmpty())
                <x-app.empty-state icon="history" title="{{ __('Belum ada riwayat') }}" description="{{ __('Riwayat latihan akan muncul di sini setelah kamu menyelesaikan latihan pertama. Kamu bisa melihat nilai, jumlah soal, dan membuka pembahasan dari sini.') }}" />
            @else
                <ul class="mt-4 space-y-2.5">
                    @foreach ($recentAttempts as $attempt)
                        <li>
                            <{{ $recentTag }}
                                @unless ($demoMode)
                                    href="{{ route('quiz.attempt.result', $attempt) }}"
                                @endunless
                                class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 transition {{ $demoMode ? 'cursor-default' : 'hover:border-white/15 hover:bg-white/[0.05] focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60' }}"
                            >
                                <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-500/15 text-xs font-semibold text-brand-100">
                                    {{ $attempt->score }}
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-medium text-ink">{{ $attempt->quiz->subject?->name }} &middot; {{ $attempt->quiz->topic?->name }}</span>
                                    <span class="mt-0.5 block text-[0.7rem] text-muted/70">
                                        {{ $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') }} &middot; {{ $attempt->question_count }} soal
                                    </span>
                                </span>
                                @unless ($demoMode)
                                    <i data-lucide="chevron-right" class="size-4 shrink-0 text-muted/50"></i>
                                @endunless
                            </{{ $recentTag }}>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
