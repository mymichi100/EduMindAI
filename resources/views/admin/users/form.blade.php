@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Pengguna' : 'Edit Pengguna')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $isSelf = $user->exists && $user->id === auth()->id();
    $availableRoles = auth()->user()?->isSuperAdmin()
        ? \App\Models\User::ROLES
        : array_diff_key(\App\Models\User::ROLES, [\App\Models\User::ROLE_SUPER_ADMIN => true]);
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.users.index') }}" class="rounded transition hover:text-ink">{{ __('Manajemen Pengguna') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $mode === 'create' ? 'Tambah' : 'Edit' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">
            {{ $mode === 'create' ? 'Tambah Pengguna Baru' : 'Edit Pengguna' }}
        </h2>
        <p class="mt-1 text-sm text-muted">
            {{ $mode === 'create' ? 'Buat akun dengan role dan status yang sesuai.' : 'Perbarui data akun tanpa menampilkan password di antarmuka.' }}
        </p>
    </div>

    @if ($isSelf)
        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-300/20 bg-amber-400/[0.06] px-4 py-3.5">
            <i data-lucide="triangle-alert" class="mt-0.5 size-4.5 shrink-0 text-amber-300"></i>
            <p class="text-xs leading-relaxed text-amber-100/80">{{ __('Ini akunmu sendiri. Role dan status dikunci agar kamu tidak kehilangan akses admin secara tidak sengaja.') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ $mode === 'create' ? route('admin.users.store') : route('admin.users.update', $user) }}" class="mt-5 grid gap-5 lg:grid-cols-3">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="{{ $card }} space-y-4 lg:col-span-2">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Informasi Akun') }}</h3>

            <x-app.input name="name" label="{{ __('Nama lengkap') }}" :value="$user->name" required maxlength="100" autocomplete="name" />
            <x-app.input name="email" label="{{ __('Email') }}" type="email" :value="$user->email" required maxlength="191" autocomplete="email" hint="{{ __('Email digunakan untuk login dan reset password.') }}" />

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="role" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Role') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="role" name="role" required @disabled($isSelf) class="{{ $input }} @error('role') border-rose-400/60 @enderror">
                        @foreach ($availableRoles as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($isSelf)
                        <input type="hidden" name="role" value="{{ $user->role }}">
                    @endif
                    @error('role')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Status akun') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="status" name="status" required @disabled($isSelf) class="{{ $input }} @error('status') border-rose-400/60 @enderror">
                        @foreach (\App\Models\User::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $user->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($isSelf)
                        <input type="hidden" name="status" value="{{ $user->status }}">
                    @endif
                    @error('status')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="rounded-xl border border-white/5 bg-white/[0.03] p-3.5 text-xs leading-relaxed text-muted">
                <p class="flex items-start gap-2">
                    <i data-lucide="shield-check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                    {{ __('Hanya role') }} <span class="font-medium text-ink">{{ __('Admin') }}</span> {{ __('dan') }} <span class="font-medium text-ink">{{ __('Super Admin') }}</span> {{ __('yang dapat membuka Admin Panel. Status nonaktif langsung mengakhiri sesi pengguna lain.') }}
                </p>
            </div>
        </div>

        <div class="{{ $card }} space-y-4">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Password') }}</h3>

            <x-app.input name="password" label="{{ $mode === 'create' ? 'Password awal' : 'Password baru' }}" type="password" :required="$mode === 'create'" :optional="$mode === 'edit'" autocomplete="new-password" hint="{{ $mode === 'edit' ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}" />
            <x-app.input name="password_confirmation" label="{{ __('Konfirmasi password') }}" type="password" :required="$mode === 'create'" autocomplete="new-password" />

            <p class="flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] p-3 text-[0.7rem] leading-relaxed text-muted/70">
                <i data-lucide="lock-keyhole" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                Password disimpan sebagai hash menggunakan Hash::make(). Password tidak pernah dikirim balik ke halaman ini.
            </p>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <a href="{{ route('admin.users.index') }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Pengguna' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
