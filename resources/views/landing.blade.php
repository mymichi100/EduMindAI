@extends('layouts.landing')

@section('title', __('Belajar Lebih Cerdas, Raih Masa Depan Lebih Baik'))

@php
    $primaryCta = 'group inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white outline-none transition duration-200 hover:bg-brand-500 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-950';
    $secondaryCta = 'inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-medium text-muted outline-none transition duration-200 hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';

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
            'featured' => true,
        ],
        [
            'icon' => 'book-open',
            'title' => 'Materi Belajar',
            'text' => 'Tempat mempelajari berbagai materi pembelajaran yang tersusun rapi dan mudah diikuti.',
        ],
        [
            'icon' => 'notebook-pen',
            'title' => 'Rangkuman',
            'text' => 'Bantu ringkas poin penting dari materi panjang agar lebih cepat dipahami dan diingat kembali.',
        ],
        [
            'icon' => 'list-checks',
            'title' => 'Latihan Soal',
            'text' => 'Sarana latihan dan evaluasi pemahaman lewat soal-soal yang bisa dikerjakan kapan pun.',
        ],
        [
            'icon' => 'chart-column',
            'title' => 'Statistik Belajar',
            'text' => 'Pantau perkembangan belajar, waktu belajar, dan capaian per mata pelajaran secara visual.',
        ],
        [
            'icon' => 'calendar-days',
            'title' => 'Study Planner',
            'text' => 'Atur jadwal dan target belajar supaya sesi belajar tetap konsisten setiap hari.',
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
    <section id="beranda" class="landing-section relative border-b border-white/[0.06]">
        <div class="mx-auto grid w-full max-w-[85rem] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12 lg:px-8">
            <div class="animate-fade-up">
                <h1 class="font-display text-[2.65rem] leading-[1.04] text-ink sm:text-6xl lg:text-[4.35rem]">
                    {{ __('Belajar Lebih Cerdas,') }}
                    <span class="block text-brand-300">{{ __('Raih Masa Depan Lebih Baik.') }}</span>
                </h1>

                <p class="mt-6 max-w-xl text-[0.98rem] leading-relaxed text-muted sm:text-base">
                    {{ __('EduMind AI hadir untuk menemani perjalanan belajarmu dengan teknologi kecerdasan buatan yang cerdas, interaktif, dan menyenangkan.') }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ $primaryCta }}">
                            <i data-lucide="layout-dashboard" class="size-4"></i>
                            {{ __('Buka Dashboard') }}
                            <i data-lucide="arrow-right" class="size-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="{{ $primaryCta }}">
                            <i data-lucide="graduation-cap" class="size-4"></i>
                            {{ __('Mulai Sekarang') }}
                            <i data-lucide="arrow-right" class="size-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
                        </a>
                    @endauth

                    <a href="#fitur" class="{{ $secondaryCta }}">
                        {{ __('Jelajahi Fitur') }}
                        <i data-lucide="arrow-down" class="size-4"></i>
                    </a>
                </div>

                @auth
                    <p class="mt-5 text-sm text-muted/80">
                        {{ __('Kamu sudah masuk.') }}
                        <a href="{{ route('dashboard') }}" class="font-medium text-brand-300 underline-offset-4 hover:underline">
                            {{ __('Lanjut ke dashboard') }}
                        </a>
                    </p>
                @else
                    <p class="mt-5 text-sm text-muted/80">
                        {{ __('Sudah punya akun?') }}
                        <a href="{{ route('login') }}" class="font-medium text-brand-300 underline-offset-4 hover:underline">
                            {{ __('Masuk di sini') }}
                        </a>
                    </p>
                @endauth
            </div>

            <div class="relative mx-auto w-full max-w-md sm:max-w-lg">
                <div class="overflow-hidden rounded-3xl border border-white/10 bg-night-900">
                    <img
                        src="{{ asset('images/edumindai-logo.png') }}"
                        alt="{{ __('Maskot Mindy, asisten belajar EduMind AI') }}"
                        width="1536"
                        height="1024"
                        class="h-auto w-full"
                    >
                </div>

                <div class="absolute -bottom-4 left-4 flex items-center gap-2 rounded-full border border-white/10 bg-night-800/95 px-3.5 py-2 text-xs font-medium text-ink shadow-overlay sm:left-6">
                    <span class="size-1.5 rounded-full bg-emerald-400"></span>
                    {{ __('AI Siap Membantu') }}
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang --}}
    <section id="tentang" class="landing-section relative">
        <div class="mx-auto w-full max-w-[85rem] px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <h2 class="font-display text-[2rem] leading-[1.12] text-white sm:text-[2.5rem]">
                        {{ __('Teman belajar yang memahami caramu belajar') }}
                    </h2>

                    <p class="mt-4 max-w-lg text-[0.95rem] leading-relaxed text-muted">
                        {{ __('EduMind AI dibuat agar belajar tidak lagi terasa membingungkan. Materi, latihan, jadwal, dan bantuan AI disatukan supaya kamu bisa fokus pada hal yang paling penting: memahami pelajaran.') }}
                    </p>
                </div>

                <div class="grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:col-span-7">
                    @foreach ($aboutCards as $card)
                        <article class="border-t border-white/10 pt-5">
                            <div class="flex items-center gap-3">
                                <i data-lucide="{{ $card['icon'] }}" class="size-[1.1rem] shrink-0 text-brand-300"></i>
                                <h3 class="text-base font-semibold tracking-tight text-ink">{{ $card['title'] }}</h3>
                            </div>
                            <p class="mt-2 pl-[1.85rem] text-sm leading-relaxed text-muted">{{ $card['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section id="fitur" class="landing-section relative border-t border-white/[0.06]">
        <div class="mx-auto w-full max-w-[85rem] px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h2 class="font-display text-[2rem] leading-[1.12] text-white sm:text-[2.5rem]">
                        {{ __('Semua yang kamu butuhkan untuk belajar') }}
                    </h2>

                    <p class="mt-4 text-[0.95rem] leading-relaxed text-muted">
                        {{ __('Enam fitur utama yang saling melengkapi, dari bertanya ke AI sampai memantau perkembangan belajar.') }}
                    </p>
                </div>

                <a href="{{ route(auth()->check() ? 'dashboard' : 'register') }}" class="{{ $secondaryCta }} shrink-0">
                    {{ auth()->check() ? 'Buka Dashboard' : 'Coba Sekarang' }}
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as $feature)
                    <article class="group relative flex flex-col rounded-2xl border p-6 transition duration-200 hover:bg-night-900 {{ ($feature['featured'] ?? false) ? 'border-brand-400/25 bg-night-900/80 hover:border-brand-400/40' : 'border-white/10 bg-night-900/60 hover:border-brand-400/30' }}">
                        <div class="flex items-center justify-between gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-300">
                                <i data-lucide="{{ $feature['icon'] }}" class="size-5"></i>
                            </span>

                            <i data-lucide="arrow-up-right" class="size-4 shrink-0 text-muted/50 transition group-hover:text-brand-300"></i>
                        </div>

                        <div>
                            <h3 class="mt-4 text-base font-semibold tracking-tight text-ink">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $feature['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section id="keunggulan" class="landing-section relative border-t border-white/[0.06]">
        <div class="mx-auto w-full max-w-[85rem] px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-14">
                <div class="lg:col-span-5">
                    <h2 class="font-display text-[2rem] leading-[1.12] text-white sm:text-[2.5rem]">
                        {{ __('Belajar lebih terarah, bukan sekadar lebih lama') }}
                    </h2>

                    <p class="mt-4 max-w-lg text-[0.95rem] leading-relaxed text-muted">
                        {{ __('EduMind AI membantu kamu menentukan langkah belajar berikutnya, menjaga konsistensi, dan melihat sejauh mana pemahamanmu berkembang.') }}
                    </p>

                    <div class="mt-8 hidden items-center gap-3 border-t border-white/10 pt-6 lg:flex">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-300">
                            <i data-lucide="brain-circuit" class="size-4"></i>
                        </span>
                        <p class="text-sm text-muted">
                            <span class="font-medium text-ink">{{ __('Mindy, teman belajar AI-mu') }}</span>
                            &mdash; {{ __('Siap membantu kapan pun kamu butuh.') }}
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <ul class="grid gap-4 sm:grid-cols-2">
                        @foreach ($advantages as $advantage)
                            <li class="group flex items-start gap-3.5 rounded-2xl border border-white/10 bg-night-900/50 p-5 transition duration-200 hover:border-brand-400/25 hover:bg-night-900">
                                <span class="grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-300">
                                    <i data-lucide="{{ $advantage['icon'] }}" class="size-4"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-ink">{{ $advantage['title'] }}</span>
                                    <span class="mt-1 block text-sm leading-relaxed text-muted">{{ $advantage['text'] }}</span>
                                </span>
                            </li>
                        @endforeach

                        <li class="flex items-center gap-2.5 rounded-2xl border border-dashed border-white/10 p-5 text-sm text-muted sm:col-span-2">
                            <i data-lucide="check" class="size-4 shrink-0 text-brand-300"></i>
                            {{ __('Semua fitur bisa diakses dari satu dashboard.') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="landing-section relative border-t border-white/[0.06]">
        <div class="mx-auto w-full max-w-[85rem] px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-4">
                    <h2 class="font-display text-[2rem] leading-[1.12] text-white sm:text-[2.5rem]">
                        {{ __('Pertanyaan yang sering diajukan') }}
                    </h2>

                    <p class="mt-4 max-w-sm text-[0.95rem] leading-relaxed text-muted">
                        {{ __('Belum menemukan jawabanmu? Kirim pertanyaan lewat bagian kontak di bawah.') }}
                    </p>

                    <a href="#kontak" class="{{ $secondaryCta }} mt-6">
                        <i data-lucide="mail" class="size-4 text-brand-300"></i>
                        {{ __('Hubungi Kami') }}
                    </a>
                </div>

                <div class="lg:col-span-8">
                    <div x-data="{ open: 0 }" class="divide-y divide-white/[0.07] rounded-2xl border border-white/10 bg-night-900/50 px-5 sm:px-6">
                        @foreach ($faqs as $index => $faq)
                            <div>
                                <h3>
                                    <button
                                        type="button"
                                        x-on:click="open = open === {{ $index }} ? null : {{ $index }}"
                                        x-bind:aria-expanded="open === {{ $index }} ? 'true' : 'false'"
                                        aria-controls="faq-panel-{{ $index }}"
                                        class="flex w-full items-center justify-between gap-4 rounded-lg py-5 text-left text-[0.95rem] font-medium text-ink outline-none transition hover:text-brand-200 focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                    >
                                        {{ $faq['question'] }}
                                        <i
                                            data-lucide="chevron-down"
                                            class="size-4 shrink-0 text-muted transition-transform duration-200"
                                            x-bind:class="open === {{ $index }} ? 'rotate-180 text-brand-300' : ''"
                                        ></i>
                                    </button>
                                </h3>

                                <div id="faq-panel-{{ $index }}" x-show="open === {{ $index }}" x-cloak class="pb-5 pr-8">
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
    <section class="landing-section relative border-t border-white/[0.06]">
        <div class="mx-auto w-full max-w-[85rem] px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl border border-brand-400/20 bg-night-900 px-6 py-14 text-center sm:px-10 lg:py-16">

                <div class="relative mx-auto max-w-2xl">
                    <h2 class="font-display text-[2.1rem] leading-[1.1] text-white sm:text-[2.75rem]">
                        {{ __('Siap Memulai Perjalanan Belajarmu?') }}
                    </h2>

                    <p class="mx-auto mt-4 max-w-xl text-[0.95rem] leading-relaxed text-muted">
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
                                <i data-lucide="arrow-right" class="size-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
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
