@extends('layouts.admin')

@section('title', 'Pengaturan AI Assistant')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $checkbox = 'mt-0.5 size-4 rounded border-white/20 bg-night-900 text-brand-500';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Pengaturan AI Assistant</h2>
            <p class="mt-1 text-sm text-muted">Status AI, kontak admin untuk eskalasi, dan ambang keyakinan jawaban.</p>
        </div>
        <a href="{{ route('admin.whatsapp.inbox') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
            <i data-lucide="inbox" class="size-4"></i>
            Inbox WhatsApp CS
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik AI">
        @foreach ([
            ['Pengetahuan aktif', $stats['knowledge_active'].' / '.$stats['knowledge_total'], 'database', 'text-brand-200'],
            ['Pencarian 30 hari', $stats['searches_30'], 'search', 'text-sky-200'],
            ['Eskalasi web', $stats['escalated_web'], 'triangle-alert', 'text-amber-200'],
            ['Antrean WhatsApp', $stats['waiting_whatsapp'], 'headset', 'text-emerald-200'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ $value }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <form method="POST" action="{{ route('admin.ai-assistant.settings.update') }}" class="mt-5 grid gap-5 lg:grid-cols-3">
        @csrf
        @method('PUT')

        <div class="{{ $card }} space-y-4 lg:col-span-2">
            <h3 class="text-base font-semibold tracking-tight text-ink">Status &amp; Keyakinan</h3>

            <label class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                <input type="checkbox" name="ai_enabled" value="1" @checked($settings['ai_enabled'] === '1') class="{{ $checkbox }}">
                <span>
                    <span class="block text-sm font-medium text-ink">AI Assistant aktif</span>
                    <span class="mt-0.5 block text-[0.7rem] leading-relaxed text-muted/70">Berlaku untuk AI Assistant web, chatbot Login/Register, dan balasan WhatsApp. Bila dimatikan, pesan WhatsApp tetap masuk ke antrean admin.</span>
                </span>
            </label>

            <label class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                <input type="checkbox" name="knowledge_base_enabled" value="1" @checked($settings['knowledge_base_enabled'] === '1') class="{{ $checkbox }}">
                <span>
                    <span class="block text-sm font-medium text-ink">Gunakan Knowledge Base (RAG)</span>
                    <span class="mt-0.5 block text-[0.7rem] leading-relaxed text-muted/70">Bila aktif, AI mencari entri relevan lebih dulu lalu memakai isinya sebagai konteks jawaban. Bila nonaktif, AI memakai pengetahuan umum dan aturan dasarnya.</span>
                </span>
            </label>

            <div>
                <label for="min_confidence" class="mb-1.5 block text-xs font-medium text-muted">Tingkat keyakinan minimum AI</label>
                <div class="flex items-center gap-3">
                    <input id="min_confidence" name="min_confidence" type="number" min="0" max="100" value="{{ old('min_confidence', $settings['min_confidence']) }}" required class="{{ $input }} max-w-32">
                    <span class="text-xs text-muted">0–100</span>
                </div>
                <p class="mt-1 text-[0.7rem] leading-relaxed text-muted/70">Jika AI menandai keyakinannya di bawah nilai ini, jawaban diganti dengan pesan pengalihan ke admin.</p>
                @error('min_confidence')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
            </div>

            <div class="border-t border-white/5 pt-4">
                <h4 class="text-sm font-semibold text-ink">Kontak Admin (Eskalasi)</h4>
                <p class="mt-1 text-[0.7rem] text-muted/70">Dipakai pada pesan pengalihan dan tombol WhatsApp. Jangan tulis nomor secara permanen di kode.</p>

                <div class="mt-3 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="admin_name" class="mb-1.5 block text-xs font-medium text-muted">Nama admin <span class="text-rose-300" aria-hidden="true">*</span></label>
                        <input id="admin_name" name="admin_name" type="text" value="{{ old('admin_name', $settings['admin_name']) }}" required maxlength="100" class="{{ $input }} @error('admin_name') border-rose-400/60 @enderror">
                        @error('admin_name')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="admin_whatsapp" class="mb-1.5 block text-xs font-medium text-muted">Nomor WhatsApp admin</label>
                        <input id="admin_whatsapp" name="admin_whatsapp" type="text" value="{{ old('admin_whatsapp', $settings['admin_whatsapp']) }}" maxlength="30" placeholder="6281234567890" class="{{ $input }} @error('admin_whatsapp') border-rose-400/60 @enderror">
                        <p class="mt-1 text-[0.7rem] text-muted/70">Format internasional, contoh 6281234567890. Tautan wa.me dibentuk otomatis.</p>
                        @error('admin_whatsapp')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>

                @if ($adminWhatsappLabel !== '-')
                    <p class="mt-2 text-[0.7rem] text-emerald-200/80">Nomor aktif saat ini: {{ $adminWhatsappLabel }}</p>
                @else
                    <p class="mt-2 text-[0.7rem] text-amber-200/80">Nomor belum diatur. Pesan pengalihan tetap tampil, tetapi tautan WhatsApp tidak dibuat.</p>
                @endif

                <div class="mt-3">
                    <label for="handoff_message" class="mb-1.5 block text-xs font-medium text-muted">Pesan pengalihan <span class="text-rose-300" aria-hidden="true">*</span></label>
                    <textarea id="handoff_message" name="handoff_message" rows="9" required maxlength="2000" class="{{ $input }} leading-relaxed @error('handoff_message') border-rose-400/60 @enderror">{{ old('handoff_message', $settings['handoff_message']) }}</textarea>
                    <p class="mt-1 text-[0.7rem] text-muted/70">Gunakan <code class="font-mono">{admin_name}</code> dan <code class="font-mono">{admin_whatsapp}</code> untuk mengisi nama dan nomor dari pengaturan ini.</p>
                    @error('handoff_message')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="{{ $card }}">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                    <i data-lucide="brain-circuit" class="size-4 text-brand-200"></i>
                    Gemini API
                </h3>
                <dl class="mt-3 space-y-2 text-xs">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted/70">Kunci API</dt>
                        <dd class="text-right font-medium {{ $geminiConfigured ? 'text-emerald-200' : 'text-amber-200' }}">{{ $geminiConfigured ? 'Tersimpan (tidak ditampilkan)' : 'Belum diisi' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted/70">Model</dt>
                        <dd class="text-right font-mono text-[0.7rem] text-brand-200">{{ $geminiModel }}</dd>
                    </div>
                </dl>
                <p class="mt-3 text-[0.68rem] leading-relaxed text-muted/70">
                    Kunci API hanya dibaca dari <code class="font-mono">GEMINI_API_KEY</code> di <code class="font-mono">.env</code> server, tidak disimpan di database maupun ditampilkan ke pengguna.
                </p>
            </div>

            <div class="{{ $card }}">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                    <i data-lucide="database" class="size-4 text-amber-300"></i>
                    Sumber Pengetahuan
                </h3>
                <p class="mt-2 text-[0.7rem] leading-relaxed text-muted/70">Perbarui pengetahuan saat ada fitur baru atau dokumentasi berubah. Nonaktifkan entri lama agar tidak dipakai lagi.</p>
                <div class="mt-3 flex flex-col gap-2">
                    <a href="{{ route('admin.ai-assistant.knowledge.index') }}" class="inline-flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink">
                        Kelola Knowledge Base
                        <i data-lucide="chevron-right" class="size-3.5"></i>
                    </a>
                    <a href="{{ route('admin.ai-assistant.conversations.index') }}" class="inline-flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-medium text-muted transition hover:border-white/20 hover:text-ink">
                        Riwayat Percakapan AI
                        <i data-lucide="chevron-right" class="size-3.5"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
