<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1120">
    <meta name="description" content="Dashboard belajar {{ config('app.name') }}.">

    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    @include('partials.theme-script')

    @include('partials.locale-script')

    @include('partials.turbo-meta', ['drive' => 'on'])

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-night-950 font-sans text-ink">
    <div
        x-data="{
            sidebarOpen: false,
            profileOpen: false,
            notificationsOpen: false,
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
        x-on:edumind:prepare-cache.window="sidebarOpen = false; profileOpen = false; notificationsOpen = false; toastVisible = false"
        x-on:keydown.escape.window="sidebarOpen = false; profileOpen = false; notificationsOpen = false"
        class="relative min-h-screen"
    >
        <a href="#main-content" class="skip-link">{{ __('Lewati ke konten utama') }}</a>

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
            <header id="app-topbar" class="sticky top-0 z-30 flex h-topbar items-center border-b border-white/[0.06] bg-night-950/90 backdrop-blur-xl">
                <div class="flex h-full w-full flex-wrap items-center gap-3 px-4 sm:gap-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        aria-label="{{ __('Buka menu navigasi') }}"
                        class="grid size-11 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
                    >
                        <i data-lucide="menu" class="size-5"></i>
                    </button>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[0.7rem] font-medium text-muted/80">
                            {{ __('Selamat Datang Kembali!') }}
                        </p>
                        <p class="truncate text-[0.95rem] font-semibold tracking-tight text-ink sm:text-base">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="relative" x-on:click.outside="notificationsOpen = false">
                            <button
                                type="button"
                                x-on:click="notificationsOpen = ! notificationsOpen; profileOpen = false"
                                x-bind:aria-expanded="notificationsOpen ? 'true' : 'false'"
                                aria-haspopup="menu"
                                aria-controls="notification-menu"
                                aria-label="{{ __('Notifikasi') }}"
                                class="relative grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                <i data-lucide="bell" class="size-4.5"></i>
                                @if ($unreadNotificationsCount > 0)
                                    <span class="absolute -right-1 -top-1 grid h-[18px] min-w-[18px] place-items-center rounded-full bg-brand-500 px-1 text-[0.7rem] font-bold leading-none text-white ring-2 ring-night-950">
                                        {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                                    </span>
                                @endif
                            </button>

                            <div
                                x-show="notificationsOpen"
                                x-cloak
                                x-transition.origin.top.right
                                id="notification-menu"
                                role="menu"
                                aria-label="{{ __('Notifikasi') }}"
                                data-notification-panel
                                class="fixed right-3 top-[calc(var(--spacing-topbar)+0.5rem)] z-40 flex max-h-[calc(100dvh-var(--spacing-topbar)-0.75rem-env(safe-area-inset-bottom))] w-[22rem] max-w-[calc(100vw-1.5rem)] flex-col overflow-hidden rounded-2xl border border-white/10 bg-night-800/95 pb-[env(safe-area-inset-bottom)] shadow-panel backdrop-blur-xl sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:max-h-[min(32rem,calc(100dvh-var(--spacing-topbar)-1rem))] sm:max-w-[calc(100vw-2rem)] sm:pb-0"
                            >
                                <div class="flex shrink-0 items-center justify-between gap-2 border-b border-white/5 px-4 py-3">
                                    <p class="min-w-0 text-sm font-semibold text-ink">{{ __('Notifikasi') }}</p>
                                    @if ($unreadNotificationsCount > 0)
                                        <span class="shrink-0 whitespace-nowrap rounded-full bg-brand-500/15 px-2 py-0.5 text-xs font-medium text-brand-200">
                                            {{ $unreadNotificationsCount }} {{ __('belum dibaca') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="notification-scroll min-h-0 flex-1 overflow-y-auto">
                                    @forelse ($navbarNotifications as $notification)
                                        <a
                                            href="{{ route('notifications.open', $notification) }}"
                                            data-turbo-prefetch="false"
                                            role="menuitem"
                                            class="flex gap-3 border-b border-white/5 px-3.5 py-3 transition hover:bg-white/5 focus:outline-none focus-visible:bg-white/5 sm:px-4 {{ $notification->isUnread() ? 'bg-brand-500/[0.07]' : '' }}"
                                        >
                                            <span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                                <i data-lucide="{{ $notification->icon() }}" class="size-4"></i>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="flex items-start justify-between gap-2">
                                                    <span class="min-w-0 break-words text-sm font-medium leading-snug text-ink">{{ $notification->title }}</span>
                                                    @if ($notification->isUnread())
                                                        <span class="mt-1.5 size-2 shrink-0 rounded-full bg-brand-400" aria-label="{{ __('Belum dibaca') }}"></span>
                                                    @endif
                                                </span>
                                                <span class="mt-0.5 block break-words text-xs leading-relaxed text-muted">{{ $notification->message }}</span>
                                                <span class="mt-1.5 block text-xs leading-snug text-muted/80">{{ $notification->created_at?->locale(app()->getLocale())->diffForHumans() }}</span>
                                            </span>
                                        </a>
                                    @empty
                                        <div class="px-4 py-8 text-center">
                                            <span class="mx-auto grid size-10 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted/70">
                                                <i data-lucide="bell" class="size-4.5"></i>
                                            </span>
                                            <p class="mt-3 text-sm font-medium text-ink">{{ __('Belum ada notifikasi') }}</p>
                                            <p class="mt-1 text-xs text-muted">{{ __('Notifikasi aktivitas belajarmu akan muncul di sini.') }}</p>
                                        </div>
                                    @endforelse
                                </div>

                                @if ($unreadNotificationsCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}" class="shrink-0 p-2">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-brand-200 transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                        >
                                            <i data-lucide="check-check" class="size-3.5"></i>
                                            {{ __('Tandai semua dibaca') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div class="relative" x-on:click.outside="profileOpen = false">
                            <button
                                type="button"
                                x-on:click="profileOpen = ! profileOpen"
                                x-bind:aria-expanded="profileOpen ? 'true' : 'false'"
                                aria-haspopup="menu"
                                class="flex min-h-11 items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1 pr-2.5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                <span class="relative grid size-8 shrink-0 place-items-center overflow-hidden rounded-lg bg-brand-600 text-sm font-semibold text-white ring-1 ring-white/20">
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
                                class="absolute right-0 top-full z-40 mt-2 max-h-[calc(100dvh-var(--spacing-topbar)-1rem)] w-60 max-w-[calc(100vw-1.5rem)] overflow-y-auto overscroll-contain rounded-2xl border border-white/10 bg-night-800/95 p-1.5 shadow-panel backdrop-blur-xl"
                            >
                                <div class="border-b border-white/5 px-3 py-2.5">
                                    <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                                </div>

                                <a
                                    href="{{ route('profile') }}"
                                    role="menuitem"
                                    class="mt-1 flex min-h-11 w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:bg-white/5 focus-visible:text-ink"
                                >
                                    <i data-lucide="user-round" class="size-4"></i>
                                    {{ __('Profil Saya') }}
                                </a>

                                <a
                                    href="{{ route('settings') }}"
                                    role="menuitem"
                                    class="flex min-h-11 w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-muted transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:bg-white/5 focus-visible:text-ink"
                                >
                                    <i data-lucide="settings" class="size-4"></i>
                                    {{ __('Pengaturan') }}
                                </a>

                                <form method="POST" action="{{ route('logout') }}" data-turbo="false" class="mt-1 border-t border-white/5 pt-1">
                                    @csrf
                                    <button
                                        type="submit"
                                        role="menuitem"
                                        class="flex min-h-11 w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm text-rose-300 transition hover:bg-rose-400/10 focus:outline-none focus-visible:bg-rose-400/10"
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

            <main id="main-content" tabindex="-1" class="relative px-4 py-6 outline-none sm:px-6 sm:py-8 lg:px-8 lg:py-10">
                <div class="mx-auto w-full max-w-[85rem]">
                    <x-auth.alert />

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                        <div class="mb-6 flex flex-wrap items-start justify-between gap-3 rounded-xl border border-amber-400/20 bg-amber-400/10 px-4 py-3 text-sm text-amber-100">
                            <div class="flex items-start gap-2.5">
                                <i data-lucide="mail-warning" class="mt-0.5 size-4 shrink-0"></i>
                                <p class="leading-relaxed">{{ __('Email kamu belum diverifikasi. Buka email untuk mengaktifkan verifikasi alamat email.') }}</p>
                            </div>
                            <a href="{{ route('verification.notice') }}" class="shrink-0 rounded-lg border border-amber-300/30 bg-amber-400/10 px-3 py-1.5 text-xs font-semibold text-amber-100 transition hover:bg-amber-400/20">
                                {{ __('Verifikasi email') }}
                            </a>
                        </div>
                    @endif

                    @yield('content')

                    <p class="mt-10 text-center text-xs text-muted/60">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.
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
            class="pointer-events-none fixed inset-x-4 bottom-[max(6rem,calc(5rem+env(safe-area-inset-bottom)))] z-50 flex justify-center sm:inset-x-auto sm:bottom-6 sm:right-6 sm:justify-end"
        >
            <div
                role="status"
                aria-live="polite"
                class="pointer-events-auto flex max-w-full min-w-0 items-center gap-2.5 rounded-xl border border-white/10 bg-night-800/95 px-4 py-3 text-sm text-ink shadow-overlay backdrop-blur-xl"
            >
                <i data-lucide="sparkles" class="size-4 shrink-0 text-brand-300"></i>
                <span class="min-w-0 break-words" x-text="toastMessage">{{ __('Fitur sedang dalam pengembangan') }}</span>
            </div>
        </div>
    </div>
</body>
</html>
