@extends('layouts.app')

@section('title', __('Pengaturan'))

@php
    $user = auth()->user();

    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $iconBox = 'grid size-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200';
    $badge = 'inline-flex shrink-0 items-center rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted';
    $badgeWarn = 'inline-flex shrink-0 items-center rounded-full border border-amber-300/20 bg-amber-400/[0.06] px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-amber-300';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';

    $subjects = ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Inggris', 'Bahasa Indonesia', 'Sejarah', 'Ekonomi', 'Informatika'];

    $appVersion = \App\Support\AppVersion::label();

    $themes = [
        ['value' => 'dark', 'label' => 'Dark Mode', 'icon' => 'moon', 'description' => 'Nuansa gelap yang nyaman untuk belajar di malam hari.'],
        ['value' => 'light', 'label' => 'Light Mode', 'icon' => 'sun', 'description' => 'Tampilan terang untuk ruangan dengan cahaya yang cukup.'],
        ['value' => 'system', 'label' => 'System Default', 'icon' => 'monitor', 'description' => 'Mengikuti tema terang atau gelap dari perangkatmu.'],
    ];

    $levels = [
        '' => 'Belum diatur',
        'sd' => 'SD',
        'smp' => 'SMP',
        'sma' => 'SMA / SMK',
        'mahasiswa' => 'Mahasiswa',
        'umum' => 'Umum',
    ];

    $difficulties = [
        'mudah' => 'Mudah',
        'sedang' => 'Sedang',
        'sulit' => 'Sulit',
    ];
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Pengaturan') }}</span>
    </nav>

    <div class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Pengaturan') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Atur tampilan, notifikasi, dan preferensi belajar EduMindAI kamu.') }}</p>
    </div>

    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-300/20 bg-amber-400/[0.06] px-4 py-3.5">
        <i data-lucide="circle-alert" class="mt-0.5 size-4.5 shrink-0 text-amber-300"></i>
        <div class="min-w-0">
            <p class="text-sm font-medium text-amber-100">{{ __('Disimpan di perangkat ini') }}</p>
            <p class="mt-0.5 text-xs leading-relaxed text-amber-100/70">
                {{ __('Pilihan tema langsung diterapkan dan disimpan di browser ini. Preferensi lain tersimpan saat kamu menekan Simpan Pengaturan, tetapi belum tersinkron ke akun atau backend.') }}
            </p>
        </div>
    </div>

    <script>
        window.settingsPage = () => ({
            theme: (() => {
                try {
                    const stored = localStorage.getItem('edumind-theme');

                    return ['light', 'dark', 'system'].includes(stored) ? stored : 'dark';
                } catch (error) {
                    return 'dark';
                }
            })(),
            notifications: {
                study: false,
                schedule: false,
                activity: false,
            },
            learning: {
                subjects: [],
                level: '',
                difficulty: 'sedang',
            },
            snapshot: '',

            init() {
                this.loadSaved();
                this.snapshot = this.serialized();
            },

            loadSaved() {
                let saved = null;

                try {
                    saved = JSON.parse(localStorage.getItem('edumind-settings') || '{}');
                } catch (error) {
                    saved = null;
                }

                if (! saved || typeof saved !== 'object') {
                    return;
                }

                if (saved.notifications && typeof saved.notifications === 'object') {
                    ['study', 'schedule', 'activity'].forEach((key) => {
                        this.notifications[key] = saved.notifications[key] === true;
                    });
                }

                if (saved.learning && typeof saved.learning === 'object') {
                    const subjects = ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Inggris', 'Bahasa Indonesia', 'Sejarah', 'Ekonomi', 'Informatika'];

                    if (Array.isArray(saved.learning.subjects)) {
                        this.learning.subjects = saved.learning.subjects.filter((subject) => subjects.includes(subject));
                    }

                    if (['sd', 'smp', 'sma', 'mahasiswa', 'umum'].includes(saved.learning.level)) {
                        this.learning.level = saved.learning.level;
                    }

                    if (['mudah', 'sedang', 'sulit'].includes(saved.learning.difficulty)) {
                        this.learning.difficulty = saved.learning.difficulty;
                    }
                }

            },

            serialized() {
                return JSON.stringify({
                    notifications: this.notifications,
                    learning: this.learning,
                });
            },

            isDirty() {
                return this.serialized() !== this.snapshot;
            },

            chooseTheme(value) {
                this.theme = value;
                window.EduMindTheme?.set?.(value);
            },

            save() {
                try {
                    localStorage.setItem('edumind-settings', this.serialized());
                    this.snapshot = this.serialized();
                    window.EduMindTheme?.set?.(this.theme);
                    this.$dispatch('toast', { message: __t('Pengaturan berhasil disimpan di perangkat ini.') });
                } catch (error) {
                    this.$dispatch('toast', { message: __t('Pengaturan tidak dapat disimpan di browser ini.') });
                }
            },
        });
    </script>

    <div x-data="settingsPage()" x-cloak>
        <div class="mt-6 grid gap-5 lg:grid-cols-12">
            <div class="space-y-5 lg:col-span-7">
            {{-- A. Tampilan --}}
            <section class="{{ $card }}" aria-labelledby="pengaturan-tampilan">
                <div class="flex items-start gap-3">
                    <span class="{{ $iconBox }}">
                        <i data-lucide="palette" class="size-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="pengaturan-tampilan" class="text-base font-semibold tracking-tight text-ink">{{ __('Pengaturan Tampilan') }}</h2>
                        <p class="mt-0.5 text-xs text-muted">{{ __('Tema berlaku untuk seluruh halaman aplikasi.') }}</p>
                    </div>
                </div>

                <fieldset class="mt-4">
                    <legend class="sr-only">{{ __('Pilih tema aplikasi') }}</legend>

                    <div class="space-y-2.5">
                        @foreach ($themes as $theme)
                            <label class="relative block cursor-pointer">
                                <input
                                    type="radio"
                                    name="theme"
                                    value="{{ $theme['value'] }}"
                                    class="peer sr-only"
                                    x-model="theme"
                                    x-on:change="chooseTheme($event.target.value)"
                                >
                                <span class="pointer-events-none absolute right-3 top-3 grid size-5 place-items-center rounded-full bg-brand-500 text-slate-50 opacity-0 transition peer-checked:opacity-100">
                                    <i data-lucide="check" class="size-3"></i>
                                </span>
                                <span class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/[0.03] p-3.5 pr-12 transition peer-checked:border-brand-400/60 peer-checked:bg-brand-500/10 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 hover:border-white/20">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                        <i data-lucide="{{ $theme['icon'] }}" class="size-4"></i>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-ink">{{ $theme['label'] }}</span>
                                        <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ $theme['description'] }}</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                    <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                    {{ __('Tema tersimpan otomatis di browser ini, jadi tetap sama saat kamu kembali.') }}
                </p>
            </section>

            {{-- B. Notifikasi --}}
            <section class="{{ $card }}" aria-labelledby="pengaturan-notifikasi">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="{{ $iconBox }}">
                            <i data-lucide="bell" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="pengaturan-notifikasi" class="text-base font-semibold tracking-tight text-ink">{{ __('Pengaturan Notifikasi') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Pilih pengingat yang ingin kamu terima nanti.') }}</p>
                        </div>
                    </div>
                    <span class="{{ $badgeWarn }}">{{ __('Tampilan') }}</span>
                </div>

                <div class="mt-4 divide-y divide-white/5 border-y border-white/5">
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ __('Pengingat belajar') }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Pengingat halus untuk melanjutkan sesi belajar.') }}</p>
                        </div>
                        <label class="relative mt-0.5 inline-flex shrink-0 cursor-pointer items-center">
                            <input type="checkbox" class="peer sr-only" aria-label="{{ __('Pengingat belajar') }}" x-model="notifications.study">
                            <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-800"></span>
                            <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
                        </label>
                    </div>

                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ __('Pengingat jadwal') }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Pemberitahuan sebelum jadwal belajar atau ujian.') }}</p>
                        </div>
                        <label class="relative mt-0.5 inline-flex shrink-0 cursor-pointer items-center">
                            <input type="checkbox" class="peer sr-only" aria-label="{{ __('Pengingat jadwal') }}" x-model="notifications.schedule">
                            <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-800"></span>
                            <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
                        </label>
                    </div>

                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ __('Notifikasi aktivitas pembelajaran') }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Ringkasan progres dan aktivitas belajar terbaru.') }}</p>
                        </div>
                        <label class="relative mt-0.5 inline-flex shrink-0 cursor-pointer items-center">
                            <input type="checkbox" class="peer sr-only" aria-label="{{ __('Notifikasi aktivitas pembelajaran') }}" x-model="notifications.activity">
                            <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-800"></span>
                            <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
                        </label>
                    </div>
                </div>

                <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                    <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                    {{ __('Preferensi ini belum mengirim notifikasi. Layanan pengiriman push atau email belum tersedia.') }}
                </p>
            </section>

            {{-- C. Keamanan --}}
            <section class="{{ $card }}" aria-labelledby="pengaturan-keamanan">
                <div class="flex items-start gap-3">
                    <span class="{{ $iconBox }}">
                        <i data-lucide="shield-check" class="size-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="pengaturan-keamanan" class="text-base font-semibold tracking-tight text-ink">{{ __('Pengaturan Keamanan') }}</h2>
                        <p class="mt-0.5 text-xs text-muted">{{ __('Informasi keamanan akun yang sedang aktif.') }}</p>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                <i data-lucide="key-round" class="size-4"></i>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-ink">{{ __('Ubah Password') }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Perubahan kata sandi dari halaman ini belum tersedia.') }}</p>
                            </div>
                        </div>
                        <span class="{{ $badgeWarn }}">{{ __('Belum tersedia') }}</span>
                    </div>
                </div>

                <p class="mt-2.5 text-xs leading-relaxed text-muted">
                    {{ __('Halaman ini tidak menyimpan kata sandi. Kata sandi akun tetap dikelola oleh sistem autentikasi aplikasi.') }}
                </p>

                <dl class="mt-4 divide-y divide-white/5 border-t border-white/5 text-sm">
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-muted">{{ __('Email login') }}</dt>
                        <dd class="break-all text-right font-medium text-ink">{{ $user->email }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-muted">{{ __('Status akun') }}</dt>
                        <dd class="flex items-center gap-1.5 font-medium text-emerald-200">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            {{ __('Aktif') }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-muted">{{ __('Penyimpanan kata sandi') }}</dt>
                        <dd class="text-right font-medium text-ink">Hash {{ config('hashing.driver', 'bcrypt') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-muted">{{ __('Sesi saat ini') }}</dt>
                        <dd class="text-right font-medium text-ink">Aktif &middot; {{ request()->ip() }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="text-muted">{{ __('Kelola sesi login') }}</dt>
                        <dd><span class="{{ $badgeWarn }}">{{ __('Belum tersedia') }}</span></dd>
                    </div>
                </dl>

                <div class="mt-4 flex flex-col gap-3 rounded-xl border border-white/5 bg-white/[0.03] p-3.5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-relaxed text-muted">
                        {{ __('Daftar perangkat dan pencabutan sesi lain belum didukung. Keluar untuk mengakhiri sesi di perangkat ini.') }}
                    </p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="{{ $secondary }} w-full sm:w-auto">
                            <i data-lucide="log-out" class="size-4"></i>
                            {{ __('Keluar dari sesi ini') }}
                        </button>
                    </form>
                </div>
            </section>
        </div>

            <div class="space-y-5 lg:col-span-5">
            {{-- D. Preferensi pembelajaran --}}
            <section class="{{ $card }}" aria-labelledby="preferensi-pembelajaran">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="{{ $iconBox }}">
                            <i data-lucide="graduation-cap" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="preferensi-pembelajaran" class="text-base font-semibold tracking-tight text-ink">{{ __('Preferensi Pembelajaran') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Bantu AI Assistant menyesuaikan penjelasan.') }}</p>
                        </div>
                    </div>
                    <span class="{{ $badge }}">{{ __('Belum terhubung') }}</span>
                </div>

                <fieldset class="mt-4">
                    <legend class="text-xs font-medium text-muted">{{ __('Mata pelajaran favorit') }}</legend>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        @foreach ($subjects as $subject)
                            <label class="cursor-pointer">
                                <input type="checkbox" value="{{ $subject }}" class="peer sr-only" x-model="learning.subjects">
                                <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink peer-checked:border-brand-400/60 peer-checked:bg-brand-500/15 peer-checked:text-brand-100 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60">
                                    {{ $subject }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <label class="block text-xs font-medium text-muted">
                        {{ __('Jenjang pendidikan') }}
                        <select x-model="learning.level" class="{{ $input }} mt-1.5">
                            @foreach ($levels as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block text-xs font-medium text-muted">
                        {{ __('Tingkat kesulitan') }}
                        <select x-model="learning.difficulty" class="{{ $input }} mt-1.5">
                            @foreach ($difficulties as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                    <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                    {{ __('Pilihan ini baru tersimpan di perangkat dan belum dipakai AI Assistant.') }}
                </p>
            </section>

            {{-- E. Bahasa --}}
            <section class="{{ $card }}" aria-labelledby="pengaturan-bahasa">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="{{ $iconBox }}">
                            <i data-lucide="languages" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="pengaturan-bahasa" class="text-base font-semibold tracking-tight text-ink">{{ __('Pengaturan Bahasa') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Preferensi bahasa antarmuka.') }}</p>
                        </div>
                    </div>
                    <span class="{{ $badge }}">ID / EN</span>
                </div>

                <form method="POST" action="{{ route('settings.language') }}" class="mt-4">
                    @csrf
                    <fieldset>
                        <legend class="sr-only">{{ __('Pilih bahasa antarmuka') }}</legend>
                        <div class="space-y-2.5">
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="locale" value="id" class="peer sr-only" @checked(app()->getLocale() === 'id') x-on:change="$el.form.requestSubmit()">
                                <span class="pointer-events-none absolute right-3 top-1/2 grid size-4.5 -translate-y-1/2 place-items-center rounded-full bg-brand-500 text-slate-50 opacity-0 transition peer-checked:opacity-100">
                                    <i data-lucide="check" class="size-2.5"></i>
                                </span>
                                <span class="flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] p-3.5 pr-10 transition peer-checked:border-brand-400/60 peer-checked:bg-brand-500/10 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 hover:border-white/20">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-[0.65rem] font-semibold text-brand-200">ID</span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-ink">{{ __('Bahasa Indonesia') }}</span>
                                        <span class="mt-0.5 block text-[0.68rem] text-muted">{{ app()->getLocale() === 'id' ? __('Aktif saat ini') : __('Klik untuk beralih ke bahasa ini.') }}</span>
                                    </span>
                                </span>
                            </label>

                            <label class="relative block cursor-pointer">
                                <input type="radio" name="locale" value="en" class="peer sr-only" @checked(app()->getLocale() === 'en') x-on:change="$el.form.requestSubmit()">
                                <span class="pointer-events-none absolute right-3 top-1/2 grid size-4.5 -translate-y-1/2 place-items-center rounded-full bg-brand-500 text-slate-50 opacity-0 transition peer-checked:opacity-100">
                                    <i data-lucide="check" class="size-2.5"></i>
                                </span>
                                <span class="flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] p-3.5 pr-10 transition peer-checked:border-brand-400/60 peer-checked:bg-brand-500/10 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 hover:border-white/20">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-[0.65rem] font-semibold text-brand-200">EN</span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-ink">English</span>
                                        <span class="mt-0.5 block text-[0.68rem] text-muted">{{ app()->getLocale() === 'en' ? __('Aktif saat ini') : __('Klik untuk beralih ke bahasa ini.') }}</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <noscript>
                        <button type="submit" class="{{ $secondary }} mt-3 w-full">{{ __('Terapkan') }}</button>
                    </noscript>
                </form>

                <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                    <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                    {{ __('Perubahan bahasa langsung diterapkan ke seluruh antarmuka dan disimpan di perangkat ini.') }}
                </p>
            </section>

            {{-- F. Tentang --}}
            <section class="{{ $card }}" aria-labelledby="tentang-edumindai">
                <div class="flex items-start gap-3">
                    <span class="{{ $iconBox }}">
                        <i data-lucide="info" class="size-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="tentang-edumindai" class="text-base font-semibold tracking-tight text-ink">{{ __('Tentang EduMindAI') }}</h2>
                        <p class="mt-0.5 text-xs text-muted">{{ __('Informasi aplikasi dan pengembang.') }}</p>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/20">
                        <i data-lucide="sparkles" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-base font-semibold tracking-tight text-ink">{{ config('app.name') }}</p>
                        <p class="text-[0.65rem] font-medium uppercase tracking-[0.16em] text-muted">{{ __('AI-Powered Learning Platform') }}</p>
                    </div>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-muted">
                    {{ __('EduMindAI adalah platform belajar berbasis AI yang membantu memahami materi, merangkum, dan berlatih soal dengan penjelasan yang disesuaikan.') }}
                </p>

                <dl class="mt-4 space-y-2.5 border-t border-white/5 pt-4 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">{{ __('Versi aplikasi') }}</dt>
                        <dd class="font-medium text-ink">{{ $appVersion }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">{{ __('Pengembang') }}</dt>
                        <dd class="text-right font-medium text-ink">{{ __('Tim EduMindAI') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">{{ __('Teknologi') }}</dt>
                        <dd class="text-right font-medium text-ink">Laravel &middot; Tailwind CSS</dd>
                    </div>
                </dl>

                <p class="mt-4 border-t border-white/5 pt-4 text-[0.7rem] leading-relaxed text-muted/60">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.
                </p>
            </section>

        </div>
    </div>

        <div class="mt-5 flex flex-col gap-4 rounded-2xl border border-white/10 bg-night-800/50 p-4 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div class="flex items-start gap-2.5">
                <i data-lucide="info" class="mt-0.5 size-4 shrink-0 text-brand-300"></i>
                <p class="text-xs leading-relaxed text-muted">
                    <span x-show="isDirty()" x-cloak class="font-medium text-amber-300">{{ __('Ada perubahan yang belum disimpan.') }} </span>
                    {{ __('Pengaturan disimpan di browser ini, bukan di akunmu.') }}
                </p>
            </div>
            <button type="button" x-on:click="save()" class="{{ $primary }} w-full shrink-0 sm:w-auto">
                <i data-lucide="save" class="size-4"></i>
                {{ __('Simpan Pengaturan') }}
            </button>
        </div>
    </div>
@endsection
