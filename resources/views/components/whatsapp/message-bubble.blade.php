@props(['message', 'adminName' => null, 'contactName' => 'Pelanggan'])

@php
    $from = $message['from'];
    $outbound = in_array($from, ['bot', 'admin'], true);
    $isBot = $from === 'bot';

    $statusLabel = match ($message['status']) {
        'queued' => 'Menunggu dikirim',
        'sent' => 'Terkirim',
        'delivered' => 'Diterima',
        'read' => 'Dibaca',
        'failed' => 'Gagal terkirim',
        default => null,
    };

    $statusIcon = match ($message['status']) {
        'queued' => 'clock',
        'sent' => 'check',
        'delivered', 'read' => 'check-check',
        'failed' => 'circle-alert',
        default => null,
    };
@endphp

<div class="flex gap-2.5 {{ $outbound ? 'flex-row-reverse' : '' }}">
    @if ($outbound)
        <span class="mt-auto hidden size-8 shrink-0 place-items-center rounded-full border sm:grid {{ $isBot ? 'border-sky-400/25 bg-sky-400/10 text-sky-300' : 'border-brand-400/25 bg-brand-500/10 text-brand-200' }}">
            <i data-lucide="{{ $isBot ? 'bot' : 'headset' }}" class="size-4"></i>
        </span>
    @else
        <x-whatsapp.avatar :name="$contactName" size="size-8" class="mt-auto hidden sm:grid" />
    @endif

    <div class="flex min-w-0 max-w-[85%] flex-col gap-1 sm:max-w-[72%] {{ $outbound ? 'items-end' : 'items-start' }}">
        <p class="px-1 text-[0.62rem] font-semibold uppercase tracking-[0.1em] {{ $isBot ? 'text-sky-300' : ($outbound ? 'text-brand-200' : 'text-muted/70') }}">
            @if ($isBot)
                AI EduMindAI
            @elseif ($from === 'admin')
                {{ $adminName ?: 'Admin CS' }}
            @else
                Pelanggan
            @endif
        </p>

        <div @class([
            'rounded-2xl border px-3.5 py-2.5 text-sm leading-relaxed',
            'whitespace-pre-line break-words',
            'border-white/10 bg-night-700/70 text-ink rounded-bl-md' => $from === 'contact',
            'border-sky-400/20 bg-sky-400/[0.07] text-ink rounded-bl-md' => $isBot,
            'border-brand-400/25 bg-linear-to-br from-brand-500/25 to-brand-600/15 text-white rounded-br-md' => $from === 'admin' && $message['status'] !== 'failed',
            'border-rose-400/25 bg-rose-400/[0.06] text-ink/80 rounded-br-md' => $from === 'admin' && $message['status'] === 'failed',
            'border-amber-400/25 bg-amber-400/[0.06] text-ink rounded-bl-md' => $isBot && $message['status'] === 'failed',
        ])>
            {{ $message['body'] }}
        </div>

        <p class="flex items-center gap-1.5 px-1 text-[0.65rem] text-muted/60">
            <time datetime="{{ $message['at']->toIso8601String() }}">{{ $message['at']->format('H:i') }}</time>

            @if ($outbound && $statusIcon)
                <span class="inline-flex items-center gap-0.5 {{ $message['status'] === 'failed' ? 'text-rose-300' : ($message['status'] === 'read' ? 'text-sky-300' : '') }}" title="{{ $statusLabel }}">
                    <i data-lucide="{{ $statusIcon }}" class="size-3.5"></i>
                    <span class="sr-only">{{ $statusLabel }}</span>
                </span>
            @endif
        </p>
    </div>
</div>
