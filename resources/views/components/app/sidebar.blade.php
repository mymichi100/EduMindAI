@php
    $groups = [
        [
            'label' => 'Menu Utama',
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ],
        ],
        [
            'label' => 'Belajar',
            'items' => [
                ['label' => 'AI Assistant', 'icon' => 'sparkles'],
                ['label' => 'Materi Belajar', 'icon' => 'book-open'],
                ['label' => 'Rangkuman', 'icon' => 'notebook-pen'],
                ['label' => 'Latihan Soal', 'icon' => 'list-checks'],
                ['label' => 'Statistik Belajar', 'icon' => 'chart-column', 'href' => route('study-analytics'), 'active' => request()->routeIs('study-analytics')],
                ['label' => 'Study Planner', 'icon' => 'calendar-days', 'href' => route('study-planner'), 'active' => request()->routeIs('study-planner')],
            ],
        ],
        [
            'label' => 'Akun',
            'items' => [
                ['label' => 'Pengaturan', 'icon' => 'settings', 'href' => route('settings'), 'active' => request()->routeIs('settings')],
                ['label' => 'Profil Pengguna', 'icon' => 'user-round', 'href' => route('profile'), 'active' => request()->routeIs('profile')],
            ],
        ],
    ];
@endphp

<aside
    id="app-sidebar"
    x-cloak
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col border-r border-white/5 bg-night-900/95 backdrop-blur-xl transition-transform duration-300 ease-out lg:translate-x-0"
>
    <div class="flex items-center justify-between gap-3 border-b border-white/5 px-5 py-5">
        <x-auth.logo :href="route('dashboard')" class="min-w-0" />

        <button
            type="button"
            x-on:click="sidebarOpen = false"
            aria-label="Tutup menu navigasi"
            class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
        >
            <i data-lucide="x" class="size-4.5"></i>
        </button>
    </div>

    <nav aria-label="Navigasi utama" class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
        @foreach ($groups as $group)
            <div class="space-y-1.5">
                <p class="px-3 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-muted/50">
                    {{ $group['label'] }}
                </p>

                <div class="space-y-1">
                    @foreach ($group['items'] as $item)
                        <x-app.nav-link
                            :icon="$item['icon']"
                            :label="$item['label']"
                            :href="$item['href'] ?? null"
                            :active="$item['active'] ?? false"
                        />
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/5 p-3">
        <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-950/50 p-3">
            <span class="grid size-10 shrink-0 place-items-center overflow-hidden rounded-xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-sm font-semibold text-white ring-1 ring-white/20">
                @if (auth()->user()->avatar_path)
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="Foto profil {{ auth()->user()->name }}" class="size-full object-cover">
                @else
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                @endif
            </span>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    aria-label="Keluar dari akun"
                    title="Keluar"
                    class="grid size-9 shrink-0 place-items-center rounded-lg text-muted transition hover:bg-rose-400/10 hover:text-rose-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/60"
                >
                    <i data-lucide="log-out" class="size-4"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
