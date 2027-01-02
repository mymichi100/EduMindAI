@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Soal' : 'Edit Soal')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $options = $question->options->keyBy('position');
    $correctIndex = (int) old('correct_answer', $question->options->firstWhere('is_correct', true)?->position ?? 0);
    $currentType = old('type', $question->type ?? \App\Models\Question::TYPE_MULTIPLE_CHOICE);
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.quizzes.index') }}" class="rounded transition hover:text-ink">{{ __('Latihan Soal') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('admin.quizzes.show', $quiz) }}" class="max-w-[14rem] truncate rounded transition hover:text-ink">{{ $quiz->title }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $mode === 'create' ? 'Tambah Soal' : 'Edit Soal' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Tambah Soal' : 'Edit Soal' }}</h2>
        <p class="mt-1 text-sm text-muted">Bank soal: {{ $quiz->title }} &middot; {{ $quiz->subject?->name }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.questions.store', $quiz) : route('admin.questions.update', [$quiz, $question]) }}" class="mt-5 grid gap-5 lg:grid-cols-3" x-data="{ type: '{{ $currentType }}' }">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="{{ $card }} space-y-4 lg:col-span-2">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Pertanyaan') }}</h3>

            @error('question')
                <p class="rounded-xl border border-rose-400/25 bg-rose-500/10 px-3.5 py-2.5 text-xs leading-relaxed text-rose-200">{{ $message }}</p>
            @enderror

            <div>
                <label for="type" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                    {{ __('Jenis soal') }} <span class="text-rose-300" aria-hidden="true">*</span>
                </label>
                <select id="type" name="type" x-model="type" required class="{{ $input }} @error('type') border-rose-400/60 @enderror">
                    @foreach (\App\Models\Question::TYPES as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <x-app.input name="body" label="{{ __('Pertanyaan') }}" type="textarea" :value="$question->body" rows="4" required />

            <x-app.input name="explanation" label="{{ __('Pembahasan') }}" type="textarea" :value="$question->explanation" rows="4" optional hint="{{ __('Pembahasan membantu pengguna memahami jawaban pada halaman review.') }}" />
        </div>

        <div class="space-y-5">
            <div class="{{ $card }} space-y-4" x-show="type === 'pilihan_ganda'" x-cloak>
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Pilihan Jawaban') }}</h3>

                @foreach (range(0, 3) as $index)
                    <div>
                        <label for="option-{{ $index }}" class="mb-1.5 block text-xs font-medium text-muted">
                            Pilihan {{ chr(65 + $index) }} <span class="text-rose-300" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-9 place-items-center text-xs font-semibold text-muted/60">{{ chr(65 + $index) }}</span>
                            <input
                                id="option-{{ $index }}"
                                name="options[{{ $index }}]"
                                type="text"
                                value="{{ old('options.'.$index, $options->get($index)?->body) }}"
                                x-bind:required="type === 'pilihan_ganda'"
                                class="{{ $input }} pl-9 @error('options.'.$index) border-rose-400/60 @enderror"
                            >
                        </div>
                        @error('options.'.$index)
                            <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div>
                    <label for="correct_answer" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Kunci jawaban') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="correct_answer" name="correct_answer" x-bind:required="type === 'pilihan_ganda'" class="{{ $input }} @error('correct_answer') border-rose-400/60 @enderror">
                        @foreach (range(0, 3) as $index)
                            <option value="{{ $index }}" @selected($correctIndex === $index)>Pilihan {{ chr(65 + $index) }}</option>
                        @endforeach
                    </select>
                    @error('correct_answer')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="{{ $card }} space-y-3" x-show="type === 'esai'" x-cloak>
                <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="file-text" class="size-4 text-amber-300"></i>
                    {{ __('Soal Esai') }}
                </h3>
                <p class="text-xs leading-relaxed text-muted">
                    {{ __('Soal esai tidak memerlukan pilihan jawaban dan kunci otomatis. Soal esai tersimpan di bank soal dan tidak dimasukkan ke latihan pilihan ganda pengguna.') }}
                </p>
            </div>

            <div class="{{ $card }} space-y-2">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Catatan') }}</h3>
                <p class="text-xs leading-relaxed text-muted">{{ __('Soal pilihan ganda harus memiliki 4 opsi terisi dan tepat satu kunci jawaban. Validasi dijalankan kembali di server.') }}</p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <a href="{{ route('admin.quizzes.show', $quiz) }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Soal' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
