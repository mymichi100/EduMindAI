@extends('layouts.admin')

@section('title', 'Pengaturan WhatsApp')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $code = 'rounded-lg border border-white/10 bg-night-950/80 px-2 py-1 font-mono text-[0.7rem] text-brand-200';
    $stateText = [
        'ok' => 'text-emerald-200',
        'warn' => 'text-amber-200',
        'off' => 'text-muted',
    ];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Pengaturan WhatsApp</h2>
            <p class="mt-1 text-sm text-muted">Status koneksi WhatsApp Cloud API, webhook, dan Gemini. Token rahasia tidak pernah ditampilkan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-[0.68rem] text-muted">
                <i data-lucide="clock" class="size-3.5"></i>
                Diperiksa {{ $connection['last_checked']->format('H:i') }}
            </span>
            <a href="{{ route('admin.whatsapp.settings', ['refresh' => 1]) }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
                <i data-lucide="refresh-cw" class="size-4"></i>
                Periksa ulang
            </a>
        </div>
    </div>

    @if ($connection['whatsapp']['live']['blocking'] ?? false)
        <div class="mt-5 flex items-start gap-2.5 rounded-2xl border border-rose-400/25 bg-rose-400/[0.07] px-4 py-3 text-sm text-rose-100">
            <i data-lucide="shield-alert" class="mt-0.5 size-4 shrink-0 text-rose-300"></i>
            <div class="min-w-0 space-y-1">
                <p class="font-semibold">Balasan admin tidak dapat dikirim ke WhatsApp.</p>
                <p class="text-[0.72rem] leading-relaxed text-rose-100/80">
                    Meta menolak kredensial (kode {{ $connection['whatsapp']['live']['error_code'] ?? '-' }}):
                    {{ $connection['whatsapp']['live']['message'] ?? 'token tidak valid' }}.
                    Perbarui <code class="rounded bg-night-950/60 px-1 py-0.5 font-mono text-[0.68rem]">WHATSAPP_TOKEN</code>
                    dengan token permanen (System User / long-lived token), lalu jalankan
                    <code class="rounded bg-night-950/60 px-1 py-0.5 font-mono text-[0.68rem]">php artisan config:clear</code>.
                </p>
            </div>
        </div>
    @endif

    <section class="mt-5 grid gap-4 md:grid-cols-3" aria-label="Status koneksi">
        <div class="{{ $card }}">
            <div class="flex items-start justify-between gap-3">
                <span class="grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200">
                    <i data-lucide="phone" class="size-5"></i>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.08em] {{ $connection['whatsapp']['state'] === 'ok' ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200' : 'border-white/10 bg-white/5 text-muted' }}">
                    <span class="size-1.5 rounded-full {{ $connection['whatsapp']['state'] === 'ok' ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                    {{ $connection['whatsapp']['label'] }}
                </span>
            </div>
            <h3 class="mt-4 text-sm font-semibold text-ink">WhatsApp Business</h3>
            <p class="mt-0.5 text-xs font-medium {{ $stateText[$connection['whatsapp']['state']] ?? 'text-muted' }}">{{ $connection['whatsapp']['label'] }}</p>

            <dl class="mt-4 space-y-2 border-t border-white/5 pt-4 text-xs">
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">ID pengirim (disamarkan)</dt>
                    <dd class="text-right font-medium text-ink">{{ $connection['whatsapp']['number'] ?? 'Belum tersedia' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Nama tampilan</dt>
                    <dd class="text-right font-medium text-ink">{{ $connection['whatsapp']['display_name'] ?? 'Belum tersedia' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Graph API</dt>
                    <dd class="text-right font-mono text-[0.7rem] text-brand-200">{{ $connection['graph_version'] ?: 'v26.0' }}</dd>
                </div>
            </dl>

            <p class="mt-3 text-[0.68rem] leading-relaxed text-muted/70">{{ $connection['whatsapp']['hint'] }}</p>
        </div>

        <div class="{{ $card }}">
            <div class="flex items-start justify-between gap-3">
                <span class="grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-sky-300">
                    <i data-lucide="webhook" class="size-5"></i>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.08em] {{ $connection['webhook']['state'] === 'ok' ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200' : 'border-white/10 bg-white/5 text-muted' }}">
                    <span class="size-1.5 rounded-full {{ $connection['webhook']['state'] === 'ok' ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                    {{ $connection['webhook']['label'] }}
                </span>
            </div>
            <h3 class="mt-4 text-sm font-semibold text-ink">Webhook Meta</h3>
            <p class="mt-0.5 text-xs font-medium {{ $stateText[$connection['webhook']['state']] ?? 'text-muted' }}">{{ $connection['webhook']['label'] }}</p>

            <dl class="mt-4 space-y-2 border-t border-white/5 pt-4 text-xs">
                <div>
                    <dt class="text-muted/70">URL callback</dt>
                    <dd class="mt-1 break-all rounded-lg border border-white/10 bg-night-950/60 px-2.5 py-2 font-mono text-[0.68rem] text-brand-200">{{ $connection['webhook_url'] }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Verifikasi signature</dt>
                    <dd class="text-right font-medium text-ink">X-Hub-Signature-256</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Verify token</dt>
                    <dd class="text-right font-medium text-ink">{{ $connection['webhook']['state'] === 'ok' ? 'Tersimpan' : 'Belum diisi' }}</dd>
                </div>
            </dl>

            <p class="mt-3 text-[0.68rem] leading-relaxed text-muted/70">{{ $connection['webhook']['hint'] }}</p>
        </div>

        <div class="{{ $card }}">
            <div class="flex items-start justify-between gap-3">
                <span class="grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-brand-200">
                    <i data-lucide="brain-circuit" class="size-5"></i>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.08em] {{ $connection['gemini']['state'] === 'ok' ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200' : 'border-amber-400/25 bg-amber-400/10 text-amber-200' }}">
                    <span class="size-1.5 rounded-full {{ $connection['gemini']['state'] === 'ok' ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                    {{ $connection['gemini']['label'] }}
                </span>
            </div>
            <h3 class="mt-4 text-sm font-semibold text-ink">Gemini API</h3>
            <p class="mt-0.5 text-xs font-medium {{ $stateText[$connection['gemini']['state']] ?? 'text-muted' }}">{{ $connection['gemini']['label'] }}</p>

            <dl class="mt-4 space-y-2 border-t border-white/5 pt-4 text-xs">
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Model</dt>
                    <dd class="text-right font-mono text-[0.7rem] text-brand-200">{{ $connection['gemini']['model'] ?: 'gemini-3.5-flash' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Kunci API</dt>
                    <dd class="text-right font-medium text-ink">{{ $connection['gemini']['state'] === 'ok' ? 'Tersimpan (tidak ditampilkan)' : 'Belum diisi' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted/70">Pemakaian bersama</dt>
                    <dd class="text-right font-medium text-ink">AI Assistant, Rangkuman, Materi</dd>
                </div>
            </dl>

            <p class="mt-3 text-[0.68rem] leading-relaxed text-muted/70">{{ $connection['gemini']['hint'] }}</p>
        </div>
    </section>

    <div class="mt-4 grid gap-4 lg:grid-cols-5">
        <section class="{{ $card }} lg:col-span-3" aria-label="Informasi konfigurasi">
            <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="key-round" class="size-4.5 text-amber-300"></i>
                Informasi Konfigurasi
            </h3>
            <p class="mt-1 text-xs text-muted">Hanya status keterisian. Nilai token dan secret tidak pernah dikirim ke browser.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[34rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="pb-2.5 pr-3 font-semibold">Variabel</th>
                            <th class="px-3 pb-2.5 font-semibold">Status</th>
                            <th class="pb-2.5 pl-3 text-right font-semibold">Jenis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($connection['config_rows'] as $row)
                            <tr>
                                <td class="py-2.5 pr-3">
                                    <code class="{{ $code }}">{{ $row['label'] }}</code>
                                </td>
                                <td class="px-3 py-2.5 text-xs {{ $stateText[$row['state']] ?? 'text-muted' }}">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="size-1.5 rounded-full {{ $row['state'] === 'ok' ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                        {{ $row['value'] }}
                                    </span>
                                </td>
                                <td class="py-2.5 pl-3 text-right text-[0.68rem] text-muted/60">
                                    {{ $row['secret'] ? 'Rahasia' : 'Publik' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-4 flex items-start gap-2 rounded-xl border border-white/10 bg-white/[0.02] px-3 py-2.5 text-[0.68rem] leading-relaxed text-muted">
                <i data-lucide="lock-keyhole" class="mt-0.5 size-3.5 shrink-0 text-brand-200"></i>
                Saat backend Agent 1 aktif, halaman ini membaca status dari konfigurasi server dan WhatsApp API. Jangan pernah menempelkan token ke halaman ini.
            </p>
        </section>

        <section class="{{ $card }} lg:col-span-2" aria-label="Panduan konfigurasi">
            <h3 class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                <i data-lucide="notebook-pen" class="size-4.5 text-brand-300"></i>
                Panduan Konfigurasi
            </h3>
            <p class="mt-1 text-xs text-muted">Langkah yang perlu disiapkan sebelum inbox menerima pesan nyata.</p>

            <ol class="mt-4 space-y-3.5">
                @foreach ([
                    ['Isi variabel lingkungan', 'Tambahkan kredensial WhatsApp Cloud API ke .env server, lalu jalankan php artisan config:clear.'],
                    ['Daftarkan webhook di Meta', 'Buka WhatsApp > Configuration di Meta App Dashboard, isi URL callback di atas dan verify token yang sama dengan .env.'],
                    ['Jalankan worker antrean', 'Balasan AI diproses lewat queue. Pastikan php artisan queue:work berjalan di server.'],
                    ['Uji percakapan', 'Kirim pesan ke nomor bisnis dari nomor pelanggan. Percakapan akan muncul di Inbox CS secara otomatis.'],
                ] as $index => [$title, $description])
                    <li class="flex gap-3">
                        <span class="grid size-6 shrink-0 place-items-center rounded-full border border-brand-400/25 bg-brand-500/10 text-[0.65rem] font-bold text-brand-200">
                            {{ $index + 1 }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-ink">{{ $title }}</p>
                            <p class="mt-0.5 text-[0.68rem] leading-relaxed text-muted/70">{{ $description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="mt-4 rounded-xl border border-amber-400/20 bg-amber-400/[0.06] px-3 py-2.5">
                <p class="flex items-start gap-2 text-[0.68rem] leading-relaxed text-amber-100/80">
                    <i data-lucide="triangle-alert" class="mt-0.5 size-3.5 shrink-0 text-amber-300"></i>
                    Balasan bebas hanya berlaku dalam 24 jam sejak pesan terakhir pelanggan. Di luar jendela itu gunakan template yang disetujui Meta.
                </p>
            </div>
        </section>
    </div>
@endsection
