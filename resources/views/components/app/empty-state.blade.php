@props(['icon' => 'sparkles', 'title', 'description'])

<div class="mt-5 flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-5 py-9 text-center">
    <span class="grid size-11 place-items-center rounded-2xl border border-white/10 bg-white/5 text-brand-200">
        <i data-lucide="{{ $icon }}" class="size-5"></i>
    </span>

    <p class="mt-3.5 text-sm font-medium text-ink">{{ $title }}</p>
    <p class="mt-1 max-w-xs text-xs leading-relaxed text-muted">{{ $description }}</p>
</div>
