@extends('layouts.admin')

@section('title', 'Detail Percakapan AI')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $adminName = \App\Support\AiAssistantSettings::adminName();
    $adminWhatsapp = \App\Support\AiAssistantSettings::adminWhatsappLabel();
    $whatsappUrl = \App\Support\AiAssistantSettings::whatsappUrl();
@endphp

@section('content')
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.ai-assistant.conversations.index') }}" class="rounded transition hover:text-ink">Riwayat AI Assistant</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="max-w-[20rem] truncate text-brand-200">{{ $conversation->title }}</span>
    </nav>

    <div class="mt-3 grid gap-5 lg:grid-cols-3">
        <section class="{{ $card }} lg:col-span-2" aria-label="Pesan percakapan">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-white/5 pb-4">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-ink">{{ $conversation->title }}</h2>
                    <p class="mt-1 text-xs text-muted">
                        {{ $conversation->user?->name ?? 'Pengguna dihapus' }} · {{ $conversation->user?->email ?? '-' }}
                    </p>
                </div>
                <span class="rounded-xl border border-white/10 bg-white/5 px-3 py-1.5 text-[0.68rem] text-muted">
                    {{ $conversation->messages->count() }} pesan
                </span>
            </div>

            <ol class="mt-4 space-y-4">
                @foreach ($conversation->messages as $message)
                    <li class="flex {{ $message->role === \App\Models\Message::ROLE_USER ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%]">
                            <p class="mb-1 text-[0.62rem] font-semibold uppercase tracking-[0.1em] {{ $message->role === \App\Models\Message::ROLE_USER ? 'text-right text-muted/60' : 'text-brand-300' }}">
                                {{ $message->role === \App\Models\Message::ROLE_USER ? 'Pengguna' : 'Mindy' }}
                                · {{ $message->created_at?->isoFormat('D MMM HH:mm') }}
                            </p>
                            <div class="whitespace-pre-wrap break-words rounded-2xl border px-4 py-3 text-sm leading-relaxed {{ $message->role === \App\Models\Message::ROLE_USER ? 'border-brand-400/25 bg-brand-500/15 text-ink' : 'border-white/10 bg-night-900/60 text-muted' }}">{{ $message->content }}</div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <aside class="space-y-5">
            <div class="{{ $card }}">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                    <i data-lucide="user-round" class="size-4 text-brand-200"></i>
                    Pengguna
                </h3>
                <dl class="mt-3 space-y-2 text-xs">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted/70">Nama</dt>
                        <dd class="text-right font-medium text-ink">{{ $conversation->user?->name ?? '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted/70">Email</dt>
                        <dd class="text-right font-medium text-ink">{{ $conversation->user?->email ?? '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted/70">Dibuat</dt>
                        <dd class="text-right font-medium text-ink">{{ $conversation->created_at?->isoFormat('D MMM YYYY HH:mm') }}</dd>
                    </div>
                </dl>
            </div>

            @if ($conversation->isEscalated())
                <div class="{{ $card }} border-amber-400/25">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-amber-200">
                        <i data-lucide="triangle-alert" class="size-4"></i>
                        Dialihkan ke Admin
                    </h3>
                    <p class="mt-2 text-[0.72rem] leading-relaxed text-muted">{{ $conversation->escalation_reason ?? 'AI mengalihkan percakapan ke admin.' }}</p>
                    <p class="mt-2 text-[0.68rem] text-muted/70">{{ $conversation->escalated_at?->isoFormat('D MMM YYYY HH:mm') }}</p>

                    <dl class="mt-3 space-y-1.5 border-t border-white/5 pt-3 text-xs">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-muted/70">Nama admin</dt>
                            <dd class="text-right font-medium text-ink">{{ $adminName }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-muted/70">WhatsApp</dt>
                            <dd class="text-right font-medium text-ink">{{ $adminWhatsapp }}</dd>
                        </div>
                    </dl>

                    @if ($whatsappUrl)
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-3 py-2 text-xs font-semibold text-emerald-200 transition hover:bg-emerald-400/20">
                            <i data-lucide="phone" class="size-3.5"></i>
                            Hubungi Admin via WhatsApp
                        </a>
                    @endif
                </div>
            @endif

            <div class="{{ $card }}">
                <p class="text-[0.7rem] leading-relaxed text-muted/70">
                    Percakapan WhatsApp pelanggan dikelola terpisah di Inbox WhatsApp CS. Admin dapat mengambil alih dan membalas langsung dari sana.
                </p>
                <a href="{{ route('admin.whatsapp.inbox') }}" class="mt-3 inline-flex items-center gap-2 text-xs font-medium text-brand-200 transition hover:text-brand-100">
                    Buka Inbox WhatsApp
                    <i data-lucide="arrow-up-right" class="size-3.5"></i>
                </a>
            </div>
        </aside>
    </div>
@endsection
