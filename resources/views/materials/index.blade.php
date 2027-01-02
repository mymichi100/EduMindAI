@extends('layouts.app')

@section('title', __('Materi Belajar AI'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $activeFilters = array_filter($filters);
    $tabQuery = array_filter($filters, fn ($value) => $value !== null && $value !== '' && $value !== 'semua');
    unset($tabQuery['tab']);
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Materi Belajar AI') }}</h2>
            <p class="mt-1 max-w-2xl text-sm text-muted">
                {{ __('Cari materi sesuai mata pelajaran dan kelas, buat materi sendiri dengan AI, lalu tanya AI Tutor bila ada yang belum dipahami.') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('summaries.index') }}" class="{{ $secondary }}">
                <i data-lucide="notebook-pen" class="size-4"></i>
                {{ __('Rangkuman AI') }}
            </a>
            <a href="{{ route('materials.create') }}" class="{{ $primary }}">
                <i data-lucide="sparkles" class="size-4"></i>
                {{ __('Buat Materi AI') }}
            </a>
        </div>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan materi') }}">
        @foreach ([
            ['Materi tersedia', $stats['official'], 'book-open', 'text-brand-200'],
            ['Materi AI kamu', $stats['ai'], 'sparkles', 'text-sky-200'],
            ['Sedang dipelajari', $stats['inProgress'], 'clock', 'text-amber-200'],
            ['Selesai dipelajari', $stats['completed'], 'circle-check', 'text-emerald-200'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </section>

    @if ($continueLearning)
        <section class="mt-5 overflow-hidden rounded-2xl border border-brand-400/25 bg-linear-to-r from-brand-500/15 via-brand-500/5 to-transparent p-5 backdrop-blur-xl" aria-label="{{ __('Lanjutkan belajar') }}">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/30 bg-brand-500/15 text-brand-200">
                        <i data-lucide="play" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-200/80">{{ __('Lanjutkan belajar') }}</p>
                        <p class="truncate text-sm font-semibold text-ink">{{ $continueLearning['document']->title }}</p>
                        <p class="mt-0.5 text-xs text-muted">
                            {{ $continueLearning['document']->category }} · {{ $continueLearning['document']->gradeLabel() }}
                            @if ($continueLearning['progress']->isCompleted())
                                · Sudah selesai
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ $continueLearning['document']->url() }}" class="{{ $primary }}">
                    {{ __('Lanjutkan') }}
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </div>
        </section>
    @endif

    <section class="mt-5 {{ $card }} p-4 sm:p-5" aria-label="{{ __('Pencarian materi') }}">
        <form method="GET" action="{{ route('materials.index') }}" class="grid gap-3 md:grid-cols-12">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="relative md:col-span-4">
                <label for="material-search" class="sr-only">{{ __('Cari materi') }}</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                    <i data-lucide="search" class="size-4"></i>
                </span>
                <input id="material-search" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Cari judul atau topik materi...') }}" class="{{ $input }} pl-10">
            </div>

            <div class="md:col-span-3">
                <label for="material-category" class="sr-only">{{ __('Mata pelajaran') }}</label>
                <select id="material-category" name="kategori" class="{{ $input }}">
                    <option value="">{{ __('Semua mata pelajaran') }}</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item['model']->id }}" @selected((int) ($filters['kategori'] ?? 0) === $item['model']->id)>{{ $item['model']->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="material-level" class="sr-only">{{ __('Jenjang') }}</label>
                <select id="material-level" name="jenjang" class="{{ $input }}">
                    <option value="">{{ __('Semua jenjang') }}</option>
                    @foreach (\App\Models\LearningMaterial::GRADE_LEVELS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['jenjang'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-1">
                <label for="material-class" class="sr-only">{{ __('Kelas') }}</label>
                <select id="material-class" name="kelas" class="{{ $input }}">
                    <option value="">{{ __('Kelas') }}</option>
                    @for ($class = 1; $class <= 12; $class++)
                        <option value="Kelas {{ $class }}" @selected(($filters['kelas'] ?? '') === 'Kelas '.$class)>{{ $class }}</option>
                    @endfor
                </select>
            </div>

            <div class="flex gap-2 md:col-span-2">
                <button type="submit" class="{{ $primary }} flex-1">
                    <i data-lucide="filter" class="size-4"></i>
                    {{ __('Terapkan') }}
                </button>
                @if ($activeFilters)
                    <a href="{{ route('materials.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="{{ __('Reset filter') }}">
                        <i data-lucide="rotate-ccw" class="size-4"></i>
                    </a>
                @endif
            </div>
        </form>

        <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
            @foreach ($tabs as $value => $label)
                <a
                    href="{{ route('materials.index', array_merge($tabQuery, ['tab' => $value])) }}"
                    @if ($tab === $value) aria-current="page" @endif
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition {{ $tab === $value ? 'border-brand-400/40 bg-brand-500/15 text-brand-100' : 'border-white/10 bg-white/[0.03] text-muted hover:border-white/20 hover:text-ink' }}"
                >
                    {{ $label }}
                    @if ($value === 'favorit')
                        <span class="rounded-full bg-white/10 px-1.5 text-[0.6rem]">{{ $stats['favorites'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </section>

    @if ($categories->isNotEmpty() && $tab === 'semua' && ! isset($filters['kategori']))
        <section class="mt-5" aria-labelledby="kategori-mapel">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 id="kategori-mapel" class="text-lg font-semibold tracking-tight text-ink">{{ __('Mata Pelajaran') }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ __('Pilih kategori untuk mempersempit materi.') }}</p>
                </div>
            </div>

            <div class="mt-3 flex gap-2 overflow-x-auto pb-2">
                @foreach ($categories as $item)
                    <a
                        href="{{ route('materials.index', ['kategori' => $item['model']->id]) }}"
                        class="group inline-flex shrink-0 items-center gap-2 rounded-xl border border-white/10 bg-white/[0.03] px-3 py-2 text-xs font-medium text-muted transition hover:border-brand-400/30 hover:bg-brand-500/10 hover:text-brand-100"
                    >
                        <span class="grid size-7 place-items-center rounded-lg border border-white/10 bg-night-950/50 text-brand-200">
                            <i data-lucide="{{ $item['model']->icon }}" class="size-3.5"></i>
                        </span>
                        {{ $item['model']->name }}
                        <span class="rounded-full bg-white/10 px-1.5 py-0.5 text-[0.6rem] text-muted/80">{{ $item['total'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-6" aria-labelledby="materi-pilihan">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="materi-pilihan" class="text-lg font-semibold tracking-tight text-ink">{{ __('Materi pilihan') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Materi resmi yang sudah disusun untuk menemanimu belajar.') }}</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">
                {{ $official->total() }} materi
            </span>
        </div>

        @if ($official->isEmpty())
            <x-app.empty-state
                icon="book-open"
                title="{{ __('Belum ada materi yang cocok') }}"
                description="{{ __('Coba ubah kata kunci, filter, atau buat materi baru dengan AI sesuai topik yang kamu butuhkan.') }}"
            />
        @else
            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($official as $item)
                    @include('materials.partials.card', ['card' => $item])
                @endforeach
            </div>

            <div class="mt-5">
                {{ $official->links() }}
            </div>
        @endif
    </section>

    @if ($aiMaterials->isNotEmpty())
        <section class="mt-8" aria-labelledby="materi-ai">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="materi-ai" class="text-lg font-semibold tracking-tight text-ink">{{ __('Materi AI kamu') }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ __('Materi yang kamu buat dengan AI, tersimpan khusus untuk akunmu.') }}</p>
                </div>
                <a href="{{ route('materials.create') }}" class="{{ $secondary }}">
                    <i data-lucide="plus" class="size-4"></i>
                    {{ __('Buat lagi') }}
                </a>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($aiMaterials as $item)
                    @include('materials.partials.card', ['card' => $item])
                @endforeach
            </div>
        </section>
    @endif

    @if ($recommendations->isNotEmpty())
        <section class="mt-8" aria-labelledby="rekomendasi-materi">
            <div>
                <h2 id="rekomendasi-materi" class="text-lg font-semibold tracking-tight text-ink">{{ __('Rekomendasi untukmu') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Materi lain yang mungkin ingin kamu pelajari setelah ini.') }}</p>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($recommendations as $document)
                    @include('materials.partials.card', ['card' => ['document' => $document, 'progress' => null, 'favorite' => false]])
                @endforeach
            </div>
        </section>
    @endif
@endsection
