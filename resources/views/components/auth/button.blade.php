@props(['type' => 'submit'])

<button
    type="{{ $type }}"
    x-bind:disabled="submitting"
    x-bind:aria-busy="submitting"
    {{ $attributes->merge([
        'class' => 'group relative flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white outline-none transition duration-200 hover:bg-brand-500 active:bg-brand-700 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900 disabled:cursor-wait disabled:opacity-80',
    ]) }}
>
    <svg x-show="submitting" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.4 0 0 5.4 0 12h4Z" />
    </svg>

    <span>{{ $slot }}</span>

    <i data-lucide="arrow-right" x-show="! submitting" class="size-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
</button>
