<aside class="relative hidden overflow-hidden border-r border-white/5 bg-night-900 lg:flex lg:w-[45%] lg:flex-col lg:justify-between xl:w-[48%]">
    <div aria-hidden="true" class="absolute inset-0">
        <div class="absolute inset-0 bg-linear-to-br from-brand-700/40 via-night-900 to-night-950"></div>
        <div class="absolute -left-32 top-[-12%] size-[32rem] animate-float rounded-full bg-brand-500/25 blur-[110px]"></div>
        <div class="absolute -right-24 bottom-[-12%] size-[28rem] animate-float-reverse rounded-full bg-brand-400/15 blur-[110px]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(148,163,184,0.06)_1px,transparent_1px),linear-gradient(to_bottom,rgba(148,163,184,0.06)_1px,transparent_1px)] bg-[size:56px_56px] [mask-image:radial-gradient(ellipse_at_center,black_20%,transparent_75%)]"></div>
        <svg class="absolute -bottom-32 -right-32 size-[32rem] text-brand-300/10" viewBox="0 0 400 400" fill="none">
            <circle cx="200" cy="200" r="90" stroke="currentColor" stroke-width="1" />
            <circle cx="200" cy="200" r="135" stroke="currentColor" stroke-width="1" stroke-dasharray="4 8" />
            <circle cx="200" cy="200" r="180" stroke="currentColor" stroke-width="1" />
        </svg>
    </div>

    <div class="relative z-10 px-10 pt-8 xl:px-14">
        <x-auth.logo size="lg" :tagline="true" />
    </div>

    <div class="relative z-10 flex flex-1 flex-col justify-center gap-10 px-10 py-10 xl:px-14">
        <div class="max-w-md space-y-5">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[0.68rem] font-semibold uppercase tracking-[0.18em] text-brand-200">
                <i data-lucide="sparkles" class="size-3.5"></i>
                {{ __('Pembelajaran Cerdas Berbasis AI') }}
            </span>

            <h2 class="text-3xl font-semibold leading-[1.15] tracking-tight text-white xl:text-[2.6rem]">
                {{ __('Belajar Lebih Cerdas,') }}<br>{{ __('Raih Masa Depan Lebih Baik.') }}
            </h2>

            <p class="max-w-sm text-sm leading-relaxed text-brand-100/70">
                {{ __('Temukan pengalaman belajar yang lebih personal bersama kecerdasan buatan. Pahami materi, eksplorasi pengetahuan, dan kembangkan potensimu tanpa batas.') }}
            </p>
        </div>

        <div class="relative mx-auto aspect-square w-full max-w-[19rem] select-none">
            <div class="absolute inset-0 rounded-full bg-brand-500/10 blur-2xl"></div>
            <div class="absolute inset-6 rounded-full border border-white/10"></div>
            <div class="absolute inset-14 rounded-full border border-dashed border-white/15"></div>

            <div class="absolute left-1/2 top-1/2 grid size-20 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-3xl border border-white/15 bg-white/[0.08] shadow-2xl shadow-black/40 backdrop-blur-xl">
                <svg viewBox="0 0 24 24" fill="none" class="size-9 text-white/90" aria-hidden="true">
                    <path
                        d="M12 2.4c.72 4.62 3.26 6.9 7.6 7.6-4.34.7-6.88 2.98-7.6 7.6-.72-4.62-3.26-6.9-7.6-7.6 4.34-.7 6.88-2.98 7.6-7.6Z"
                        fill="currentColor"
                    />
                </svg>
            </div>

            <span class="absolute left-[12%] top-[18%] grid size-9 place-items-center rounded-xl border border-white/10 bg-white/[0.07] text-brand-200 backdrop-blur-md">
                <i data-lucide="shield-check" class="size-4"></i>
            </span>
            <span class="absolute bottom-[16%] right-[14%] grid size-9 place-items-center rounded-xl border border-white/10 bg-white/[0.07] text-brand-200 backdrop-blur-md">
                <i data-lucide="check" class="size-4"></i>
            </span>
            <span class="absolute right-[10%] top-[26%] size-2 rounded-full bg-brand-300/70 shadow-[0_0_18px_4px_rgba(167,139,250,0.4)]"></span>
            <span class="absolute bottom-[30%] left-[16%] size-1.5 rounded-full bg-brand-200/60"></span>

            <div class="absolute -left-1 top-[46%] flex items-center gap-2 rounded-full border border-white/10 bg-night-950/60 px-3 py-1.5 text-[0.68rem] font-medium text-white/80 shadow-lg backdrop-blur-md">
                <span class="size-1.5 rounded-full bg-emerald-400"></span>
                {{ __('AI Siap Membantu') }}
            </div>
        </div>
    </div>

    <div class="relative z-10 px-10 pb-10 xl:px-14">
        <div class="flex flex-wrap items-center gap-4 text-xs text-brand-100/60">
            <span class="inline-flex items-center gap-2">
                <i data-lucide="shield-check" class="size-4 text-brand-300"></i>
                {{ __('Pembelajaran Personal') }}
            </span>
            <span class="h-4 w-px bg-white/10"></span>
            <span class="inline-flex items-center gap-2">
                <i data-lucide="check" class="size-4 text-brand-300"></i>
                {{ __('Didukung Artificial Intelligence') }}
            </span>
        </div>
    </div>
</aside>
