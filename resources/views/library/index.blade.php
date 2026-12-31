@extends('layouts.app')

@section('title', __('Materi Belajar'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/80 shadow-panel';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-base text-ink outline-none transition placeholder:text-muted/40 sm:text-sm hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white  ring-1 ring-white/10 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $hasFilters = $search !== '' || $categorySlug !== '';
@endphp

@section('content')
    <header class="border-b border-white/[0.06] pb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem]">{{ __('Materi Belajar') }}</h1>
        <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-muted">
            {{ __('Pilih materi yang ingin dipelajari. Setiap materi berisi penjelasan lengkap, contoh penerapan, dan pendamping belajar AI.') }}
        </p>
    </header>

    <section class="mt-6 {{ $card }} p-4 sm:p-5" aria-label="{{ __('Pencarian materi') }}">
        <form method="GET" action="{{ route('library.index') }}" class="flex flex-col gap-3 sm:flex-row">
            @if ($categorySlug !== '')
                <input type="hidden" name="kategori" value="{{ $categorySlug }}">
            @endif
            <div class="relative flex-1">
                <label for="material-search" class="sr-only">{{ __('Cari materi') }}</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                    <i data-lucide="search" class="size-4"></i>
                </span>
                <input id="material-search" name="q" type="search" value="{{ $search }}" placeholder="{{ __('Cari judul atau topik materi...') }}" class="{{ $input }} pl-10">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="{{ $primary }} flex-1 sm:flex-none">
                    <i data-lucide="search" class="size-4"></i>
                    {{ __('Cari') }}
                </button>
                @if ($hasFilters)
                    <a href="{{ route('library.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3.5 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="{{ __('Reset pencarian') }}" title="{{ __('Reset pencarian') }}">
                        <i data-lucide="rotate-ccw" class="size-4"></i>
                    </a>
                @endif
            </div>
        </form>

        <div class="mt-4 flex flex-wrap gap-2" role="navigation" aria-label="{{ __('Kategori materi') }}">
            <a href="{{ route('library.index', array_filter(['q' => $search])) }}"
                @if ($categorySlug === '') aria-current="true" @endif
                class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 {{ $categorySlug === '' ? 'border-brand-400/40 bg-brand-500/12 text-brand-100' : 'border-white/10 bg-white/[0.03] text-muted hover:border-white/20 hover:text-ink' }}">
                Semua
            </a>
            @foreach ($categories as $item)
                <a href="{{ route('library.index', array_filter(['q' => $search, 'kategori' => $item['model']->slug])) }}"
                    @if ($categorySlug === $item['model']->slug) aria-current="true" @endif
                    class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 {{ $categorySlug === $item['model']->slug ? 'border-brand-400/40 bg-brand-500/12 text-brand-100' : 'border-white/10 bg-white/[0.03] text-muted hover:border-white/20 hover:text-ink' }}">
                    {{ $item['model']->name }}
                    <span class="text-[0.7rem] text-muted/70 tabular-nums">{{ $item['total'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    @if ($search !== '')
        <div class="mt-8" role="status">
            <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Hasil pencarian') }}</h2>
            <p class="mt-1 text-sm text-muted">&ldquo;{{ $search }}&rdquo; &middot; {{ $materials->total() }} materi cocok</p>
        </div>
    @endif

    @if ($materials->isEmpty())
        <div class="mt-5">
            <x-app.empty-state icon="book-open" title="{{ $search !== '' ? __('Materi tidak ditemukan') : __('Belum ada materi yang dipublikasikan') }}" description="{{ $search !== '' ? __('Coba gunakan kata kunci lain atau pilih kategori yang tersedia.') : __('Materi akan tampil di sini setelah ditambahkan dan dipublikasikan oleh admin.') }}" />
        </div>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($materials as $material)
                <article class="{{ $card }} flex flex-col p-5 transition duration-200 hover:border-white/20">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.7rem] font-semibold uppercase tracking-[0.12em] text-brand-200">
                            <i data-lucide="book-open" class="size-3"></i>
                            {{ $material->chapter?->subject?->name }}
                        </span>
                        @if (in_array($material->id, $completedIds, true))
                            <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2.5 py-1 text-[0.7rem] font-semibold uppercase tracking-[0.12em] text-emerald-200">
                                <i data-lucide="circle-check" class="size-3"></i>
                                Selesai
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-3 text-base font-semibold leading-snug tracking-tight text-ink">{{ $material->title }}</h3>
                    @if ($material->chapter)
                        <p class="mt-1 text-xs text-muted/80">{{ $material->chapter->title }}</p>
                    @endif
                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-muted">
                        {{ \Illuminate\Support\Str::limit($material->description ?: ($material->summaryText() ?: $material->introduction()), 160) }}
                    </p>

                    <a href="{{ route('library.material', $material) }}" class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                        {{ __('Pelajari') }}
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $materials->links() }}
        </div>
    @endif
@endsection
