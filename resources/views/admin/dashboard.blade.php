@extends('layouts.admin')

@section('title', __('Dashboard'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $date = fn ($value) => $value?->copy()->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—';
    $initial = fn ($name) => mb_strtoupper(mb_substr((string) $name, 0, 1));
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Ringkasan Platform') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Semua angka diambil langsung dari database EduMindAI.') }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-emerald-200">
            <span class="size-1.5 rounded-full bg-emerald-400"></span>
            Diperbarui {{ $date($lastUpdated) }}
        </span>
    </div>

    <section class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-5" aria-label="{{ __('Statistik utama') }}">
        <x-app.stat-card label="{{ __('Total Pengguna') }}" :value="number_format($stats['users'], 0, ',', '.')" unit="akun" icon="users" tone="brand" badge="{{ __('Database') }}" :hint="$newThisWeek.' pengguna baru 7 hari terakhir · '.$stats['admins'].' admin'" hint-icon="user-plus" />
        <x-app.stat-card label="{{ __('Pengguna Aktif') }}" :value="number_format($stats['activeUsers'], 0, ',', '.')" unit="akun" icon="user-check" tone="emerald" badge="{{ __('Aktif') }}" :hint="$activeToday.' akun login hari ini'" hint-icon="log-in" />
        <x-app.stat-card label="{{ __('Materi Belajar') }}" :value="number_format($stats['materials'], 0, ',', '.')" unit="materi" icon="book-open" tone="sky" badge="{{ __('Konten') }}" :hint="$publishedMaterials.' terbit · '.$draftMaterials.' draf'" hint-icon="circle-check" />
        <x-app.stat-card label="{{ __('Total Latihan Soal') }}" :value="number_format($stats['questions'], 0, ',', '.')" unit="soal" icon="list-checks" tone="amber" badge="{{ __('Bank soal') }}" :hint="$stats['quizzes'].' set kuis tersedia'" hint-icon="layers" />
        <x-app.stat-card label="{{ __('Aktivitas Keamanan') }}" :value="number_format($stats['failedToday'], 0, ',', '.')" unit="gagal" icon="shield-alert" tone="rose" badge="{{ __('24 jam') }}" :hint="$stats['suspiciousIps'].' IP perlu dipantau'" hint-icon="radar" />
    </section>

    <section class="mt-6 grid gap-4 lg:grid-cols-2" aria-label="{{ __('Grafik platform') }}">
        <div class="{{ $card }} min-w-0">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="trending-up" class="size-4.5 text-brand-300"></i>
                        {{ __('Pertumbuhan Pengguna') }}
                    </h2>
                    <p class="mt-1 text-xs text-muted">{{ __('Total pengguna terdaftar kumulatif, 14 hari terakhir.') }}</p>
                </div>
                <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                    {{ $stats['users'] }} akun
                </span>
            </div>

            <div class="mt-4">
                <x-app.trend-chart id="admin-user-growth" :series="$userGrowth" unit="akun" aria-label="{{ __('Grafik pertumbuhan pengguna 14 hari terakhir') }}" />
            </div>
        </div>

        <div class="{{ $card }} min-w-0">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="activity" class="size-4.5 text-sky-300"></i>
                        {{ __('Aktivitas Platform') }}
                    </h2>
                    <p class="mt-1 text-xs text-muted">{{ __('Kuis selesai dan sesi belajar, 7 hari terakhir.') }}</p>
                </div>
                <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                    {{ __('Waktu Nyata') }}
                </span>
            </div>

            <x-app.stats-chart id="admin-platform-activity" :series="$platformActivity" unit="aktivitas" tone="sky" aria-label="{{ __('Grafik aktivitas platform tujuh hari terakhir') }}" empty="Belum ada aktivitas kuis atau sesi belajar pada periode ini." />
        </div>
    </section>

    <section class="mt-6 grid gap-4 lg:grid-cols-5" aria-label="{{ __('Data terbaru') }}">
        <div class="{{ $card }} min-w-0 lg:col-span-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="users" class="size-4.5 text-brand-300"></i>
                    {{ __('Pengguna Terbaru') }}
                </h2>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-300 transition hover:text-brand-200">
                    {{ __('Lihat semua') }}
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </div>

            @if ($recentUsers->isEmpty())
                <x-app.empty-state icon="users" title="{{ __('Belum ada pengguna') }}" description="{{ __('Pengguna yang mendaftar akan muncul di sini.') }}" />
            @else
                <div class="mt-4 w-full max-w-full overflow-x-auto">
                    <table class="w-full min-w-[34rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                                <th class="pb-2.5 pr-3 font-semibold">{{ __('Pengguna') }}</th>
                                <th class="px-3 pb-2.5 font-semibold">{{ __('Role') }}</th>
                                <th class="px-3 pb-2.5 font-semibold">{{ __('Status') }}</th>
                                <th class="pb-2.5 pl-3 font-semibold">{{ __('Terdaftar') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($recentUsers as $user)
                                <tr class="transition hover:bg-white/[0.03]">
                                    <td class="py-3 pr-3">
                                        <a href="{{ route('admin.users.show', $user) }}" class="flex items-center gap-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                                            <span class="grid size-8 shrink-0 place-items-center overflow-hidden rounded-lg bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-xs font-semibold text-white ring-1 ring-white/20">
                                                {{ $initial($user->name) }}
                                                @if ($user->avatar_path)
                                                    <img src="{{ $user->avatarUrl() }}" alt="" class="size-full object-cover" loading="lazy" decoding="async" onerror="this.remove()">
                                                @endif
                                            </span>
                                            <span class="min-w-0">
                                                <span class="block truncate font-medium text-ink">{{ $user->name }}</span>
                                                <span class="block truncate text-xs text-muted">{{ $user->email }}</span>
                                            </span>
                                        </a>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] {{ $user->isAdmin() ? 'border-brand-400/25 bg-brand-500/10 text-brand-200' : 'border-white/10 bg-white/5 text-muted' }}">
                                            {{ $user->roleLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center gap-1.5 text-xs {{ $user->isActive() ? 'text-emerald-200' : 'text-rose-300' }}">
                                            <span class="size-1.5 rounded-full {{ $user->isActive() ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                            {{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="pl-3 py-3 text-xs text-muted">{{ $user->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="{{ $card }} min-w-0 lg:col-span-2">
            <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="history" class="size-4.5 text-amber-300"></i>
                {{ __('Aktivitas Admin Terbaru') }}
            </h2>
            <p class="mt-1 text-xs text-muted">{{ __('Login dan perubahan data penting tercatat di sini.') }}</p>

            @if ($recentActivities->isEmpty())
                <x-app.empty-state icon="history" title="{{ __('Belum ada aktivitas') }}" description="{{ __('Aktivitas admin akan tercatat otomatis setelah kamu mengelola data.') }}" />
            @else
                <ol class="mt-4 space-y-3.5">
                    @foreach ($recentActivities as $activity)
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                <i data-lucide="activity" class="size-3.5"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs leading-relaxed text-ink">
                                    <span class="font-medium">{{ $activity->actionLabel() }}</span>
                                    <span class="text-muted">— {{ $activity->description }}</span>
                                </p>
                                <p class="mt-0.5 text-[0.65rem] text-muted/60">
                                    {{ $activity->user?->name ?? 'Sistem' }} &middot; {{ $activity->created_at?->locale(app()->getLocale())->diffForHumans() }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <a href="{{ route('admin.security.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-brand-300 transition hover:text-brand-200">
                    {{ __('Lihat riwayat keamanan') }}
                    <i data-lucide="arrow-right" class="size-3.5"></i>
                </a>
            @endif
        </div>
    </section>
@endsection
