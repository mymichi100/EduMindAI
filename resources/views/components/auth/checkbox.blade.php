@props(['name', 'id' => null])

@php
    $id ??= $name;
    $hasError = $errors->has($name);
@endphp

<div class="space-y-2">
    <label for="{{ $id }}" class="group flex cursor-pointer items-start gap-3 text-sm leading-relaxed text-muted">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="checkbox"
            @checked(old($name))
            @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
            {{ $attributes->merge(['class' => 'peer sr-only']) }}
        >

        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-md border bg-night-950/60 transition duration-200 group-hover:border-white/30 peer-checked:border-brand-400 peer-checked:bg-linear-to-br peer-checked:from-brand-500 peer-checked:to-brand-700 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400/60 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-night-900 peer-checked:[&>svg]:opacity-100 {{ $hasError ? 'border-rose-400/70' : 'border-white/15' }}">
            <svg class="size-3.5 text-white opacity-0 transition duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5 12 5 5L20 7" />
            </svg>
        </span>

        <span>{{ $slot }}</span>
    </label>

    @error($name)
        <p
            id="{{ $id }}-error"
            class="flex items-start gap-1.5 rounded-lg border border-rose-400/25 bg-rose-400/10 py-2 pl-2 pr-3 text-xs leading-relaxed text-rose-200"
        >
            <i data-lucide="circle-alert" class="mt-px size-3.5 shrink-0"></i>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
