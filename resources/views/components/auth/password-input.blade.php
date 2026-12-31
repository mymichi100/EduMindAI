@props([
    'name',
    'label',
    'icon' => 'lock',
    'autocomplete' => 'current-password',
])

@php
    $hasError = $errors->has($name);
@endphp

<div class="space-y-2">
    <div class="flex items-center justify-between gap-3">
        <label for="{{ $name }}" class="block text-[0.8rem] font-medium text-ink/85">
            {{ $label }}
        </label>

        {{ $aside ?? '' }}
    </div>

    <div class="relative">
        <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-muted/80">
            <i data-lucide="{{ $icon }}" class="size-[1.05rem]"></i>
        </span>

        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="password"
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes->merge([
                'class' => 'w-full rounded-xl border bg-night-950/70 py-3 pl-11 pr-12 text-base text-ink outline-none transition duration-200 placeholder:text-muted/45 focus:ring-2 lg:text-sm'
                    .($hasError
                        ? ' border-rose-400/60 focus:border-rose-400 focus:ring-rose-400/25'
                        : ' border-white/10 hover:border-white/20 focus:border-brand-400/70 focus:ring-brand-500/30'),
            ]) }}
        >

        <button
            type="button"
            x-data="{ visible: false }"
            x-on:click="visible = ! visible; $el.parentElement.querySelector('input').type = visible ? 'text' : 'password'"
            x-bind:aria-label="visible ? __t('Sembunyikan password') : __t('Tampilkan password')"
            x-bind:aria-pressed="visible"
            class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-xl text-muted transition hover:text-ink focus:outline-none focus-visible:text-ink focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand-400/60"
        >
            <span x-show="! visible">
                <i data-lucide="eye" class="size-[1.05rem]"></i>
            </span>
            <span x-show="visible" x-cloak>
                <i data-lucide="eye-off" class="size-[1.05rem]"></i>
            </span>
        </button>
    </div>

    @error($name)
        <p id="{{ $name }}-error" class="flex items-start gap-1.5 text-xs leading-relaxed text-rose-300">
            <i data-lucide="circle-alert" class="mt-px size-3.5 shrink-0"></i>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
