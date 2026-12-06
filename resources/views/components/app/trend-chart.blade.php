@props(['series' => [], 'unit' => 'menit', 'tone' => 'brand', 'id' => 'trend', 'ariaLabel' => 'Grafik tren'])

@php
    $values = array_map(fn (array $point): int => (int) ($point['value'] ?? 0), $series);
    $count = count($values);
    $max = $values === [] ? 1 : max(1, max($values));

    $tones = [
        'brand' => ['line' => '#a78bfa', 'from' => 'rgba(167,139,250,0.35)', 'dot' => '#c4b5fd'],
        'emerald' => ['line' => '#34d399', 'from' => 'rgba(52,211,153,0.30)', 'dot' => '#6ee7b7'],
        'sky' => ['line' => '#38bdf8', 'from' => 'rgba(56,189,248,0.30)', 'dot' => '#7dd3fc'],
        'amber' => ['line' => '#fbbf24', 'from' => 'rgba(251,191,36,0.28)', 'dot' => '#fcd34d'],
    ];

    $palette = $tones[$tone] ?? $tones['brand'];

    $coords = [];
    $linePoints = [];

    foreach ($values as $index => $value) {
        $x = $count > 1 ? ($index / ($count - 1)) * 100 : 50;
        $y = 92 - ($value / $max) * 82;

        $coords[] = ['x' => round($x, 2), 'y' => round($y, 2)];
        $linePoints[] = round($x, 2).','.round($y, 2);
    }

    $areaPath = '';
    $lastPoint = null;

    if ($count > 0) {
        $areaPath = 'M '.$coords[0]['x'].',92 L '.implode(' L ', $linePoints).' L '.$coords[$count - 1]['x'].',92 Z';
        $lastPoint = $coords[$count - 1];
    }

    $labelStep = max(1, (int) ceil($count / 7));
@endphp

@if ($count === 0)
    <p class="mt-4 rounded-xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-8 text-center text-xs text-muted">
        {{ __('Belum ada data untuk ditampilkan pada periode ini.') }}
    </p>
@else
    <div>
        <div class="relative">
            <span class="pointer-events-none absolute right-0 top-0 z-10 rounded-md bg-night-900/70 px-1.5 py-0.5 text-[0.6rem] font-medium text-muted/70">
                Maks {{ number_format($max, 0, ',', '.') }} {{ $unit }}
            </span>

            <svg
                viewBox="0 0 100 100"
                preserveAspectRatio="none"
                role="img"
                aria-label="{{ $ariaLabel }}"
                class="h-40 w-full sm:h-52"
            >
                <defs>
                    <linearGradient id="{{ $id }}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="{{ $palette['line'] }}" stop-opacity="0.35" />
                        <stop offset="100%" stop-color="{{ $palette['line'] }}" stop-opacity="0" />
                    </linearGradient>
                </defs>

                @foreach ([92, 64.5, 37, 9.5] as $gridY)
                    <line
                        x1="0"
                        y1="{{ $gridY }}"
                        x2="100"
                        y2="{{ $gridY }}"
                        stroke="rgba(148,163,184,0.12)"
                        stroke-width="1"
                        stroke-dasharray="4 6"
                        vector-effect="non-scaling-stroke"
                    />
                @endforeach

                <path d="{{ $areaPath }}" fill="url(#{{ $id }})" />

                <polyline
                    points="{{ implode(' ', $linePoints) }}"
                    fill="none"
                    stroke="{{ $palette['line'] }}"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    vector-effect="non-scaling-stroke"
                />

                @foreach ($coords as $index => $coord)
                    <rect
                        x="{{ max(0, $coord['x'] - 100 / max(1, $count - 1) / 2) }}"
                        y="0"
                        width="{{ $count > 1 ? 100 / ($count - 1) : 100 }}"
                        height="100"
                        fill="transparent"
                        class="hover:fill-white/5"
                    >
                        <title>{{ $series[$index]['title'] ?? $series[$index]['label'] }}: {{ number_format((int) $series[$index]['value'], 0, ',', '.') }} {{ $unit }}</title>
                    </rect>
                @endforeach
            </svg>

            @if ($lastPoint)
                <span
                    aria-hidden="true"
                    class="pointer-events-none absolute size-2 -translate-x-1/2 -translate-y-1/2 rounded-full ring-2 ring-night-950"
                    style="left: {{ $lastPoint['x'] }}%; top: {{ $lastPoint['y'] }}%; background-color: {{ $palette['dot'] }};"
                ></span>
            @endif
        </div>

        <div class="mt-3 flex justify-between gap-2 overflow-hidden text-[0.62rem] font-medium uppercase tracking-[0.06em] text-muted/60">
            @foreach ($series as $index => $point)
                @if ($index % $labelStep === 0 || $index === $count - 1)
                    <span class="truncate">{{ $point['label'] }}</span>
                @endif
            @endforeach
        </div>
    </div>
@endif
