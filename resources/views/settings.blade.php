@extends('layouts.app')

@section('title', __('Pengaturan'))

@php
    $user = auth()->user();

    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $iconBox = 'grid size-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200';
    $badge = 'inline-flex shrink-0 items-center rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted';
    $badgeOk = 'inline-flex shrink-0 items-center rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-emerald-200';
    $badgeWarn = 'inline-flex shrink-0 items-center rounded-full border border-amber-300/20 bg-amber-400/[0.06] px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-amber-300';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';

    $themes = [
        ['value' => 'dark', 'label' => 'Mode Gelap', 'icon' => 'moon', 'description' => 'Nuansa gelap yang nyaman untuk belajar di malam hari.'],
        ['value' => 'light', 'label' => 'Mode Terang', 'icon' => 'sun', 'description' => 'Tampilan terang untuk ruangan dengan cahaya yang cukup.'],
        ['value' => 'system', 'label' => 'Ikuti Sistem', 'icon' => 'monitor', 'description' => 'Mengikuti tema terang atau gelap dari perangkatmu.'],
    ];

    $dayLabels = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    $selectedSubjects = (array) old('learning_subjects', $preferences['learning_subjects'] ?? []);
    $selectedDays = array_map('intval', (array) old('reminder_days', $preferences['reminder_days'] ?? []));
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Pengaturan') }}</span>
    </nav>

    <div class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Pengaturan') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Atur tampilan, notifikasi, pengingat belajar, dan preferensi belajar EduMindAI kamu.') }}</p>
    </div>

    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-emerald-300/20 bg-emerald-400/[0.06] px-4 py-3.5">
        <i data-lucide="cloud-check" class="mt-0.5 size-4.5 shrink-0 text-emerald-300"></i>
        <div class="min-w-0">
            <p class="text-sm font-medium text-emerald-100">{{ __('Tersimpan di akunmu') }}</p>
            <p class="mt-0.5 text-xs leading-relaxed text-emerald-100/70">
                {{ __('Semua preferensi di halaman ini disimpan ke database untuk akunmu, sehingga tetap sama saat kamu login dari perangkat lain. Tema juga disimpan di browser ini agar langsung diterapkan saat halaman dibuka.') }}
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="mt-6">
        @csrf
        @method('PUT')

        <div class="grid gap-5 lg:grid-cols-12">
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
                                    <input type="radio" name="theme" value="{{ $theme['value'] }}" class="peer sr-only" required
                                        @checked(old('theme', $preferences['theme'] ?? 'dark') === $theme['value'])
                                        onchange="window.EduMindTheme?.set?.(this.value)">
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
                    @error('theme')
                        <p class="mt-2 text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                </section>

                {{-- B. Notifikasi --}}
                <section class="{{ $card }}" aria-labelledby="pengaturan-notifikasi">
                    <div class="flex items-start gap-3">
                        <span class="{{ $iconBox }}">
                            <i data-lucide="bell" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="pengaturan-notifikasi" class="text-base font-semibold tracking-tight text-ink">{{ __('Pengaturan Notifikasi') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Pilih jenis notifikasi dalam aplikasi yang ingin kamu terima.') }}</p>
                        </div>
                    </div>

                    <div class="mt-4 divide-y divide-white/5 border-y border-white/5">
                        @foreach ([
                            ['name' => 'notify_study', 'label' => 'Pengingat belajar', 'description' => 'Pengingat halus untuk melanjutkan sesi belajar.'],
                            ['name' => 'notify_schedule', 'label' => 'Pengingat jadwal', 'description' => 'Pemberitahuan sebelum jadwal belajar atau ujian.'],
                            ['name' => 'notify_activity', 'label' => 'Notifikasi aktivitas pembelajaran', 'description' => 'Ringkasan progres dan aktivitas belajar terbaru.'],
                        ] as $item)
                            <div class="flex items-start justify-between gap-4 py-3.5">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink">{{ __($item['label']) }}</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __($item['description']) }}</p>
                                </div>
                                <label class="relative mt-0.5 inline-flex shrink-0 cursor-pointer items-center">
                                    <input type="checkbox" name="{{ $item['name'] }}" value="1" class="peer sr-only" aria-label="{{ __($item['label']) }}"
                                        @checked(old($item['name'], $preferences[$item['name']] ?? false))>
                                    <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-800"></span>
                                    <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                        <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                        {{ __('Notifikasi tampil di lonceng notifikasi aplikasi setelah kamu login. Pengiriman push atau email belum tersedia, jadi tidak ada notifikasi palsu yang dikirim.') }}
                    </p>
                </section>

                {{-- G. Pengingat Belajar --}}
                <section class="{{ $card }}" aria-labelledby="pengaturan-pengingat">
                    <div class="flex items-start gap-3">
                        <span class="{{ $iconBox }}">
                            <i data-lucide="alarm-clock" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="pengaturan-pengingat" class="text-base font-semibold tracking-tight text-ink">{{ __('Pengingat Belajar') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Atur hari dan jam pengingat sesuai zona waktumu.') }}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ __('Aktifkan pengingat belajar') }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ __('Pengingat dikirim sebagai notifikasi dalam aplikasi saat kamu membuka atau memakai EduMindAI pada jadwal yang dipilih.') }}</p>
                        </div>
                        <label class="relative mt-0.5 inline-flex shrink-0 cursor-pointer items-center">
                            <input type="checkbox" name="reminder_enabled" value="1" class="peer sr-only" aria-label="{{ __('Aktifkan pengingat belajar') }}"
                                @checked(old('reminder_enabled', $preferences['reminder_enabled'] ?? false))>
                            <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-800"></span>
                            <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
                        </label>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block text-xs font-medium text-muted">
                            {{ __('Jam pengingat') }}
                            <input type="time" name="reminder_time" value="{{ old('reminder_time', $preferences['reminder_time'] ? substr($preferences['reminder_time'], 0, 5) : '19:00') }}" class="{{ $input }} mt-1.5">
                            @error('reminder_time')
                                <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="block text-xs font-medium text-muted">
                            {{ __('Zona waktu') }}
                            <select name="reminder_timezone" class="{{ $input }} mt-1.5">
                                @foreach ($timezones as $value => $label)
                                    <option value="{{ $value }}" @selected(old('reminder_timezone', $preferences['reminder_timezone'] ?? 'Asia/Jakarta') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('reminder_timezone')
                                <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>

                    <fieldset class="mt-4">
                        <legend class="text-xs font-medium text-muted">{{ __('Hari pengingat') }}</legend>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($dayLabels as $day => $label)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="reminder_days[]" value="{{ $day }}" class="peer sr-only" @checked(in_array($day, $selectedDays, true))>
                                    <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink peer-checked:border-brand-400/60 peer-checked:bg-brand-500/15 peer-checked:text-brand-100 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60">
                                        {{ $label }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('reminder_days')
                            <span class="mt-1.5 block text-xs text-rose-300">{{ $message }}</span>
                        @enderror
                        @error('reminder_days.*')
                            <span class="mt-1.5 block text-xs text-rose-300">{{ $message }}</span>
                        @enderror
                    </fieldset>

                    <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                        <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                        {{ __('Pengingat memakai waktu dan zona waktu yang kamu pilih. Pengingat dikirim ke lonceng notifikasi akunmu dan tidak dikirim berulang pada hari yang sama.') }}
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
                            <p class="mt-0.5 text-xs text-muted">{{ __('Verifikasi email dan kata sandi akun yang sedang aktif.') }}</p>
                        </div>
                    </div>

                    <dl class="mt-4 divide-y divide-white/5 border-t border-white/5 text-sm">
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-muted">{{ __('Email login') }}</dt>
                            <dd class="break-all text-right font-medium text-ink">{{ $user->email }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-muted">{{ __('Status verifikasi email') }}</dt>
                            <dd>
                                @if ($user->hasVerifiedEmail())
                                    <span class="{{ $badgeOk }}">{{ __('Terverifikasi') }}</span>
                                @else
                                    <span class="{{ $badgeWarn }}">{{ __('Belum terverifikasi') }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-muted">{{ __('Status akun') }}</dt>
                            <dd class="flex items-center gap-1.5 font-medium text-emerald-200">
                                <span class="size-1.5 rounded-full bg-emerald-400"></span>
                                {{ __('Aktif') }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="text-muted">{{ __('Sesi saat ini') }}</dt>
                            <dd class="text-right font-medium text-ink">Aktif &middot; {{ request()->ip() }}</dd>
                        </div>
                    </dl>
                </section>
            </div>

            <div class="space-y-5 lg:col-span-5">
                {{-- D. Preferensi pembelajaran --}}
                <section class="{{ $card }}" aria-labelledby="preferensi-pembelajaran">
                    <div class="flex items-start gap-3">
                        <span class="{{ $iconBox }}">
                            <i data-lucide="graduation-cap" class="size-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="preferensi-pembelajaran" class="text-base font-semibold tracking-tight text-ink">{{ __('Preferensi Pembelajaran') }}</h2>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Simpan minat dan jenjang belajarmu di akun.') }}</p>
                        </div>
                    </div>

                    <fieldset class="mt-4">
                        <legend class="text-xs font-medium text-muted">{{ __('Mata pelajaran favorit') }}</legend>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($subjects as $subject)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="learning_subjects[]" value="{{ $subject }}" class="peer sr-only" @checked(in_array($subject, $selectedSubjects, true))>
                                    <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink peer-checked:border-brand-400/60 peer-checked:bg-brand-500/15 peer-checked:text-brand-100 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60">
                                        {{ $subject }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('learning_subjects.*')
                            <span class="mt-1.5 block text-xs text-rose-300">{{ $message }}</span>
                        @enderror
                    </fieldset>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs font-medium text-muted">
                            {{ __('Jenjang pendidikan') }}
                            <select name="learning_level" class="{{ $input }} mt-1.5">
                                @foreach ($levels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('learning_level', $preferences['learning_level'] ?? '') === (string) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="block text-xs font-medium text-muted">
                            {{ __('Tingkat kesulitan') }}
                            <select name="learning_difficulty" class="{{ $input }} mt-1.5">
                                @foreach ($difficulties as $value => $label)
                                    <option value="{{ $value }}" @selected(old('learning_difficulty', $preferences['learning_difficulty'] ?? 'sedang') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('learning_difficulty')
                                <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="block text-xs font-medium text-muted sm:col-span-2">
                            {{ __('Gaya penjelasan AI Assistant') }}
                            <select name="explanation_style" class="{{ $input }} mt-1.5">
                                @foreach ($explanationStyles as $value => $label)
                                    <option value="{{ $value }}" @selected(old('explanation_style', $preferences['explanation_style'] ?? 'langkah') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('explanation_style')
                                <span class="mt-1 block text-xs text-rose-300">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>

                    <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                        <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                        {{ __('Preferensi ini tersimpan di akunmu dan dipakai AI Assistant serta AI Tutor untuk menyesuaikan jenjang, tingkat kesulitan, gaya penjelasan, dan konteks belajar.') }}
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
                        <span class="{{ $badge }}">Indonesia</span>
                    </div>

                    <div class="mt-4 flex items-center gap-2.5 rounded-xl border border-brand-400/60 bg-brand-500/10 p-3.5">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-[0.65rem] font-semibold text-brand-200">ID</span>
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-ink">{{ __('Bahasa Indonesia') }}</span>
                            <span class="mt-0.5 block text-[0.68rem] text-muted">{{ __('Aktif saat ini') }}</span>
                        </span>
                    </div>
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
                            <p class="text-[0.65rem] font-medium uppercase tracking-[0.16em] text-muted">{{ __('Platform Belajar Berbasis AI') }}</p>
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
                        @if (filled($supportEmail))
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-muted">{{ __('Email dukungan') }}</dt>
                                <dd class="break-all text-right font-medium text-brand-200">
                                    <a href="mailto:{{ $supportEmail }}" class="transition hover:text-brand-100">{{ $supportEmail }}</a>
                                </dd>
                            </div>
                        @endif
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
                    {{ __('Pengaturan disimpan ke akunmu dan tersedia lintas perangkat. Perubahan tema langsung terlihat di browser ini.') }}
                </p>
            </div>
            <button type="submit" class="{{ $primary }} w-full shrink-0 sm:w-auto">
                <i data-lucide="save" class="size-4"></i>
                {{ __('Simpan Pengaturan') }}
            </button>
        </div>
    </form>

    <section class="mt-5 {{ $card }}" aria-labelledby="keamanan-akun">
        <div class="flex items-start gap-3">
            <span class="{{ $iconBox }}">
                <i data-lucide="key-round" class="size-4.5"></i>
            </span>
            <div class="min-w-0">
                <h2 id="keamanan-akun" class="text-base font-semibold tracking-tight text-ink">{{ __('Email & Password') }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ __('Kelola verifikasi email dan ganti password akunmu.') }}</p>
            </div>
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            {{-- Verifikasi email --}}
            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="mail-check" class="mt-0.5 size-4 shrink-0 text-brand-300"></i>
                        <div>
                            <h3 class="text-sm font-semibold text-ink">{{ __('Verifikasi Email') }}</h3>
                            <p class="mt-0.5 break-all text-xs text-muted">{{ $user->email }}</p>
                        </div>
                    </div>
                    @if ($user->hasVerifiedEmail())
                        <span class="{{ $badgeOk }}">{{ __('Terverifikasi') }}</span>
                    @else
                        <span class="{{ $badgeWarn }}">{{ __('Belum') }}</span>
                    @endif
                </div>

                @if ($user->hasVerifiedEmail())
                    <p class="mt-3 text-xs leading-relaxed text-muted">{{ __('Alamat email akunmu sudah terverifikasi. Jika kamu mengganti email di halaman profil, verifikasi perlu diulang.') }}</p>
                @else
                    <p class="mt-3 text-xs leading-relaxed text-muted">{{ __('Kirim ulang tautan verifikasi ke emailmu, lalu buka tautan tersebut untuk memverifikasi alamat email.') }}</p>
                    @if (! $mailConfigured)
                        <p class="mt-3 flex items-start gap-2 rounded-lg border border-amber-300/20 bg-amber-400/[0.06] px-3 py-2 text-xs leading-relaxed text-amber-100">
                            <i data-lucide="triangle-alert" class="mt-0.5 size-3.5 shrink-0"></i>
                            <span>{{ __('Pengiriman email belum dikonfigurasi di server. Email verifikasi untuk sementara hanya tercatat di log server sampai admin mengatur SMTP.') }}</span>
                        </p>
                    @endif
                    @error('verification')
                        <p class="mt-2 text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="{{ $secondary }} text-xs">
                                <i data-lucide="send" class="size-3.5"></i>
                                {{ __('Kirim Ulang Email Verifikasi') }}
                            </button>
                        </form>
                        <a href="{{ route('verification.notice') }}" class="text-xs font-medium text-brand-300 transition hover:text-brand-200">
                            {{ __('Buka halaman verifikasi') }}
                        </a>
                    </div>
                @endif
            </div>

            {{-- Ganti password --}}
            <form method="POST" action="{{ route('settings.password') }}" class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                @csrf
                @method('PUT')
                <div class="flex items-start gap-2.5">
                    <i data-lucide="lock-keyhole" class="mt-0.5 size-4 shrink-0 text-brand-300"></i>
                    <div>
                        <h3 class="text-sm font-semibold text-ink">{{ __('Ganti Password') }}</h3>
                        <p class="mt-0.5 text-xs text-muted">{{ __('Masukkan password saat ini, lalu password baru dan konfirmasinya.') }}</p>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    <div>
                        <label for="current_password" class="mb-1 block text-xs font-medium text-muted">{{ __('Password saat ini') }}</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="{{ $input }}" placeholder="{{ __('Password saat ini') }}">
                        @error('current_password')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-1 block text-xs font-medium text-muted">{{ __('Password baru') }}</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" class="{{ $input }}" placeholder="{{ __('Minimal 8 karakter, huruf besar, huruf kecil, dan angka') }}">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1 block text-xs font-medium text-muted">{{ __('Konfirmasi password baru') }}</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="{{ $input }}" placeholder="{{ __('Ulangi password baru') }}">
                    </div>
                </div>

                <button type="submit" class="{{ $primary }} mt-4 text-xs">
                    <i data-lucide="shield-check" class="size-3.5"></i>
                    {{ __('Simpan Password Baru') }}
                </button>
            </form>
        </div>
    </section>

    <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-white/5 bg-white/[0.03] p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <p class="text-xs leading-relaxed text-muted">
            {{ __('Daftar perangkat dan pencabutan sesi lain belum didukung. Keluar untuk mengakhiri sesi di perangkat ini.') }}
        </p>
        <form method="POST" action="{{ route('logout') }}" data-turbo="false">
            @csrf
            <button type="submit" class="{{ $secondary }} w-full sm:w-auto">
                <i data-lucide="log-out" class="size-4"></i>
                {{ __('Keluar dari sesi ini') }}
            </button>
        </form>
    </div>
@endsection
