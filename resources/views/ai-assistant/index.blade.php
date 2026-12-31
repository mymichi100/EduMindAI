@extends('layouts.chat')

@section('title', 'AI Assistant')

@php
    $aiAvatar = 'grid shrink-0 place-items-center rounded-xl bg-brand-600 text-white ring-1 ring-white/20';

    $chatConfig = [
        'conversations' => $conversations,
        'activeConversation' => $activeConversation,
        'initialMessages' => $initialMessages,
        'aiConfigured' => $aiConfigured,
        'maxLength' => 4000,
        'routes' => [
            'page' => route('ai-assistant.index'),
            'send' => route('ai-assistant.messages.send'),
            'stream' => route('ai-assistant.messages.stream'),
            'show' => route('ai-assistant.conversations.show', ['conversation' => '__ID__']),
            'destroy' => route('ai-assistant.conversations.destroy', ['conversation' => '__ID__']),
            'regenerate' => route('ai-assistant.conversations.regenerate', ['conversation' => '__ID__']),
        ],
        'suggestions' => [
            [
                'icon' => 'book-open',
                'label' => 'Jelaskan materi',
                'description' => 'Konsep yang belum kupahami',
                'prompt' => 'Tolong jelaskan materi pelajaran berikut dengan bahasa yang sederhana dan berikan contohnya: ',
            ],
            [
                'icon' => 'list-checks',
                'label' => 'Bantu soal',
                'description' => 'Pahami langkah penyelesaiannya',
                'prompt' => 'Aku punya soal yang belum bisa kukerjakan. Tolong bantu aku memahami soalnya dan jelaskan langkah penyelesaiannya: ',
            ],
            [
                'icon' => 'notebook-pen',
                'label' => 'Ringkas materi',
                'description' => 'Poin penting yang mudah diingat',
                'prompt' => 'Tolong ringkas materi berikut menjadi poin-poin penting dengan bahasa sederhana: ',
            ],
            [
                'icon' => 'calendar-days',
                'label' => 'Jadwal belajar',
                'description' => 'Susun rencana belajarku',
                'prompt' => 'Bantu aku menyusun jadwal belajar yang realistis untuk minggu ini. ',
            ],
        ],
    ];
@endphp

@section('content')
    <div x-data="aiAssistant(window.aiAssistantConfig)" class="h-full min-h-0">
        <div class="relative flex h-full min-h-0 overflow-hidden rounded-2xl border border-white/10 bg-night-900/40 shadow-panel">

            {{-- Backdrop riwayat (mobile) --}}
            <div
                x-show="historyOpen"
                x-cloak
                x-transition.opacity
                x-on:click="historyOpen = false"
                aria-hidden="true"
                class="absolute inset-0 z-20 bg-night-950/70 backdrop-blur-sm lg:hidden"
            ></div>

            {{-- Sidebar riwayat --}}
            <aside
                aria-label="Riwayat percakapan"
                x-bind:class="historyOpen ? 'translate-x-0 shadow-overlay' : '-translate-x-full lg:translate-x-0'"
                class="absolute inset-y-0 left-0 z-30 flex w-72 max-w-[82%] shrink-0 flex-col border-r border-white/10 bg-night-900/95 transition-transform duration-300 ease-out lg:static lg:z-auto lg:w-64 lg:max-w-none lg:bg-transparent"
            >
                <div class="flex items-center gap-2 border-b border-white/5 px-3 py-3">
                    <p class="flex min-w-0 items-center gap-1.5 text-[0.7rem] font-semibold uppercase tracking-[0.08em] text-muted/70">
                        <i data-lucide="history" class="size-3.5 text-brand-300"></i>
                        Riwayat Chat
                    </p>

                    <div class="ml-auto flex items-center gap-1">
                        <button
                            type="button"
                            x-on:click="newChat()"
                            title="Mulai chat baru"
                            aria-label="Mulai chat baru"
                            class="grid size-11 place-items-center rounded-lg border border-white/10 bg-white/5 lg:size-8 text-muted transition hover:border-brand-400/40 hover:text-brand-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <i data-lucide="plus" class="size-4"></i>
                        </button>
                        <button
                            type="button"
                            x-on:click="historyOpen = false"
                            aria-label="Tutup riwayat"
                            class="grid size-11 place-items-center rounded-lg border border-white/10 bg-white/5 lg:size-8 text-muted transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
                        >
                            <i data-lucide="x" class="size-4"></i>
                        </button>
                    </div>
                </div>

                <nav class="chat-scroll min-h-0 flex-1 space-y-1 overflow-y-auto px-2 py-2.5">
                    <template x-for="conversation in conversations" :key="conversation.id">
                        <div class="group relative">
                            <button
                                type="button"
                                x-on:click="openConversation(conversation.id)"
                                x-bind:class="activeId === conversation.id
                                    ? 'border-brand-400/30 bg-brand-500/15 text-ink'
                                    : 'border-transparent text-muted hover:border-white/10 hover:bg-white/5 hover:text-ink'"
                                class="w-full rounded-xl border px-3 py-2.5 pr-14 text-left outline-none transition lg:pr-10 focus-visible:ring-2 focus-visible:ring-brand-400/60"
                            >
                                <span class="block truncate text-[0.8rem] font-medium" x-text="conversation.title"></span>
                                <span class="mt-1 flex items-center gap-1.5 text-[0.7rem] text-muted/60">
                                    <i data-lucide="clock" class="size-3"></i>
                                    <span x-text="conversation.date_label"></span>
                                    <span aria-hidden="true">·</span>
                                    <span x-text="`${conversation.messages_count} pesan`"></span>
                                </span>
                            </button>

                            <button
                                type="button"
                                x-on:click.stop="askDelete(conversation.id)"
                                aria-label="Hapus percakapan"
                                title="Hapus percakapan"
                                class="absolute right-1.5 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-lg lg:size-7 text-muted/60 opacity-100 transition hover:bg-rose-500/15 hover:text-rose-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/60 lg:opacity-0 lg:group-hover:opacity-100 lg:group-focus-within:opacity-100"
                            >
                                <i data-lucide="trash-2" class="size-3.5"></i>
                            </button>
                        </div>
                    </template>

                    <div x-show="conversations.length === 0" x-cloak class="px-3 py-8 text-center">
                        <i data-lucide="message-circle" class="mx-auto size-6 text-muted/40"></i>
                        <p class="mt-2 text-xs leading-relaxed text-muted/60">
                            Belum ada riwayat. Mulai percakapan pertamamu dengan Mindy.
                        </p>
                    </div>
                </nav>

                <div class="border-t border-white/5 px-3 py-2.5">
                    <p class="flex items-center gap-1.5 text-[0.7rem] leading-relaxed text-muted/50">
                        <i data-lucide="database" class="size-3 shrink-0"></i>
                        Riwayat tersimpan otomatis di akunmu.
                    </p>
                </div>
            </aside>

            {{-- Area percakapan --}}
            <section class="relative flex min-h-0 min-w-0 flex-1 flex-col">
                {{-- Profil AI + aksi --}}
                <div class="flex shrink-0 items-center gap-3 border-b border-white/5 px-3 py-2.5 sm:px-5">
                    <div class="{{ $aiAvatar }} size-10">
                        <i data-lucide="sparkles" class="size-5"></i>
                    </div>

                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="flex items-center gap-1.5 text-sm font-semibold tracking-tight text-ink">
                            Mindy
                            <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-1.5 py-0.5 text-[0.7rem] font-semibold uppercase tracking-[0.1em] text-emerald-300">
                                <span class="size-1 rounded-full bg-emerald-400"></span>
                                Siap
                            </span>
                        </p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-muted">
                            AI Assistant EduMindAI
                            <span x-show="activeTitle" x-cloak>· <span x-text="activeTitle"></span></span>
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <button
                            type="button"
                            x-on:click="historyOpen = true"
                            aria-label="Buka riwayat percakapan"
                            title="Riwayat percakapan"
                            class="grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:hidden"
                        >
                            <i data-lucide="history" class="size-4"></i>
                        </button>

                        <button
                            type="button"
                            x-on:click="newChat()"
                            title="Chat baru"
                            class="inline-flex min-h-11 items-center gap-1.5 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-muted transition hover:border-brand-400/40 hover:text-brand-200 lg:min-h-0 lg:px-2.5" focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                        >
                            <i data-lucide="plus" class="size-4"></i>
                            <span class="hidden sm:inline">Chat Baru</span>
                        </button>

                        <button
                            type="button"
                            x-show="activeId !== null"
                            x-cloak
                            x-on:click="askDelete(activeId)"
                            title="Hapus percakapan ini"
                            class="grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-rose-400/40 hover:text-rose-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/60 lg:size-9"
                        >
                            <i data-lucide="trash-2" class="size-4"></i>
                            <span class="sr-only">Hapus percakapan ini</span>
                        </button>
                    </div>
                </div>

                {{-- Gulir ke pesan terbaru --}}
                <div class="pointer-events-none absolute inset-x-0 bottom-40 z-10 flex justify-center px-4">
                    <button
                        type="button"
                        x-show="!atBottom && messages.length > 0"
                        x-cloak
                        x-transition
                        x-on:click="scrollToBottom(true)"
                        class="pointer-events-auto inline-flex min-h-11 items-center gap-1.5 rounded-full border border-brand-400/30 bg-night-800/95 px-4 py-2.5 text-xs font-medium text-brand-100 shadow-lg backdrop-blur-xl transition hover:border-brand-300/50 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                    >
                        <i data-lucide="chevron-down" class="size-3.5"></i>
                        Pesan terbaru
                    </button>
                </div>

                {{-- Pesan --}}
                <div
                    x-ref="scroller"
                    x-on:scroll.debounce.80ms="onScroll()"
                    class="chat-scroll relative min-h-0 flex-1 overflow-y-auto px-3 py-4 sm:px-5 lg:px-8"
                >
                    {{-- Sambutan --}}
                    <div
                        x-show="messages.length === 0"
                        x-cloak
                        class="mx-auto flex min-h-full w-full max-w-2xl flex-col items-center justify-start py-6 text-center sm:justify-center sm:py-8"
                    >
                        <div class="{{ $aiAvatar }} size-16 rounded-2xl">
                            <i data-lucide="brain-circuit" class="size-8"></i>
                        </div>

                        <p class="mt-4 text-[0.7rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            AI Assistant EduMindAI
                        </p>
                        <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                            Hai, aku Mindy!
                        </h1>
                        <p class="mt-2 max-w-md text-sm leading-relaxed text-muted">
                            Asisten belajarmu di EduMindAI. Tanya materi apa saja, minta bantuan memahami soal,
                            atau minta ringkasan materi — aku siap membantu langkah demi langkah.
                        </p>
                        <p class="mx-auto mt-3 max-w-md break-words text-[0.7rem] leading-relaxed text-brand-200/80">
                            {{ __('Dipersonalisasi:') }} {{ $learningProfile['level'] }} &middot; {{ $learningProfile['style'] }}@if (! empty($learningProfile['subjects'])) &middot; {{ implode(', ', array_slice($learningProfile['subjects'], 0, 3)) }}@endif
                        </p>

                        <div class="mt-6 grid w-full gap-2.5 sm:grid-cols-2">
                            <template x-for="suggestion in suggestions" :key="suggestion.label">
                                <button
                                    type="button"
                                    x-on:click="useSuggestion(suggestion.prompt)"
                                    class="group flex items-start gap-3 rounded-xl border border-white/10 bg-night-800/80 p-3 text-left transition hover:border-brand-400/30 hover:bg-brand-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                >
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-500/15 text-brand-300 ring-1 ring-brand-400/20">
                                        <i x-bind:data-lucide="suggestion.icon" class="size-4"></i>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-[0.8rem] font-medium text-ink" x-text="suggestion.label"></span>
                                        <span class="mt-0.5 block text-[0.7rem] leading-relaxed text-muted/70" x-text="suggestion.description"></span>
                                    </span>
                                </button>
                            </template>
                        </div>

                        <p class="mt-5 flex items-center gap-1.5 text-[0.7rem] text-muted/50">
                            <i data-lucide="info" class="size-3.5 shrink-0"></i>
                            AI bisa membuat kesalahan. Periksa kembali informasi penting.
                        </p>
                    </div>

                    {{-- Daftar pesan --}}
                    <div class="mx-auto flex w-full max-w-3xl flex-col gap-5">
                        <template x-for="message in messages" :key="message.id">
                            <div>
                                {{-- Pesan pengguna --}}
                                <div x-show="message.role === 'user'" class="flex justify-end">
                                    <div class="max-w-[88%] sm:max-w-[80%]">
                                        <div class="rounded-2xl rounded-br-md bg-brand-600 px-4 py-2.5 text-sm leading-relaxed text-white">
                                            <p class="whitespace-pre-wrap break-words" x-text="message.content"></p>
                                        </div>
                                        <p class="mt-1 pr-1 text-right text-[0.7rem] text-muted/50" x-text="message.time"></p>
                                    </div>
                                </div>

                                {{-- Jawaban AI --}}
                                <div x-show="message.role === 'assistant'" class="flex items-start gap-2.5 sm:gap-3">
                                    <div class="{{ $aiAvatar }} mt-0.5 size-8">
                                        <i data-lucide="sparkles" class="size-4"></i>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 text-[0.7rem] text-muted/60">
                                            <span class="font-semibold text-brand-200">Mindy</span>
                                            <span x-text="message.time"></span>
                                        </div>

                                        <div class="chat-markdown mt-1 rounded-2xl rounded-tl-md border border-white/10 bg-night-800/80 px-3.5 py-3 sm:px-4" x-html="message.html"></div>

                                        <div class="mt-1.5 flex items-center gap-1">
                                            <button
                                                type="button"
                                                x-on:click="copy(message)"
                                                title="Salin jawaban"
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-[0.7rem] text-muted/60 transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                            >
                                                <span x-show="copiedId !== message.id">
                                                    <i data-lucide="copy" class="size-3.5"></i>
                                                </span>
                                                <span x-show="copiedId === message.id" x-cloak>
                                                    <i data-lucide="check" class="size-3.5 text-emerald-300"></i>
                                                </span>
                                                <span x-text="copiedId === message.id ? 'Tersalin' : 'Salin'"></span>
                                            </button>

                                            <button
                                                type="button"
                                                x-show="message.id === lastAssistantId && !sending && !regenerating"
                                                x-on:click="regenerate()"
                                                title="Buat ulang jawaban"
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-[0.7rem] text-muted/60 transition hover:bg-white/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60"
                                            >
                                                <i data-lucide="rotate-ccw" class="size-3.5"></i>
                                                Buat ulang
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Indikator AI mengetik (hilang begitu token pertama tampil) --}}
                        <div x-show="(sending && !streamStarted) || regenerating" x-cloak class="flex items-start gap-2.5 sm:gap-3">
                            <div class="{{ $aiAvatar }} mt-0.5 size-8">
                                <i data-lucide="sparkles" class="size-4"></i>
                            </div>
                            <div class="rounded-2xl rounded-tl-md border border-white/10 bg-night-800/80 px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <span class="typing-dot size-1.5 rounded-full bg-brand-300"></span>
                                    <span class="typing-dot size-1.5 rounded-full bg-brand-300"></span>
                                    <span class="typing-dot size-1.5 rounded-full bg-brand-300"></span>
                                </div>
                                <p class="mt-1.5 text-[0.7rem] text-muted/60">Mindy sedang menyusun jawaban...</p>
                            </div>
                        </div>
                    </div>

                    {{-- Memuat percakapan lama --}}
                    <div x-show="loadingConversation" x-cloak class="absolute inset-0 z-10 grid place-items-center bg-night-900/60 backdrop-blur-sm">
                        <div class="flex items-center gap-2 rounded-xl border border-white/10 bg-night-800/95 px-4 py-3 text-xs text-muted">
                            <i data-lucide="history" class="size-4 text-brand-300"></i>
                            Memuat percakapan...
                        </div>
                    </div>
                </div>

                {{-- Pesan error API --}}
                <div x-show="error" x-cloak class="mx-3 mb-2 flex items-start gap-2.5 rounded-xl border border-rose-400/30 bg-rose-500/10 px-3.5 py-2.5 sm:mx-5">
                    <i data-lucide="circle-alert" class="mt-0.5 size-4 shrink-0 text-rose-300"></i>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs leading-relaxed text-rose-200" x-text="error"></p>
                        <button
                            type="button"
                            x-show="retryable && activeId"
                            x-cloak
                            x-on:click="retry()"
                            class="mt-1.5 inline-flex items-center gap-1.5 rounded-lg border border-rose-300/30 bg-rose-400/10 px-2 py-1 text-[0.7rem] font-medium text-rose-200 transition hover:bg-rose-400/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/60"
                        >
                            <i data-lucide="rotate-ccw" class="size-3"></i>
                            Coba lagi
                        </button>
                    </div>
                    <button type="button" x-on:click="error = ''" aria-label="Tutup pesan error" class="shrink-0 rounded-lg p-1 text-rose-300/70 transition hover:text-rose-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/60">
                        <i data-lucide="x" class="size-3.5"></i>
                    </button>
                </div>

                {{-- Input chat --}}
                <div class="shrink-0 border-t border-white/5 bg-night-950/40 px-3 py-2.5 sm:px-5 sm:py-3">
                    <form x-on:submit.prevent="send()" class="mx-auto w-full max-w-3xl">
                        <div class="flex items-end gap-2 rounded-2xl border border-white/10 bg-night-900/80 p-1.5 transition focus-within:border-brand-400/50 focus-within:ring-2 focus-within:ring-brand-500/20">
                            <label for="ai-message" class="sr-only">Tulis pesan untuk AI Assistant</label>
                            <textarea
                                id="ai-message"
                                x-ref="input"
                                x-model="input"
                                x-bind:maxlength="maxLength"
                                x-on:input="autosize()"
                                x-on:keydown="onKeydown($event)"
                                rows="1"
                                placeholder="Tanya apa saja tentang pelajaranmu..."
                                class="max-h-44 min-h-11 flex-1 resize-none bg-transparent px-2.5 py-2 text-base leading-relaxed text-ink outline-none placeholder:text-muted/50 sm:min-h-10 sm:text-sm"
                            ></textarea>

                            <button
                                type="button"
                                x-show="sending || regenerating"
                                x-cloak
                                x-on:click="cancel()"
                                aria-label="Hentikan jawaban"
                                title="Hentikan jawaban"
                                class="grid size-11 shrink-0 place-items-center rounded-xl border border-rose-400/30 bg-rose-500/10 text-rose-200 lg:size-10 transition hover:bg-rose-500/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300"
                            >
                                <i data-lucide="square" class="size-3.5"></i>
                            </button>

                            <button
                                type="submit"
                                x-bind:disabled="!canSend"
                                aria-label="Kirim pesan"
                                class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-600 text-white lg:size-10 ring-1 ring-white/10 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-not-allowed disabled:opacity-40"
                            >
                                <i data-lucide="send" class="size-4.5"></i>
                            </button>
                        </div>

                        <div class="mt-1.5 flex flex-wrap items-center justify-between gap-x-3 gap-y-1 px-1 text-[0.7rem] text-muted/60">
                            <p class="flex flex-wrap items-center gap-1.5">
                                <kbd class="rounded border border-white/10 bg-white/5 px-1 py-0.5 font-sans">Enter</kbd>
                                kirim
                                <span aria-hidden="true">·</span>
                                <kbd class="rounded border border-white/10 bg-white/5 px-1 py-0.5 font-sans">Shift + Enter</kbd>
                                baris baru
                            </p>
                            <p x-show="input.length > 0" x-cloak>
                                <span x-text="input.length.toLocaleString('id-ID')"></span> /
                                <span x-text="maxLength.toLocaleString('id-ID')"></span>
                            </p>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        {{-- Konfirmasi hapus percakapan --}}
        <div
            x-show="deleteTarget !== null"
            x-cloak
            x-transition.opacity
            x-on:keydown.escape.window="cancelDelete()"
            class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-night-950/80 px-4 pt-[max(1rem,env(safe-area-inset-top))] pb-[max(1rem,env(safe-area-inset-bottom))] backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-labelledby="hapus-percakapan-judul"
        >
            <div x-on:click.outside="cancelDelete()" class="max-h-[calc(100dvh-2rem-env(safe-area-inset-top)-env(safe-area-inset-bottom))] w-full max-w-sm overflow-y-auto overscroll-contain rounded-2xl border border-white/10 bg-night-800/95 p-5 shadow-[0_30px_90px_-20px_rgba(0,0,0,1)]">
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-rose-500/15 text-rose-300 ring-1 ring-rose-400/25">
                        <i data-lucide="trash-2" class="size-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="hapus-percakapan-judul" class="text-base font-semibold tracking-tight text-ink">Hapus percakapan?</h2>
                        <p class="mt-1 text-xs leading-relaxed text-muted">
                            Seluruh pesan pada percakapan ini akan dihapus permanen dan tidak bisa dikembalikan.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        x-on:click="cancelDelete()"
                        x-bind:disabled="deleting"
                        class="min-h-11 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 disabled:opacity-60"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        x-on:click="confirmDelete()"
                        x-bind:disabled="deleting"
                        class="inline-flex min-h-11 items-center gap-1.5 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300 disabled:cursor-wait disabled:opacity-70"
                    >
                        <i data-lucide="trash-2" class="size-3.5"></i>
                        <span x-text="deleting ? 'Menghapus...' : 'Hapus'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.aiAssistantConfig = {!! json_encode($chatConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    </script>
@endsection
