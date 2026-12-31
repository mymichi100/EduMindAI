@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'optional' => false,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $classes = 'w-full rounded-xl border bg-night-900/70 px-3.5 py-2.5 text-base text-ink outline-none transition duration-200 placeholder:text-muted/45 focus:ring-2 focus:ring-brand-500/30 lg:text-sm '
        .($hasError ? 'border-rose-400/60 focus:border-rose-400/60' : 'border-white/10 hover:border-white/20 focus:border-brand-400/60');
@endphp

<div>
    <label for="{{ $id }}" class="mb-1.5 flex items-center gap-1.5 text-[0.8rem] font-medium text-ink/80">
        {{ $label }}
        @if ($required)
            <span class="text-rose-300" aria-hidden="true">*</span>
        @endif
        @if ($optional)
            <span class="font-normal text-muted/60">({{ __('opsional') }})</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            rows="{{ $attributes->get('rows', 3) }}"
            @if ($required) required @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
            {{ $attributes->except(['id', 'rows'])->merge(['class' => $classes]) }}
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            @if ($required) required @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
            {{ $attributes->except('id')->merge(['class' => $classes]) }}
        >
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="mt-1.5 flex items-start gap-1.5 text-xs leading-relaxed text-rose-300">
            <i data-lucide="circle-alert" class="mt-px size-3.5 shrink-0"></i>
            <span>{{ $message }}</span>
        </p>
    @enderror

    @if ($hint)
        <p class="mt-1.5 text-xs leading-relaxed text-muted/70">{{ $hint }}</p>
    @endif
</div>
