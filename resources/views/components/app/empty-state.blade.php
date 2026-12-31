@props(['icon' => 'sparkles', 'title', 'description'])

<div {{ $attributes->merge(['class' => 'mt-5 flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-5 py-10 text-center']) }}>
    <span class="grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-300">
        <i data-lucide="{{ $icon }}" class="size-5"></i>
    </span>

    <p class="mt-4 text-sm font-semibold text-ink">{{ $title }}</p>
    <p class="mt-1 max-w-sm text-sm leading-relaxed text-muted">{{ $description }}</p>

    @if (isset($slot) && trim($slot->toHtml()) !== '')
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
