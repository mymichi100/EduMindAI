@php
    /** @var \App\Support\MaterialDocument $document */
    $document = $card['document'];
    $progress = $card['progress'];
    $done = $progress?->isCompleted();
@endphp

<article class="group flex flex-col rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition duration-300 hover:border-white/20">
    <div class="flex items-start justify-between gap-3">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-brand-200">
            <i data-lucide="{{ $document->isAi ? 'sparkles' : 'book-open' }}" class="size-3"></i>
            {{ \Illuminate\Support\Str::limit($document->category ?? 'Materi', 22) }}
        </span>

        <div class="flex items-center gap-1.5">
            @if ($card['favorite'])
                <span class="grid size-7 place-items-center rounded-lg border border-amber-300/25 bg-amber-300/10 text-amber-200" title="{{ __('Favorit') }}">
                    <i data-lucide="star" class="size-3.5"></i>
                </span>
            @endif
            <span class="grid size-8 shrink-0 place-items-center rounded-xl border border-white/10 bg-night-950/50 text-brand-200 transition duration-300 group-hover:border-brand-400/30 group-hover:text-brand-300">
                <i data-lucide="{{ $document->isAi ? 'brain-circuit' : 'book-open-text' }}" class="size-4"></i>
            </span>
        </div>
    </div>

    <h3 class="mt-4 text-base font-semibold leading-snug tracking-tight text-ink">
        <a href="{{ $document->url() }}" class="transition hover:text-brand-200">{{ $document->title }}</a>
    </h3>

    <p class="mt-1.5 text-sm leading-relaxed text-muted">
        {{ \Illuminate\Support\Str::limit($document->description ?: \Illuminate\Support\Str::limit($document->plainContent, 140), 120) }}
    </p>

    <div class="mt-auto pt-5">
        <div class="flex flex-wrap items-center gap-2 text-[0.68rem] text-muted">
            <span class="inline-flex items-center gap-1 rounded-full border border-white/10 px-2 py-0.5">
                <i data-lucide="graduation-cap" class="size-3"></i>
                {{ $document->gradeLabel() }}
            </span>
            @if ($done)
                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2 py-0.5 font-semibold text-emerald-200">
                    <i data-lucide="check" class="size-3"></i> {{ __('Selesai') }}
                </span>
            @elseif ($progress)
                <span class="inline-flex items-center gap-1 rounded-full border border-brand-400/25 bg-brand-500/10 px-2 py-0.5 font-semibold text-brand-200">
                    <i data-lucide="clock" class="size-3"></i> {{ __('Dipelajari') }}
                </span>
            @endif
        </div>

        <a
            href="{{ $document->url() }}"
            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
        >
            {{ $done ? 'Ulangi materi' : ($progress ? 'Lanjutkan belajar' : 'Buka materi') }}
            <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
        </a>
    </div>
</article>
