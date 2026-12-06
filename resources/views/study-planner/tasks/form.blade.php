@extends('layouts.app')

@section('title', $task ? 'Edit Tugas' : 'Tambah Tugas')

@php
    $statusOptions = \App\Models\StudyTask::STATUSES;
    $priorityOptions = \App\Models\StudyTask::PRIORITIES;
    $statusDefault = old('status', $task?->status ?? \App\Models\StudyTask::STATUS_TODO);
    $priorityDefault = old('priority', $task?->priority ?? \App\Models\StudyTask::PRIORITY_MEDIUM);
    $assignedDefault = old('assigned_date', $task?->assigned_date?->format('Y-m-d') ?? today()->toDateString());
    $dueDefault = old('due_date', $task?->due_date?->format('Y-m-d'));
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('study-planner', ['tab' => 'tugas']) }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Study Planner') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $task ? 'Edit Tugas' : 'Tambah Tugas' }}</span>
    </nav>

    <header class="mt-3">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">
            {{ $task ? 'Edit Tugas' : 'Tambah Tugas' }}
        </h1>
        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
            {{ __('Catat tugas sekolah beserta deadline agar tidak ada yang terlewat.') }}
        </p>
    </header>

    <form
        method="POST"
        action="{{ $task ? route('study-planner.tasks.update', $task) : route('study-planner.tasks.store') }}"
        class="mt-6 max-w-3xl rounded-3xl border border-white/10 bg-night-800/50 p-5 shadow-[0_25px_70px_-35px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6"
    >
        @csrf
        @if ($task)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-app.input
                    name="title"
                    label="{{ __('Nama Tugas') }}"
                    :value="$task?->title"
                    required
                    placeholder="{{ __('Contoh: PR Trigonometri halaman 45') }}"
                />
            </div>

            <x-app.input
                name="study_subject"
                label="{{ __('Mata Pelajaran') }}"
                :value="old('study_subject', $task?->subject?->name)"
                optional
                list="planner-subjects"
                placeholder="{{ __('Contoh: Matematika') }}"
                hint="{{ __('Ketik nama baru untuk membuat mata pelajaran.') }}"
            />

            <div>
                <label for="status" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                    {{ __('Status Tugas') }} <span class="text-rose-300" aria-hidden="true">*</span>
                </label>
                <select
                    id="status"
                    name="status"
                    required
                    class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                >
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($statusDefault === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <x-app.input
                name="assigned_date"
                type="date"
                label="{{ __('Tanggal Pemberian Tugas') }}"
                :value="$assignedDefault"
                optional
            />

            <x-app.input
                name="due_date"
                type="date"
                label="{{ __('Deadline / Batas Pengumpulan') }}"
                :value="$dueDefault"
                optional
            />

            <div>
                <label for="priority" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                    {{ __('Prioritas') }}
                </label>
                <select
                    id="priority"
                    name="priority"
                    required
                    class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                >
                    @foreach ($priorityOptions as $value => $label)
                        <option value="{{ $value }}" @selected($priorityDefault === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('priority')
                    <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <x-app.input
                    name="description"
                    type="textarea"
                    label="{{ __('Deskripsi Tugas') }}"
                    :value="$task?->description"
                    optional
                    placeholder="{{ __('Detail instruksi, halaman, atau materi yang harus dikerjakan.') }}"
                />
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-white/5 pt-5 sm:flex-row sm:justify-end">
            <a
                href="{{ route('study-planner', ['tab' => 'tugas']) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
            >
                {{ __('Batal') }}
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_18px_40px_-18px_rgba(124,58,237,0.9)] transition hover:from-brand-400 hover:to-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/70"
            >
                <i data-lucide="save" class="size-4"></i>
                {{ __('Simpan Tugas') }}
            </button>
        </div>
    </form>

    <datalist id="planner-subjects">
        @foreach ($subjects as $subject)
            <option value="{{ $subject }}"></option>
        @endforeach
    </datalist>
@endsection
