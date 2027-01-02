@extends('layouts.landing')

@section('title', __('Belajar Lebih Cerdas, Raih Masa Depan Lebih Baik'))

@php
    $primaryCta = 'group inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-950';
    $secondaryCta = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';

    $badge = 'inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[0.68rem] font-semibold uppercase tracking-[0.18em] text-brand-200';

    $aboutCards = [
        [
            'icon' => 'sparkles',
            'title' => 'Apa itu EduMind AI?',
            'text' => 'Platform belajar digital yang menggabungkan materi pelajaran dengan bantuan kecerdasan buatan dalam satu tempat.',
        ],
        [
            'icon' => 'target',
            'title' => 'Tujuan Kami',
            'text' => 'Membuat proses belajar lebih terarah dan personal, sehingga setiap pelajar tahu apa yang harus dipelajari berikutnya.',
        ],
        [
            'icon' => 'brain-circuit',
            'title' => 'Bagaimana AI Membantu?',
            'text' => 'AI menjelaskan ulang konsep yang sulit, merangkum materi, dan menyesuaikan penjelasan dengan kebutuhanmu.',
        ],
        [
            'icon' => 'graduation-cap',
            'title' => 'Manfaat untuk Pelajar',
            'text' => 'Belajar lebih efisien, latihan lebih terukur, dan perkembangan belajar bisa dipantau dari waktu ke waktu.',
        ],
    ];

    $features = [
        [
            'icon' => 'brain-circuit',
            'title' => 'AI Assistant',
            'text' => 'Asisten belajar berbasis AI yang siap menjawab pertanyaan dan menjelaskan ulang materi dengan bahasa yang mudah.',
            'tone' => 'from-brand-400 via-brand-500 to-brand-700',
        ],
        [
            'icon' => 'book-open',
            'title' => 'Materi Belajar',
            'text' => 'Tempat mempelajari berbagai materi pembelajaran yang tersusun rapi dan mudah diikuti.',
            'tone' => 'from-sky-400 via-sky-500 to-sky-700',
        ],
        [
            'icon' => 'notebook-pen',
            'title' => 'Rangkuman',
            'text' => 'Bantu ringkas poin penting dari materi panjang agar lebih cepat dipahami dan diingat kembali.',
            'tone' => 'from-brand-300 via-fuchsia-400 to-brand-600',
        ],
        [
            'icon' => 'list-checks',
            'title' => 'Latihan Soal',
            'text' => 'Sarana latihan dan evaluasi pemahaman lewat soal-soal yang bisa dikerjakan kapan pun.',
            'tone' => 'from-amber-300 via-amber-400 to-amber-600',
        ],
        [
            'icon' => 'chart-column',
            'title' => 'Statistik Belajar',
            'text' => 'Pantau perkembangan belajar, waktu belajar, dan capaian per mata pelajaran secara visual.',
            'tone' => 'from-emerald-300 via-emerald-400 to-emerald-600',
        ],
        [
            'icon' => 'calendar-days',
            'title' => 'Study Planner',
            'text' => 'Atur jadwal dan target belajar supaya sesi belajar tetap konsisten setiap hari.',
            'tone' => 'from-cyan-300 via-cyan-400 to-sky-600',
        ],
    ];

    $advantages = [
        [
            'icon' => 'user-round',
            'title' => 'Pembelajaran lebih personal',
            'text' => 'Penjelasan disesuaikan dengan materi dan kebutuhan belajarmu.',
        ],
        [
            'icon' => 'brain-circuit',
            'title' => 'Dukungan kecerdasan buatan',
            'text' => 'AI menemani belajar, dari menjawab pertanyaan sampai merangkum materi.',
        ],
        [
            'icon' => 'calendar-days',
            'title' => 'Pengelolaan aktivitas belajar',
            'text' => 'Jadwal, target, dan materi tersusun dalam satu alur yang rapi.',
        ],
        [
            'icon' => 'trending-up',
            'title' => 'Pemantauan perkembangan',
            'text' => 'Lihat progres belajar dan evaluasi pemahaman secara berkala.',
        ],
        [
            'icon' => 'layout-dashboard',
            'title' => 'Tampilan yang mudah digunakan',
            'text' => 'Antarmuka modern dan responsif, nyaman dipakai di desktop maupun ponsel.',
        ],
    ];

    $faqs = [
        [
            'question' => 'Apa itu EduMind AI?',
            'answer' => 'EduMind AI adalah platform belajar berbasis kecerdasan buatan yang membantu pelajar memahami materi, membuat rangkuman, berlatih soal, dan memantau perkembangan belajar dalam satu tempat.',
        ],
        [
            'question' => 'Apakah EduMind AI gratis digunakan?',
            'answer' => 'Kamu bisa membuat akun dan mulai menjelajahi platform tanpa biaya. Selama tahap pengembangan, beberapa fitur masih ditampilkan sebagai pratinjau dan akan terus dilengkapi.',
        ],
        [
            'question' => 'Apakah AI Assistant bisa menggantikan guru?',
            'answer' => 'Tidak. AI Assistant dirancang sebagai teman belajar untuk membantu memahami materi dan berlatih, bukan pengganti guru atau pembimbing.',
        ],
        [
            'question' => 'Bagaimana cara mulai belajar?',
            'answer' => 'Klik tombol Daftar untuk membuat akun, lalu masuk ke dashboard. Dari sana kamu bisa membuka materi, menyusun jadwal, dan memantau progres belajar.',
        ],
        [
            'question' => 'Apakah data belajarku aman?',
            'answer' => 'Akun dilindungi kata sandi yang tersimpan dalam bentuk hash. Pengaturan tampilan dan beberapa preferensi belajar disimpan di perangkatmu sendiri.',
        ],
    ];
@endphp

@section('content')
    {{-- Hero --}}
    <section id="beranda" class="relative flex min-h-[calc(100svh-65px)] scroll-mt-[65px] lg:min-h-[calc(100svh-81px)] lg:scroll-mt-[81px] items-center">
        <div class="mx-auto w-full max-w-[85rem] px-4 py-8 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
            <div class="grid items-center gap-8 sm:gap-12 lg:grid-cols-2 lg:gap-10">
                <div class="animate-fade-up">
                    <span class="{{ $badge }}">
                        <i data-lucide="sparkles" class="size-3.5"></i>
                        {{ __('Pembelajaran Cerdas Berbasis AI') }}
                    </span>

                    <h1 class="mt-5 text-3xl font-semibold leading-[1.1] tracking-tight text-white sm:text-4xl lg:text-[3.1rem]">
                        {{ __('Belajar Lebih Cerdas,') }}
                        <span class="bg-linear-to-r from-brand-300 via-sky-300 to-cyan-300 bg-clip-text text-transparent">
                            {{ __('Raih Masa Depan Lebih Baik.') }}
                        </span>
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-muted sm:text-base">
                        {{ __('EduMind AI hadir untuk menemani perjalanan belajarmu dengan teknologi kecerdasan buatan yang cerdas, interaktif, dan menyenangkan.') }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                        @auth
                            <a href="{{ route('dashboard') }}" class="{{ $primaryCta }}">
                                <i data-lucide="layout-dashboard" class="size-4"></i>
                                {{ __('Buka Dashboard') }}
                                <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="{{ $primaryCta }}">
                                <i data-lucide="graduation-cap" class="size-4"></i>
                                {{ __('Mulai Sekarang') }}
                                <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
                            </a>
                        @endauth

                        <a href="#fitur" class="{{ $secondaryCta }}">
                            <i data-lucide="sparkles" class="size-4 text-brand-300"></i>
                            {{ __('Jelajahi Fitur') }}
                        </a>
                    </div>

                    @auth
                        <p class="mt-4 text-xs text-muted/70">
                            {{ __('Kamu sudah masuk.') }}
                            <a href="{{ route('dashboard') }}" class="font-medium text-brand-300 underline-offset-4 hover:underline">
                                {{ __('Lanjut ke dashboard') }}
                            </a>
                        </p>
                    @else
                        <p class="mt-4 text-xs text-muted/70">
                            {{ __('Sudah punya akun?') }}
                            <a href="{{ route('login') }}" class="font-medium text-brand-300 underline-offset-4 hover:underline">
                                {{ __('Masuk di sini') }}
                            </a>
                        </p>
                    @endauth
                </div>

                <div class="relative mx-auto w-full max-w-sm select-none sm:max-w-lg">
                    <div aria-hidden="true" class="absolute inset-8 rounded-full bg-brand-500/25 blur-3xl"></div>
                    <div aria-hidden="true" class="absolute inset-x-10 inset-y-16 rounded-full border border-white/5"></div>

                    <img
                        src="{{ asset('images/edumindai-logo.png') }}"
                        alt="{{ __('Maskot Mindy, asisten belajar EduMind AI') }}"
                        width="1536"
                        height="1024"
                        class="relative w-full drop-shadow-[0_25px_60px_rgba(124,58,237,0.45)]"
                    >

                    <div class="absolute left-0 top-6 flex items-center gap-2 rounded-full border border-white/10 bg-night-900/80 px-3 py-1.5 text-[0.68rem] font-medium text-white/80 shadow-lg backdrop-blur-md">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        {{ __('AI Siap Membantu') }}
                    </div>

                    <div class="absolute right-0 top-0 hidden items-center gap-2 rounded-full border border-white/10 bg-night-900/80 px-3 py-1.5 text-[0.68rem] font-medium text-white/80 shadow-lg backdrop-blur-md sm:flex">
                        <i data-lucide="notebook-pen" class="size-3.5 text-brand-300"></i>
                        {{ __('Rangkuman otomatis') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang --}}
    <section id="tentang" class="relative flex min-h-[calc(100svh-65px)] scroll-mt-[65px] lg:min-h-[calc(100svh-81px)] lg:scroll-mt-[81px] items-center border-t border-white/5">
        <div class="mx-auto w-full max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
            <div class="mx-auto max-w-2xl text-center">
                <span class="{{ $badge }}">
                    <i data-lucide="info" class="size-3.5"></i>
                    {{ __('Tentang EduMind AI') }}
                </span>

                <h2 class="mt-4 text-2xl font-semibold tracking-tight text-white sm:text-3xl lg:text-[2.1rem]">
                    {{ __('Teman belajar yang memahami caramu belajar') }}
                </h2>

                <p class="mt-3 text-sm leading-relaxed text-muted sm:text-base">
                    {{ __('EduMind AI dibuat agar belajar tidak lagi terasa membingungkan. Materi, latihan, jadwal, dan bantuan AI disatukan supaya kamu bisa fokus pada hal yang paling penting: memahami pelajaran.') }}
                </p>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($aboutCards as $card)
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-night-800/50 p-4 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:border-brand-400/30">
                        <div aria-hidden="true" class="pointer-events-none absolute -right-10 -top-10 size-28 rounded-full bg-brand-500/10 blur-2xl transition group-hover:bg-brand-500/20"></div>

                        <span class="relative grid size-10 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200">
                            <i data-lucide="{{ $card['icon'] }}" class="size-5"></i>
                        </span>

                        <h3 class="relative mt-3 text-sm font-semibold tracking-tight text-ink">{{ $card['title'] }}</h3>
                        <p class="relative mt-1.5 text-xs leading-relaxed text-muted">{{ $card['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section id="fitur" class="relative flex min-h-[calc(100svh-65px)] scroll-mt-[65px] lg:min-h-[calc(100svh-81px)] lg:scroll-mt-[81px] items-center border-t border-white/5">
        <div class="mx-auto w-full max-w-[85rem] px-4 py-8 sm:px-6 lg:px-8 lg:py-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <span class="{{ $badge }}">
                        <i data-lucide="sparkles" class="size-3.5"></i>
                        {{ __('Fitur Unggulan') }}
                    </span>

                    <h2 class="mt-4 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                        {{ __('Semua yang kamu butuhkan untuk belajar') }}
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-muted">
                        {{ __('Enam fitur utama yang saling melengkapi, dari bertanya ke AI sampai memantau perkembangan belajar.') }}
                    </p>
                </div>

                <a href="{{ route(auth()->check() ? 'dashboard' : 'register') }}" class="{{ $secondaryCta }} shrink-0 py-3">
                    {{ auth()->check() ? 'Buka Dashboard' : 'Coba Sekarang' }}
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as $feature)
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-night-800/50 p-4 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:border-brand-400/30 hover:bg-night-800/70">
                        <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-16 size-36 rounded-full bg-brand-500/10 blur-2xl transition group-hover:bg-brand-500/20"></div>

                        <div class="relative flex items-start justify-between gap-3">
                            <span class="grid size-10 place-items-center rounded-xl bg-linear-to-br {{ $feature['tone'] }} text-white shadow-lg shadow-brand-900/40 ring-1 ring-white/20">
                                <i data-lucide="{{ $feature['icon'] }}" class="size-5"></i>
                            </span>

                            <i data-lucide="arrow-right" class="size-4 shrink-0 text-brand-300 opacity-0 transition group-hover:opacity-100"></i>
                        </div>

                        <h3 class="relative mt-2.5 text-base font-semibold tracking-tight text-ink">{{ $feature['title'] }}</h3>
                        <p class="relative mt-2 line-clamp-2 text-sm leading-relaxed text-muted">{{ $feature['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section id="keunggulan" class="relative flex min-h-[calc(100svh-65px)] scroll-mt-[65px] lg:min-h-[calc(100svh-81px)] lg:scroll-mt-[81px] items-center border-t border-white/5">
        <div class="mx-auto w-full max-w-[85rem] px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-14">
                <div class="lg:col-span-5">
                    <span class="{{ $badge }}">
                        <i data-lucide="award" class="size-3.5"></i>
                        {{ __('Keunggulan') }}
                    </span>

                    <h2 class="mt-5 text-2xl font-semibold tracking-tight text-white sm:text-3xl lg:text-[2.3rem]">
                        {{ __('Belajar lebih terarah, bukan sekadar lebih lama') }}
                    </h2>

                    <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                        {{ __('EduMind AI membantu kamu menentukan langkah belajar berikutnya, menjaga konsistensi, dan melihat sejauh mana pemahamanmu berkembang.') }}
                    </p>

                    <div class="mt-8 hidden rounded-2xl border border-brand-400/20 bg-linear-to-br from-brand-700/20 via-night-800/60 to-night-900/70 p-5 backdrop-blur-xl lg:block">
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-white ring-1 ring-white/20">
                                <i data-lucide="brain-circuit" class="size-5"></i>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-ink">{{ __('Mindy, teman belajar AI-mu') }}</p>
                                <p class="text-xs text-muted">{{ __('Siap membantu kapan pun kamu butuh.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <ul class="grid gap-3 sm:grid-cols-2">
                        @foreach ($advantages as $advantage)
                            <li class="group flex items-start gap-3.5 rounded-2xl border border-white/10 bg-night-800/40 p-4 transition duration-300 hover:border-brand-400/30 hover:bg-night-800/70">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200">
                                    <i data-lucide="{{ $advantage['icon'] }}" class="size-4.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-ink">{{ $advantage['title'] }}</span>
                                    <span class="mt-1 block text-xs leading-relaxed text-muted">{{ $advantage['text'] }}</span>
                                </span>
                            </li>
                        @endforeach

                        <li class="flex items-center justify-center gap-2 rounded-2xl border border-dashed border-white/10 p-4 text-xs text-muted/70 sm:col-span-2">
                            <i data-lucide="check" class="size-4 text-brand-300"></i>
                            {{ __('Semua fitur bisa diakses dari satu dashboard.') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="relative flex min-h-[calc(100svh-65px)] scroll-mt-[65px] lg:min-h-[calc(100svh-81px)] lg:scroll-mt-[81px] items-center border-t border-white/5">
        <div class="mx-auto w-full max-w-[85rem] px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-4">
                    <span class="{{ $badge }}">
                        <i data-lucide="message-circle" class="size-3.5"></i>
                        {{ __('FAQ') }}
                    </span>

                    <h2 class="mt-5 text-2xl font-semibold tracking-tight text-white sm:text-3xl lg:text-[2.3rem]">
                        {{ __('Pertanyaan yang sering diajukan') }}
                    </h2>

                    <p class="mt-4 text-sm leading-relaxed text-muted">
                        {{ __('Belum menemukan jawabanmu? Kirim pertanyaan lewat bagian kontak di bawah.') }}
                    </p>

                    <a href="#kontak" class="{{ $secondaryCta }} mt-6">
                        <i data-lucide="mail" class="size-4 text-brand-300"></i>
                        {{ __('Hubungi Kami') }}
                    </a>
                </div>

                <div class="lg:col-span-8">
                    <div x-data="{ open: 0 }" class="space-y-3">
                        @foreach ($faqs as $index => $faq)
                            <div class="overflow-hidden rounded-2xl border border-white/10 bg-night-800/40 transition hover:border-white/20">
                                <h3>
                                    <button
                                        type="button"
                                        x-on:click="open = open === {{ $index }} ? null : {{ $index }}"
                                        x-bind:aria-expanded="open === {{ $index }} ? 'true' : 'false'"
                                        aria-controls="faq-panel-{{ $index }}"
                                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-medium text-ink outline-none transition hover:bg-white/[0.03] focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                    >
                                        {{ $faq['question'] }}
                                        <i
                                            data-lucide="chevron-down"
                                            class="size-4 shrink-0 text-muted transition-transform duration-300"
                                            x-bind:class="open === {{ $index }} ? 'rotate-180 text-brand-300' : ''"
                                        ></i>
                                    </button>
                                </h3>

                                <div id="faq-panel-{{ $index }}" x-show="open === {{ $index }}" x-cloak class="px-5 pb-5">
                                    <p class="text-sm leading-relaxed text-muted">{{ $faq['answer'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative flex min-h-[calc(100svh-65px)] scroll-mt-[65px] lg:min-h-[calc(100svh-81px)] lg:scroll-mt-[81px] items-center border-t border-white/5">
        <div class="mx-auto w-full max-w-[85rem] px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="relative overflow-hidden rounded-3xl border border-brand-400/20 bg-linear-to-br from-brand-700/40 via-night-800/80 to-night-900/90 px-6 py-12 text-center shadow-[0_35px_90px_-40px_rgba(0,0,0,0.95)] backdrop-blur-xl sm:px-10 lg:py-16">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                    <div class="absolute -left-20 top-[-30%] size-72 rounded-full bg-brand-500/25 blur-[100px]"></div>
                    <div class="absolute -right-16 bottom-[-40%] size-72 rounded-full bg-sky-500/20 blur-[100px]"></div>
                    <div class="absolute inset-x-16 top-0 h-px bg-linear-to-r from-transparent via-brand-300/70 to-transparent"></div>
                </div>

                <div class="relative mx-auto max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[0.68rem] font-semibold uppercase tracking-[0.18em] text-brand-100">
                        <i data-lucide="sparkles" class="size-3.5"></i>
                        {{ __('Mulai Hari Ini') }}
                    </span>

                    <h2 class="mt-5 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl lg:text-[2.5rem]">
                        {{ __('Siap Memulai Perjalanan Belajarmu?') }}
                    </h2>

                    <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-brand-100/75 sm:text-base">
                        {{ __('Jadikan proses belajar lebih mudah, terarah, dan menyenangkan bersama EduMind AI.') }}
                    </p>

                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('dashboard') }}" class="{{ $primaryCta }}">
                                <i data-lucide="layout-dashboard" class="size-4"></i>
                                {{ __('Buka Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="{{ $primaryCta }}">
                                <i data-lucide="graduation-cap" class="size-4"></i>
                                {{ __('Daftar Sekarang') }}
                                <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
                            </a>

                            <a href="{{ route('login') }}" class="{{ $secondaryCta }}">
                                {{ __('Masuk') }}
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
