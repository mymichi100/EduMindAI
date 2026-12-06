@props(['status', 'dot' => true])

@php
    $meta = \App\Support\WhatsApp\WhatsAppInboxData::statusMeta($status);

    $tones = [
        'sky' => 'border-sky-400/25 bg-sky-400/10 text-sky-200',
        'amber' => 'border-amber-400/25 bg-amber-400/10 text-amber-200',
        'brand' => 'border-brand-400/25 bg-brand-500/10 text-brand-200',
        'emerald' => 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200',
        'rose' => 'border-rose-400/25 bg-rose-400/10 text-rose-200',
    ];

    $dots = [
        'sky' => 'bg-sky-400',
        'amber' => 'bg-amber-400',
        'brand' => 'bg-brand-300',
        'emerald' => 'bg-emerald-400',
        'rose' => 'bg-rose-400',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.08em] '.($tones[$meta['tone']] ?? $tones['brand'])]) }} title="{{ $meta['description'] }}">
    @if ($dot)
        <span aria-hidden="true" class="size-1.5 rounded-full {{ $dots[$meta['tone']] ?? $dots['brand'] }}"></span>
    @endif
    {{ $meta['label'] }}
</span>
