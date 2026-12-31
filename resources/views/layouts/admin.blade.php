<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1120">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="Admin Panel {{ config('app.name') }}.">

    <title>@yield('title', 'Dashboard') — Admin {{ config('app.name') }}</title>

    @include('partials.theme-script')

    @include('partials.locale-script')

    @include('partials.turbo-meta', ['drive' => 'on'])

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-night-950 font-sans text-ink">
    <div
        x-data="{
            sidebarOpen: false,
            collapsed: (() => { try { return localStorage.getItem('edumind-admin-sidebar') === 'collapsed'; } catch (error) { return false; } })(),
            profileOpen: false,
            submitting: false,
            toastMessage: '',
            toastVisible: false,
            toastTimer: null,
            toggleSidebar() {
                this.collapsed = ! this.collapsed;
                try { localStorage.setItem('edumind-admin-sidebar', this.collapsed ? 'collapsed' : 'expanded'); } catch (error) {}
            },
            notify(message = 'Fitur sedang dalam pengembangan') {
                this.toastMessage = message;
                this.toastVisible = true;
                clearTimeout(this.toastTimer);
                this.toastTimer = setTimeout(() => { this.toastVisible = false; }, 2800);
            },
        }"
        x-on:toast.window="notify($event.detail?.message)"
        x-on:edumind:prepare-cache.window="sidebarOpen = false; profileOpen = false; submitting = false; toastVisible = false"
        x-on:submit="if ($event.target.method.toLowerCase() !== 'get') submitting = true"
        x-on:keydown.escape.window="sidebarOpen = false; profileOpen = false"
        class="relative min-h-screen"
    >
        <a href="#admin-main" class="skip-link">{{ __('Lewati ke konten utama') }}</a>

        <div
            x-show="submitting"
            x-cloak
            class="fixed inset-0 z-[80] flex items-center justify-center bg-night-950/70 backdrop-blur-sm"
            role="status"
            aria-live="polite"
        >
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/95 px-5 py-4 text-sm text-ink shadow-overlay">
                <span class="size-4 animate-spin rounded-full border-2 border-brand-400/30 border-t-brand-300"></span>
                {{ __('Memproses...') }}
            </div>
        </div>
        {{-- Latar drawer mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            x-on:click="sidebarOpen = false"
            aria-hidden="true"
            class="fixed inset-0 z-40 bg-night-950/80 backdrop-blur-sm lg:hidden"
        ></div>

        <x-admin.sidebar />

        <div
            class="relative transition-[padding] duration-300 ease-out"
            x-bind:class="collapsed ? 'lg:pl-20' : 'lg:pl-72'"
        >
            <header id="admin-topbar" class="sticky top-0 z-30 flex h-topbar items-center border-b border-white/[0.06] bg-night-950/90 backdrop-blur-xl">
                <div class="flex h-full w-full items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        aria-label="{{ __('Buka menu admin') }}"
                        class="grid size-11 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
                    >
                        <i data-lucide="menu" class="size-5"></i>
                    </button>

                    <div class="min-w-0 flex-1">
                        <p class="text-[0.7rem] font-medium text-muted/80">
                            Admin Panel &middot; {{ config('app.name') }}
                        </p>
                        <h1 class="truncate text-base font-semibold tracking-tight text-ink sm:text-lg">
                            @yield('title', 'Dashboard')
                        </h1>
                    </div>

                    <a
                        href="{{ route('dashboard') }}"
                        class="hidden items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:inline-flex"
                    >
                        <i data-lucide="arrow-up-right" class="size-4"></i>
                        {{ __('Lihat Situs') }}
                    </a>

                    <div class="relative shrink-0" x-on:click.outside="profileOpen = false">
                        <button
                            type="button"
                            x-on:click="profileOpen = ! profileOpen"
                            x-bind:aria-expanded="profileOpen ? 'true' : 'false'"
                            aria-haspopup="menu"
                            title="{{ auth()->user()->name }}"
                            class="flex min-h-11 max-w-[15rem] items-center gap-2.5 rounded-xl border border-white/10 bg-white/5 py-1 pl-1 pr-2 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <span class="grid size-8 shrink-0 place-items-center overflow-hidden rounded-lg bg-brand-600 text-sm font-semibold text-white ring-1 ring-white/20">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden min-w-0 flex-1 text-left leading-tight sm:block">
                                <span class="block truncate text-xs font-semibold text-ink">{{ auth()->user()->name }}</span>
                                <span class="mt-0.5 block truncate text-[0.7rem] font-medium uppercase tracking-[0.1em] text-brand-300">{{ __('Admin') }}</span>
                            </span>
                            <i data-lucide="chevron-down" class="size-4 shrink-0 transition" x-bind:class="profileOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div
                            x-show="profileOpen"
                            x-cloak
                            x-transition.origin.top.right
                            role="menu"
                            class="absolute right-0 top-full z-40 mt-2 max-h-[calc(100dvh-var(--spacing-topbar)-1rem)] w-60 max-w-[calc(100vw-1.5rem)] overflow-y-auto overscroll-contain rounded-2xl border border-white/10 bg-night-800/95 p-1.5 shadow-panel backdrop-blur-xl"
                        >
                            <div class="border-b border-white/5 px-3 py-2.5">
                                <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                            </div>

                            <a href="{{ route('admin.account.edit') }}" role="menuitem" class="mt-1 flex min-h-11 items-center gap-2.5 rounded-xl px-3 py-2 text-sm text-muted transition hover:bg-white/5 hover:text-ink">
                                <i data-lucide="user-cog" class="size-4"></i>
                                Akun &amp; Password
                            </a>
                            <a href="{{ route('dashboard') }}" role="menuitem" class="flex min-h-11 items-center gap-2.5 rounded-xl px-3 py-2 text-sm text-muted transition hover:bg-white/5 hover:text-ink">
                                <i data-lucide="arrow-up-right" class="size-4"></i>
                                {{ __('Kembali ke Aplikasi') }}
                            </a>

                            <form method="POST" action="{{ route('logout') }}" data-turbo="false" class="mt-1 border-t border-white/5 pt-1">
                                @csrf
                                <button type="submit" role="menuitem" class="flex min-h-11 w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-rose-300 transition hover:bg-rose-400/10">
                                    <i data-lucide="log-out" class="size-4"></i>
                                    {{ __('Keluar') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main id="admin-main" tabindex="-1" class="relative px-4 py-6 outline-none sm:px-6 sm:py-8 lg:px-8 lg:py-9">
                <div class="mx-auto w-full max-w-[92rem]">
                    <x-auth.alert />

                    @yield('content')

                    <p class="mt-10 text-center text-xs text-muted/60">
                        &copy; {{ date('Y') }} {{ config('app.name') }} &middot; Admin Panel
                    </p>
                </div>
            </main>
        </div>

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
            class="pointer-events-none fixed inset-x-4 bottom-[max(1.25rem,env(safe-area-inset-bottom))] z-50 flex justify-center sm:inset-x-auto sm:bottom-6 sm:right-6 sm:justify-end"
        >
            <div role="status" aria-live="polite" class="pointer-events-auto flex max-w-full min-w-0 items-center gap-2.5 rounded-xl border border-white/10 bg-night-800/95 px-4 py-3 text-sm text-ink shadow-overlay backdrop-blur-xl">
                <i data-lucide="sparkles" class="size-4 shrink-0 text-brand-300"></i>
                <span class="min-w-0 break-words" x-text="toastMessage">{{ __('Fitur sedang dalam pengembangan') }}</span>
            </div>
        </div>
    </div>
</body>
</html>
