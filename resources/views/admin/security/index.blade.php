@extends('layouts.admin')

@section('title', __('Cyber Security'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $fmt = fn ($value) => $value?->copy()->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—';
    $stateMap = [
        'ok' => [
            'icon' => 'shield-check',
            'label' => 'Tidak ada peringatan',
            'banner' => 'border-emerald-400/20 bg-emerald-400/[0.07]',
            'iconClass' => 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200',
            'title' => 'text-emerald-100',
            'text' => 'text-emerald-100/70',
        ],
        'warning' => [
            'icon' => 'triangle-alert',
            'label' => 'Perlu perhatian',
            'banner' => 'border-amber-300/20 bg-amber-400/[0.06]',
            'iconClass' => 'border-amber-300/25 bg-amber-400/10 text-amber-200',
            'title' => 'text-amber-100',
            'text' => 'text-amber-100/70',
        ],
        'danger' => [
            'icon' => 'shield-x',
            'label' => 'Perlu tindakan',
            'banner' => 'border-rose-400/20 bg-rose-400/[0.07]',
            'iconClass' => 'border-rose-400/25 bg-rose-400/10 text-rose-300',
            'title' => 'text-rose-100',
            'text' => 'text-rose-100/70',
        ],
    ];
    $state = $stateMap[$securityState];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Cyber Security') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Pemantauan defensif berdasarkan pemeriksaan konfigurasi dan log nyata.') }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted">
            <i data-lucide="activity" class="size-3.5 text-brand-300"></i>
            Diperiksa {{ $fmt(now()) }}
        </span>
    </div>

    <section class="mt-5 {{ $state['banner'] }} rounded-2xl border px-4 py-4 sm:px-5" aria-label="{{ __('Status keamanan') }}">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex min-w-0 items-start gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl border {{ $state['iconClass'] }}">
                    <i data-lucide="{{ $state['icon'] }}" class="size-5"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.14em] {{ $state['text'] }}">{{ __('Status keamanan aplikasi') }}</p>
                    <p class="mt-0.5 text-lg font-semibold {{ $state['title'] }}">{{ $state['label'] }}</p>
                    <p class="mt-1 max-w-2xl text-xs leading-relaxed {{ $state['text'] }}">
                        {{ $dangers }} pemeriksaan berisiko dan {{ $warnings }} peringatan dari {{ count($checks) }} pemeriksaan yang tersedia. Status ini tidak menjamin keamanan absolut; gunakan bersama audit dan pemantauan server.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-ink transition hover:border-white/20">
                <i data-lucide="users" class="size-4"></i>
                {{ __('Kelola akun admin') }}
            </a>
        </div>
    </section>

    <section class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan keamanan') }}">
        @foreach ([
            ['Login gagal 24 jam', number_format($failedCount, 0, ',', '.'), 'gagal', 'ban', 'text-rose-300'],
            ['Gagal 1 jam terakhir', number_format($failedLastHour, 0, ',', '.'), 'percobaan', 'clock', 'text-amber-200'],
            ['IP mencurigakan', number_format($suspicious->count(), 0, ',', '.'), '≥5 gagal', 'radar', 'text-sky-300'],
            ['Sesi aktif', number_format($activeSessionCount, 0, ',', '.'), '30 menit', 'monitor-smartphone', 'text-emerald-200'],
        ] as [$label, $value, $unit, $icon, $tone])
            <div class="rounded-2xl border border-white/10 bg-night-800/50 p-4 backdrop-blur-xl">
                <div class="flex items-center justify-between gap-2">
                    <span class="grid size-9 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                    </span>
                    <span class="text-[0.58rem] font-semibold uppercase tracking-[0.1em] text-muted/60">{{ $unit }}</span>
                </div>
                <p class="mt-3 text-xl font-semibold text-ink">{{ $value }}</p>
                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.1em] text-muted/70">{{ $label }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-2" aria-label="{{ __('Pemeriksaan keamanan') }}">
        <div class="{{ $card }}">
            <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="clipboard-list" class="size-4.5 text-brand-300"></i>
                {{ __('Pemeriksaan Konfigurasi') }}
            </h2>
            <p class="mt-1 text-xs text-muted">{{ __('Dibaca dari konfigurasi Laravel dan kondisi server saat halaman dibuka.') }}</p>

            <ul class="mt-4 space-y-2.5">
                @foreach ($checks as $check)
                    @php
                        $ok = $check['status'] === 'ok';
                        $danger = $check['status'] === 'danger';
                    @endphp
                    <li class="flex items-start gap-2.5 rounded-xl border border-white/5 bg-white/[0.02] px-3 py-2.5">
                        <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-lg {{ $ok ? 'bg-emerald-400/10 text-emerald-300' : ($danger ? 'bg-rose-400/10 text-rose-300' : 'bg-amber-400/10 text-amber-300') }}">
                            <i data-lucide="{{ $ok ? 'circle-check' : ($danger ? 'shield-x' : 'triangle-alert') }}" class="size-3.5"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-ink">{{ $check['label'] }}</p>
                            <p class="mt-0.5 text-[0.68rem] leading-relaxed text-muted">{{ $check['detail'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="{{ $card }}">
            <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="radar" class="size-4.5 text-rose-300"></i>
                {{ __('Indikasi Login Berulang') }}
            </h2>
            <p class="mt-1 text-xs text-muted">{{ __('IP dengan minimal 5 login gagal dalam 24 jam terakhir.') }}</p>

            @if ($suspicious->isEmpty())
                <x-app.empty-state icon="shield-check" title="{{ __('Tidak ada indikasi berulang') }}" description="{{ __('Belum ada IP yang melewati ambang 5 login gagal dalam 24 jam.') }}" />
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[26rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                                <th class="pb-2.5 pr-3 font-semibold">{{ __('Alamat IP') }}</th>
                                <th class="px-3 pb-2.5 font-semibold">{{ __('Percobaan') }}</th>
                                <th class="pb-2.5 pl-3 font-semibold">{{ __('Terakhir') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($suspicious as $row)
                                <tr>
                                    <td class="py-2.5 pr-3 font-mono text-xs text-ink">{{ $row->ip_address }}</td>
                                    <td class="px-3 py-2.5">
                                        <span class="inline-flex rounded-full border border-rose-400/20 bg-rose-400/10 px-2 py-0.5 text-[0.62rem] font-semibold text-rose-300">{{ $row->attempts }}×</span>
                                    </td>
                                    <td class="pl-3 py-2.5 text-xs text-muted">{{ \Illuminate\Support\Carbon::parse($row->last_attempt)->locale(app()->getLocale())->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <h3 class="mt-5 border-t border-white/5 pt-4 text-sm font-semibold text-ink">{{ __('Aktivitas Login Mencurigakan Terbaru') }}</h3>
            @if ($recentFailures->isEmpty())
                <p class="mt-2 text-xs text-muted">{{ __('Belum ada login gagal yang tercatat.') }}</p>
            @else
                <ul class="mt-3 space-y-2">
                    @foreach ($recentFailures as $attempt)
                        <li class="flex items-start justify-between gap-3 text-xs">
                            <span class="min-w-0">
                                <span class="block truncate text-ink">{{ $attempt->email }}</span>
                                <span class="block font-mono text-[0.65rem] text-muted">{{ $attempt->ip_address ?: 'IP tidak tersedia' }}</span>
                            </span>
                            <span class="shrink-0 text-[0.65rem] text-muted/70">{{ $fmt($attempt->created_at) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-2" aria-label="{{ __('Riwayat keamanan') }}">
        <div class="{{ $card }}">
            <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="log-in" class="size-4.5 text-emerald-300"></i>
                {{ __('Riwayat Login Admin') }}
            </h2>
            <p class="mt-1 text-xs text-muted">{{ __('Login berhasil oleh akun berrole admin.') }}</p>

            @if ($adminLogins->isEmpty())
                <p class="mt-4 text-xs text-muted">{{ __('Belum ada login admin yang tercatat.') }}</p>
            @else
                <ul class="mt-3 divide-y divide-white/5 text-sm">
                    @foreach ($adminLogins as $attempt)
                        <li class="flex items-start justify-between gap-3 py-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-medium text-ink">{{ $attempt->user?->name ?? $attempt->email }}</p>
                                <p class="truncate text-[0.65rem] text-muted">{{ $attempt->ip_address ?: 'IP tidak tersedia' }} &middot; {{ $attempt->user_agent ? \Illuminate\Support\Str::limit($attempt->user_agent, 42) : 'Perangkat tidak tercatat' }}</p>
                            </div>
                            <span class="shrink-0 text-[0.65rem] text-muted/70">{{ $fmt($attempt->created_at) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="{{ $card }}">
            <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="history" class="size-4.5 text-amber-300"></i>
                {{ __('Riwayat Perubahan Data Penting') }}
            </h2>
            <p class="mt-1 text-xs text-muted">{{ __('Perubahan akun, materi, kuis, dan password admin.') }}</p>

            @if ($changes->isEmpty())
                <p class="mt-4 text-xs text-muted">{{ __('Belum ada perubahan data yang tercatat.') }}</p>
            @else
                <ol class="mt-3 space-y-2.5">
                    @foreach ($changes as $activity)
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 size-1.5 shrink-0 rounded-full bg-amber-300"></span>
                            <div class="min-w-0">
                                <p class="text-xs text-ink">
                                    <span class="font-medium">{{ $activity->actionLabel() }}</span>
                                    <span class="text-muted">— {{ $activity->description }}</span>
                                </p>
                                <p class="text-[0.65rem] text-muted/60">{{ $activity->user?->name ?? 'Sistem' }} &middot; {{ $fmt($activity->created_at) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>

    <section class="mt-4 {{ $card }}" aria-label="{{ __('Status sesi pengguna') }}">
        <h2 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
            <i data-lucide="monitor-smartphone" class="size-4.5 text-sky-300"></i>
            {{ __('Status Sesi Pengguna') }}
        </h2>
        <p class="mt-1 text-xs text-muted">{{ __('Sesi disimpan di driver database. ID sesi tidak ditampilkan untuk menjaga keamanan.') }}</p>

        @if ($sessionsByUser->isEmpty())
            <x-app.empty-state icon="monitor-smartphone" title="{{ __('Tidak ada sesi aktif') }}" description="{{ __('Sesi pengguna akan muncul setelah mereka login.') }}" />
        @else
            <div class="mt-4 grid gap-2.5 md:grid-cols-2">
                @foreach ($sessionsByUser as $userId => $sessions)
                    @php
                        $first = $sessions->first();
                        $lastActivity = \Illuminate\Support\Carbon::createFromTimestamp((int) $sessions->max('last_activity'));
                        $otherSessions = $sessions->count();
                    @endphp
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[0.02] px-3.5 py-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-xs font-semibold text-brand-200">
                                {{ mb_strtoupper(mb_substr($first->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-medium text-ink">
                                    {{ $first->name }}
                                    @if ((int) $userId === auth()->id())
                                        <span class="ml-1 rounded-full border border-brand-400/20 bg-brand-500/10 px-1.5 py-0.5 text-[0.55rem] font-semibold uppercase tracking-[0.08em] text-brand-200">{{ __('Sesi ini') }}</span>
                                    @endif
                                </p>
                                <p class="truncate text-[0.65rem] text-muted">{{ $first->email }} &middot; {{ $otherSessions }} sesi</p>
                                <p class="truncate text-[0.62rem] text-muted/60">{{ $sessions->pluck('ip_address')->filter()->unique()->implode(', ') ?: 'IP tidak tersedia' }} &middot; aktif {{ $lastActivity->locale(app()->getLocale())->diffForHumans() }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.security.sessions.destroy', $userId) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-[0.68rem] font-medium text-muted transition hover:border-rose-400/30 hover:text-rose-300">
                                <i data-lucide="log-out" class="size-3.5"></i>
                                {{ __('Akhiri sesi lain') }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
