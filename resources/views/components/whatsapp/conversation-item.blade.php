@props(['conversation', 'active' => false])

@php
    $digits = preg_replace('/\D+/', '', (string) $conversation['contact']['wa_id']);
    $phone = strlen($digits) > 8
        ? '+'.substr($digits, 0, 2).' '.substr($digits, 2, 3).'-'.substr($digits, 5, 4).'-'.substr($digits, 9)
        : '+'.$digits;

    $prefix = match ($conversation['last_from']) {
        'bot' => 'AI: ',
        'admin' => 'Admin: ',
        default => '',
    };
@endphp

<a
    href="{{ route('admin.whatsapp.conversation', $conversation['id']) }}"
    @if ($active) aria-current="page" @endif
    class="group flex gap-3 rounded-xl border p-3 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 {{ $active ? 'border-brand-400/30 bg-linear-to-r from-brand-500/20 to-transparent' : 'border-transparent hover:border-white/10 hover:bg-white/[0.04]' }}"
>
    <x-whatsapp.avatar :name="$conversation['contact']['name']" :photo="$conversation['contact']['photo']" size="size-11" />

    <span class="min-w-0 flex-1">
        <span class="flex items-start justify-between gap-2">
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold {{ $conversation['unread'] > 0 ? 'text-white' : 'text-ink' }}">
                    {{ $conversation['contact']['name'] }}
                </span>
                <span class="mt-0.5 block truncate text-[0.68rem] text-muted/70">{{ $phone }}</span>
            </span>

            <span class="shrink-0 text-right">
                <time datetime="{{ $conversation['last_at']->toIso8601String() }}" class="block text-[0.65rem] text-muted/60">
                    {{ $conversation['last_at']->isToday() ? $conversation['last_at']->format('H:i') : $conversation['last_at']->locale(app()->getLocale())->translatedFormat('d M') }}
                </time>
                @if ($conversation['unread'] > 0)
                    <span class="mt-1 inline-flex min-w-[1.15rem] items-center justify-center rounded-full bg-brand-500 px-1.5 py-0.5 text-[0.6rem] font-bold text-white" aria-label="{{ $conversation['unread'] }} pesan belum dibaca">
                        {{ $conversation['unread'] > 99 ? '99+' : $conversation['unread'] }}
                    </span>
                @endif
            </span>
        </span>

        <span class="mt-1 flex items-center gap-2">
            <span class="min-w-0 flex-1 truncate text-xs {{ $conversation['unread'] > 0 ? 'text-ink/90' : 'text-muted' }}">
                {{ $prefix }}{{ $conversation['last_message'] }}
            </span>
        </span>

        <span class="mt-2 flex items-center gap-1.5">
            <x-whatsapp.status-badge :status="$conversation['status']" />
            @if ($conversation['assigned'])
                <span class="truncate text-[0.65rem] text-muted/50">{{ $conversation['assigned'] }}</span>
            @endif
        </span>
    </span>
</a>
