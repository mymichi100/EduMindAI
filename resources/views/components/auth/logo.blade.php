@props(['href' => null])

<a
    href="{{ $href ?? url('/') }}"
    class="group inline-flex items-center gap-3 rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-4 focus-visible:ring-offset-night-950"
>
    <span class="grid size-11 place-items-center rounded-2xl bg-linear-to-br from-brand-400 via-brand-500 to-brand-700 shadow-lg shadow-brand-700/30 ring-1 ring-white/20 transition duration-300 group-hover:shadow-brand-500/40">
        <svg viewBox="0 0 24 24" fill="none" class="size-6 text-white" aria-hidden="true">
            <path
                d="M12 2.4c.72 4.62 3.26 6.9 7.6 7.6-4.34.7-6.88 2.98-7.6 7.6-.72-4.62-3.26-6.9-7.6-7.6 4.34-.7 6.88-2.98 7.6-7.6Z"
                fill="currentColor"
            />
            <circle cx="18.6" cy="17.9" r="2.1" fill="currentColor" opacity=".7" />
        </svg>
    </span>

    <span class="flex flex-col leading-none">
        <span class="text-lg font-semibold tracking-tight text-ink">{{ config('app.name') }}</span>
        <span class="mt-1 text-[0.65rem] font-medium uppercase tracking-[0.22em] text-muted">AI-Powered Learning Platform</span>
    </span>
</a>
