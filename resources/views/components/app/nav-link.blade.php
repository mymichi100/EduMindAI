@props(['icon', 'label', 'href' => null, 'active' => false])

@php
    $base = 'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition duration-200 outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60';
    $state = $active
        ? 'bg-linear-to-r from-brand-500/25 via-brand-500/10 to-transparent text-ink ring-1 ring-brand-400/20'
        : 'text-muted hover:bg-white/5 hover:text-ink focus-visible:bg-white/5 focus-visible:text-ink';
    $iconState = $active ? 'text-brand-300' : 'text-muted/80 group-hover:text-brand-300';
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($active) aria-current="page" @endif {{ $attributes->merge(['class' => $base.' '.$state]) }}>
        @if ($active)
            <span aria-hidden="true" class="absolute inset-y-2 left-0 w-0.5 rounded-full bg-brand-300"></span>
        @endif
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
        <span class="ml-auto shrink-0 rounded-full border border-white/10 px-1.5 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted/50 opacity-0 transition group-hover:opacity-100">
            {{ __('Soon') }}
        </span>
    </button>
@endif
