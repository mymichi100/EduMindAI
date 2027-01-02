@extends('layouts.app')

@section('title', __('Rangkuman AI'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-70 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $field = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $pager = 'inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ __('Rangkuman AI') }}</span>
    </nav>

    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="flex items-center gap-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                {{ __('Rangkuman AI') }}
                <i data-lucide="sparkles" class="size-6 shrink-0 text-brand-300"></i>
            </h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                {{ __('Tempel materi atau unggah dokumen PDF/TXT, lalu biarkan AI menyusun rangkuman terstruktur yang mudah dipahami.') }}
            </p>
        </div>

        <span class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-muted/80 sm:self-auto">
            <i data-lucide="notebook-pen" class="size-3.5 text-brand-300"></i>
            {{ $totalSummaries }} rangkuman tersimpan
        </span>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-12 lg:items-start">
        {{-- Form --}}
        <section
            class="{{ $card }} relative overflow-hidden lg:col-span-7"
            aria-labelledby="buat-rangkuman"
            x-data="{
                source: @js(old('source_type', 'teks')),
                submitting: false,
                material: @js(old('material', '')),
                fileName: '',
                get chars() { return this.material.trim().length },
            }"
        >
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="buat-rangkuman" class="text-base font-semibold tracking-tight text-ink">{{ __('Buat Rangkuman Baru') }}</h2>
                    <p class="mt-0.5 text-xs text-muted">{{ __('Isi judul, pilih mata pelajaran, lalu berikan materinya.') }}</p>
                </div>
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-500/15 text-brand-200 ring-1 ring-brand-400/20">
                    <i data-lucide="wand-sparkles" class="size-5"></i>
                </span>
            </div>

            <form method="POST" action="{{ route('summaries.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4" x-on:submit="submitting = true">
                @csrf
                <input type="hidden" name="source_type" x-model="source">

                <x-app.input
                    name="title"
                    label="{{ __('Judul materi') }}"
                    :value="old('title')"
                    placeholder="{{ __('Contoh: Hukum Newton dan Penerapannya') }}"
                    maxlength="150"
                    required
                />

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-app.form-field label="{{ __('Mata pelajaran') }}" for="subject">
                        <div class="relative">
                            <select id="subject" name="subject" required class="{{ $field }} appearance-none pr-10">
                                <option value="" disabled @selected(! old('subject'))>{{ __('Pilih mata pelajaran') }}</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-muted"></i>
                        </div>
                        @error('subject')
                            <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                        @enderror
                    </x-app.form-field>

                    <x-app.form-field label="{{ __('Sumber materi') }}" for="source-teks">
                        <div class="grid grid-cols-2 gap-1 rounded-xl border border-white/10 bg-night-900/60 p-1">
                            <label class="cursor-pointer">
                                <input type="radio" name="source_choice" id="source-teks" value="teks" class="peer sr-only" x-model="source">
                                <span class="flex items-center justify-center gap-1.5 rounded-lg px-2 py-2 text-xs font-medium text-muted transition peer-checked:bg-brand-500/20 peer-checked:text-brand-100 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60">
                                    <i data-lucide="file-text" class="size-3.5"></i>
                                    {{ __('Teks') }}
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="source_choice" id="source-file" value="file" class="peer sr-only" x-model="source">
                                <span class="flex items-center justify-center gap-1.5 rounded-lg px-2 py-2 text-xs font-medium text-muted transition peer-checked:bg-brand-500/20 peer-checked:text-brand-100 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60">
                                    <i data-lucide="paperclip" class="size-3.5"></i>
                                    {{ __('File') }}
                                </span>
                            </label>
                        </div>
                    </x-app.form-field>
                </div>

                <fieldset>
                    <legend class="mb-1.5 text-xs font-medium text-muted">{{ __('Panjang rangkuman') }}</legend>
                    <div class="grid gap-2 sm:grid-cols-3">
                        @foreach ($lengths as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="summary_length" value="{{ $value }}" class="peer sr-only" @checked(old('summary_length', 'sedang') === $value) required>
                                <span class="flex h-full flex-col gap-1 rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-3 transition peer-checked:border-brand-400/40 peer-checked:bg-brand-500/15 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60">
                                    <span class="flex items-center gap-1.5 text-sm font-medium text-ink">
                                        <i data-lucide="{{ $value === 'singkat' ? 'minus' : ($value === 'lengkap' ? 'layers' : 'list-checks') }}" class="size-3.5 text-brand-300"></i>
                                        {{ $label }}
                                    </span>
                                    <span class="text-[0.68rem] leading-relaxed text-muted/80">
                                        {{ ['singkat' => 'Inti materi saja', 'sedang' => 'Seimbang & jelas', 'lengkap' => 'Detail dan mendalam'][$value] }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('summary_length')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Input teks --}}
                <div x-show="source === 'teks'" x-cloak>
                    <label for="material" class="mb-1.5 flex items-center justify-between gap-2 text-xs font-medium text-muted">
                        <span>{{ __('Materi pelajaran') }}</span>
                        <span class="tabular-nums text-[0.68rem] text-muted/60" x-text="chars.toLocaleString('id-ID') + ' / 50.000 karakter'"></span>
                    </label>
                    <textarea
                        id="material"
                        name="material"
                        rows="10"
                        maxlength="50000"
                        x-model="material"
                        placeholder="{{ __('Tempel teks materi pelajaran di sini (minimal 200 karakter)...') }}"
                        class="{{ $field }} min-h-56 resize-y leading-relaxed"
                    ></textarea>
                    @error('material')
                        <p class="mt-1 text-[0.7rem] leading-relaxed text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload file --}}
                <div x-show="source === 'file'" x-cloak>
                    <label
                        for="file"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-white/15 bg-night-900/40 px-5 py-8 text-center transition hover:border-brand-400/40 hover:bg-brand-500/5 focus-within:ring-2 focus-within:ring-brand-400/60"
                    >
                        <span class="grid size-11 place-items-center rounded-xl bg-brand-500/15 text-brand-200 ring-1 ring-brand-400/20">
                            <i data-lucide="upload" class="size-5"></i>
                        </span>
                        <span class="text-sm font-medium text-ink" x-text="fileName || __t('Pilih file PDF atau TXT')"></span>
                        <span class="text-[0.7rem] leading-relaxed text-muted/70">{{ __('Maksimal 5 MB. PDF harus berisi teks, bukan hasil scan.') }}</span>
                        <input
                            type="file"
                            id="file"
                            name="file"
                            accept=".pdf,.txt,application/pdf,text/plain"
                            class="sr-only"
                            x-on:change="fileName = $event.target.files[0]?.name ?? ''"
                        >
                    </label>
                    @error('file')
                        <p class="mt-1 text-[0.7rem] leading-relaxed text-rose-300">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[0.7rem] leading-relaxed text-muted/60">
                        {{ __('Bila file diunggah, isi kotak teks diabaikan dan rangkuman dibuat dari isi file.') }}
                    </p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-white/5 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="flex items-start gap-1.5 text-[0.7rem] leading-relaxed text-muted/60">
                        <i data-lucide="shield-check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>
                        {{ __('Rangkuman hanya memakai isi materimu dan disimpan di akun ini.') }}
                    </p>
                    <button type="submit" class="{{ $primary }} shrink-0" x-bind:disabled="submitting">
                        <i data-lucide="sparkles" class="size-4" x-show="! submitting"></i>
                        <span x-show="! submitting">{{ __('Buat Rangkuman') }}</span>
                        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                            <span class="size-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>
                            {{ __('Memproses...') }}
                        </span>
                    </button>
                </div>
            </form>

            {{-- Loading overlay --}}
            <div
                x-show="submitting"
                x-cloak
                x-transition.opacity
                role="status"
                aria-live="polite"
                class="absolute inset-0 z-20 flex flex-col items-center justify-center gap-3 bg-night-950/85 px-6 text-center backdrop-blur-sm"
            >
                <span class="grid size-14 place-items-center rounded-2xl border border-brand-400/30 bg-brand-500/15 text-brand-200">
                    <i data-lucide="sparkles" class="size-6 animate-pulse"></i>
                </span>
                <p class="text-sm font-semibold text-ink">{{ __('AI sedang membaca dan merangkum materimu...') }}</p>
                <p class="max-w-xs text-xs leading-relaxed text-muted">Proses ini biasanya membutuhkan 5&ndash;20 detik. Jangan tutup halaman.</p>
                <span class="mt-1 size-6 animate-spin rounded-full border-2 border-brand-300/30 border-t-brand-300"></span>
            </div>
        </section>

        {{-- Riwayat --}}
        <aside class="space-y-5 lg:col-span-5">
            <section class="{{ $card }}" aria-labelledby="riwayat-rangkuman">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 id="riwayat-rangkuman" class="text-base font-semibold tracking-tight text-ink">{{ __('Riwayat Rangkuman') }}</h2>
                        <p class="mt-0.5 text-xs text-muted">{{ __('Buka kembali rangkuman yang pernah kamu buat.') }}</p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/5 text-muted ring-1 ring-white/10">
                        <i data-lucide="history" class="size-4.5"></i>
                    </span>
                </div>

                @if ($summaries->isEmpty())
                    <x-app.empty-state
                        icon="notebook-pen"
                        title="{{ __('Belum ada rangkuman') }}"
                        description="{{ __('Rangkuman pertamamu akan muncul di sini setelah dibuat.') }}"
                    />
                @else
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($summaries as $item)
                            <li>
                                <a
                                    href="{{ route('summaries.show', $item) }}"
                                    class="group flex items-start gap-3 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3 transition hover:border-brand-400/30 hover:bg-brand-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                >
                                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-lg bg-brand-500/15 text-brand-200">
                                        <i data-lucide="notebook-pen" class="size-4"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-medium text-ink">{{ $item->title }}</span>
                                        <span class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[0.68rem] text-muted/70">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-white/5 px-1.5 py-0.5">
                                                <i data-lucide="graduation-cap" class="size-3"></i>
                                                {{ $item->subject }}
                                            </span>
                                            <span>{{ $item->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</span>
                                            <span class="text-muted/40">&middot;</span>
                                            <span>{{ $item->lengthLabel() }}</span>
                                        </span>
                                    </span>
                                    <i data-lucide="chevron-right" class="mt-2.5 size-4 shrink-0 text-muted/50 transition group-hover:translate-x-0.5 group-hover:text-brand-200"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    @if ($summaries->hasPages())
                        <div class="mt-4 flex items-center justify-between gap-2 border-t border-white/5 pt-4">
                            @if ($summaries->onFirstPage())
                                <span class="text-xs text-muted/40">{{ __('Sebelumnya') }}</span>
                            @else
                                <a href="{{ $summaries->previousPageUrl() }}" class="{{ $pager }}">{{ __('Sebelumnya') }}</a>
                            @endif

                            <span class="text-xs text-muted/70">{{ $summaries->currentPage() }} / {{ $summaries->lastPage() }}</span>

                            @if ($summaries->hasMorePages())
                                <a href="{{ $summaries->nextPageUrl() }}" class="{{ $pager }}">{{ __('Selanjutnya') }}</a>
                            @else
                                <span class="text-xs text-muted/40">{{ __('Selanjutnya') }}</span>
                            @endif
                        </div>
                    @endif
                @endif
            </section>

            <section class="rounded-2xl border border-brand-400/20 bg-brand-500/[0.06] p-5" aria-labelledby="tips-rangkuman">
                <h2 id="tips-rangkuman" class="flex items-center gap-2 text-sm font-semibold text-brand-100">
                    <i data-lucide="lightbulb" class="size-4 text-brand-300"></i>
                    {{ __('Agar hasilnya maksimal') }}
                </h2>
                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-brand-100/70">
                    <li class="flex gap-2"><i data-lucide="check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>{{ __('Tempel materi yang utuh, bukan sekadar potongan kalimat.') }}</li>
                    <li class="flex gap-2"><i data-lucide="check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>{{ __('Untuk PDF, pastikan teks bisa diblok/dipilih, bukan hasil scan.') }}</li>
                    <li class="flex gap-2"><i data-lucide="check" class="mt-0.5 size-3.5 shrink-0 text-brand-300"></i>{{ __('Jika materi sangat panjang, pecah menjadi beberapa bagian.') }}</li>
                </ul>
            </section>
        </aside>
    </div>
@endsection
