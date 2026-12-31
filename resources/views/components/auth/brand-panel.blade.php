<aside class="relative hidden overflow-hidden border-r border-white/[0.06] bg-night-900 lg:flex lg:w-[44%] lg:flex-col xl:w-[46%]">

    <div class="relative z-10 px-10 pt-9 xl:px-14">
        <x-auth.logo size="sm" :tagline="false" />
    </div>

    <div class="relative z-10 flex flex-1 flex-col justify-center px-10 py-10 xl:px-14">
        <div class="max-w-lg">
            <h2 class="font-display text-4xl leading-[1.08] text-ink xl:text-[3.2rem]">
                {{ __('Belajar Lebih Cerdas,') }}<br>{{ __('Raih Masa Depan Lebih Baik.') }}
            </h2>

            <p class="mt-5 max-w-md text-[0.95rem] leading-relaxed text-muted">
                {{ __('Temukan pengalaman belajar yang lebih personal bersama kecerdasan buatan. Pahami materi, eksplorasi pengetahuan, dan kembangkan potensimu tanpa batas.') }}
            </p>

            <ul class="mt-10 space-y-5 border-t border-white/10 pt-8">
                <li class="flex items-start gap-3.5">
                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-300">
                        <i data-lucide="sparkles" class="size-4"></i>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-ink">{{ __('Tanya materi dengan bahasamu sendiri') }}</span>
                        <span class="mt-0.5 block text-sm leading-relaxed text-muted">{{ __('Mindy menjelaskan ulang konsep yang sulit sampai kamu benar-benar paham.') }}</span>
                    </span>
                </li>
                <li class="flex items-start gap-3.5">
                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-300">
                        <i data-lucide="notebook-pen" class="size-4"></i>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-ink">{{ __('Rangkum pelajaran panjang') }}</span>
                        <span class="mt-0.5 block text-sm leading-relaxed text-muted">{{ __('Ambil poin penting dari materi agar lebih cepat dipahami dan diingat kembali.') }}</span>
                    </span>
                </li>
                <li class="flex items-start gap-3.5">
                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-300">
                        <i data-lucide="chart-column" class="size-4"></i>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-ink">{{ __('Latih soal dan pantau perkembangan') }}</span>
                        <span class="mt-0.5 block text-sm leading-relaxed text-muted">{{ __('Kerjakan latihan, lihat nilainya, lalu ketahui materi yang perlu diulang.') }}</span>
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <div class="relative z-10 flex items-center gap-4 border-t border-white/10 px-10 py-5 text-xs text-muted/80 xl:px-14">
        <span class="inline-flex items-center gap-2">
            <i data-lucide="shield-check" class="size-3.5 text-brand-300"></i>
            {{ __('Akun dilindungi dengan aman') }}
        </span>
        <span aria-hidden="true" class="size-1 rounded-full bg-muted/40"></span>
        <span>{{ __('Didukung Artificial Intelligence') }}</span>
    </div>
</aside>
