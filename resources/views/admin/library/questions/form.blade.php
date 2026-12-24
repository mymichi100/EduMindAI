@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Soal' : 'Edit Soal')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $options = array_values((array) ($question->options ?? ['', '', '', '']));
    $currentType = old('type', $question->type);
    $currentAnswer = (string) old('correct_answer', $question->correct_answer);
    $openTypes = \App\Models\LibraryQuestion::OPEN_TYPES;
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.library.subjects.index') }}" class="transition hover:text-ink">{{ __('Perpustakaan Materi') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('admin.library.chapters.index', $chapter->subject) }}" class="transition hover:text-ink">{{ $chapter->subject->name }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('admin.library.chapters.show', $chapter) }}" class="transition hover:text-ink">{{ $chapter->title }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">{{ $mode === 'create' ? 'Tambah Soal' : 'Edit Soal' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Tambah Soal Latihan' : 'Edit Soal Latihan' }}</h2>
        <p class="mt-1 text-sm text-muted">Bab: {{ $chapter->title }} · {{ $chapter->subject->name }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.library.questions.store', $chapter) : route('admin.library.questions.update', $question) }}" class="mt-5 {{ $card }} max-w-3xl space-y-4" x-data="{ type: '{{ $currentType }}' }">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div>
            <label for="type" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">Jenis soal <span class="text-rose-300" aria-hidden="true">*</span></label>
            <select id="type" name="type" x-model="type" class="{{ $input }}">
                @foreach (\App\Models\LibraryQuestion::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected($currentType === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type')
                <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <x-app.input name="question" label="Pertanyaan" type="textarea" :value="$question->question" rows="4" required />

        <div x-show="type === 'pilihan_ganda'" class="space-y-2 rounded-xl border border-white/10 bg-white/[0.02] p-4">
            <p class="text-xs font-medium text-muted">Pilihan jawaban (isi tepat 4 pilihan)</p>
            @foreach (range(0, 3) as $index)
                <label class="flex items-center gap-2.5">
                    <span class="grid size-7 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-xs font-semibold text-brand-200">{{ chr(65 + $index) }}</span>
                    <input type="text" name="options[]" value="{{ old('options.'.$index, $options[$index] ?? '') }}" maxlength="1000" placeholder="Pilihan {{ chr(65 + $index) }}" class="{{ $input }}" x-bind:disabled="type !== 'pilihan_ganda'">
                </label>
                @error('options.'.$index)
                    <p class="text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
            @endforeach
            @error('options')
                <p class="text-[0.7rem] text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div class="rounded-xl border border-white/10 bg-white/[0.02] p-4">
            <p class="text-xs font-medium text-muted">Kunci jawaban</p>

            <div x-show="type === 'pilihan_ganda'" class="mt-2">
                <label for="answer-mc" class="sr-only">Kunci pilihan ganda</label>
                <select id="answer-mc" name="correct_answer" class="{{ $input }}" x-bind:disabled="type !== 'pilihan_ganda'">
                    @foreach (range(0, 3) as $index)
                        <option value="{{ $index }}" @selected($currentAnswer === (string) $index)>Pilihan {{ chr(65 + $index) }}</option>
                    @endforeach
                </select>
            </div>

            <div x-show="type === 'benar_salah'" class="mt-2">
                <label for="answer-tf" class="sr-only">Kunci benar atau salah</label>
                <select id="answer-tf" name="correct_answer" class="{{ $input }}" x-bind:disabled="type !== 'benar_salah'">
                    <option value="benar" @selected($currentAnswer === 'benar')>Benar</option>
                    <option value="salah" @selected($currentAnswer === 'salah')>Salah</option>
                </select>
            </div>

            <div x-show="type === 'isian_singkat'" class="mt-2">
                <label for="answer-short" class="sr-only">Kunci isian singkat</label>
                <input id="answer-short" type="text" name="correct_answer" value="{{ $currentType === 'isian_singkat' ? $currentAnswer : '' }}" maxlength="255" placeholder="Jawaban yang diterima" class="{{ $input }}" x-bind:disabled="type !== 'isian_singkat'">
                <p class="mt-1 text-[0.68rem] text-muted/60">Bila ada beberapa bentuk jawaban yang benar, pisahkan dengan tanda |. Contoh: 4|empat.</p>
            </div>

            <div x-show="{{ \Illuminate\Support\Js::from($openTypes) }}.includes(type)" class="mt-2">
                <label for="answer-open" class="sr-only">Contoh jawaban</label>
                <textarea id="answer-open" name="correct_answer" rows="5" placeholder="Tulis contoh jawaban lengkap yang menjadi pembanding." class="{{ $input }}" x-bind:disabled="! {{ \Illuminate\Support\Js::from($openTypes) }}.includes(type)">{{ in_array($currentType, $openTypes, true) ? $currentAnswer : '' }}</textarea>
                <p class="mt-1 text-[0.68rem] text-muted/60">Untuk uraian, studi kasus, dan penerapan: tulis contoh jawaban yang benar. Jawaban siswa dinilai terjawab bila ia menulis jawaban, lalu dibandingkan dengan contoh ini.</p>
            </div>

            @error('correct_answer')
                <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <x-app.input name="explanation" label="Pembahasan" type="textarea" :value="$question->explanation" rows="5" hint="Jelaskan mengapa jawaban itu benar dan bagaimana langkah penyelesaiannya. Pembahasan selalu ditampilkan di halaman hasil latihan." />

        <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.library.chapters.show', $chapter) }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Soal' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
