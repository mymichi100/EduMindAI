@extends('layouts.app')

@section('title', $goal ? 'Edit Target Belajar' : 'Tambah Target Belajar')

@php
    $typeOptions = \App\Models\StudyGoal::TYPES;
    $periodOptions = \App\Models\StudyGoal::PERIODS;
    $typeDefault = old('type', $goal?->type ?? \App\Models\StudyGoal::TYPE_DURATION);
    $periodDefault = old('period', $goal?->period ?? \App\Models\StudyGoal::PERIOD_WEEKLY);
    $startDefault = old('start_date', $goal?->start_date?->format('Y-m-d') ?? today()->toDateString());
    $endDefault = old('end_date', $goal?->end_date?->format('Y-m-d') ?? today()->addDays(6)->toDateString());
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('study-planner', ['tab' => 'target']) }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Study Planner') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $goal ? 'Edit Target' : 'Tambah Target' }}</span>
    </nav>

    <header class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">
            {{ $goal ? 'Edit Target Belajar' : 'Tambah Target Belajar' }}
        </h1>
        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
            {{ __('Progres target dihitung otomatis dari durasi belajar atau tugas yang selesai pada periode ini.') }}
        </p>
    </header>

    <form
        method="POST"
        action="{{ $goal ? route('study-planner.goals.update', $goal) : route('study-planner.goals.store') }}"
        class="mt-6 max-w-3xl rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6"
        x-data="{
            type: @js($typeDefault),
            period: @js($periodDefault),
            start: @js($startDefault),
            end: @js($endDefault),
            unit() { return this.type === 'task' ? 'tugas' : 'menit'; },
            pad(value) { return String(value).padStart(2, '0'); },
            formatDate(date) {
                return date.getFullYear() + '-' + this.pad(date.getMonth() + 1) + '-' + this.pad(date.getDate());
            },
            applyPeriod() {
                const today = new Date();
                const days = this.period === 'harian' ? 1 : (this.period === 'bulanan' ? 30 : 7);
                const end = new Date(today.getFullYear(), today.getMonth(), today.getDate() + days - 1);
                this.start = this.formatDate(today);
                this.end = this.formatDate(end);
            },
        }"
    >
        @csrf
        @if ($goal)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-app.input
                    name="title"
                    label="{{ __('Nama Target') }}"
                    :value="$goal?->title"
                    required
                    placeholder="{{ __('Contoh: Belajar Matematika 5 jam') }}"
                />
            </div>

            <x-app.input
                name="study_subject"
                label="{{ __('Mata Pelajaran') }}"
                :value="old('study_subject', $goal?->subject?->name)"
                optional
                list="planner-subjects"
                placeholder="{{ __('Kosongkan untuk semua mata pelajaran') }}"
                hint="{{ __('Jika diisi, progres hanya menghitung aktivitas mata pelajaran ini.') }}"
            />

            <div>
                <label for="type" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                    {{ __('Jenis Target') }} <span class="text-rose-300" aria-hidden="true">*</span>
                </label>
                <select
                    id="type"
                    name="type"
                    required
                    x-model="type"
                    class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                >
                    @foreach ($typeOptions as $value => $label)
                        <option value="{{ $value }}" @selected($typeDefault === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="period" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                    {{ __('Periode Target') }} <span class="text-rose-300" aria-hidden="true">*</span>
                </label>
                <select
                    id="period"
                    name="period"
                    required
                    x-model="period"
                    x-on:change="applyPeriod()"
                    class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                >
                    @foreach ($periodOptions as $value => $label)
                        <option value="{{ $value }}" @selected($periodDefault === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('period')
                    <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <x-app.input
                name="target_value"
                type="number"
                label="{{ __('Nilai Target') }}"
                :value="old('target_value', $goal?->target_value)"
                min="1"
                max="100000"
                required
                placeholder="{{ __('Contoh: 300') }}"
            >
            </x-app.input>

            <div class="flex items-end pb-1 text-xs text-muted/70">
                <p class="flex items-center gap-1.5">
                    <i data-lucide="target" class="size-3.5"></i>
                    <span>{{ __('Diukur dalam') }} <span class="font-semibold text-ink" x-text="unit()"></span></span>
                </p>
            </div>

            <x-app.input
                name="start_date"
                type="date"
                label="{{ __('Tanggal Mulai') }}"
                x-model="start"
                required
            />

            <x-app.input
                name="end_date"
                type="date"
                label="{{ __('Tanggal Berakhir') }}"
                x-model="end"
                required
            />

            <div class="sm:col-span-2">
                <x-app.input
                    name="description"
                    type="textarea"
                    label="{{ __('Deskripsi Target') }}"
                    :value="$goal?->description"
                    optional
                    placeholder="{{ __('Alasan atau rencana untuk mencapai target ini.') }}"
                />
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-white/5 pt-5 sm:flex-row sm:justify-end">
            <a
                href="{{ route('study-planner', ['tab' => 'target']) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
            >
                {{ __('Batal') }}
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_18px_40px_-18px_rgba(124,58,237,0.9)] transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
            >
                <i data-lucide="save" class="size-4"></i>
                {{ __('Simpan Target') }}
            </button>
        </div>
    </form>

    <datalist id="planner-subjects">
        @foreach ($subjects as $subject)
            <option value="{{ $subject }}"></option>
        @endforeach
    </datalist>
@endsection
