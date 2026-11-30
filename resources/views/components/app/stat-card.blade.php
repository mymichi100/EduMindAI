@props(['label', 'value', 'icon', 'unit' => null, 'hint' => null, 'tone' => 'brand', 'badge' => 'Placeholder', 'hintIcon' => 'trending-up'])

@php
    $tones = [
        'brand' => ['tile' => 'bg-brand-500/15 text-brand-200 ring-brand-400/20', 'glow' => 'bg-brand-500/15'],
        'sky' => ['tile' => 'bg-sky-400/10 text-sky-300 ring-sky-400/20', 'glow' => 'bg-sky-400/10'],
        'amber' => ['tile' => 'bg-amber-400/10 text-amber-300 ring-amber-400/20', 'glow' => 'bg-amber-400/10'],
        'emerald' => ['tile' => 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/20', 'glow' => 'bg-emerald-400/10'],
        'rose' => ['tile' => 'bg-rose-400/10 text-rose-300 ring-rose-400/20', 'glow' => 'bg-rose-400/10'],
    ];

    $tone = $tones[$tone] ?? $tones['brand'];
@endphp

<article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl transition duration-300 hover:border-white/20">
    <div aria-hidden="true" class="pointer-events-none absolute -right-10 -top-10 size-24 rounded-full blur-2xl transition duration-500 group-hover:scale-125 {{ $tone['glow'] }}"></div>

    <div class="relative flex items-start justify-between gap-3">
        <span class="grid size-11 place-items-center rounded-xl ring-1 {{ $tone['tile'] }}">
            <i data-lucide="{{ $icon }}" class="size-5"></i>
        </span>

        @if ($badge)
            <span class="rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted/70">
                {{ $badge }}
            </span>
        @endif
    </div>

    <div class="relative mt-4">
        <p class="text-xs font-medium uppercase tracking-[0.14em] text-muted">{{ $label }}</p>

        <p class="mt-1 text-2xl font-semibold tracking-tight text-ink">
            {{ $value }}@if ($unit)<span class="ml-1 text-sm font-medium text-muted">{{ $unit }}</span>@endif
        </p>

        @if ($hint)
            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-muted/80">
                <i data-lucide="{{ $hintIcon }}" class="size-3.5 shrink-0 text-current"></i>
                <span>{{ $hint }}</span>
            </p>
        @endif
    </div>
</article>
