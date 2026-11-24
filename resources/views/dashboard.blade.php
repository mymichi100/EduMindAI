@extends('layouts.app')

@section('title', 'Dashboard')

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
                    EduMindAI
                </span>

                <h1 class="text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl lg:text-[2.1rem]">
                    Selamat Datang di EduMindAI!
                </h1>

                <p class="max-w-lg text-sm leading-relaxed text-brand-100/75 sm:text-[0.95rem]">
                    Teman belajar cerdas yang siap membantu kamu memahami materi, meningkatkan kemampuan, dan mencapai tujuan pembelajaran.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button
                        type="button"
                        x-on:click="$dispatch('toast', { message: 'Fitur sedang dalam pengembangan' })"
                        class="group inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900"
                    >
                        <i data-lucide="graduation-cap" class="size-4"></i>
                        Mulai Belajar
                        <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
                    </button>

                    <span class="text-xs text-muted/70">Belajar sesuai ritmemu, kapan saja.</span>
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

    {{-- Statistik --}}
    <section class="mt-8" aria-labelledby="ringkasan-aktivitas">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="ringkasan-aktivitas" class="text-lg font-semibold tracking-tight text-ink">Ringkasan Aktivitas</h2>
                <p class="mt-1 text-sm text-muted">Angka berikut masih berupa data contoh sampai integrasi backend tersedia.</p>
            </div>

            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                <i data-lucide="circle-alert" class="size-3.5"></i>
                Data dummy
            </span>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-app.stat-card
                label="Materi Dipelajari"
                value="12"
                unit="materi"
                icon="book-open"
                hint="Contoh data minggu ini"
                tone="brand"
            />

            <x-app.stat-card
                label="Percakapan AI"
                value="34"
                unit="sesi"
                icon="message-circle"
                hint="Contoh data interaksi"
                tone="sky"
            />

            <x-app.stat-card
                label="Rata-rata Nilai"
                value="86"
                unit="/ 100"
                icon="target"
                hint="Contoh nilai latihan"
                tone="amber"
            />

            <x-app.stat-card
                label="Waktu Belajar"
                value="6,5"
                unit="jam"
                icon="clock"
                hint="Contoh durasi mingguan"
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
                        Perkembangan Belajar
                    </h2>
                    <p class="mt-1 text-xs text-muted">Aktivitas 7 hari terakhir (contoh).</p>
                </div>

                <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                    Data dummy
                </span>
            </div>

            <div class="mt-5">
                <svg viewBox="0 0 640 210" class="h-44 w-full sm:h-52" role="img" aria-label="Grafik contoh perkembangan belajar selama tujuh hari terakhir">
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

                    <path
                        d="M8 170 L98 146 L188 152 L278 112 L368 124 L458 78 L548 86 L632 42 L632 198 L8 198 Z"
                        fill="url(#activity-area)"
                    />
                    <path
                        d="M8 170 L98 146 L188 152 L278 112 L368 124 L458 78 L548 86 L632 42"
                        fill="none"
                        stroke="url(#activity-line)"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        vector-effect="non-scaling-stroke"
                    />

                    <circle cx="632" cy="42" r="4" fill="#c4b5fd" stroke="#0b1120" stroke-width="2" />
                </svg>

                <div class="mt-2 flex justify-between text-[0.65rem] font-medium uppercase tracking-[0.1em] text-muted/60">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
            </div>

            <div class="mt-6 grid gap-3 border-t border-white/5 pt-5 sm:grid-cols-3">
                <div>
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">Total belajar</p>
                    <p class="mt-1 text-lg font-semibold text-ink">6j 30m</p>
                </div>
                <div>
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">Materi selesai</p>
                    <p class="mt-1 text-lg font-semibold text-ink">12</p>
                </div>
                <div>
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-muted/60">Kuis dikerjakan</p>
                    <p class="mt-1 text-lg font-semibold text-ink">5</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-base font-semibold tracking-tight text-ink">Progress Pembelajaran</h2>
                <i data-lucide="book-open-check" class="size-4.5 text-brand-300"></i>
            </div>

            <p class="mt-1 text-xs text-muted">Contoh capaian per mata pelajaran.</p>

            <div class="mt-5 space-y-5">
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-ink">
                            <i data-lucide="calculator" class="size-4 text-brand-300"></i>
                            Matematika
                        </span>
                        <span class="text-xs font-semibold text-muted">82%</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600" style="width: 82%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-ink">
                            <i data-lucide="flask-conical" class="size-4 text-sky-300"></i>
                            Fisika
                        </span>
                        <span class="text-xs font-semibold text-muted">64%</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-linear-to-r from-sky-400 to-sky-500" style="width: 64%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-ink">
                            <i data-lucide="languages" class="size-4 text-amber-300"></i>
                            Bahasa Inggris
                        </span>
                        <span class="text-xs font-semibold text-muted">45%</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-linear-to-r from-amber-300 to-amber-500" style="width: 45%"></div>
                    </div>
                </div>
            </div>

            <p class="mt-6 rounded-xl border border-white/5 bg-white/[0.03] px-3 py-2.5 text-[0.7rem] leading-relaxed text-muted/70">
                Progress ini hanya ilustrasi tampilan dan belum terhubung ke aktivitas belajarmu.
            </p>
        </div>
    </section>

    {{-- Materi terbaru --}}
    <section class="mt-8" aria-labelledby="materi-terbaru">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="materi-terbaru" class="text-lg font-semibold tracking-tight text-ink">Materi Terbaru</h2>
                <p class="mt-1 text-sm text-muted">Contoh tampilan materi — belum diambil dari database.</p>
            </div>

            <button
                type="button"
                x-on:click="$dispatch('toast', { message: 'Fitur sedang dalam pengembangan' })"
                class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-sm font-medium text-brand-300 transition hover:text-brand-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
            >
                Lihat semua
                <i data-lucide="arrow-right" class="size-4"></i>
            </button>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <x-app.material-card
                title="Persamaan Kuadrat"
                category="Matematika"
                description="Pelajari bentuk umum, akar-akar persamaan, dan cara menyelesaikan soal dengan rumus kuadrat."
                :progress="75"
                icon="calculator"
            />

            <x-app.material-card
                title="Hukum Newton"
                category="Fisika"
                description="Pahami tiga hukum gerak Newton beserta contoh penerapannya dalam kehidupan sehari-hari."
                :progress="40"
                icon="flask-conical"
            />

            <x-app.material-card
                title="Narrative Text"
                category="Bahasa Inggris"
                description="Kenali struktur narrative text dan latihan menulis cerita pendek dengan tenses yang tepat."
                :progress="20"
                icon="languages"
            />
        </div>
    </section>

    {{-- AI Assistant --}}
    <section class="mt-8" aria-labelledby="ai-assistant">
        <div class="relative overflow-hidden rounded-3xl border border-brand-400/20 bg-linear-to-br from-brand-700/25 via-night-800/70 to-night-900/80 p-6 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-8">
            <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-20 size-64 rounded-full bg-brand-500/20 blur-[90px]"></div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-12 top-0 h-px bg-linear-to-r from-transparent via-brand-300/60 to-transparent"></div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-lg">
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/20">
                            <i data-lucide="brain-circuit" class="size-5"></i>
                        </span>

                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-200">
                            <i data-lucide="sparkles" class="size-3"></i>
                            AI Assistant
                        </span>
                    </div>

                    <h2 id="ai-assistant" class="mt-4 text-xl font-semibold tracking-tight text-white sm:text-2xl">
                        Belajar Lebih Mudah dengan AI
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-brand-100/75">
                        Tanyakan konsep yang sulit, minta penjelasan ulang, atau minta rangkuman materi. AI Assistant siap menemanimu belajar kapan pun.
                    </p>
                </div>

                <div class="w-full lg:max-w-md">
                    <label for="ai-question" class="sr-only">Tulis pertanyaan untuk AI Assistant</label>

                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-muted/70">
                            <i data-lucide="message-circle" class="size-4"></i>
                        </span>
                        <input
                            id="ai-question"
                            type="text"
                            placeholder="Tulis pertanyaanmu di sini..."
                            autocomplete="off"
                            class="w-full rounded-xl border border-white/10 bg-night-950/60 py-3 pl-11 pr-4 text-sm text-ink outline-none transition placeholder:text-muted/50 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                        >
                    </div>

                    <button
                        type="button"
                        x-on:click="$dispatch('toast', { message: 'Fitur sedang dalam pengembangan' })"
                        class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900"
                    >
                        <i data-lucide="send" class="size-4"></i>
                        Tanya AI
                    </button>

                    <p class="mt-2 text-center text-[0.68rem] text-muted/60">
                        Integrasi AI belum aktif pada tahap ini.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
