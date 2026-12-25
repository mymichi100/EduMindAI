<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1120">
    <meta name="description" content="AI Assistant {{ config('app.name') }} — asisten belajar untuk bertanya, memahami soal, dan meringkas materi.">

    <title>@yield('title', 'AI Assistant') — {{ config('app.name') }}</title>

    @include('partials.theme-script')

    @include('partials.locale-script')

    @include('partials.turbo-meta', ['drive' => 'on'])

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-dvh overflow-hidden bg-night-950 font-sans text-ink">
    <div
        x-data="{
            sidebarOpen: false,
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
        x-on:edumind:prepare-cache.window="sidebarOpen = false; toastVisible = false"
        x-on:keydown.escape.window="sidebarOpen = false"
        class="relative flex h-dvh flex-col"
    >
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-40 right-[-10%] size-[34rem] rounded-full glow-brand-700"></div>
            <div class="absolute bottom-[-20%] left-[-10%] size-[28rem] rounded-full glow-brand-500"></div>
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

        <div class="relative flex min-h-0 flex-1 flex-col lg:pl-72">
            <header id="app-topbar" class="flex h-topbar shrink-0 items-center border-b border-white/5 bg-night-950/80 backdrop-blur-xl">
                <div class="flex h-full w-full items-center gap-3 px-3 sm:px-5">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        aria-label="{{ __('Buka menu navigasi') }}"
                        class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
                    >
                        <i data-lucide="menu" class="size-4.5"></i>
                    </button>

                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-white ring-1 ring-white/20">
                            <i data-lucide="sparkles" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0 leading-tight">
                            <p class="text-[0.6rem] font-medium uppercase tracking-[0.16em] text-muted/70">{{ __('EduMindAI') }}</p>
                            <p class="truncate text-sm font-semibold tracking-tight text-ink">{{ __('AI Assistant') }}</p>
                        </div>
                    </div>

                    <div class="ml-auto flex items-center gap-2">
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-2.5 py-2 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:px-3"
                        >
                            <i data-lucide="arrow-left" class="size-4"></i>
                            <span class="hidden sm:inline">{{ __('Dashboard') }}</span>
                        </a>

                        <a
                            href="{{ route('profile') }}"
                            aria-label="Buka profil {{ auth()->user()->name }}"
                            class="relative grid size-9 shrink-0 place-items-center overflow-hidden rounded-xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                        >
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            @if (auth()->user()->avatar_path)
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="Foto profil {{ auth()->user()->name }}" class="absolute inset-0 size-full object-cover" onerror="this.remove()">
                            @endif
                        </a>
                    </div>
                </div>
            </header>

            <main class="min-h-0 flex-1 p-2 sm:p-3 lg:p-4">
                @yield('content')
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
            class="pointer-events-none fixed inset-x-4 bottom-5 z-50 flex justify-center sm:inset-x-auto sm:bottom-6 sm:right-6 sm:justify-end"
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
