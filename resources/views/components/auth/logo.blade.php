@props(['href' => null, 'size' => 'md', 'tagline' => false])

@php
    $heights = [
        'sm' => 'h-12 lg:h-14',
        'md' => 'h-20',
        'lg' => 'h-24',
    ];
    $height = $heights[$size] ?? $heights['md'];
    $isCompact = $size === 'sm';
    $dividerHeight = $isCompact ? 'h-8' : 'h-10 sm:h-14';
    $taglineText = $isCompact ? 'text-[0.65rem] lg:text-[0.7rem]' : 'text-xs sm:text-sm';
@endphp

<a
    href="{{ $href ?? url('/') }}"
    aria-label="{{ config('app.name') }}"
    {{ $attributes->merge(['class' => 'group inline-flex items-center gap-3 rounded-2xl outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-4 focus-visible:ring-offset-night-950']) }}
>
    <img
        src="{{ asset('images/edumindai-logo.png') }}"
        alt="Logo {{ config('app.name') }}"
        width="1536"
        height="1024"
        class="{{ $height }} w-auto max-w-full shrink-0 object-contain drop-shadow-[0_8px_24px_rgba(124,58,237,0.35)] transition duration-300 group-hover:drop-shadow-[0_10px_30px_rgba(139,92,246,0.45)]"
    >

    @if ($tagline)
        <span
            aria-hidden="true"
            class="{{ $dividerHeight }} w-px shrink-0 bg-linear-to-b from-transparent via-white/25 to-transparent"
        ></span>

        <span class="flex min-w-0 flex-col gap-0.5 text-left leading-tight">
            <span class="{{ $taglineText }} font-medium text-ink/85">{{ __('Belajar Lebih Cerdas,') }}</span>
            <span class="{{ $taglineText }} font-semibold text-ink">
                {{ __('Bersama') }}
                <span class="bg-linear-to-r from-sky-300 via-brand-300 to-fuchsia-300 bg-clip-text text-transparent">{{ __('Mindy!') }}</span>
            </span>
        </span>
    @endif
</a>
