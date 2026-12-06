@props(['name', 'photo' => null, 'size' => 'size-11'])

@php
    $initial = mb_strtoupper(mb_substr((string) $name, 0, 1));
@endphp

<span {{ $attributes->merge(['class' => "grid {$size} shrink-0 place-items-center overflow-hidden rounded-full bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 text-sm font-semibold text-white ring-1 ring-white/20"]) }}>
    <span aria-hidden="true">{{ $initial }}</span>

    @if ($photo)
        <img src="{{ $photo }}" alt="{{ __('Foto profil :name', ['name' => $name]) }}" class="size-full object-cover" loading="lazy" onerror="this.remove()">
    @endif

    <span class="sr-only">{{ $name }}</span>
</span>
