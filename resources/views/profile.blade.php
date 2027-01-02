@extends('layouts.app')

@section('title', __('Profil Saya'))

@php
    $user = auth()->user();
    $parts = preg_split('/\s+/', trim($user->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = collect($parts)->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'U';
    $joinedAt = $user->created_at?->copy()->locale(app()->getLocale())->translatedFormat('d F Y');

    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30 disabled:cursor-default disabled:border-white/5 disabled:bg-white/[0.03] disabled:placeholder:text-muted/40';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-5 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
@endphp

@section('content')
    {{-- Header --}}
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Profil Saya') }}</span>
    </nav>

    <div class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Profil Saya') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Kelola informasi pribadi dan akun EduMindAI kamu.') }}</p>
    </div>

    @if ($errors->any())
        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-rose-400/20 bg-rose-400/10 px-4 py-3.5 text-sm text-rose-200" role="alert">
            <i data-lucide="circle-alert" class="mt-0.5 size-4.5 shrink-0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div
        x-data="{
            editing: {{ $errors->any() ? 'true' : 'false' }},
            snapshot: null,
            form: {
                name: '',
                email: '',
            },
            init() {
                this.form.name = this.$el.dataset.name;
                this.form.email = this.$el.dataset.email;
                this.snapshot = JSON.parse(JSON.stringify(this.form));
            },
            initials() {
                const parts = this.form.name.trim().split(/\s+/).filter(Boolean);
                return parts.slice(0, 2).map((part) => part.charAt(0)).join('').toUpperCase() || 'U';
            },
            startEditing() {
                this.snapshot = JSON.parse(JSON.stringify(this.form));
                this.editing = true;
            },
            cancelEditing() {
                this.form = JSON.parse(JSON.stringify(this.snapshot));
                this.editing = false;
            },
        }"
        data-name="{{ old('name', $user->name) }}"
        data-email="{{ old('email', $user->email) }}"
        class="mt-6 grid gap-5 lg:grid-cols-12 lg:items-start"
    >
        {{-- Identity --}}
        <aside aria-labelledby="identitas-pengguna" class="lg:sticky lg:top-24 lg:col-span-5 xl:col-span-4">
            <div class="overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl">
                <div aria-hidden="true" class="relative h-24 overflow-hidden bg-linear-to-r from-brand-700/50 via-brand-600/20 to-night-800/10">
                    <div class="absolute -right-10 -top-16 size-44 rounded-full border border-white/10"></div>
                    <div class="absolute -right-4 -top-10 size-32 rounded-full border border-dashed border-white/10"></div>
                    <div class="absolute inset-x-8 top-0 h-px bg-linear-to-r from-transparent via-brand-300/50 to-transparent"></div>
                </div>

                <div class="relative px-5 pb-6 sm:px-6">
                    <div class="-mt-11 flex items-end justify-between gap-3">
                        <div class="relative shrink-0">
                            <div class="relative grid size-20 place-items-center overflow-hidden rounded-3xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-2xl font-semibold text-white shadow-xl shadow-brand-900/40 ring-4 ring-night-800">
                                <span id="profile-avatar-initials" x-text="initials()">{{ $initials }}</span>
                                @if ($user->avatar_path)
                                    <img src="{{ $user->avatarUrl() }}" alt="Foto profil {{ $user->name }}" class="absolute inset-0 size-full object-cover" onerror="this.remove()">
                                @endif
                            </div>
                            <span class="absolute -bottom-1 -right-1 grid size-7 place-items-center rounded-full border-4 border-night-800 bg-emerald-400 text-night-950">
                                <i data-lucide="check" class="size-3.5"></i>
                                <span class="sr-only">{{ __('Akun aktif') }}</span>
                            </span>
                        </div>

                        <span class="mb-1 inline-flex shrink-0 items-center gap-1.5 rounded-full border border-emerald-300/20 bg-emerald-400/10 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-emerald-200">
                            <span class="size-1.5 rounded-full bg-emerald-300"></span>
                            {{ __('Aktif') }}
                        </span>
                    </div>

                    <h2 id="identitas-pengguna" class="mt-4 text-lg font-semibold tracking-tight text-ink" x-text="form.name">{{ $user->name }}</h2>
                    <p class="mt-1 flex items-center gap-2 text-sm text-muted">
                        <i data-lucide="mail" class="size-4 shrink-0 text-muted/60"></i>
                        <span class="truncate" x-text="form.email">{{ $user->email }}</span>
                    </p>

                    <dl class="mt-5 space-y-3 border-t border-white/5 pt-5">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-xs text-muted/70">
                                <i data-lucide="badge-check" class="size-4 text-muted/50"></i>
                                {{ __('Status email') }}
                            </dt>
                            <dd class="text-sm font-medium {{ $user->hasVerifiedEmail() ? 'text-emerald-200' : 'text-amber-200' }}">
                                {{ $user->hasVerifiedEmail() ? __('Terverifikasi') : __('Belum terverifikasi') }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-xs text-muted/70">
                                <i data-lucide="calendar-days" class="size-4 text-muted/50"></i>
                                {{ __('Bergabung') }}
                            </dt>
                            <dd class="text-sm font-medium text-ink">{{ $joinedAt ?? __('Belum tersedia') }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mt-5">
                        @csrf
                        <input id="profile-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="this.form.submit()">
                        <button
                            type="button"
                            onclick="document.getElementById('profile-avatar').click()"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <i data-lucide="camera" class="size-4"></i>
                            {{ $user->avatar_path ? __('Ganti Foto Profil') : __('Ubah Foto Profil') }}
                        </button>
                    </form>

                    @error('avatar')
                        <p class="mt-2 text-center text-xs leading-relaxed text-rose-300">{{ $message }}</p>
                    @enderror

                    @if ($user->avatar_path)
                        <form method="POST" action="{{ route('profile.avatar.destroy') }}" class="mt-2.5 text-center">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded text-xs font-medium text-rose-300 outline-none transition hover:text-rose-200 focus-visible:ring-2 focus-visible:ring-rose-400/60">
                                {{ __('Hapus foto profil') }}
                            </button>
                        </form>
                    @endif

                    <p class="mt-3 text-center text-[0.68rem] leading-relaxed text-muted/50">
                        {{ __('JPG, PNG, atau WebP. Maksimal 2 MB.') }}
                    </p>
                </div>
            </div>
        </aside>

        {{-- Forms --}}
        <form method="POST" action="{{ route('profile.update') }}" x-on:submit="editing = false" class="space-y-5 lg:col-span-7 xl:col-span-8">
            @csrf
            @method('PUT')

            {{-- Personal information --}}
            <section aria-labelledby="informasi-pribadi" class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex items-start gap-3 border-b border-white/5 pb-4">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                        <i data-lucide="user-round" class="size-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="informasi-pribadi" class="text-base font-semibold tracking-tight text-ink">{{ __('Informasi Pribadi') }}</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Nama dan email yang digunakan pada akun EduMindAI kamu.') }}</p>
                    </div>
                </div>

                @if ($user->hasVerifiedEmail())
                    <p class="mt-4 flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 text-xs leading-relaxed text-muted">
                        <i data-lucide="mail-check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                        <span>{{ __('Jika kamu mengganti alamat email, status verifikasi akan dibatalkan dan kamu perlu memverifikasi email baru sebelum memakai fitur AI.') }}</span>
                    </p>
                @else
                    <p class="mt-4 flex items-start gap-2 rounded-xl border border-amber-300/20 bg-amber-400/[0.06] px-3.5 py-3 text-xs leading-relaxed text-amber-100">
                        <i data-lucide="triangle-alert" class="mt-0.5 size-3.5 shrink-0 text-amber-300"></i>
                        <span>{{ __('Email kamu belum terverifikasi. Fitur belajar inti tetap bisa dipakai, tetapi fitur AI memerlukan email terverifikasi.') }}
                            <a href="{{ route('verification.notice') }}" class="font-medium text-brand-200 underline-offset-2 hover:underline">{{ __('Buka halaman verifikasi') }}</a>
                        </span>
                    </p>
                @endif

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-app.form-field label="{{ __('Nama lengkap') }}" for="profile-name">
                        <input id="profile-name" name="name" type="text" autocomplete="name" required maxlength="255" value="{{ old('name', $user->name) }}" x-model="form.name" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('Masukkan nama lengkap') }}">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Email') }}" for="profile-email" hint="{{ __('Email akun yang digunakan untuk masuk dan menerima tautan verifikasi.') }}">
                        <input id="profile-email" name="email" type="email" autocomplete="email" required maxlength="255" value="{{ old('email', $user->email) }}" x-model="form.email" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('nama@email.com') }}">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </x-app.form-field>
                </div>
            </section>

            {{-- Learning preferences link --}}
            <section aria-labelledby="informasi-pembelajaran" class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                            <i data-lucide="sparkles" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="informasi-pembelajaran" class="text-base font-semibold tracking-tight text-ink">{{ __('Preferensi Belajar') }}</h2>
                            <p class="mt-0.5 text-xs leading-relaxed text-muted">
                                {{ __('Mata pelajaran, jenjang, tingkat kesulitan, dan gaya penjelasan AI Assistant diatur di halaman Pengaturan.') }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('settings') }}#preferensi-pembelajaran" class="{{ $secondary }} w-full shrink-0 sm:w-auto">
                        <i data-lucide="settings-2" class="size-4"></i>
                        {{ __('Buka Pengaturan') }}
                    </a>
                </div>
            </section>

            {{-- Actions --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-night-800/50 p-4 backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <p class="text-xs leading-relaxed text-muted/60 sm:max-w-xs">
                    {{ __('Perubahan nama dan email disimpan ke database akunmu setelah kamu menekan Simpan Perubahan.') }}
                </p>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <button type="button" x-on:click="startEditing()" x-show="! editing" class="{{ $primary }}">
                        <i data-lucide="pencil" class="size-4"></i>
                        {{ __('Edit Profil') }}
                    </button>

                    <button type="submit" x-show="editing" x-cloak class="{{ $primary }}">
                        <i data-lucide="save" class="size-4"></i>
                        {{ __('Simpan Perubahan') }}
                    </button>

                    <button type="button" x-on:click="cancelEditing()" x-show="editing" x-cloak class="{{ $secondary }}">
                        <i data-lucide="x" class="size-4"></i>
                        {{ __('Batalkan') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
