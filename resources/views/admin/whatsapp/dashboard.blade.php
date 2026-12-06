@extends('layouts.admin')

@section('title', 'Dashboard WhatsApp CS')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $minutes = fn (int $value): string => $value >= 60
        ? intdiv($value, 60).'j '.($value % 60).'m'
        : $value.' mnt';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Dashboard Customer Service</h2>
            <p class="mt-1 text-sm text-muted">Pantau percakapan WhatsApp, antrean admin, dan aktivitas AI dalam satu tempat.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.whatsapp.settings') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
                <i data-lucide="webhook" class="size-4"></i>
                Status Koneksi
            </a>
            <a href="{{ route('admin.whatsapp.inbox') }}" class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110">
                <i data-lucide="inbox" class="size-4"></i>
                Buka Inbox
            </a>
        </div>
    </div>

    <section class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik percakapan">
        <x-app.stat-card label="Total Percakapan" :value="number_format($stats['total'], 0, ',', '.')" unit="chat" icon="messages-square" tone="brand" badge="Periode ini" :hint="$stats['unread'].' pesan belum dibaca'" hint-icon="mail" />
        <x-app.stat-card label="Pesan Masuk" :value="number_format($stats['incoming_today'], 0, ',', '.')" unit="hari ini" icon="message-square-text" tone="sky" badge="Hari ini" :hint="$stats['ai_replies_today'].' balasan AI terkirim'" hint-icon="bot" />
        <x-app.stat-card label="Percakapan Aktif" :value="number_format($stats['active'], 0, ',', '.')" unit="chat" icon="headset" tone="emerald" badge="Berjalan" :hint="$stats['resolved_today'].' percakapan selesai hari ini'" hint-icon="circle-check" />
        <x-app.stat-card label="Menunggu Admin" :value="number_format($stats['waiting'], 0, ',', '.')" unit="chat" icon="message-square-warning" tone="amber" badge="Perlu respons" hint="AI sudah meneruskan ke tim CS" hint-icon="timer" />
    </section>

    <section class="mt-6 grid gap-4 lg:grid-cols-5" aria-label="Detail layanan pelanggan">
        <div class="{{ $card }} lg:col-span-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="message-square-warning" class="size-4.5 text-amber-300"></i>
                        Antrean Menunggu Admin
                    </h3>
                    <p class="mt-1 text-xs text-muted">Percakapan yang AI teruskan dan perlu dibalas manusia.</p>
                </div>
                <span class="rounded-lg border border-amber-400/20 bg-amber-400/10 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-amber-200">
                    {{ count($queue) }} menunggu
                </span>
            </div>

            @if ($queue === [])
                <x-app.empty-state icon="circle-check" title="Tidak ada antrean" description="Semua percakapan menunggu sudah ditangani. Antrean baru akan muncul otomatis di sini." />
            @else
                <ul class="mt-4 space-y-2">
                    @foreach ($queue as $conversation)
                        <li>
                            <a href="{{ route('admin.whatsapp.conversation', $conversation['id']) }}" class="group flex items-center gap-3 rounded-xl border border-white/5 bg-white/[0.02] p-3 transition hover:border-brand-400/25 hover:bg-white/[0.05] focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60">
                                <x-whatsapp.avatar :name="$conversation['contact']['name']" :photo="$conversation['contact']['photo']" />

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $conversation['contact']['name'] }}</p>
                                    <p class="mt-0.5 truncate text-xs text-muted">{{ $conversation['last_message'] }}</p>
                                    <p class="mt-1 flex items-center gap-1.5 text-[0.65rem] text-muted/60">
                                        <i data-lucide="clock" class="size-3"></i>
                                        menunggu {{ $conversation['last_at']->locale(app()->getLocale())->diffForHumans() }}
                                    </p>
                                </div>

                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-brand-400/25 bg-brand-500/10 px-2.5 py-1.5 text-xs font-semibold text-brand-200 transition group-hover:bg-brand-500/20">
                                    Balas
                                    <i data-lucide="arrow-right" class="size-3.5"></i>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-4 grid gap-2 border-t border-white/5 pt-4 sm:grid-cols-3">
                @foreach ([
                    ['Balasan AI', $stats['ai_replies_today'], 'bot', 'text-sky-300'],
                    ['Balasan admin', $stats['admin_replies_today'], 'headset', 'text-brand-200'],
                    ['Respons pertama rata-rata', $stats['avg_first_response'] === null ? '—' : $minutes((int) $stats['avg_first_response']), 'timer', 'text-emerald-200'],
                ] as [$label, $value, $icon, $tone])
                    <div class="flex items-center gap-2.5 rounded-xl border border-white/5 bg-white/[0.02] px-3 py-2.5">
                        <i data-lucide="{{ $icon }}" class="size-4 shrink-0 {{ $tone }}"></i>
                        <div class="min-w-0">
                            <p class="truncate text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted/60">{{ $label }}</p>
                            <p class="text-sm font-semibold text-ink">{{ $value }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="{{ $card }} lg:col-span-2">
            <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="activity" class="size-4.5 text-brand-300"></i>
                Aktivitas CS Terbaru
            </h3>
            <p class="mt-1 text-xs text-muted">Aktivitas AI dan admin pada percakapan terakhir.</p>

            @if ($activities === [])
                <x-app.empty-state icon="history" title="Belum ada aktivitas" description="Aktivitas balasan AI dan admin akan tampil di sini." />
            @else
                <ol class="mt-4 space-y-3.5">
                    @foreach ($activities as $activity)
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-brand-200">
                                <i data-lucide="{{ $activity['icon'] }}" class="size-3.5"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-ink">{{ $activity['title'] }}</p>
                                <p class="mt-0.5 line-clamp-2 text-[0.68rem] leading-relaxed text-muted">{{ $activity['description'] }}</p>
                                <p class="mt-0.5 text-[0.62rem] text-muted/50">{{ $activity['at']->locale(app()->getLocale())->diffForHumans() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>

    <section class="mt-4 {{ $card }}" aria-label="Status layanan">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="signal-high" class="size-4.5 text-emerald-300"></i>
                    Status Layanan
                </h3>
                <p class="mt-1 text-xs text-muted">Ringkasan koneksi yang dipakai inbox dan balasan otomatis.</p>
            </div>
            <a href="{{ route('admin.whatsapp.settings') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-300 transition hover:text-brand-200">
                Kelola pengaturan
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>

        <div class="mt-4 grid gap-2.5 md:grid-cols-3">
            <x-whatsapp.connection-row icon="phone" label="WhatsApp Business" :value="$connection['whatsapp']['label']" :state="$connection['whatsapp']['state']" :hint="$connection['whatsapp']['hint']" />
            <x-whatsapp.connection-row icon="webhook" label="Webhook Meta" :value="$connection['webhook']['label']" :state="$connection['webhook']['state']" :hint="$connection['webhook']['hint']" />
            <x-whatsapp.connection-row icon="brain-circuit" label="Gemini API" :value="$connection['gemini']['label']" :state="$connection['gemini']['state']" :hint="$connection['gemini']['hint']" />
        </div>
    </section>
@endsection
