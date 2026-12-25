@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Materi' : 'Edit Materi')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.materials.index') }}" class="rounded transition hover:text-ink">{{ __('Materi Pembelajaran') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $mode === 'create' ? 'Tambah' : 'Edit' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Tambah Materi Baru' : 'Edit Materi' }}</h2>
        <p class="mt-1 text-sm text-muted">{{ __('Isi informasi materi dan dokumen pendukung bila tersedia.') }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.materials.store') : route('admin.materials.update', $material) }}" enctype="multipart/form-data" class="mt-5 grid gap-5 lg:grid-cols-3">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="{{ $card }} space-y-4 lg:col-span-2">
            <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Konten Materi') }}</h3>

            <x-app.input name="title" label="{{ __('Judul materi') }}" :value="$material->title" required maxlength="160" />
            <x-app.input name="description" label="{{ __('Deskripsi singkat') }}" type="textarea" :value="$material->description" rows="3" maxlength="2000" hint="{{ __('Ringkasan yang tampil pada daftar materi.') }}" />
            <x-app.input name="content" label="{{ __('Isi materi') }}" type="textarea" :value="$material->content" rows="14" hint="{{ __('Tulis materi dalam teks biasa. Baris baru akan ditampilkan apa adanya.') }}" />
        </div>

        <div class="space-y-5">
            <div class="{{ $card }} space-y-4">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Klasifikasi') }}</h3>

                <div>
                    <label for="quiz_subject_id" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Mata pelajaran') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="quiz_subject_id" name="quiz_subject_id" required class="{{ $input }} @error('quiz_subject_id') border-rose-400/60 @enderror">
                        <option value="">{{ __('Pilih mata pelajaran') }}</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((int) old('quiz_subject_id', $material->quiz_subject_id) === $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                    @error('quiz_subject_id')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="material_category_id" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Kategori') }}</label>
                    <select id="material_category_id" name="material_category_id" class="{{ $input }} @error('material_category_id') border-rose-400/60 @enderror">
                        <option value="">{{ __('Tanpa kategori') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('material_category_id', $material->material_category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('material_category_id')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-[0.7rem] leading-relaxed text-muted/60">{{ __('Kategori yang sama dipakai materi AI dan pengelompokan materi belajar.') }}</p>
                </div>

                <div>
                    <label for="grade_level" class="mb-1.5 block text-xs font-medium text-muted">{{ __('Tingkat kelas') }}</label>
                    <select id="grade_level" name="grade_level" class="{{ $input }} @error('grade_level') border-rose-400/60 @enderror">
                        <option value="">{{ __('Pilih tingkat') }}</option>
                        @foreach (\App\Models\LearningMaterial::GRADE_LEVELS as $value => $label)
                            <option value="{{ $value }}" @selected(old('grade_level', $material->grade_level) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('grade_level')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Status publikasi') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="status" name="status" required class="{{ $input }} @error('status') border-rose-400/60 @enderror">
                        @foreach (\App\Models\LearningMaterial::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $material->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="{{ $card }} space-y-3">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Dokumen') }}</h3>

                @if ($material->document_path)
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-white/5 bg-white/[0.03] p-3 text-xs">
                        <span class="flex min-w-0 items-center gap-2 text-muted">
                            <i data-lucide="file-text" class="size-4 shrink-0 text-brand-300"></i>
                            <span class="truncate">{{ __('Dokumen saat ini') }}</span>
                        </span>
                        <a href="{{ $material->documentUrl() }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-1 text-brand-300 transition hover:text-brand-200">
                            {{ __('Buka') }}
                            <i data-lucide="download" class="size-3.5"></i>
                        </a>
                    </div>
                @endif

                <label for="document" class="block text-xs font-medium text-muted">Unggah dokumen (opsional)</label>
                <input id="document" name="document" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx" class="block w-full cursor-pointer rounded-xl border border-white/10 bg-night-900/60 text-xs text-muted file:mr-3 file:cursor-pointer file:border-0 file:bg-brand-500/15 file:px-3.5 file:py-2.5 file:text-xs file:font-semibold file:text-brand-200 hover:border-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                @error('document')
                    <p class="text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
                <p class="text-[0.68rem] leading-relaxed text-muted/60">{{ __('PDF, DOC, DOCX, PPT, atau PPTX. Maksimal 10 MB. File dicek tipe dan ukurannya di server.') }}</p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <a href="{{ route('admin.materials.index') }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Materi' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
