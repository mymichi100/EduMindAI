@props(['label', 'value', 'icon', 'unit' => null, 'hint' => null, 'tone' => 'brand', 'badge' => null, 'hintIcon' => 'trending-up'])

@php
    $tones = [
        'brand' => ['tile' => 'bg-brand-500/12 text-brand-300 ring-brand-400/20'],
        'sky' => ['tile' => 'bg-sky-400/10 text-sky-300 ring-sky-400/20'],
        'amber' => ['tile' => 'bg-amber-400/10 text-amber-300 ring-amber-400/20'],
        'emerald' => ['tile' => 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/20'],
        'rose' => ['tile' => 'bg-rose-400/10 text-rose-300 ring-rose-400/20'],
    ];

    $tone = $tones[$tone] ?? $tones['brand'];
@endphp

<article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-night-800/80 p-5 shadow-panel transition duration-200 hover:border-white/20">
    <div class="flex items-start justify-between gap-3">
        <span class="grid size-10 place-items-center rounded-xl ring-1 {{ $tone['tile'] }}">
            <i data-lucide="{{ $icon }}" class="size-[1.15rem]"></i>
        </span>

        @if ($badge)
            <span class="rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.7rem] font-medium uppercase tracking-[0.08em] text-muted">
                {{ $badge }}
            </span>
        @endif
    </div>

    <div class="mt-4">
        <p class="text-xs font-medium text-muted">{{ $label }}</p>

        <p class="mt-1 text-[1.65rem] font-semibold leading-tight tracking-tight text-ink tabular-nums">
            {{ $value }}@if ($unit)<span class="ml-1 text-sm font-medium text-muted">{{ $unit }}</span>@endif
        </p>

        @if ($hint)
            <p class="mt-1.5 flex items-start gap-1.5 text-xs leading-relaxed text-muted/80">
                <i data-lucide="{{ $hintIcon }}" class="mt-0.5 size-3.5 shrink-0 text-current"></i>
                <span>{{ $hint }}</span>
            </p>
        @endif
    </div>
</article>
