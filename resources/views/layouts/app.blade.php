<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1120">
    <meta name="description" content="Dashboard belajar {{ config('app.name') }}.">

    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    @include('partials.theme-script')

    @include('partials.locale-script')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-night-950 font-sans text-ink">
    <div
        x-data="{
            sidebarOpen: false,
            profileOpen: false,
            toastMessage: '',
            toastVisible: false,
            toastTimer: null,
            notify(message = 'Fitur sedang dalam pengembangan') {
                this.toastMessage = message;
                this.toastVisible = true;
                clearTimeout(this.toastTimer);
                this.toastTimer = setTimeout(() => { this.toastVisible = false; }, 2800);
            },
        }"
        x-on:toast.window="notify($event.detail?.message)"
        x-on:keydown.escape.window="sidebarOpen = false; profileOpen = false"
        class="relative min-h-screen"
    >
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-40 right-[-10%] size-[34rem] rounded-full bg-brand-700/15 blur-[140px]"></div>
            <div class="absolute bottom-[-20%] left-[-10%] size-[28rem] rounded-full bg-brand-500/10 blur-[140px]"></div>
        </div>

        {{-- Mobile drawer backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            x-on:click="sidebarOpen = false"
            aria-hidden="true"
            class="fixed inset-0 z-40 bg-night-950/80 backdrop-blur-sm lg:hidden"
        ></div>

        <x-app.sidebar />

        <div class="relative lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-white/5 bg-night-950/80 backdrop-blur-xl">
                <div class="flex flex-wrap items-center gap-3 px-4 py-3.5 sm:gap-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        aria-label="{{ __('Buka menu navigasi') }}"
                        class="grid size-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
                    >
                        <i data-lucide="menu" class="size-5"></i>
                    </button>

                    <div class="min-w-0 flex-1">
                        <p class="text-[0.62rem] font-medium uppercase tracking-[0.08em] text-muted/70 sm:text-[0.7rem] sm:tracking-[0.16em]">
                            {{ __('Selamat Datang Kembali!') }}
                        </p>
                        <p class="truncate text-base font-semibold tracking-tight text-ink sm:text-lg">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div class="order-last w-full sm:order-none sm:w-auto sm:min-w-[15rem] md:min-w-[19rem]">
                        <label for="dashboard-search" class="sr-only">{{ __('Cari materi') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/70">
                                <i data-lucide="search" class="size-4"></i>
                            </span>
                            <input
                                id="dashboard-search"
                                type="search"
                                placeholder="{{ __('Cari materi, topik, atau pertanyaan...') }}"
                                autocomplete="off"
                                class="w-full rounded-xl border border-white/10 bg-night-900/60 py-2.5 pl-10 pr-3 text-sm text-ink outline-none transition placeholder:text-muted/50 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                            >
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <button
                            type="button"
                            x-on:click="$dispatch('toast', { message: __t('Belum ada notifikasi baru.') })"
                            aria-label="{{ __('Notifikasi') }}"
                            class="relative grid size-10 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <i data-lucide="bell" class="size-4.5"></i>
                            <span class="absolute right-2.5 top-2.5 size-1.5 rounded-full bg-brand-300"></span>
                        </button>

                        <div class="relative" x-on:click.outside="profileOpen = false">
                            <button
                                type="button"
                                x-on:click="profileOpen = ! profileOpen"
                                x-bind:aria-expanded="profileOpen ? 'true' : 'false'"
                                aria-haspopup="menu"
                                class="flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1 pr-2.5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                <span class="relative grid size-8 shrink-0 place-items-center overflow-hidden rounded-lg bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-sm font-semibold text-white ring-1 ring-white/20">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                    @if (auth()->user()->avatar_path)
                                        <img src="{{ auth()->user()->avatarUrl() }}" alt="Foto profil {{ auth()->user()->name }}" class="absolute inset-0 size-full object-cover" onerror="this.remove()">
                                    @endif
                                </span>
                                <i data-lucide="chevron-down" class="size-4 transition" x-bind:class="profileOpen ? 'rotate-180' : ''"></i>
                                <span class="sr-only">{{ __('Menu profil') }}</span>
                            </button>

                            <div
                                x-show="profileOpen"
                                x-cloak
                                x-transition.origin.top.right
                                role="menu"
                                class="absolute right-0 top-full z-40 mt-2 w-60 overflow-hidden rounded-2xl border border-white/10 bg-night-800/95 p-1.5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.9)] backdrop-blur-xl"
                            >
                                <div class="border-b border-white/5 px-3 py-2.5">
                                    <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                                </div>

                                <a
                                    href="{{ route('profile') }}"
                                    role="menuitem"
                                    class="mt-1 flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:bg-white/5 focus-visible:text-ink"
                                >
                                    <i data-lucide="user-round" class="size-4"></i>
                                    {{ __('Profil Saya') }}
                                </a>

                                <a
                                    href="{{ route('settings') }}"
                                    role="menuitem"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:bg-white/5 focus-visible:text-ink"
                                >
                                    <i data-lucide="settings" class="size-4"></i>
                                    {{ __('Pengaturan') }}
                                </a>

                                <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-white/5 pt-1">
                                    @csrf
                                    <button
                                        type="submit"
                                        role="menuitem"
                                        class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-rose-300 transition hover:bg-rose-400/10 focus:outline-none focus-visible:bg-rose-400/10"
                                    >
                                        <i data-lucide="log-out" class="size-4"></i>
                                        {{ __('Keluar') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="relative px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">
                <div class="mx-auto w-full max-w-[85rem]">
                    <x-auth.alert />

                    @yield('content')

                    <p class="mt-10 text-center text-xs text-muted/60">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.
                    </p>
                </div>
            </main>
        </div>

        <x-app.whatsapp-button />

        {{-- Toast --}}
        <div
            x-show="toastVisible"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="translate-y-4 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-4 opacity-0"
            {{-- Digeser ke atas agar tidak menutupi tombol WhatsApp di pojok kanan bawah. --}}
            class="pointer-events-none fixed inset-x-4 bottom-24 z-50 flex justify-center sm:inset-x-auto sm:right-6 sm:justify-end"
        >
            <div
                role="status"
                aria-live="polite"
                class="pointer-events-auto flex items-center gap-2.5 rounded-xl border border-brand-400/25 bg-night-800/95 px-4 py-3 text-sm text-brand-100 shadow-[0_20px_50px_-20px_rgba(0,0,0,0.9)] backdrop-blur-xl"
            >
                <i data-lucide="sparkles" class="size-4 shrink-0 text-brand-300"></i>
                <span x-text="toastMessage">{{ __('Fitur sedang dalam pengembangan') }}</span>
            </div>
        </div>
    </div>
</body>
</html>
