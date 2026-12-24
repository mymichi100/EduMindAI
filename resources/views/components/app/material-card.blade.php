@props(['title', 'category', 'description', 'progress', 'icon' => 'book-open', 'href' => null])

<article class="group flex flex-col rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition duration-300 hover:border-white/20">
    <div class="flex items-start justify-between gap-3">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-200">
            {{ $category }}
        </span>

        <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-night-950/50 text-brand-200 transition duration-300 group-hover:border-brand-400/30 group-hover:text-brand-300">
            <i data-lucide="{{ $icon }}" class="size-4.5"></i>
        </span>
    </div>

    <h3 class="mt-4 text-base font-semibold tracking-tight text-ink">
        @if ($href)
            <a href="{{ $href }}" class="rounded transition hover:text-brand-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">{{ $title }}</a>
        @else
            {{ $title }}
        @endif
    </h3>

    <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $description }}</p>

    <div class="mt-auto pt-5">
        <div class="flex items-center justify-between text-xs text-muted">
            <span>{{ __('Progress') }}</span>
            <span class="font-semibold text-ink">{{ $progress }}%</span>
        </div>

        <div
            role="progressbar"
            aria-label="Progress {{ $title }}"
            aria-valuenow="{{ $progress }}"
            aria-valuemin="0"
            aria-valuemax="100"
            class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10"
        >
            <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600" style="width: {{ $progress }}%"></div>
        </div>

        @if ($href)
            <a
                href="{{ $href }}"
                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-ink transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
            >
                {{ __('Lihat Materi') }}
                <i data-lucide="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-0.5"></i>
            </a>
        @endif
    </div>
</article>
