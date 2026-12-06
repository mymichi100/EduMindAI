@extends('layouts.admin')

@section('title', __('Detail Pengguna'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $fmt = fn ($value) => $value?->copy()->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—';
    $isSelf = $user->id === auth()->id();
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.users.index') }}" class="rounded transition hover:text-ink">{{ __('Manajemen Pengguna') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $user->name }}</span>
    </nav>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-xl font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/20">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                @if ($user->avatar_path)
                    <img src="{{ $user->avatarUrl() }}" alt="Foto {{ $user->name }}" class="size-full object-cover" onerror="this.remove()">
                @endif
            </span>
            <div class="min-w-0">
                <h2 class="truncate text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $user->name }}</h2>
                <p class="truncate text-sm text-muted">{{ $user->email }}</p>
                <div class="mt-1.5 flex flex-wrap items-center gap-2">
                    <span class="inline-flex rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] {{ $user->isAdmin() ? 'border-brand-400/25 bg-brand-500/10 text-brand-200' : 'border-white/10 bg-white/5 text-muted' }}">
                        {{ $user->roleLabel() }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold {{ $user->isActive() ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-rose-400/20 bg-rose-400/10 text-rose-300' }}">
                        <span class="size-1.5 rounded-full {{ $user->isActive() ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                        {{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.users.index') }}" class="{{ $secondary }}">
                <i data-lucide="arrow-left" class="size-4"></i>
                {{ __('Kembali') }}
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110">
                <i data-lucide="pencil" class="size-4"></i>
                {{ __('Edit') }}
            </a>
        </div>
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-3">
        <div class="{{ $card }} lg:col-span-2">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Riwayat Latihan Terakhir') }}</h3>
            <p class="mt-1 text-xs text-muted">{{ __('Data berasal dari percobaan latihan soal pengguna.') }}</p>

            @if ($attempts->isEmpty())
                <x-app.empty-state icon="list-checks" title="{{ __('Belum ada latihan') }}" description="{{ __('Pengguna ini belum pernah mengerjakan latihan soal.') }}" />
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[30rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                                <th class="pb-2.5 pr-3 font-semibold">{{ __('Latihan') }}</th>
                                <th class="px-3 pb-2.5 font-semibold">{{ __('Status') }}</th>
                                <th class="px-3 pb-2.5 font-semibold">{{ __('Nilai') }}</th>
                                <th class="pb-2.5 pl-3 font-semibold">{{ __('Waktu') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($attempts as $attempt)
                                <tr>
                                    <td class="py-3 pr-3">
                                        <p class="max-w-[16rem] truncate font-medium text-ink">{{ $attempt->quiz?->title ?? 'Latihan dihapus' }}</p>
                                        <p class="text-xs text-muted">{{ $attempt->quiz?->subject?->name ?? '—' }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-xs {{ $attempt->isCompleted() ? 'text-emerald-200' : 'text-amber-300' }}">
                                        {{ $attempt->isCompleted() ? 'Selesai' : 'Berlangsung' }}
                                    </td>
                                    <td class="px-3 py-3 font-semibold text-ink">{{ $attempt->score }}</td>
                                    <td class="pl-3 py-3 text-xs text-muted">{{ $fmt($attempt->completed_at ?? $attempt->started_at) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <h3 class="mt-6 border-t border-white/5 pt-5 text-base font-semibold tracking-tight text-ink">{{ __('Aktivitas Akun') }}</h3>
            @if ($activityLogs->isEmpty())
                <p class="mt-3 text-xs text-muted">{{ __('Belum ada aktivitas tercatat untuk akun ini.') }}</p>
            @else
                <ol class="mt-4 space-y-3">
                    @foreach ($activityLogs as $activity)
                        <li class="flex items-start gap-2.5 text-sm">
                            <span class="mt-1 size-1.5 shrink-0 rounded-full bg-brand-300"></span>
                            <div class="min-w-0">
                                <p class="text-ink">{{ $activity->actionLabel() }}</p>
                                <p class="text-xs text-muted">{{ $activity->description }} &middot; {{ $fmt($activity->created_at) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <div class="space-y-4">
            <div class="{{ $card }}">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Informasi Akun') }}</h3>
                <dl class="mt-3 divide-y divide-white/5 text-sm">
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Email') }}</dt>
                        <dd class="break-all text-right font-medium text-ink">{{ $user->email }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Role') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $user->roleLabel() }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Status') }}</dt>
                        <dd class="text-right font-medium {{ $user->isActive() ? 'text-emerald-200' : 'text-rose-300' }}">{{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Terdaftar') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $fmt($user->created_at) }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 py-2.5">
                        <dt class="text-muted">{{ __('Login terakhir') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ $fmt($user->last_login_at) }}</dd>
                    </div>
                </dl>
                <p class="mt-3 flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] p-3 text-[0.68rem] leading-relaxed text-muted/70">
                    <i data-lucide="lock-keyhole" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                    {{ __('Password akun tidak ditampilkan dan tidak dapat dibaca oleh admin.') }}
                </p>
            </div>

            <div class="{{ $card }}">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Ringkasan Belajar') }}</h3>
                <div class="mt-3 grid grid-cols-3 gap-2">
                    <div class="rounded-xl border border-white/5 bg-white/[0.03] p-3 text-center">
                        <p class="text-lg font-semibold text-ink">{{ $attemptCount }}</p>
                        <p class="mt-0.5 text-[0.6rem] uppercase tracking-[0.08em] text-muted">{{ __('Latihan') }}</p>
                    </div>
                    <div class="rounded-xl border border-white/5 bg-white/[0.03] p-3 text-center">
                        <p class="text-lg font-semibold text-ink">{{ $averageScore }}</p>
                        <p class="mt-0.5 text-[0.6rem] uppercase tracking-[0.08em] text-muted">{{ __('Rata-rata') }}</p>
                    </div>
                    <div class="rounded-xl border border-white/5 bg-white/[0.03] p-3 text-center">
                        <p class="text-lg font-semibold text-ink">{{ $studySessions }}</p>
                        <p class="mt-0.5 text-[0.6rem] uppercase tracking-[0.08em] text-muted">{{ __('Sesi') }}</p>
                    </div>
                </div>
            </div>

            @if (! $isSelf)
                <div class="{{ $card }}">
                    <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Zona Hati-hati') }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted">{{ __('Hapus akun hanya jika benar-benar diperlukan. Riwayat latihan pengguna akan ikut terhapus.') }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <x-admin.confirm-modal
                            :action="route('admin.users.status', $user)"
                            method="PATCH"
                            :icon="$user->isActive() ? 'ban' : 'circle-check'"
                            :title="$user->isActive() ? 'Nonaktifkan akun ini?' : 'Aktifkan akun ini?'"
                            :description="$user->isActive() ? 'Akun '.$user->email.' tidak akan bisa login dan seluruh sesinya diakhiri.' : 'Akun '.$user->email.' akan dapat login kembali ke EduMindAI.'"
                            :label="$user->isActive() ? 'Nonaktifkan' : 'Aktifkan'"
                            button-class="inline-flex items-center gap-1.5 rounded-lg border border-amber-400/20 bg-amber-400/5 px-3 py-2 text-xs font-medium text-amber-300 transition hover:border-amber-400/40 hover:bg-amber-400/10"
                        />
                        <x-admin.confirm-modal
                            :action="route('admin.users.destroy', $user)"
                            title="{{ __('Hapus pengguna ini?') }}"
                            :description="'Akun '.$user->email.' beserta data latihannya akan dihapus permanen.'"
                            label="{{ __('Hapus pengguna') }}"
                            button-class="inline-flex items-center gap-1.5 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs font-medium text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
                        />
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
