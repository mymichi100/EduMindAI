@extends('layouts.admin')

@section('title', __('Akun Admin'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $fmt = fn ($value) => $value?->copy()->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '—';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Akun Admin') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Informasi akun dan penggantian password admin.') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
            <i data-lucide="arrow-left" class="size-4"></i>
            {{ __('Dashboard') }}
        </a>
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-3">
        <div class="{{ $card }} lg:col-span-1">
            <div class="flex items-center gap-3">
                <span class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-xl font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/20">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    @if ($user->avatar_path)
                        <img src="{{ $user->avatarUrl() }}" alt="Foto {{ $user->name }}" class="size-full object-cover" onerror="this.remove()">
                    @endif
                </span>
                <div class="min-w-0">
                    <p class="truncate text-base font-semibold text-ink">{{ $user->name }}</p>
                    <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="mt-5 divide-y divide-white/5 text-sm">
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-muted">{{ __('Role') }}</dt>
                    <dd class="font-medium text-brand-200">{{ $user->roleLabel() }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-muted">{{ __('Status') }}</dt>
                    <dd class="flex items-center gap-1.5 font-medium text-emerald-200">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        {{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-muted">{{ __('Login terakhir') }}</dt>
                    <dd class="text-right font-medium text-ink">{{ $fmt($user->last_login_at) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-muted">{{ __('Penyimpanan password') }}</dt>
                    <dd class="text-right font-medium text-ink">Hash {{ config('hashing.driver', 'bcrypt') }}</dd>
                </div>
            </dl>

            <p class="mt-4 flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] p-3 text-[0.68rem] leading-relaxed text-muted/70">
                <i data-lucide="shield-check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                {{ __('Hanya admin aktif yang dapat mengakses halaman ini. Setelah password diganti, sesi diperbarui otomatis.') }}
            </p>
        </div>

        <div class="{{ $card }} lg:col-span-2">
            <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="key-round" class="size-4.5 text-brand-300"></i>
                {{ __('Ganti Password Admin') }}
            </h3>
            <p class="mt-1 text-xs text-muted">{{ __('Masukkan password saat ini untuk memverifikasi perubahan.') }}</p>

            <form method="POST" action="{{ route('admin.account.password') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <x-app.input name="current_password" label="{{ __('Password saat ini') }}" type="password" required autocomplete="current-password" />
                <x-app.input name="password" label="{{ __('Password baru') }}" type="password" required autocomplete="new-password" hint="{{ __('Minimal 8 karakter dan berbeda dari password saat ini.') }}" />
                <x-app.input name="password_confirmation" label="{{ __('Konfirmasi password baru') }}" type="password" required autocomplete="new-password" />

                <div class="flex justify-end pt-1">
                    <button type="submit" class="{{ $primary }}">
                        <i data-lucide="save" class="size-4"></i>
                        {{ __('Simpan Password Baru') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
