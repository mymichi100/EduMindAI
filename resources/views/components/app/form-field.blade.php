@props(['label', 'for', 'hint' => null, 'optional' => false])

<div class="space-y-1.5">
    <label for="{{ $for }}" class="flex items-center gap-1.5 text-xs font-medium text-muted">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-muted/50">(opsional)</span>
        @endif
    </label>

    {{ $slot }}

    @if ($hint)
        <p class="text-[0.7rem] leading-relaxed text-muted/60">{{ $hint }}</p>
    @endif
</div>
