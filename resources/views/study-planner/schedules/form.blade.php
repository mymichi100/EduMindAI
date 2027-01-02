@extends('layouts.app')

@section('title', $schedule ? 'Edit Jadwal Belajar' : 'Tambah Jadwal Belajar')

@php
    $startDefault = old('start_time', $schedule ? $schedule->startTimeLabel() : '19:00');
    $endDefault = old('end_time', $schedule ? $schedule->endTimeLabel() : '20:00');
    $durationDefault = (int) old('duration_minutes', $schedule ? $schedule->durationMinutes() : 60);
    $dateDefault = old('study_date', $schedule?->study_date?->format('Y-m-d') ?? $selectedDate);
    $subjectDefault = old('study_subject', $schedule?->subject?->name);
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('study-planner', ['tab' => 'jadwal', 'month' => \Carbon\Carbon::parse($dateDefault)->format('Y-m'), 'date' => $dateDefault]) }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Study Planner') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $schedule ? 'Edit Jadwal' : 'Tambah Jadwal' }}</span>
    </nav>

    <header class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">
            {{ $schedule ? 'Edit Jadwal Belajar' : 'Tambah Jadwal Belajar' }}
        </h1>
        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
            {{ __('Rencanakan waktu belajarmu. Jadwal akan tampil pada kalender Study Planner.') }}
        </p>
    </header>

    <form
        method="POST"
        action="{{ $schedule ? route('study-planner.schedules.update', $schedule) : route('study-planner.schedules.store') }}"
        class="mt-6 max-w-3xl rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6"
        x-data="{
            start: @js($startDefault),
            end: @js($endDefault),
            duration: @js($durationDefault),
            minutes(time) {
                if (! time) return 0;
                const [hours, mins] = time.split(':').map(Number);
                return (hours || 0) * 60 + (mins || 0);
            },
            toTime(total) {
                total = ((total % 1440) + 1440) % 1440;
                return String(Math.floor(total / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
            },
            syncFromTimes() {
                const diff = this.minutes(this.end) - this.minutes(this.start);
                this.duration = diff > 0 ? diff : 1;
            },
            syncFromDuration() {
                this.duration = Math.max(1, Math.min(1440, Number(this.duration) || 1));
                this.end = this.toTime(this.minutes(this.start) + this.duration);
            },
            shiftStart() {
                this.end = this.toTime(this.minutes(this.start) + Math.max(1, Number(this.duration) || 1));
            },
        }"
    >
        @csrf
        @if ($schedule)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-app.input
                    name="title"
                    label="{{ __('Nama Kegiatan / Mata Pelajaran') }}"
                    :value="$schedule?->title"
                    required
                    placeholder="{{ __('Contoh: Latihan soal integral') }}"
                />
            </div>

            <x-app.input
                name="study_subject"
                label="{{ __('Mata Pelajaran') }}"
                :value="$subjectDefault"
                optional
                list="planner-subjects"
                placeholder="{{ __('Contoh: Matematika') }}"
                hint="{{ __('Ketik nama baru untuk membuat mata pelajaran.') }}"
            />

            <x-app.input
                name="study_date"
                type="date"
                label="{{ __('Tanggal Belajar') }}"
                :value="$dateDefault"
                required
            />

            <x-app.input
                name="start_time"
                type="time"
                label="{{ __('Waktu Mulai') }}"
                x-model="start"
                x-on:change="shiftStart()"
                required
            />

            <x-app.input
                name="end_time"
                type="time"
                label="{{ __('Waktu Selesai') }}"
                x-model="end"
                x-on:change="syncFromTimes()"
                required
            />

            <x-app.input
                name="duration_minutes"
                type="number"
                label="{{ __('Durasi Belajar (menit)') }}"
                min="1"
                max="1440"
                x-model.number="duration"
                x-on:change="syncFromDuration()"
                required
                hint="{{ __('Mengubah durasi akan menyesuaikan waktu selesai.') }}"
            />

            <div class="flex items-end pb-1 text-xs text-muted/70">
                <p class="flex items-center gap-1.5">
                    <i data-lucide="clock" class="size-3.5"></i>
                    <span x-text="duration + ' menit'"></span>
                </p>
            </div>

            <div class="sm:col-span-2">
                <x-app.input
                    name="description"
                    type="textarea"
                    label="{{ __('Catatan Tambahan') }}"
                    :value="$schedule?->description"
                    optional
                    placeholder="{{ __('Materi atau hal yang ingin dicapai pada sesi ini.') }}"
                />
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-white/5 pt-5 sm:flex-row sm:justify-end">
            <a
                href="{{ route('study-planner', ['tab' => 'jadwal', 'month' => \Carbon\Carbon::parse($dateDefault)->format('Y-m'), 'date' => $dateDefault]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
            >
                {{ __('Batal') }}
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_18px_40px_-18px_rgba(124,58,237,0.9)] transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
            >
                <i data-lucide="save" class="size-4"></i>
                {{ __('Simpan Jadwal') }}
            </button>
        </div>
    </form>

    <datalist id="planner-subjects">
        @foreach ($subjects as $subject)
            <option value="{{ $subject }}"></option>
        @endforeach
    </datalist>
@endsection
