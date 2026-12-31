@props(['href' => null, 'size' => 'md', 'tagline' => false])

@php
    $heights = [
        'sm' => 'h-10 lg:h-11',
        'md' => 'h-16',
        'lg' => 'h-20',
    ];
    $height = $heights[$size] ?? $heights['md'];
    $isCompact = $size === 'sm';
    $dividerHeight = $isCompact ? 'h-7' : 'h-9 sm:h-12';
    $taglineText = $isCompact ? 'text-[0.7rem] lg:text-[0.75rem]' : 'text-xs sm:text-sm';
@endphp

<a
    href="{{ $href ?? url('/') }}"
    aria-label="{{ config('app.name') }}"
    {{ $attributes->merge(['class' => 'group inline-flex items-center gap-3 rounded-xl outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-4 focus-visible:ring-offset-night-950']) }}
>
    <img
        src="{{ asset('images/edumindai-logo.png') }}"
        alt="Logo {{ config('app.name') }}"
        width="1536"
        height="1024"
        class="{{ $height }} w-auto max-w-full shrink-0 object-contain"
    >

    @if ($tagline)
        <span
            aria-hidden="true"
            class="{{ $dividerHeight }} w-px shrink-0 bg-white/15"
        ></span>

        <span class="flex min-w-0 flex-col gap-0.5 text-left leading-tight">
            <span class="{{ $taglineText }} font-medium text-ink/80">{{ __('Belajar Lebih Cerdas,') }}</span>
            <span class="{{ $taglineText }} font-semibold text-ink">
                {{ __('Bersama') }}
                <span class="text-brand-300">{{ __('Mindy!') }}</span>
            </span>
        </span>
    @endif
</a>
