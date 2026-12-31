@props([
    'action',
    'label' => 'Hapus',
    'title' => 'Hapus data ini?',
    'description' => 'Tindakan ini tidak dapat dibatalkan.',
    'method' => 'DELETE',
    'icon' => 'trash-2',
    'iconOnly' => false,
    'buttonClass' => 'inline-flex items-center gap-1.5 rounded-lg border border-rose-400/20 bg-rose-400/5 px-2.5 py-1.5 text-xs font-medium text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/60',
])

<div x-data="{ open: false }" class="inline-flex">
    <button type="button" x-on:click="open = true" class="{{ $buttonClass }}" title="{{ $label }}" @if ($iconOnly) aria-label="{{ $label }}" @endif>
        <i data-lucide="{{ $icon }}" class="size-3.5"></i>
        @if ($iconOnly)
            <span class="sr-only">{{ $label }}</span>
        @else
            {{ $label }}
        @endif
    </button>

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-[70] flex items-end justify-center overflow-y-auto bg-night-950/80 px-4 pt-[max(1rem,env(safe-area-inset-top))] pb-[max(1rem,env(safe-area-inset-bottom))] backdrop-blur-sm sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-label="{{ $title }}"
        >
            <div x-on:click="open = false" class="absolute inset-0" aria-hidden="true"></div>

            <div
                x-show="open"
                x-transition:enter="transition duration-200 ease-out"
                x-transition:enter-start="translate-y-3 opacity-0 sm:scale-95"
                x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                x-on:keydown.escape.window="open = false"
                class="relative max-h-[calc(100dvh-2rem-env(safe-area-inset-top)-env(safe-area-inset-bottom))] w-full max-w-md overflow-y-auto overscroll-contain rounded-2xl border border-white/10 bg-night-800 p-5 shadow-overlay sm:p-6"
            >
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-rose-400/20 bg-rose-400/10 text-rose-300">
                        <i data-lucide="triangle-alert" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold tracking-tight text-ink">{{ $title }}</h2>
                        <p class="mt-1 text-sm leading-relaxed text-muted">{{ $description }}</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" x-on:click="open = false" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 sm:w-auto">
                        {{ __('Batal') }}
                    </button>

                    <form method="POST" action="{{ $action }}" class="w-full sm:w-auto">
                        @csrf
                        @method($method)
                        <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-rose-600 hover:bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/10 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300 sm:w-auto">
                            <i data-lucide="{{ $icon }}" class="size-4"></i>
                            {{ $label }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
