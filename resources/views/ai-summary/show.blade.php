@extends('layouts.app')

@section('title', $summary->title)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/80 p-5 shadow-panel sm:p-6';
    $secondary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $primary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white  ring-1 ring-white/10 outline-none transition duration-300 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
@endphp

@section('content')
    <div
        x-data="{
            copied: false,
            confirmDelete: false,
            copy() {
                const el = document.getElementById('summary-plain');
                const text = el ? el.value : '';
                const done = () => {
                    this.copied = true;
                    this.$dispatch('toast', { message: __t('Rangkuman disalin ke clipboard.') });
                    setTimeout(() => { this.copied = false; }, 2200);
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(done).catch(() => this.fallbackCopy(text, done));
                } else {
                    this.fallbackCopy(text, done);
                }
            },
            fallbackCopy(text, done) {
                const area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                try { document.execCommand('copy'); done(); } catch (error) {}
                area.remove();
            },
        }"
    >
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
            <a href="{{ route('dashboard') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Dashboard') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <a href="{{ route('summaries.index') }}" class="rounded transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ __('Rangkuman AI') }}</a>
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <span aria-current="page" class="max-w-[18rem] truncate text-brand-200">{{ $summary->title }}</span>
        </nav>

        <div class="mt-3 flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">{{ $summary->title }}</h1>
                <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[0.7rem] text-muted">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-400/20 bg-brand-500/10 px-2.5 py-1 text-brand-100">
                        <i data-lucide="graduation-cap" class="size-3.5"></i>
                        {{ $summary->subject }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1">
                        <i data-lucide="layers" class="size-3.5"></i>
                        {{ $summary->lengthLabel() }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1">
                        <i data-lucide="clock" class="size-3.5"></i>
                        {{ $summary->created_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1">
                        <i data-lucide="{{ $summary->source_type === 'file' ? 'paperclip' : 'file-text' }}" class="size-3.5"></i>
                        {{ $summary->source_type === 'file' ? ($summary->source_file_name ?: 'File') : 'Teks tempel' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" x-on:click="copy()" class="{{ $secondary }}">
                    <i data-lucide="check" class="size-4 text-brand-300" x-show="copied" x-cloak></i>
                    <i data-lucide="copy" class="size-4" x-show="! copied"></i>
                    <span x-text="copied ? __t('Tersalin') : __t('Salin')">{{ __('Salin') }}</span>
                </button>

                <a href="{{ route('summaries.download', $summary) }}" data-turbo="false" class="{{ $secondary }}">
                    <i data-lucide="download" class="size-4"></i>
                    {{ __('PDF') }}
                </a>

                <button type="button" x-on:click="confirmDelete = true" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-2.5 text-sm font-medium text-rose-200 outline-none transition hover:border-rose-400/40 hover:bg-rose-400/15 focus-visible:ring-2 focus-visible:ring-rose-400/60">
                    <i data-lucide="trash-2" class="size-4"></i>
                    {{ __('Hapus') }}
                </button>

                <a href="{{ route('summaries.index') }}" class="{{ $primary }}">
                    <i data-lucide="plus" class="size-4"></i>
                    {{ __('Rangkuman Baru') }}
                </a>
            </div>
        </div>

        <textarea id="summary-plain" class="sr-only" readonly aria-hidden="true" tabindex="-1">{{ $plainText }}</textarea>

        <div class="mt-6 grid gap-5 lg:grid-cols-12 lg:items-start">
            <div class="space-y-5 lg:col-span-8">
                {{-- Ringkasan umum --}}
                <section class="{{ $card }}" aria-labelledby="ringkasan-umum">
                    <h2 id="ringkasan-umum" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <span class="grid size-8 place-items-center rounded-lg bg-brand-500/15 text-brand-200 ring-1 ring-brand-400/20">
                            <i data-lucide="sparkles" class="size-4"></i>
                        </span>
                        {{ __('Ringkasan Umum') }}
                    </h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $summary->summary ?: 'Informasi ini tidak tersedia dalam materi.' }}</p>
                </section>

                {{-- Poin penting --}}
                <section class="{{ $card }}" aria-labelledby="poin-penting">
                    <h2 id="poin-penting" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <span class="grid size-8 place-items-center rounded-lg bg-emerald-400/10 text-emerald-300 ring-1 ring-emerald-400/20">
                            <i data-lucide="list-checks" class="size-4"></i>
                        </span>
                        {{ __('Poin-Poin Penting') }}
                    </h2>

                    @if (count((array) $summary->key_points) > 0)
                        <ol class="mt-3 space-y-2.5">
                            @foreach ($summary->key_points as $point)
                                <li class="flex gap-3 rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3">
                                    <span class="grid size-6 shrink-0 place-items-center rounded-md bg-emerald-400/10 text-[0.7rem] font-semibold text-emerald-300">{{ $loop->iteration }}</span>
                                    <span class="text-sm leading-relaxed text-muted">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mt-3 text-sm text-muted/70">{{ __('AI tidak menemukan poin penting yang bisa dipisahkan dari materi ini.') }}</p>
                    @endif
                </section>

                {{-- Konsep utama --}}
                <section class="{{ $card }}" aria-labelledby="konsep-utama">
                    <h2 id="konsep-utama" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <span class="grid size-8 place-items-center rounded-lg bg-sky-400/10 text-sky-300 ring-1 ring-sky-400/20">
                            <i data-lucide="brain-circuit" class="size-4"></i>
                        </span>
                        {{ __('Penjelasan Konsep Utama') }}
                    </h2>

                    @if (count((array) $summary->concepts) > 0)
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach ($summary->concepts as $concept)
                                <article class="rounded-xl border border-white/5 bg-white/[0.03] p-4">
                                    <h3 class="text-sm font-semibold text-ink">{{ $concept['title'] ?? 'Konsep' }}</h3>
                                    <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $concept['explanation'] ?? '' }}</p>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-3 text-sm text-muted/70">{{ __('Tidak ada konsep khusus yang dijelaskan dalam materi.') }}</p>
                    @endif
                </section>

                {{-- Kesimpulan --}}
                <section class="relative overflow-hidden rounded-2xl border border-brand-400/25 bg-brand-500/[0.08] p-5 sm:p-6" aria-labelledby="kesimpulan">
                    <div aria-hidden="true" class="pointer-events-none absolute -right-10 -top-10 size-32 rounded-full bg-brand-500/20 blur-3xl"></div>
                    <h2 id="kesimpulan" class="relative flex items-center gap-2 text-base font-semibold tracking-tight text-brand-100">
                        <i data-lucide="flag" class="size-4 text-brand-300"></i>
                        {{ __('Kesimpulan') }}
                    </h2>
                    <p class="relative mt-2.5 whitespace-pre-line text-sm leading-relaxed text-brand-100/80">
                        {{ $summary->conclusion ?: 'Informasi ini tidak tersedia dalam materi.' }}
                    </p>
                </section>
            </div>

            <aside class="space-y-5 lg:col-span-4">
                {{-- Istilah penting --}}
                <section class="{{ $card }}" aria-labelledby="istilah-penting">
                    <h2 id="istilah-penting" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <span class="grid size-8 place-items-center rounded-lg bg-amber-400/10 text-amber-300 ring-1 ring-amber-400/20">
                            <i data-lucide="book-marked" class="size-4"></i>
                        </span>
                        {{ __('Istilah Penting') }}
                    </h2>

                    @if (count((array) $summary->terms) > 0)
                        <dl class="mt-3 space-y-3">
                            @foreach ($summary->terms as $term)
                                <div class="rounded-xl border border-white/5 bg-white/[0.03] px-3.5 py-3">
                                    <dt class="text-sm font-semibold text-ink">{{ $term['term'] ?? '' }}</dt>
                                    <dd class="mt-1 text-xs leading-relaxed text-muted">{{ $term['definition'] ?? '' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @else
                        <p class="mt-3 text-sm text-muted/70">{{ __('Tidak ada istilah khusus dalam materi ini.') }}</p>
                    @endif
                </section>

                {{-- Info sumber --}}
                <section class="{{ $card }}" aria-labelledby="info-rangkuman">
                    <h2 id="info-rangkuman" class="text-base font-semibold tracking-tight text-ink">{{ __('Info Rangkuman') }}</h2>
                    <dl class="mt-3 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between gap-3 border-b border-white/5 pb-2.5">
                            <dt class="text-muted/70">{{ __('Sumber') }}</dt>
                            <dd class="text-right text-ink">{{ $summary->source_type === 'file' ? 'File '.(str_contains(mb_strtolower((string) $summary->source_file_name), '.pdf') ? 'PDF' : 'TXT') : 'Teks tempel' }}</dd>
                        </div>
                        @if ($summary->source_file_size)
                            <div class="flex items-center justify-between gap-3 border-b border-white/5 pb-2.5">
                                <dt class="text-muted/70">{{ __('Ukuran file') }}</dt>
                                <dd class="text-ink">{{ number_format($summary->source_file_size / 1024, 0, ',', '.') }} KB</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-3 border-b border-white/5 pb-2.5">
                            <dt class="text-muted/70">{{ __('Panjang rangkuman') }}</dt>
                            <dd class="text-ink">{{ $summary->lengthLabel() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted/70">{{ __('Dibuat') }}</dt>
                            <dd class="text-right text-ink">{{ $summary->created_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                    </dl>
                    <p class="mt-3 flex items-start gap-1.5 rounded-lg border border-white/5 bg-white/[0.02] px-2.5 py-2 text-[0.7rem] leading-relaxed text-muted/60">
                        <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0"></i>
                        {{ __('Rangkuman dibuat AI berdasarkan materi yang kamu berikan. Periksa kembali bagian yang penting.') }}
                    </p>
                </section>
            </aside>
        </div>

        {{-- Modal hapus --}}
        <div
            x-show="confirmDelete"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4 pt-[max(1rem,env(safe-area-inset-top))] pb-[max(1rem,env(safe-area-inset-bottom))]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-hapus-rangkuman"
            x-on:keydown.escape.window="confirmDelete = false"
        >
            <div class="absolute inset-0 bg-night-950/80 backdrop-blur-sm" x-on:click="confirmDelete = false" aria-hidden="true"></div>
            <div class="relative max-h-[calc(100dvh-2rem-env(safe-area-inset-top)-env(safe-area-inset-bottom))] w-full max-w-sm overflow-y-auto overscroll-contain rounded-2xl border border-white/10 bg-night-800 p-5 shadow-2xl">
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-rose-400/10 text-rose-300 ring-1 ring-rose-400/20">
                        <i data-lucide="triangle-alert" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="judul-hapus-rangkuman" class="text-sm font-semibold text-ink">{{ __('Hapus rangkuman ini?') }}</h2>
                        <p class="mt-1 text-xs leading-relaxed text-muted">Rangkuman &ldquo;{{ $summary->title }}&rdquo; akan dihapus permanen dan tidak bisa dikembalikan.</p>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" x-on:click="confirmDelete = false" class="min-h-11 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:text-ink">
                        {{ __('Batal') }}
                    </button>
                    <form method="POST" action="{{ route('summaries.destroy', $summary) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex min-h-11 items-center gap-1.5 rounded-xl bg-rose-500/90 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-500">
                            <i data-lucide="trash-2" class="size-3.5"></i>
                            {{ __('Hapus') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
