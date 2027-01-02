@props([
    'series' => [],
    'unit' => '',
    'tone' => 'brand',
    'max' => null,
    'id' => 'stats-chart',
    'ariaLabel' => 'Grafik statistik',
    'empty' => 'Belum ada data pada rentang ini.',
])

@php
    $values = array_map(fn (array $point): int => (int) ($point['value'] ?? 0), $series);
    $count = count($values);
    $peak = $values === [] ? 0 : max($values);
    $hasValues = array_sum($values) > 0;
    $scaleMax = max(1, $max !== null ? (int) $max : $peak);
    $labelStep = max(1, (int) ceil($count / 7));

    $palettes = [
        'brand' => ['bar' => 'from-brand-600/85 to-brand-300', 'text' => 'text-brand-200'],
        'sky' => ['bar' => 'from-sky-500/85 to-sky-300', 'text' => 'text-sky-300'],
        'emerald' => ['bar' => 'from-emerald-500/85 to-emerald-300', 'text' => 'text-emerald-300'],
        'amber' => ['bar' => 'from-amber-500/85 to-amber-300', 'text' => 'text-amber-200'],
    ];

    $palette = $palettes[$tone] ?? $palettes['brand'];
@endphp

@if ($series === [] || ! $hasValues)
    <div class="mt-5 rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-10 text-center text-xs leading-relaxed text-muted">
        {{ $empty }}
    </div>
@else
    <div id="{{ $id }}" class="mt-5">
        <div class="flex items-center justify-between text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
            <span>0</span>
            <span>Maks {{ number_format($scaleMax, 0, ',', '.') }} {{ $unit }}</span>
        </div>

        <div class="relative mt-2 h-48 sm:h-56" role="img" aria-label="{{ $ariaLabel }}">
            @foreach ([0, 25, 50, 75, 100] as $offset)
                <div aria-hidden="true" class="absolute inset-x-0 border-t border-dashed border-white/10" style="top: {{ $offset }}%;"></div>
            @endforeach

            <div class="relative flex h-full items-end gap-1 sm:gap-1.5">
                @foreach ($series as $point)
                    @php
                        $value = (int) ($point['value'] ?? 0);
                        $height = $value > 0 ? max(3, (int) round($value / $scaleMax * 100)) : 0;
                    @endphp

                    <div class="group relative flex h-full min-w-0 flex-1 items-end justify-center">
                        <div class="pointer-events-none absolute bottom-full left-1/2 z-20 mb-2 hidden w-max max-w-44 -translate-x-1/2 rounded-lg border border-white/10 bg-night-900 px-2.5 py-1.5 text-left text-[0.65rem] shadow-xl group-hover:block">
                            <p class="font-medium text-ink">{{ $point['title'] ?? $point['label'] }}</p>
                            <p class="mt-0.5 text-muted">
                                {{ number_format($value, 0, ',', '.') }} {{ $unit }}@if (! empty($point['meta'])) · {{ $point['meta'] }}@endif
                            </p>
                        </div>

                        <div
                            class="w-full max-w-10 rounded-t-md bg-linear-to-t {{ $palette['bar'] }} transition duration-300 group-hover:brightness-110"
                            style="height: {{ $height }}%;"
                        ></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-2 flex gap-1 sm:gap-1.5">
            @foreach ($series as $index => $point)
                <span class="min-w-0 flex-1 truncate text-center text-[0.6rem] font-medium text-muted/60">
                    {{ $index % $labelStep === 0 || $index === $count - 1 ? $point['label'] : '' }}
                </span>
            @endforeach
        </div>

        <p class="sr-only">
            @foreach ($series as $point)
                {{ $point['label'] }}: {{ number_format((int) $point['value'], 0, ',', '.') }} {{ $unit }}.
            @endforeach
        </p>
    </div>
@endif
