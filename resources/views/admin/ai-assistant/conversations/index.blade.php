@extends('layouts.admin')

@section('title', 'Riwayat AI Assistant')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Riwayat AI Assistant</h2>
            <p class="mt-1 text-sm text-muted">Percakapan Mindy di aplikasi siswa, termasuk yang dialihkan ke admin.</p>
        </div>
        <a href="{{ route('admin.whatsapp.inbox') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
            <i data-lucide="headset" class="size-4"></i>
            Percakapan WhatsApp ({{ $stats['whatsapp_waiting'] }})
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-3" aria-label="Ringkasan percakapan">
        @foreach ([
            ['Total percakapan', $stats['total'], 'messages-square', 'text-brand-200'],
            ['Dialihkan ke admin', $stats['escalated'], 'triangle-alert', 'text-amber-200'],
            ['Antrean WhatsApp', $stats['whatsapp_waiting'], 'headset', 'text-emerald-200'],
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

    <section class="mt-5 {{ $card }}" aria-label="Daftar percakapan">
        <div class="border-b border-white/5 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.ai-assistant.conversations.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-8">
                    <label for="conv-search" class="sr-only">Cari percakapan</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                        <i data-lucide="search" class="size-4"></i>
                    </span>
                    <input id="conv-search" name="search" type="search" value="{{ $filters['search'] }}" placeholder="Cari judul, nama, atau email pengguna..." class="{{ $input }} pl-10">
                </div>
                <div class="md:col-span-2">
                    <label for="conv-status" class="sr-only">Filter status</label>
                    <select id="conv-status" name="status" class="{{ $input }}">
                        <option value="">Semua</option>
                        <option value="eskalasi" @selected($filters['status'] === 'eskalasi')>Dialihkan</option>
                        <option value="normal" @selected($filters['status'] === 'normal')>Normal</option>
                    </select>
                </div>
                <button type="submit" class="{{ $primary }} md:col-span-2">
                    <i data-lucide="filter" class="size-4"></i>
                    Filter
                </button>
            </form>
        </div>

        @if ($conversations->isEmpty())
            <div class="p-5">
                <x-app.empty-state icon="messages-square" title="Belum ada percakapan" description="Percakapan Mindy akan muncul di sini setelah pengguna mengirim pesan." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[48rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-4 py-3 font-semibold sm:px-5">Pengguna / Judul</th>
                            <th class="px-3 py-3 font-semibold">Pesan</th>
                            <th class="px-3 py-3 font-semibold">Status</th>
                            <th class="px-3 py-3 font-semibold">Terakhir</th>
                            <th class="px-4 py-3 text-right font-semibold sm:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($conversations as $conversation)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <p class="max-w-[24rem] truncate font-medium text-ink">{{ $conversation->title }}</p>
                                    <p class="max-w-[24rem] truncate text-xs text-muted">{{ $conversation->user?->name ?? 'Pengguna dihapus' }} · {{ $conversation->user?->email }}</p>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $conversation->messages_count }} pesan</td>
                                <td class="px-3 py-3.5">
                                    @if ($conversation->isEscalated())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/25 bg-amber-400/10 px-2 py-0.5 text-[0.6rem] font-semibold text-amber-200">
                                            <span class="size-1.5 rounded-full bg-amber-400"></span>
                                            Dialihkan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.6rem] font-semibold text-muted">
                                            <span class="size-1.5 rounded-full bg-slate-400"></span>
                                            Normal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $conversation->updated_at?->isoFormat('D MMM YYYY HH:mm') }}</td>
                                <td class="px-4 py-3.5 text-right sm:px-5">
                                    <a href="{{ route('admin.ai-assistant.conversations.show', $conversation) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-[0.68rem] font-medium text-muted transition hover:border-brand-400/40 hover:text-brand-200">
                                        <i data-lucide="eye" class="size-3.5"></i>
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/5 p-4">{{ $conversations->links() }}</div>
        @endif
    </section>
@endsection
