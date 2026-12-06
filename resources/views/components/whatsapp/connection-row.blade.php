@props(['icon' => 'circle-dot', 'label', 'value', 'state' => 'off', 'hint' => null])

@php
    $states = [
        'ok' => ['tile' => 'border-emerald-400/25 bg-emerald-400/10 text-emerald-300', 'value' => 'text-emerald-200', 'dot' => 'bg-emerald-400'],
        'warn' => ['tile' => 'border-amber-400/25 bg-amber-400/10 text-amber-300', 'value' => 'text-amber-200', 'dot' => 'bg-amber-400'],
        'off' => ['tile' => 'border-white/10 bg-white/5 text-muted', 'value' => 'text-muted', 'dot' => 'bg-slate-400'],
    ];

    $tone = $states[$state] ?? $states['off'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl border border-white/5 bg-white/[0.02] px-3.5 py-3']) }}>
    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-xl border {{ $tone['tile'] }}">
        <i data-lucide="{{ $icon }}" class="size-4"></i>
    </span>

    <div class="min-w-0 flex-1">
        <p class="text-sm font-medium text-ink">{{ $label }}</p>

        <p class="mt-0.5 flex items-center gap-1.5 text-xs font-semibold {{ $tone['value'] }}">
            <span aria-hidden="true" class="size-1.5 rounded-full {{ $tone['dot'] }}"></span>
            {{ $value }}
        </p>

        @if ($hint)
            <p class="mt-1 text-[0.68rem] leading-relaxed text-muted/70">{{ $hint }}</p>
        @endif
    </div>
</div>
