@php
    $groups = [
        [
            'label' => 'Menu Utama',
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'title' => 'Statistik dan ringkasan platform'],
                ['label' => 'Manajemen Pengguna', 'icon' => 'users', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*'), 'title' => 'Kelola akun pengguna'],
                ['label' => 'Materi Pembelajaran', 'icon' => 'book-open', 'href' => route('admin.materials.index'), 'active' => request()->routeIs('admin.materials.*'), 'title' => 'Kelola materi belajar'],
                ['label' => 'Latihan Soal', 'icon' => 'list-checks', 'href' => route('admin.quizzes.index'), 'active' => request()->routeIs('admin.quizzes.*', 'admin.questions.*'), 'title' => 'Kelola bank soal'],
                ['label' => 'Cyber Security', 'icon' => 'shield-check', 'href' => route('admin.security.index'), 'active' => request()->routeIs('admin.security.*'), 'title' => 'Pemantauan keamanan'],
            ],
        ],
        [
            'label' => 'AI Assistant',
            'items' => [
                ['label' => 'Knowledge Base', 'icon' => 'database', 'href' => route('admin.ai-assistant.knowledge.index'), 'active' => request()->routeIs('admin.ai-assistant.knowledge.*'), 'title' => 'Sumber pengetahuan AI'],
                ['label' => 'Pengaturan AI', 'icon' => 'bot', 'href' => route('admin.ai-assistant.settings.edit'), 'active' => request()->routeIs('admin.ai-assistant.settings.*'), 'title' => 'Status AI, admin, dan eskalasi'],
                ['label' => 'Riwayat AI', 'icon' => 'messages-square', 'href' => route('admin.ai-assistant.conversations.index'), 'active' => request()->routeIs('admin.ai-assistant.conversations.*'), 'title' => 'Riwayat percakapan AI Assistant'],
            ],
        ],
        [
            'label' => 'WhatsApp CS',
            'items' => [
                ['label' => 'Dashboard CS', 'icon' => 'headset', 'href' => route('admin.whatsapp.dashboard'), 'active' => request()->routeIs('admin.whatsapp.dashboard'), 'title' => 'Ringkasan layanan pelanggan WhatsApp'],
                ['label' => 'Inbox', 'icon' => 'inbox', 'href' => route('admin.whatsapp.inbox'), 'active' => request()->routeIs('admin.whatsapp.inbox', 'admin.whatsapp.conversation'), 'title' => 'Percakapan pelanggan WhatsApp'],
                ['label' => 'Pengaturan WhatsApp', 'icon' => 'webhook', 'href' => route('admin.whatsapp.settings'), 'active' => request()->routeIs('admin.whatsapp.settings'), 'title' => 'Status koneksi dan konfigurasi WhatsApp'],
            ],
        ],
        [
            'label' => 'Pengembangan',
            'items' => [
                ['label' => 'Laporan', 'icon' => 'chart-line', 'disabled' => true, 'title' => 'Belum tersedia'],
                ['label' => 'Pengaturan Sistem', 'icon' => 'settings', 'disabled' => true, 'title' => 'Belum tersedia'],
            ],
        ],
    ];
@endphp

<aside
    id="admin-sidebar"
    x-cloak
    x-bind:class="[
        sidebarOpen ? 'translate-x-0' : '-translate-x-full',
        collapsed ? 'lg:w-20' : 'lg:w-72',
    ]"
    class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col border-r border-white/5 bg-night-900/95 backdrop-blur-xl transition-[transform,width] duration-300 ease-out lg:translate-x-0"
>
    <div class="flex items-center justify-between gap-2 border-b border-white/5 px-3 py-4">
        <a
            href="{{ route('admin.dashboard') }}"
            aria-label="Admin {{ config('app.name') }}"
            class="group flex min-w-0 items-center gap-3 rounded-2xl outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
        >
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/20">
                <i data-lucide="shield-check" class="size-5"></i>
            </span>
            <span class="min-w-0" x-show="! collapsed" x-cloak>
                <span class="block truncate text-sm font-semibold text-ink">{{ __('EduMindAI') }}</span>
                <span class="block text-[0.6rem] font-semibold uppercase tracking-[0.16em] text-brand-300">{{ __('Admin Panel') }}</span>
            </span>
        </a>

        <button
            type="button"
            x-on:click="sidebarOpen = false"
            aria-label="{{ __('Tutup menu admin') }}"
            class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
        >
            <i data-lucide="x" class="size-4.5"></i>
        </button>
    </div>

    <nav aria-label="{{ __('Navigasi admin') }}" class="flex-1 space-y-6 overflow-y-auto px-2.5 py-5">
        @foreach ($groups as $group)
            <div class="space-y-1.5">
                <p x-show="! collapsed" x-cloak class="px-3 text-[0.62rem] font-semibold uppercase tracking-[0.18em] text-muted/50">
                    {{ $group['label'] }}
                </p>
                <div x-show="collapsed" x-cloak aria-hidden="true" class="mx-auto mb-2 h-px w-6 bg-white/10"></div>

                <div class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php
                            $active = $item['active'] ?? false;
                            $base = 'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition duration-200 outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
                            $state = $active
                                ? 'bg-linear-to-r from-brand-500/25 via-brand-500/10 to-transparent text-ink ring-1 ring-brand-400/20'
                                : 'text-muted hover:bg-white/5 hover:text-ink focus-visible:bg-white/5 focus-visible:text-ink';
                        @endphp

                        @if (! empty($item['disabled']))
                            <button
                                type="button"
                                disabled
                                aria-disabled="true"
                                title="{{ $item['title'] }}"
                                class="{{ $base }} w-full cursor-not-allowed text-left text-muted/45"
                            >
                                <i data-lucide="{{ $item['icon'] }}" class="size-[1.1rem] shrink-0"></i>
                                <span x-show="! collapsed" x-cloak class="truncate">{{ $item['label'] }}</span>
                                <span x-show="! collapsed" x-cloak class="ml-auto shrink-0 rounded-full border border-white/10 px-1.5 py-0.5 text-[0.55rem] font-semibold uppercase tracking-[0.1em] text-muted/50">
                                    {{ __('Soon') }}
                                </span>
                            </button>
                        @else
                            <a
                                href="{{ $item['href'] }}"
                                @if ($active) aria-current="page" @endif
                                title="{{ $item['title'] }}"
                                class="{{ $base }} {{ $state }}"
                            >
                                @if ($active)
                                    <span aria-hidden="true" class="absolute inset-y-2 left-0 w-0.5 rounded-full bg-brand-300"></span>
                                @endif
                                <i data-lucide="{{ $item['icon'] }}" class="size-[1.1rem] shrink-0 {{ $active ? 'text-brand-300' : 'text-muted/80 group-hover:text-brand-300' }}"></i>
                                <span x-show="! collapsed" x-cloak class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/5 p-3">
        <button
            type="button"
            x-on:click="toggleSidebar()"
            class="mb-2 hidden w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:flex"
            x-bind:aria-label="collapsed ? __t('Buka sidebar') : __t('Ciutkan sidebar')"
        >
            <span x-show="! collapsed" x-cloak class="flex items-center gap-2">
                <i data-lucide="panel-left-close" class="size-4"></i>
                {{ __('Ciutkan') }}
            </span>
            <span x-show="collapsed" x-cloak>
                <i data-lucide="panel-left-open" class="size-4"></i>
            </span>
        </button>

        <div class="flex items-center gap-2.5 rounded-xl border border-white/5 bg-white/[0.03] p-2">
            <a href="{{ route('admin.account.edit') }}" title="{{ __('Akun admin') }}" class="grid size-9 shrink-0 place-items-center rounded-lg bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-sm font-semibold text-white ring-1 ring-white/20">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </a>
            <div x-show="! collapsed" x-cloak class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-ink">{{ auth()->user()->name }}</p>
                <p class="truncate text-[0.65rem] text-muted">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" x-show="! collapsed" x-cloak>
                @csrf
                <button type="submit" title="{{ __('Keluar') }}" aria-label="{{ __('Keluar dari akun') }}" class="grid size-8 place-items-center rounded-lg text-rose-300 transition hover:bg-rose-400/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/60">
                    <i data-lucide="log-out" class="size-4"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
