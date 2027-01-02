@php
    $links = [
        ['label' => 'Beranda', 'href' => '#beranda'],
        ['label' => 'Tentang Kami', 'href' => '#tentang'],
        ['label' => 'Fitur', 'href' => '#fitur'],
        ['label' => 'FAQ', 'href' => '#faq'],
        ['label' => 'Kontak', 'href' => '#kontak'],
    ];
@endphp

<header
    x-data="{ open: false }"
    x-on:keydown.escape.window="open = false"
    class="sticky top-0 z-50 border-b border-white/5 bg-night-950/75 backdrop-blur-xl"
>
    <div class="mx-auto flex h-16 max-w-[85rem] items-center gap-3 px-4 sm:gap-4 sm:px-6 lg:h-20 lg:px-8">
        <div class="hidden shrink-0 sm:block">
            <x-auth.logo href="{{ url('/') }}" size="sm" :tagline="true" />
        </div>

        <div class="shrink-0 sm:hidden">
            <x-auth.logo href="{{ url('/') }}" size="sm" />
        </div>

        <nav aria-label="{{ __('Navigasi utama') }}" class="ml-auto hidden items-center gap-1 lg:flex">
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-2 lg:ml-0">
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-950"
                >
                    <i data-lucide="layout-dashboard" class="size-4"></i>
                    {{ __('Dashboard') }}
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="rounded-xl px-3 py-2.5 text-sm font-medium text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:px-4"
                >
                    {{ __('Masuk') }}
                </a>

                <a
                    href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-950 sm:px-4"
                >
                    {{ __('Daftar') }}
                </a>
            @endauth

            <button
                type="button"
                x-on:click="open = ! open"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                aria-controls="mobile-menu"
                aria-label="{{ __('Buka menu navigasi') }}"
                class="grid size-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
            >
                <i data-lucide="menu" x-show="! open" class="size-5"></i>
                <i data-lucide="x" x-show="open" x-cloak class="size-5"></i>
            </button>
        </div>
    </div>

    <div
        id="mobile-menu"
        x-show="open"
        x-cloak
        class="border-t border-white/5 bg-night-950/95 backdrop-blur-xl lg:hidden"
    >
        <nav aria-label="{{ __('Navigasi mobile') }}" class="mx-auto flex max-w-[85rem] flex-col gap-1 px-4 py-4 sm:px-6">
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    x-on:click="open = false"
                    class="rounded-xl px-3 py-2.5 text-sm font-medium text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
