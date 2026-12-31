@props([
    'name',
    'label',
    'type' => 'text',
    'icon' => null,
    'value' => null,
])

@php
    $hasError = $errors->has($name);
@endphp

<div class="space-y-2">
    <label for="{{ $name }}" class="block text-[0.8rem] font-medium text-ink/85">
        {{ $label }}
    </label>

    <div class="relative">
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-muted/80">
                <i data-lucide="{{ $icon }}" class="size-[1.05rem]"></i>
            </span>
        @endif

        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes->merge([
                'class' => 'w-full rounded-xl border bg-night-950/70 py-3 text-base text-ink outline-none transition duration-200 placeholder:text-muted/45 focus:ring-2 lg:text-sm'
                    .($icon ? ' pl-11 pr-4' : ' px-4')
                    .($hasError
                        ? ' border-rose-400/60 focus:border-rose-400 focus:ring-rose-400/25'
                        : ' border-white/10 hover:border-white/20 focus:border-brand-400/70 focus:ring-brand-500/30'),
            ]) }}
        >
    </div>

    @error($name)
        <p id="{{ $name }}-error" class="flex items-start gap-1.5 text-xs leading-relaxed text-rose-300">
            <i data-lucide="circle-alert" class="mt-px size-3.5 shrink-0"></i>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
