@extends('layouts.app')

@section('title', __('Buat Materi AI'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <div x-data="{ submitting: false }">
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
            <a href="{{ route('materials.index') }}" class="rounded transition hover:text-ink">{{ __('Materi Belajar') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <span aria-current="page" class="text-brand-200">{{ __('Buat Materi AI') }}</span>
        </nav>

        <div class="mt-3">
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Buat Materi dengan AI') }}</h2>
            <p class="mt-1 max-w-2xl text-sm text-muted">
                {{ __('Pilih mata pelajaran, jenjang, dan topik yang ingin dipelajari. AI akan menyusun penjelasan, contoh soal, dan kesimpulan sesuai tingkat pemahamanmu.') }}
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('materials.store') }}"
            x-on:submit="submitting = true"
            class="mt-5 grid gap-5 lg:grid-cols-3"
        >
            @csrf

            <div class="{{ $card }} space-y-4 lg:col-span-2">
                <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="sparkles" class="size-4 text-brand-300"></i>
                    {{ __('Detail permintaan') }}
                </h3>

                <div>
                    <label for="material_category_id" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Mata pelajaran') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="material_category_id" name="material_category_id" required class="{{ $input }} @error('material_category_id') border-rose-400/60 @enderror">
                        <option value="">{{ __('Pilih mata pelajaran') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('material_category_id') === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('material_category_id')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <x-app.input
                    name="topic"
                    label="{{ __('Topik yang ingin dipelajari') }}"
                    :value="old('topic')"
                    placeholder="{{ __('Contoh: Persamaan linear dua variabel') }}"
                    required
                    maxlength="150"
                    hint="{{ __('Semakin spesifik topiknya, semakin fokus materi yang dibuat AI.') }}"
                />

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="grade_level" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                            {{ __('Jenjang pendidikan') }} <span class="text-rose-300" aria-hidden="true">*</span>
                        </label>
                        <select id="grade_level" name="grade_level" required class="{{ $input }} @error('grade_level') border-rose-400/60 @enderror">
                            <option value="">{{ __('Pilih jenjang') }}</option>
                            @foreach ($gradeLevels as $value => $label)
                                <option value="{{ $value }}" @selected(old('grade_level') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('grade_level')
                            <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="class_level" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Kelas') }}</label>
                        <select id="class_level" name="class_level" class="{{ $input }} @error('class_level') border-rose-400/60 @enderror">
                            <option value="">{{ __('Semua kelas') }}</option>
                            @for ($class = 1; $class <= 12; $class++)
                                <option value="Kelas {{ $class }}" @selected(old('class_level') === 'Kelas '.$class)>Kelas {{ $class }}</option>
                            @endfor
                        </select>
                        @error('class_level')
                            <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <div class="{{ $card }} space-y-3">
                    <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="layers" class="size-4 text-brand-300"></i>
                        {{ __('Kedalaman materi') }}
                    </h3>

                    @foreach ($depths as $value => $label)
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-white/10 bg-night-900/40 p-3 transition hover:border-white/20 has-[:checked]:border-brand-400/50 has-[:checked]:bg-brand-500/10">
                            <input
                                type="radio"
                                name="depth"
                                value="{{ $value }}"
                                @checked(old('depth', 'standar') === $value)
                                class="mt-0.5 size-4 shrink-0 accent-brand-500"
                            >
                            <span>
                                <span class="block text-sm font-medium text-ink">{{ ucfirst($value) }}</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ $label }}</span>
                            </span>
                        </label>
                    @endforeach
                    @error('depth')
                        <p class="text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div class="{{ $card }} space-y-2">
                    <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-muted/70">
                        <i data-lucide="info" class="size-3.5"></i>
                        {{ __('Yang akan dibuat AI') }}
                    </p>
                    <ul class="space-y-1.5 text-xs leading-relaxed text-muted">
                        @foreach (['Pengertian dan konsep dasar', 'Pembahasan setiap subbab', 'Contoh penerapan sehari-hari', 'Contoh soal + pembahasan', 'Poin penting dan kesimpulan'] as $item)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="mt-0.5 size-3.5 shrink-0 text-emerald-300"></i>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
                <a href="{{ route('materials.index') }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
                <button type="submit" class="{{ $primary }}" x-bind:disabled="submitting">
                    <i data-lucide="sparkles" class="size-4"></i>
                    <span x-text="submitting ? __t('AI sedang menyusun materi...') : __t('Buat Materi')">{{ __('Buat Materi') }}</span>
                </button>
            </div>
        </form>

        {{-- Indikator loading saat AI bekerja --}}
        <div
            x-show="submitting"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-[70] flex items-center justify-center bg-night-950/85 p-4 backdrop-blur-sm"
            role="status"
            aria-live="polite"
        >
            <div class="w-full max-w-sm rounded-2xl border border-white/10 bg-night-800 p-6 text-center shadow-[0_30px_90px_-30px_rgba(0,0,0,0.95)]">
                <span class="mx-auto grid size-12 place-items-center rounded-2xl border border-brand-400/30 bg-brand-500/15 text-brand-200">
                    <i data-lucide="sparkles" class="size-6 animate-pulse"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-ink">{{ __('AI sedang menyusun materimu...') }}</p>
                <p class="mt-1 text-xs leading-relaxed text-muted">{{ __('Proses ini biasanya membutuhkan beberapa detik. Jangan tutup halaman ini.') }}</p>
                <div class="mx-auto mt-4 h-1.5 w-40 overflow-hidden rounded-full bg-white/10">
                    <div class="h-full w-1/2 animate-pulse rounded-full bg-linear-to-r from-brand-400 to-brand-600"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
