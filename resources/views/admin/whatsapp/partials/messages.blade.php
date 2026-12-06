@props(['messages', 'contactName' => 'Pelanggan', 'adminName' => null])

@php
    $previousDate = null;
@endphp

<div class="space-y-4">
    @forelse ($messages as $message)
        @php
            $date = $message['at']->copy()->locale(app()->getLocale());
            $showDate = $previousDate === null || ! $previousDate->isSameDay($date);
            $previousDate = $date;
        @endphp

        @if ($showDate)
            <div class="flex items-center gap-3 py-1">
                <span aria-hidden="true" class="h-px flex-1 bg-white/5"></span>
                <span class="rounded-full border border-white/10 bg-night-900/80 px-2.5 py-0.5 text-[0.62rem] font-medium text-muted">
                    {{ $date->isToday() ? 'Hari ini' : ($date->isYesterday() ? 'Kemarin' : $date->translatedFormat('d F Y')) }}
                </span>
                <span aria-hidden="true" class="h-px flex-1 bg-white/5"></span>
            </div>
        @endif

        @if ($message['from'] === 'system')
            <div class="flex justify-center py-1">
                <p class="max-w-[85%] rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-center text-[0.65rem] leading-relaxed text-muted">
                    {{ $message['body'] }}
                </p>
            </div>
        @else
            <x-whatsapp.message-bubble :message="$message" :contact-name="$contactName" :admin-name="$adminName" />
        @endif
    @empty
        <div class="flex h-full items-center justify-center py-10">
            <x-app.empty-state icon="message-circle" title="Belum ada pesan" description="Pesan pelanggan dan balasan akan muncul di sini." />
        </div>
    @endforelse
</div>
