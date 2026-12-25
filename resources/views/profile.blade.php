@extends('layouts.app')

@section('title', __('Profil Saya'))

@php
    $user = auth()->user();
    $parts = preg_split('/\s+/', trim($user->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = collect($parts)->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'U';
    $joinedAt = $user->created_at?->copy()->locale(app()->getLocale())->translatedFormat('d F Y');

    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30 disabled:cursor-default disabled:border-white/5 disabled:bg-white/[0.03] disabled:placeholder:text-muted/40';
    $select = $input.' appearance-none pr-10 disabled:opacity-100';
    $label = 'text-xs font-medium text-muted';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-5 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';

    $subjects = ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Inggris', 'Bahasa Indonesia', 'Sejarah', 'Ekonomi', 'Informatika'];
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

    {{-- Transparency notice --}}
    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-300/20 bg-amber-400/[0.06] px-4 py-3.5">
        <i data-lucide="circle-alert" class="mt-0.5 size-4.5 shrink-0 text-amber-300"></i>
        <div class="min-w-0">
            <p class="text-sm font-medium text-amber-100">{{ __('Tahap tampilan') }}</p>
            <p class="mt-0.5 text-xs leading-relaxed text-amber-100/70">
                {{ __('Nama dan email disimpan ke database saat kamu menekan Simpan Perubahan. Tanggal bergabung dan foto profil diambil langsung dari akunmu. Kolom lainnya masih placeholder dan belum tersimpan ke database.') }}
            </p>
        </div>
    </div>

    <div
        x-data="{
            editing: false,
            snapshot: null,
            form: {
                name: '',
                username: '',
                email: '',
                phone: '',
                education: '',
                school: '',
                bio: '',
                subjects: [],
                goal: '',
            },
            init() {
                this.form.name = this.$el.dataset.name;
                this.form.email = this.$el.dataset.email;
                this.snapshot = JSON.parse(JSON.stringify(this.form));
                this.editing = this.$el.dataset.errors === '1';
            },
            initials() {
                const parts = this.form.name.trim().split(/\s+/).filter(Boolean);
                return parts.slice(0, 2).map((part) => part.charAt(0)).join('').toUpperCase() || 'U';
            },
            toggleSubject(subject) {
                if (! this.editing) return;
                const index = this.form.subjects.indexOf(subject);
                index === -1 ? this.form.subjects.push(subject) : this.form.subjects.splice(index, 1);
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
        data-errors="{{ $errors->any() ? '1' : '0' }}"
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
                                <i data-lucide="at-sign" class="size-4 text-muted/50"></i>
                                {{ __('Username') }}
                            </dt>
                            <dd class="min-w-0 truncate text-sm font-medium" x-bind:class="form.username ? 'text-ink' : 'text-muted/60'" x-text="form.username ? '@' + form.username : __t('Belum diatur')">{{ __('Belum diatur') }}</dd>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-xs text-muted/70">
                                <i data-lucide="calendar-days" class="size-4 text-muted/50"></i>
                                {{ __('Bergabung') }}
                            </dt>
                            <dd class="text-sm font-medium text-ink">{{ $joinedAt ?? 'Belum tersedia' }}</dd>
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
                            {{ $user->avatar_path ? 'Ganti Foto Profil' : 'Ubah Foto Profil' }}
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
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Data dasar yang digunakan untuk mengenali akunmu.') }}</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-app.form-field label="{{ __('Nama lengkap') }}" for="profile-name">
                        <input id="profile-name" name="name" type="text" autocomplete="name" required maxlength="255" x-model="form.name" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('Belum diisi') }}">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Username') }}" for="profile-username" hint="{{ __('Username belum tersimpan di database.') }}">
                        <input id="profile-username" name="username" type="text" autocomplete="username" x-model="form.username" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('Belum diisi') }}">
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Email') }}" for="profile-email" hint="{{ __('Email akun yang digunakan untuk masuk.') }}">
                        <input id="profile-email" name="email" type="email" autocomplete="email" required maxlength="255" x-model="form.email" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('Belum diisi') }}">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Nomor telepon') }}" for="profile-phone" optional>
                        <input id="profile-phone" name="phone" type="tel" autocomplete="tel" x-model="form.phone" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('Belum diisi') }}">
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Jenjang pendidikan') }}" for="profile-education">
                        <div class="relative">
                            <select id="profile-education" name="education" x-model="form.education" x-bind:disabled="! editing" class="{{ $select }}">
                                <option value="">{{ __('Belum diisi') }}</option>
                                <option value="SD">SD</option>
                                <option value="SMP">{{ __('SMP') }}</option>
                                <option value="SMA/SMK">{{ __('SMA/SMK') }}</option>
                                <option value="Mahasiswa">{{ __('Mahasiswa') }}</option>
                                <option value="Umum">{{ __('Umum') }}</option>
                            </select>
                            <i data-lucide="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-muted/60"></i>
                        </div>
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Asal sekolah / institusi') }}" for="profile-school">
                        <input id="profile-school" name="school" type="text" autocomplete="organization" x-model="form.school" x-bind:disabled="! editing" class="{{ $input }}" placeholder="{{ __('Belum diisi') }}">
                    </x-app.form-field>

                    <div class="sm:col-span-2">
                        <x-app.form-field label="{{ __('Bio singkat') }}" for="profile-bio">
                            <div class="relative">
                                <textarea id="profile-bio" name="bio" rows="3" maxlength="240" x-model="form.bio" x-bind:disabled="! editing" class="{{ $input }} resize-none pb-7" placeholder="{{ __('Belum diisi') }}"></textarea>
                                <span class="pointer-events-none absolute bottom-2.5 right-3.5 text-[0.68rem] tabular-nums text-muted/50" x-text="form.bio.length + ' / 240'">0 / 240</span>
                            </div>
                        </x-app.form-field>
                    </div>
                </div>
            </section>

            {{-- Learning information --}}
            <section aria-labelledby="informasi-pembelajaran" class="rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6">
                <div class="flex items-start gap-3 border-b border-white/5 pb-4">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                        <i data-lucide="sparkles" class="size-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="informasi-pembelajaran" class="text-base font-semibold tracking-tight text-ink">{{ __('Informasi Pembelajaran') }}</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Akan dipakai AI Assistant untuk menyesuaikan rekomendasi belajar.') }}</p>
                    </div>
                </div>

                <div class="mt-5 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3">
                        <span class="flex items-center gap-2 text-xs text-muted/70">
                            <i data-lucide="graduation-cap" class="size-4 text-muted/50"></i>
                            {{ __('Jenjang pendidikan') }}
                        </span>
                        <span class="text-sm font-medium text-ink" x-text="form.education || __t('Belum diisi')">{{ __('Belum diisi') }}</span>
                    </div>

                    <div>
                        <p id="subjects-label" class="{{ $label }}">{{ __('Mata pelajaran yang diminati') }}</p>
                        <div role="group" aria-labelledby="subjects-label" class="mt-2 flex flex-wrap gap-2">
                            @foreach ($subjects as $subject)
                                <button
                                    type="button"
                                    x-on:click="toggleSubject('{{ $subject }}')"
                                    x-bind:disabled="! editing"
                                    x-bind:aria-pressed="form.subjects.includes('{{ $subject }}') ? 'true' : 'false'"
                                    x-bind:class="form.subjects.includes('{{ $subject }}')
                                        ? 'border-brand-400/50 bg-brand-500/20 text-brand-100'
                                        : 'border-white/10 bg-white/[0.03] text-muted hover:border-white/20 hover:text-ink'"
                                    class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium outline-none transition focus-visible:ring-2 focus-visible:ring-brand-400/60 disabled:cursor-default"
                                >
                                    <span x-show="form.subjects.includes('{{ $subject }}')"><i data-lucide="check" class="size-3"></i></span>
                                    {{ $subject }}
                                </button>
                            @endforeach
                        </div>
                        <p x-show="! editing && ! form.subjects.length" class="mt-2 text-[0.7rem] text-muted/60">{{ __('Belum ada mata pelajaran yang dipilih.') }}</p>
                    </div>

                    <div>
                        <x-app.form-field label="{{ __('Tujuan belajar') }}" for="profile-goal">
                            <div class="relative">
                                <select id="profile-goal" name="goal" x-model="form.goal" x-bind:disabled="! editing" class="{{ $select }}">
                                    <option value="">{{ __('Belum diisi') }}</option>
                                    <option value="Mempersiapkan ujian">{{ __('Mempersiapkan ujian') }}</option>
                                    <option value="Meningkatkan nilai">{{ __('Meningkatkan nilai') }}</option>
                                    <option value="Memahami materi sekolah">{{ __('Memahami materi sekolah') }}</option>
                                    <option value="Belajar mandiri">{{ __('Belajar mandiri') }}</option>
                                    <option value="Persiapan kuliah">{{ __('Persiapan kuliah') }}</option>
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-muted/60"></i>
                            </div>
                        </x-app.form-field>
                    </div>

                    <p class="flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 text-[0.7rem] leading-relaxed text-muted/70">
                        <i data-lucide="circle-alert" class="mt-0.5 size-3.5 shrink-0 text-muted/50"></i>
                        {{ __('Pilihan di atas masih placeholder tampilan. Rekomendasi AI akan memakainya setelah backend profil tersedia.') }}
                    </p>
                </div>
            </section>

            {{-- Actions --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-night-800/50 p-4 backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <p class="text-xs leading-relaxed text-muted/60 sm:max-w-xs">
                    {{ __('Nama dan email akan disimpan ke database. Kolom lain masih placeholder dan tidak ikut tersimpan.') }}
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
