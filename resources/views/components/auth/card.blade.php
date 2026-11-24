<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-6 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-8']) }}>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-12 top-0 h-px bg-linear-to-r from-transparent via-brand-400/70 to-transparent"></div>

    {{ $slot }}
</div>
