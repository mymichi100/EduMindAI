@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Buat Bank Soal' : 'Edit Bank Soal')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $topics = $subjects->mapWithKeys(fn ($subject) => [
        $subject->id => $subject->topics->map(fn ($topic) => ['id' => $topic->id, 'name' => $topic->name])->values(),
    ]);
    $selectedSubject = (int) old('quiz_subject_id', $quiz->quiz_subject_id);
    $selectedTopic = (int) old('quiz_topic_id', $quiz->quiz_topic_id);
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.quizzes.index') }}" class="rounded transition hover:text-ink">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $mode === 'create' ? 'Buat' : 'Edit' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Buat Bank Soal Baru' : 'Edit Bank Soal' }}</h2>
        <p class="mt-1 text-sm text-muted">{{ __('Satu bank soal mewakili satu topik pada satu tingkat kesulitan.') }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.quizzes.store') : route('admin.quizzes.update', $quiz) }}" class="mt-5 grid gap-5 lg:grid-cols-3" x-data="{ subjectId: '{{ $selectedSubject }}', topics: {{ Js::from($topics) }} }">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="{{ $card }} space-y-4 lg:col-span-2">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Informasi Bank Soal') }}</h3>

            <x-app.input name="title" label="{{ __('Judul bank soal') }}" :value="$quiz->title" required maxlength="150" hint="{{ __('Contoh: Latihan Aljabar — Mudah.') }}" />

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="quiz_subject_id" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Mata pelajaran') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="quiz_subject_id" name="quiz_subject_id" x-model="subjectId" required class="{{ $input }} @error('quiz_subject_id') border-rose-400/60 @enderror">
                        <option value="">{{ __('Pilih mata pelajaran') }}</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                    @error('quiz_subject_id')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quiz_topic_id" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Kategori / topik') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="quiz_topic_id" name="quiz_topic_id" required class="{{ $input }} @error('quiz_topic_id') border-rose-400/60 @enderror">
                        <option value="">{{ __('Pilih topik') }}</option>
                        <template x-for="topic in (topics[subjectId] || [])" :key="topic.id">
                            <option :value="topic.id" x-text="topic.name" :selected="String(topic.id) === '{{ $selectedTopic }}'"></option>
                        </template>
                    </select>
                    @error('quiz_topic_id')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="difficulty" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Tingkat kesulitan') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="difficulty" name="difficulty" required class="{{ $input }} @error('difficulty') border-rose-400/60 @enderror">
                        @foreach (\App\Models\Quiz::DIFFICULTIES as $value => $label)
                            <option value="{{ $value }}" @selected(old('difficulty', $quiz->difficulty) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('difficulty')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <x-app.input name="seconds_per_question" label="{{ __('Durasi per soal (detik)') }}" type="number" :value="$quiz->seconds_per_question ?? 60" required min="15" max="600" />
            </div>

            <x-app.input name="description" label="{{ __('Deskripsi') }}" type="textarea" :value="$quiz->description" rows="3" maxlength="255" optional />
        </div>

        <div class="{{ $card }} space-y-4">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Publikasi') }}</h3>

            <label class="flex cursor-pointer items-start justify-between gap-3 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                <span class="min-w-0">
                    <span class="block text-sm font-medium text-ink">{{ __('Aktifkan bank soal') }}</span>
                    <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ __('Bank nonaktif tetap tersimpan tetapi tidak dipakai untuk latihan baru.') }}</span>
                </span>
                <span class="relative mt-0.5 inline-flex shrink-0 items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="peer sr-only" aria-label="{{ __('Aktifkan bank soal') }}" @checked(old('is_active', $quiz->is_active ?? true))>
                    <span class="block h-6 w-11 rounded-full bg-white/10 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-800"></span>
                    <span class="pointer-events-none absolute left-1 top-1 size-4 rounded-full bg-slate-50 shadow-sm transition peer-checked:translate-x-5"></span>
                </span>
            </label>

            <p class="flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.03] p-3 text-[0.7rem] leading-relaxed text-muted/70">
                <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                {{ __('Setelah bank soal disimpan, kamu dapat menambahkan soal pilihan ganda atau esai pada halaman detail.') }}
            </p>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <a href="{{ $mode === 'create' ? route('admin.quizzes.index') : route('admin.quizzes.show', $quiz) }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Bank Soal' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
