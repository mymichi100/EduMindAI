@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-muted/80">
            @if ($paginator->firstItem())
                {{ __('Showing') }} <span class="font-medium text-muted">{{ $paginator->firstItem() }}</span> {{ __('to') }}
                <span class="font-medium text-muted">{{ $paginator->lastItem() }}</span> {{ __('of') }}
                <span class="font-medium text-muted">{{ $paginator->total() }}</span> {{ __('results') }}
            @else
                {{ $paginator->count() }} {{ __('results') }}
            @endif
        </p>

        <ul class="flex flex-wrap items-center gap-1.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="inline-flex size-10 cursor-not-allowed items-center justify-center rounded-lg border border-white/10 text-muted/40">
                        <i data-lucide="chevron-left" class="size-4"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="inline-flex size-10 items-center justify-center rounded-lg border border-white/10 bg-night-800/80 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                        <i data-lucide="chevron-left" class="size-4"></i>
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li aria-disabled="true">
                        <span class="inline-flex size-10 items-center justify-center text-sm text-muted/60">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex size-10 items-center justify-center rounded-lg bg-brand-600 text-sm font-semibold text-white tabular-nums">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="inline-flex size-10 items-center justify-center rounded-lg border border-white/10 bg-night-800/80 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 tabular-nums">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="inline-flex size-10 items-center justify-center rounded-lg border border-white/10 bg-night-800/80 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                        <i data-lucide="chevron-right" class="size-4"></i>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="inline-flex size-10 cursor-not-allowed items-center justify-center rounded-lg border border-white/10 text-muted/40">
                        <i data-lucide="chevron-right" class="size-4"></i>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
