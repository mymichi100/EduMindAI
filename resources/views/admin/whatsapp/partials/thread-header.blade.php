@props(['selected'])

@php
    $digits = preg_replace('/\D+/', '', (string) $selected['contact']['wa_id']);
    $phone = strlen($digits) > 8
        ? '+'.substr($digits, 0, 2).' '.substr($digits, 2, 3).'-'.substr($digits, 5, 4).'-'.substr($digits, 9)
        : '+'.$digits;

    $windowOpen = $selected['window_expires_at'] === null || $selected['window_expires_at']->isFuture();
@endphp

<div class="space-y-2.5">
    <div class="flex items-start gap-3">
        <a href="{{ route('admin.whatsapp.inbox') }}" class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink lg:hidden" aria-label="Kembali ke inbox">
            <i data-lucide="arrow-left" class="size-4"></i>
        </a>

        <x-whatsapp.avatar :name="$selected['contact']['name']" :photo="$selected['contact']['photo']" size="size-11" />

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <h3 class="truncate text-sm font-semibold text-ink sm:text-base">{{ $selected['contact']['name'] }}</h3>
                <x-whatsapp.status-badge :status="$selected['status']" />
            </div>
            <p class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                <span class="inline-flex items-center gap-1">
                    <i data-lucide="phone" class="size-3"></i>
                    {{ $phone }}
                </span>
                <span aria-hidden="true">·</span>
                <span>Percakapan #{{ $selected['id'] }}</span>
            </p>
        </div>

        <div class="hidden shrink-0 text-right sm:block">
            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.1em] text-muted/60">Penanganan</p>
            <p class="mt-0.5 text-xs font-medium text-ink">{{ $selected['assigned'] ? $selected['assigned'].' (admin)' : 'Asisten AI' }}</p>
            <p class="mt-0.5 text-[0.65rem] {{ $selected['ai_enabled'] ? 'text-sky-300' : 'text-muted/60' }}">
                {{ $selected['ai_enabled'] ? 'AI aktif membalas' : 'AI dijeda' }}
            </p>
        </div>
    </div>

    @if (! $windowOpen)
        <p class="flex items-start gap-2 rounded-xl border border-amber-400/25 bg-amber-400/[0.07] px-3 py-2 text-[0.68rem] leading-relaxed text-amber-100">
            <i data-lucide="triangle-alert" class="mt-0.5 size-3.5 shrink-0 text-amber-300"></i>
            Jendela layanan 24 jam WhatsApp sudah berakhir. Pesan bebas tidak bisa dikirim sampai pelanggan mengirim pesan baru; gunakan template yang disetujui Meta.
        </p>
    @endif
</div>
