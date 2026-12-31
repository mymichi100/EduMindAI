@props(['icon', 'label', 'href' => null, 'active' => false])

@php
    $base = 'group relative flex min-h-11 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium outline-none transition duration-200 focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $state = $active
        ? 'bg-brand-500/12 text-ink ring-1 ring-inset ring-brand-400/25'
        : 'text-muted hover:bg-white/5 hover:text-ink focus-visible:bg-white/5 focus-visible:text-ink';
    $iconState = $active ? 'text-brand-300' : 'text-muted/70 group-hover:text-brand-300';
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($active) aria-current="page" @endif {{ $attributes->merge(['class' => $base.' '.$state]) }}>
        <i data-lucide="{{ $icon }}" class="size-[1.1rem] shrink-0 transition {{ $iconState }}"></i>
        <span class="truncate">{{ $label }}</span>
    </a>
@else
    <button
        type="button"
        x-on:click="$dispatch('toast', { message: __t('Fitur sedang dalam pengembangan') })"
        {{ $attributes->merge(['class' => $base.' '.$state.' w-full text-left']) }}
    >
        <i data-lucide="{{ $icon }}" class="size-[1.1rem] shrink-0 transition {{ $iconState }}"></i>
        <span class="truncate">{{ $label }}</span>
        <span class="ml-auto shrink-0 rounded-full border border-white/10 px-1.5 py-0.5 text-[0.7rem] font-medium text-muted/70">
            {{ __('Soon') }}
        </span>
    </button>
@endif
