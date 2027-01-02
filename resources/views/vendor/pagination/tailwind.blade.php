@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Navigasi halaman') }}" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs text-muted/70">
            Menampilkan
            <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-ink">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex h-9 cursor-not-allowed items-center gap-1.5 rounded-xl border border-white/5 bg-white/[0.02] px-3 text-xs font-medium text-muted/35">
                    <i data-lucide="arrow-left" class="size-3.5"></i>
                    <span class="hidden sm:inline">{{ __('pagination.previous') }}</span>
                    <span class="sr-only sm:hidden">{{ __('pagination.previous') }}</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 text-xs font-medium text-muted transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300">
                    <i data-lucide="arrow-left" class="size-3.5"></i>
                    <span class="hidden sm:inline">{{ __('pagination.previous') }}</span>
                    <span class="sr-only sm:hidden">{{ __('pagination.previous') }}</span>
                </a>
            @endif

            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="grid size-9 place-items-center text-xs font-medium text-muted/50">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="grid size-9 place-items-center rounded-xl bg-brand-500/20 text-xs font-semibold text-brand-100 ring-1 ring-brand-400/40">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="grid size-9 place-items-center rounded-xl border border-transparent text-xs font-medium text-muted transition hover:border-white/10 hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            <span class="px-1.5 text-xs font-medium text-muted sm:hidden">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 text-xs font-medium text-muted transition hover:border-brand-400/40 hover:bg-brand-500/10 hover:text-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300">
                    <span class="hidden sm:inline">{{ __('pagination.next') }}</span>
                    <span class="sr-only sm:hidden">{{ __('pagination.next') }}</span>
                    <i data-lucide="arrow-right" class="size-3.5"></i>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex h-9 cursor-not-allowed items-center gap-1.5 rounded-xl border border-white/5 bg-white/[0.02] px-3 text-xs font-medium text-muted/35">
                    <span class="hidden sm:inline">{{ __('pagination.next') }}</span>
                    <span class="sr-only sm:hidden">{{ __('pagination.next') }}</span>
                    <i data-lucide="arrow-right" class="size-3.5"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
