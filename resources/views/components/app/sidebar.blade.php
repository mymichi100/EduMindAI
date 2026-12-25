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
                ['label' => 'AI Assistant', 'icon' => 'sparkles', 'href' => route('ai-assistant.index'), 'active' => request()->routeIs('ai-assistant.*')],
                ['label' => 'Materi Belajar', 'icon' => 'book-open', 'href' => route('library.index'), 'active' => request()->routeIs('library.*')],
                ['label' => 'Rangkuman', 'icon' => 'notebook-pen', 'href' => route('summaries.index'), 'active' => request()->routeIs('summaries.*')],
                ['label' => 'Latihan Soal', 'icon' => 'list-checks', 'href' => route('quiz.index'), 'active' => request()->routeIs('quiz.*')],
                ['label' => 'Statistik Belajar', 'icon' => 'chart-column', 'href' => route('study-analytics'), 'active' => request()->routeIs('study-analytics')],
                ['label' => 'Study Planner', 'icon' => 'calendar-days', 'href' => route('study-planner'), 'active' => request()->routeIs('study-planner')],
            ],
        ],
        [
            'label' => 'Akun',
            'items' => array_values(array_filter([
                ['label' => 'Pengaturan', 'icon' => 'settings', 'href' => route('settings'), 'active' => request()->routeIs('settings')],
                ['label' => 'Profil Pengguna', 'icon' => 'user-round', 'href' => route('profile'), 'active' => request()->routeIs('profile')],
                auth()->user()?->isAdmin()
                    ? ['label' => 'Admin Panel', 'icon' => 'shield-check', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.*')]
                    : null,
            ])),
        ],
    ];
@endphp

<aside
    id="app-sidebar"
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col border-r border-white/5 bg-night-900/95 backdrop-blur-xl transition-transform duration-300 ease-out lg:translate-x-0"
>
    <div class="flex h-topbar shrink-0 items-center justify-between gap-3 border-b border-white/5 px-4">
        <x-auth.logo :href="route('dashboard')" size="sm" :tagline="true" class="min-w-0" />

        <button
            type="button"
            x-on:click="sidebarOpen = false"
            aria-label="{{ __('Tutup menu navigasi') }}"
            class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
        >
            <i data-lucide="x" class="size-4.5"></i>
        </button>
    </div>

    <nav aria-label="{{ __('Navigasi utama') }}" class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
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
</aside>
