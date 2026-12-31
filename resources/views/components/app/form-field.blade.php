@props(['label', 'for', 'hint' => null, 'optional' => false])

<div class="space-y-1.5">
    <label for="{{ $for }}" class="flex items-center gap-1.5 text-[0.8rem] font-medium text-ink/80">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-muted/60">({{ __('opsional') }})</span>
        @endif
    </label>

    {{ $slot }}

    @if ($hint)
        <p class="text-xs leading-relaxed text-muted/70">{{ $hint }}</p>
    @endif
</div>
