@extends('layouts.admin')

@section('title', __('Manajemen Pengguna'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $initial = fn ($name) => mb_strtoupper(mb_substr((string) $name, 0, 1));
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Manajemen Pengguna') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Kelola akun, role, dan status akses pengguna EduMindAI.') }}</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="{{ $primary }}">
            <i data-lucide="user-plus" class="size-4"></i>
            {{ __('Tambah Pengguna') }}
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan pengguna') }}">
        @foreach ([
            ['Total pengguna', $stats['total'], 'users', 'text-brand-200'],
            ['Akun aktif', $stats['active'], 'user-check', 'text-emerald-200'],
            ['Admin', $stats['admins'], 'shield-check', 'text-amber-200'],
            ['Nonaktif', $stats['inactive'], 'user-x', 'text-rose-300'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 {{ $card }}" aria-label="{{ __('Daftar pengguna') }}">
        <div class="border-b border-white/5 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-5">
                    <label for="user-search" class="sr-only">{{ __('Cari pengguna') }}</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                        <i data-lucide="search" class="size-4"></i>
                    </span>
                    <input id="user-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('Cari nama atau email...') }}" class="{{ $input }} pl-10">
                </div>

                <div class="md:col-span-2">
                    <label for="user-role" class="sr-only">{{ __('Filter role') }}</label>
                    <select id="user-role" name="role" class="{{ $input }}">
                        <option value="">{{ __('Semua role') }}</option>
                        @foreach (\App\Models\User::ROLES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="user-status" class="sr-only">{{ __('Filter status') }}</label>
                    <select id="user-status" name="status" class="{{ $input }}">
                        <option value="">{{ __('Semua status') }}</option>
                        @foreach (\App\Models\User::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-3">
                    <button type="submit" class="{{ $primary }} flex-1">
                        <i data-lucide="filter" class="size-4"></i>
                        {{ __('Terapkan') }}
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="{{ __('Reset filter') }}">
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($users->isEmpty())
            <div class="p-5">
                <x-app.empty-state icon="users" title="{{ __('Tidak ada pengguna') }}" description="{{ __('Tidak ada akun yang cocok dengan pencarian atau filter. Coba ubah kata kunci.') }}" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[56rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-4 py-3 font-semibold sm:px-5">{{ __('Pengguna') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Role') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Status') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Terdaftar') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Login terakhir') }}</th>
                            <th class="px-4 py-3 text-right font-semibold sm:px-5">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($users as $user)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-9 shrink-0 place-items-center overflow-hidden rounded-xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-sm font-semibold text-white ring-1 ring-white/20">
                                            {{ $initial($user->name) }}
                                            @if ($user->avatar_path)
                                                <img src="{{ $user->avatarUrl() }}" alt="" class="size-full object-cover" loading="lazy" decoding="async" onerror="this.remove()">
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.users.show', $user) }}" class="block max-w-[17rem] truncate font-medium text-ink transition hover:text-brand-200">{{ $user->name }}</a>
                                            <p class="max-w-[17rem] truncate text-xs text-muted">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] {{ $user->isAdmin() ? 'border-brand-400/25 bg-brand-500/10 text-brand-200' : 'border-white/10 bg-white/5 text-muted' }}">
                                        {{ $user->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold {{ $user->isActive() ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-rose-400/20 bg-rose-400/10 text-rose-300' }}">
                                        <span class="size-1.5 rounded-full {{ $user->isActive() ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                        {{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $user->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</td>
                                <td class="px-3 py-3.5 text-xs text-muted">
                                    {{ $user->last_login_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? 'Belum pernah' }}
                                </td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.users.show', $user) }}" title="{{ __('Lihat detail') }}" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink">
                                            <i data-lucide="eye" class="size-3.5"></i>
                                            <span class="sr-only">Lihat detail {{ $user->name }}</span>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" title="{{ __('Edit pengguna') }}" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                            <span class="sr-only">Edit {{ $user->name }}</span>
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <x-admin.confirm-modal
                                                :action="route('admin.users.status', $user)"
                                                method="PATCH"
                                                :icon="$user->isActive() ? 'ban' : 'circle-check'"
                                                :title="$user->isActive() ? 'Nonaktifkan akun ini?' : 'Aktifkan akun ini?'"
                                                :description="$user->isActive() ? 'Akun '.$user->email.' tidak akan bisa login dan seluruh sesinya diakhiri.' : 'Akun '.$user->email.' akan dapat login kembali ke EduMindAI.'"
                                                :label="$user->isActive() ? 'Nonaktifkan' : 'Aktifkan'"
                                                icon-only
                                                button-class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 transition hover:border-white/20 {{ $user->isActive() ? 'text-amber-300' : 'text-emerald-300' }}"
                                            />

                                            <x-admin.confirm-modal
                                                :action="route('admin.users.destroy', $user)"
                                                title="{{ __('Hapus pengguna ini?') }}"
                                                :description="'Akun '.$user->email.' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'"
                                                label="{{ __('Hapus') }}"
                                                icon-only
                                                button-class="grid size-8 place-items-center rounded-lg border border-rose-400/20 bg-rose-400/5 text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
                                            />
                                        @else
                                            <span class="inline-flex items-center rounded-full border border-brand-400/20 bg-brand-500/10 px-2 py-0.5 text-[0.58rem] font-semibold uppercase tracking-[0.08em] text-brand-200">{{ __('Akunmu') }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/5 px-4 py-3 sm:px-5">
                {{ $users->links() }}
            </div>
        @endif
    </section>
@endsection
