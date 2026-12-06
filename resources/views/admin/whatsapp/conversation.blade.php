@extends('layouts.admin')

@section('title', 'Percakapan WhatsApp')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $action = 'inline-flex items-center justify-center gap-2 rounded-xl border px-3 py-2 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 disabled:cursor-not-allowed disabled:opacity-45';
@endphp

@section('content')
    <div
        x-data="whatsappInbox(@js([
            'refreshUrl' => request()->fullUrl(),
            'conversationId' => $selected['id'],
            'interval' => 8000,
            'windowOpen' => $windowOpen,
            'initialSyncedAt' => now()->toIso8601String(),
            'maxLength' => (int) config('services.whatsapp.max_text_length', 4096),
            'routes' => [
                'reply' => route('admin.whatsapp.api.conversations.reply', $selected['id']),
                'mode' => route('admin.whatsapp.api.conversations.mode', $selected['id']),
                'status' => route('admin.whatsapp.api.conversations.status', $selected['id']),
            ],
        ]))"
    >
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Panel Percakapan</h2>
                <p class="mt-1 text-sm text-muted">Riwayat pesan, status AI, dan kontrol penanganan pelanggan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-[0.68rem] text-muted/70">
                <span class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                    <span x-show="syncing" x-cloak class="size-2.5 animate-spin rounded-full border border-brand-300/40 border-t-brand-300"></span>
                    <i x-show="! syncing" data-lucide="refresh-cw" class="size-3"></i>
                    Tersinkron <span id="wa-last-synced" class="tabular-nums text-muted">{{ now()->format('H:i') }}</span>
                </span>
                <a href="{{ route('admin.whatsapp.inbox') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 font-medium text-muted transition hover:border-white/20 hover:text-ink">
                    <i data-lucide="inbox" class="size-4"></i>
                    Semua percakapan
                </a>
            </div>
        </div>

        <p x-show="error" x-cloak x-text="error" role="alert" class="mt-3 rounded-xl border border-rose-400/25 bg-rose-400/10 px-3 py-2 text-xs text-rose-200"></p>

        @if ($whatsappConnection['live']['blocking'] ?? false)
            <p role="alert" class="mt-3 flex items-start gap-2 rounded-xl border border-rose-400/25 bg-rose-400/10 px-3 py-2 text-xs text-rose-200">
                <i data-lucide="shield-alert" class="mt-0.5 size-3.5 shrink-0"></i>
                <span>
                    Balasan belum bisa dikirim ke WhatsApp karena kredensial ditolak Meta
                    (kode {{ $whatsappConnection['live']['error_code'] ?? '-' }}).
                    Perbarui <code class="rounded bg-night-950/60 px-1 py-0.5 font-mono">WHATSAPP_TOKEN</code>
                    lalu jalankan <code class="rounded bg-night-950/60 px-1 py-0.5 font-mono">php artisan config:clear</code>.
                </span>
            </p>
        @endif

        <div class="mt-4 grid gap-4 lg:grid-cols-12">
            <aside class="{{ $card }} hidden overflow-hidden lg:col-span-4 lg:flex lg:flex-col xl:col-span-3" aria-label="Daftar percakapan">
                <div class="flex items-center justify-between border-b border-white/5 px-4 py-3">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-muted/70">Percakapan</h3>
                    <span class="rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.6rem] font-semibold text-muted">{{ count($conversations) }}</span>
                </div>
                <div data-scroll-region class="min-h-0 flex-1 overflow-y-auto p-2">
                    <div id="wa-conversation-list">
                        @include('admin.whatsapp.partials.conversation-list', [
                            'conversations' => $conversations,
                            'selectedId' => $selected['id'],
                        ])
                    </div>
                </div>
            </aside>

            <section class="{{ $card }} flex min-h-[32rem] flex-col overflow-hidden lg:col-span-8 lg:h-[calc(100vh-13rem)] xl:col-span-9" aria-label="Panel percakapan {{ $selected['contact']['name'] }}">
                <div class="border-b border-white/5 p-4 sm:p-5">
                    <div id="wa-thread-header">
                        @include('admin.whatsapp.partials.thread-header', ['selected' => $selected])
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 border-b border-white/5 bg-white/[0.015] px-4 py-2.5">
                    <button type="button" x-on:click="runAction('takeover')" x-bind:disabled="pendingAction !== null" class="{{ $action }} border-brand-400/25 bg-brand-500/10 text-brand-200 hover:bg-brand-500/20">
                        <i data-lucide="headset" class="size-3.5"></i>
                        Ambil alih
                    </button>
                    <button type="button" x-on:click="runAction('reactivate')" x-bind:disabled="pendingAction !== null" class="{{ $action }} border-sky-400/25 bg-sky-400/10 text-sky-200 hover:bg-sky-400/20">
                        <i data-lucide="bot" class="size-3.5"></i>
                        Aktifkan AI kembali
                    </button>
                    <button type="button" x-on:click="runAction('close')" x-bind:disabled="pendingAction !== null" class="{{ $action }} border-white/10 bg-white/5 text-muted hover:border-emerald-400/25 hover:text-emerald-200">
                        <i data-lucide="circle-check" class="size-3.5"></i>
                        Selesaikan
                    </button>

                    <p class="ml-auto hidden text-[0.65rem] text-muted/60 sm:block">
                        Status AI/admin tampil di atas panel.
                    </p>
                </div>

                <div class="relative min-h-0 flex-1">
                    <div
                        id="wa-thread"
                        x-ref="thread"
                        x-on:scroll.passive="onThreadScroll()"
                        class="h-full overflow-y-auto px-3 py-4 sm:px-5"
                        aria-live="polite"
                        aria-label="Riwayat pesan"
                    >
                        @include('admin.whatsapp.partials.messages', [
                            'messages' => $selected['messages'],
                            'contactName' => $selected['contact']['name'],
                            'adminName' => $selected['assigned'] ? $selected['assigned'].' (Admin)' : null,
                        ])
                    </div>

                    <button
                        type="button"
                        x-show="! nearBottom"
                        x-cloak
                        x-on:click="scrollToBottom(true)"
                        class="absolute bottom-4 left-1/2 grid size-9 -translate-x-1/2 place-items-center rounded-full border border-white/15 bg-night-800/95 text-brand-200 shadow-lg transition hover:bg-night-700"
                        aria-label="Geser ke pesan terbaru"
                    >
                        <i data-lucide="arrow-down" class="size-4"></i>
                    </button>
                </div>

                <div class="border-t border-white/5 p-3 sm:p-4">
                    <form x-on:submit.prevent="send()" class="space-y-2">
                        <label for="wa-reply" class="sr-only">Tulis balasan untuk {{ $selected['contact']['name'] }}</label>
                        <textarea
                            id="wa-reply"
                            x-model="draft"
                            x-bind:maxlength="maxLength"
                            x-bind:disabled="! windowOpen"
                            x-on:keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); send(); }"
                            rows="2"
                            placeholder="Tulis balasan WhatsApp... (Enter untuk kirim, Shift+Enter baris baru)"
                            class="w-full resize-none rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30 disabled:cursor-not-allowed disabled:opacity-60"
                        ></textarea>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2 text-[0.65rem] text-muted/60">
                                <span class="tabular-nums"><span x-text="draft.length">0</span>/<span x-text="maxLength">1024</span> karakter</span>
                                <span aria-hidden="true">·</span>
                                <span>Balasan dikirim sebagai admin CS</span>
                            </div>

                            <button type="submit" x-bind:disabled="! canSend" class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-not-allowed disabled:opacity-45">
                                <i data-lucide="send" class="size-4"></i>
                                <span x-text="sending ? 'Mengirim...' : 'Kirim pesan'">Kirim pesan</span>
                            </button>
                        </div>

                        <p x-show="! windowOpen" x-cloak class="flex items-start gap-1.5 text-[0.65rem] leading-relaxed text-amber-200/80">
                            <i data-lucide="info" class="mt-0.5 size-3 shrink-0"></i>
                            Jendela balas 24 jam sudah berakhir. Tunggu pesan baru dari pelanggan atau gunakan template resmi sebelum membalas.
                        </p>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
