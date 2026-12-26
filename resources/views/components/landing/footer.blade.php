@php
    $navigation = [
        ['label' => 'Beranda', 'href' => '#beranda'],
        ['label' => 'Tentang Kami', 'href' => '#tentang'],
        ['label' => 'Fitur', 'href' => '#fitur'],
        ['label' => 'FAQ', 'href' => '#faq'],
    ];

    $features = [
        'AI Assistant',
        'Materi Belajar',
        'Rangkuman',
        'Latihan Soal',
        'Statistik Belajar',
        'Study Planner',
    ];
@endphp

<footer id="kontak" class="relative scroll-mt-24 border-t border-white/5 bg-night-900/60">
    <div class="mx-auto max-w-[85rem] px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-auth.logo href="{{ url('/') }}" size="sm" :tagline="true" />

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-muted">
                    {{ __('EduMind AI adalah teman belajar berbasis kecerdasan buatan yang membantu pelajar memahami materi, merangkum pelajaran, berlatih soal, dan menjaga ritme belajar tetap teratur.') }}
                </p>

                <span class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-200">
                    <i data-lucide="sparkles" class="size-3"></i>
                    {{ __('Platform Belajar Berbasis AI') }}
                </span>
            </div>

            <nav aria-label="{{ __('Navigasi footer') }}" class="lg:col-span-2">
                <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted/70">{{ __('Navigasi') }}</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($navigation as $item)
                        <li>
                            <a
                                href="{{ $item['href'] }}"
                                class="rounded text-muted transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="lg:col-span-2">
                <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted/70">{{ __('Fitur') }}</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-muted">
                    @foreach ($features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted/70">{{ __('Kontak') }}</h2>

                <p class="mt-4 text-sm leading-relaxed text-muted">
                    {{ __('Ada pertanyaan tentang EduMind AI? Kirim pesan lewat email berikut.') }}
                </p>

                <a
                    href="mailto:mochfahmi070@gmail.com"
                    class="mt-4 inline-flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm font-medium text-ink outline-none transition hover:border-brand-400/40 hover:bg-brand-500/10 focus-visible:ring-2 focus-visible:ring-brand-400/60"
                >
                    <i data-lucide="mail" class="size-4 text-brand-300"></i>
                    mochfahmi070@gmail.com
                </a>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300"
                        >
                            <i data-lucide="layout-dashboard" class="size-4"></i>
                            {{ __('Buka Dashboard') }}
                        </a>
                    @else
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300"
                        >
                            {{ __('Daftar Sekarang') }}
                        </a>

                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            {{ __('Masuk') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-2 border-t border-white/5 pt-6 text-xs text-muted/60 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-1.5">
                <i data-lucide="sparkles" class="size-3.5 text-brand-300"></i>
                Dibangun dengan Laravel &amp; Tailwind CSS
            </p>
        </div>
    </div>
</footer>
