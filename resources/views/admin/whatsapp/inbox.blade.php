@extends('layouts.admin')

@section('title', 'Inbox WhatsApp')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
@endphp

@section('content')
    <div
        x-data="whatsappInbox(@js([
            'refreshUrl' => request()->fullUrl(),
            'interval' => 10000,
            'initialSyncedAt' => now()->toIso8601String(),
        ]))"
    >
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Inbox Percakapan</h2>
                <p class="mt-1 text-sm text-muted">Semua percakapan WhatsApp pelanggan, diurutkan dari pesan terbaru.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.whatsapp.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
                    <i data-lucide="layout-dashboard" class="size-4"></i>
                    Dashboard CS
                </a>
                <span class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-xs text-muted">
                    <span class="size-1.5 rounded-full {{ $stats['waiting'] > 0 ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                    {{ $stats['waiting'] }} menunggu admin
                </span>
            </div>
        </div>

        <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan inbox">
            @foreach ([
                ['Total percakapan', $stats['total'], 'messages-square', 'text-brand-200'],
                ['Percakapan aktif', $stats['active'], 'headset', 'text-emerald-200'],
                ['Menunggu admin', $stats['waiting'], 'message-square-warning', 'text-amber-200'],
                ['Pesan belum dibaca', $stats['unread'], 'mail', 'text-sky-300'],
            ] as [$label, $value, $icon, $tone])
                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                    <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                    </span>
                    <div>
                        <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                        <p class="text-lg font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach
        </section>

        <div class="mt-4 grid gap-4 xl:grid-cols-12">
            <section class="{{ $card }} xl:col-span-5" aria-label="Daftar percakapan">
                <div class="border-b border-white/5 p-4">
                    <form method="GET" action="{{ route('admin.whatsapp.inbox') }}" class="grid gap-2.5 sm:grid-cols-12">
                        <div class="relative sm:col-span-7">
                            <label for="wa-search" class="sr-only">Cari percakapan</label>
                            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                                <i data-lucide="search" class="size-4"></i>
                            </span>
                            <input id="wa-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama, nomor, atau pesan..." class="{{ $input }} pl-10">
                        </div>

                        <div class="sm:col-span-5">
                            <label for="wa-status" class="sr-only">Filter status</label>
                            <select id="wa-status" name="status" class="{{ $input }}" onchange="this.form.submit()">
                                <option value="">Semua status</option>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-2 sm:col-span-12">
                            <button type="submit" class="{{ $primary }} flex-1">
                                <i data-lucide="filter" class="size-4"></i>
                                Terapkan filter
                            </button>
                            @if (array_filter($filters))
                                <a href="{{ route('admin.whatsapp.inbox') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="Reset filter">
                                    <i data-lucide="rotate-ccw" class="size-4"></i>
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[0.65rem] text-muted/60">
                        <span class="inline-flex items-center gap-1.5">
                            <span x-show="syncing" x-cloak class="size-2.5 animate-spin rounded-full border border-brand-300/40 border-t-brand-300"></span>
                            <i x-show="! syncing" data-lucide="refresh-cw" class="size-3"></i>
                            <span>Tersinkron</span>
                            <span id="wa-last-synced" class="tabular-nums text-muted">
                                {{ now()->format('H:i') }}
                            </span>
                            <span aria-hidden="true">·</span>
                            <span>tiap 10 detik</span>
                        </span>
                        <button type="button" x-on:click="refresh()" class="inline-flex items-center gap-1 rounded-lg px-1.5 py-0.5 font-medium text-brand-300 transition hover:text-brand-200">
                            Muat ulang
                        </button>
                    </div>

                    <p x-show="error" x-cloak x-text="error" role="alert" class="mt-2.5 rounded-xl border border-rose-400/25 bg-rose-400/10 px-3 py-2 text-[0.68rem] leading-relaxed text-rose-200"></p>
                </div>

                <div data-scroll-region class="max-h-[34rem] overflow-y-auto p-2 xl:max-h-[calc(100vh-22rem)]">
                    <div id="wa-conversation-list">
                        @include('admin.whatsapp.partials.conversation-list', [
                            'conversations' => $conversations,
                            'selectedId' => null,
                        ])
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/5 px-4 py-2.5 text-[0.68rem] text-muted/60">
                    <span>{{ count($conversations) }} percakapan ditampilkan</span>
                    <span>{{ $stats['unread'] }} belum dibaca</span>
                </div>
            </section>

            <aside class="{{ $card }} hidden items-center justify-center p-8 text-center xl:col-span-7 xl:flex" aria-label="Pilih percakapan">
                <div class="max-w-sm">
                    <span class="mx-auto grid size-14 place-items-center rounded-2xl border border-white/10 bg-white/5 text-brand-200">
                        <i data-lucide="messages-square" class="size-6"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-ink">Pilih percakapan</h3>
                    <p class="mt-1 text-sm leading-relaxed text-muted">
                        Klik salah satu percakapan di daftar untuk membuka panel chat, melihat riwayat pesan,
                        dan mengambil alih dari AI bila diperlukan.
                    </p>
                    <div class="mt-5 grid gap-2 text-left">
                        @foreach ([
                            ['bot', 'AI menjawab otomatis selama percakapan belum diambil admin.'],
                            ['headset', 'Admin dapat mengambil alih untuk menjawab langsung.'],
                            ['timer', 'Jendela balas bebas WhatsApp hanya 24 jam sejak pesan terakhir pelanggan.'],
                        ] as [$icon, $text])
                            <p class="flex items-start gap-2 rounded-xl border border-white/5 bg-white/[0.02] px-3 py-2.5 text-xs text-muted">
                                <i data-lucide="{{ $icon }}" class="mt-0.5 size-3.5 shrink-0 text-brand-200"></i>
                                {{ $text }}
                            </p>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
