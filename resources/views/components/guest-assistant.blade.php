@php
    $guestAssistantConfig = [
        'routes' => [
            'send' => route('guest-assistant.send'),
        ],
        'maxLength' => 1000,
        'welcome' => __('Halo! Saya EduMind AI Assistant, asisten virtual EduMindAI. Ada yang bisa saya bantu seputar pendaftaran, login, atau fitur belajar EduMindAI?'),
        'quickQuestions' => [
            __('Apa itu EduMindAI?'),
            __('Bagaimana cara mendaftar?'),
            __('Apa saja fitur EduMindAI?'),
            __('Bagaimana cara menggunakan EduMindAI?'),
        ],
        'strings' => [
            'tooLong' => __('Pertanyaan terlalu panjang. Maksimal 1.000 karakter.'),
            'rateLimit' => __('Terlalu banyak pertanyaan dalam waktu singkat. Tunggu sebentar lalu coba lagi.'),
            'invalid' => __('Pertanyaan tidak valid. Periksa kembali lalu coba lagi.'),
            'session' => __('Sesi halaman sudah berakhir. Muat ulang halaman lalu coba lagi.'),
            'unavailable' => __('Asisten AI sedang sibuk atau tidak tersedia. Coba lagi beberapa saat lagi.'),
            'network' => __('Koneksi ke asisten AI gagal. Periksa internetmu lalu coba lagi.'),
        ],
    ];
@endphp

<script>
    window.guestAssistantConfig = @js($guestAssistantConfig);
</script>

<div
    x-data="guestAssistant(window.guestAssistantConfig)"
    x-on:keydown.escape.window="open && closeChat()"
>
    {{-- Tombol pembuka --}}
    <button
        type="button"
        x-ref="launcher"
        x-show="!open"
        x-on:click="openChat()"
        x-bind:aria-expanded="open"
        aria-haspopup="dialog"
        aria-label="{{ __('Buka EduMind AI Assistant') }}"
        title="{{ __('EduMind AI Assistant') }}"
        class="group fixed bottom-[max(0.75rem,env(safe-area-inset-bottom))] right-[max(0.75rem,env(safe-area-inset-right))] z-40 grid size-12 place-items-center overflow-visible rounded-full border border-white/15 bg-night-800 text-ink shadow-[0_18px_45px_-15px_rgba(124,58,237,0.65)] ring-1 ring-white/10 transition duration-300 hover:-translate-y-0.5 hover:border-brand-300/40 hover:shadow-panel focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-950 sm:bottom-[max(1.5rem,env(safe-area-inset-bottom))] sm:right-[max(1.5rem,env(safe-area-inset-right))] sm:size-14"
    >
        <span aria-hidden="true" class="pointer-events-none absolute -inset-1 -z-10 rounded-full bg-brand-500/25 blur-md transition duration-300 group-hover:bg-brand-500/40"></span>

        <span class="relative size-full overflow-hidden rounded-full bg-night-900">
            <img
                src="{{ asset('images/edumindai-logo.png') }}"
                alt=""
                width="1536"
                height="1024"
                class="size-full object-cover object-top"
            >
        </span>

        <span aria-hidden="true" class="absolute bottom-0.5 right-0.5 size-3 rounded-full border-2 border-night-800 bg-emerald-400"></span>

        <span class="pointer-events-none absolute right-full top-1/2 mr-3 hidden -translate-y-1/2 whitespace-nowrap rounded-lg border border-white/10 bg-night-800/95 px-3 py-1.5 text-xs font-medium text-ink opacity-0 shadow-[0_12px_30px_-12px_rgba(0,0,0,0.9)] backdrop-blur transition duration-200 group-hover:opacity-100 group-focus-visible:opacity-100 sm:block">
            {{ __('EduMind AI Assistant') }}
        </span>
    </button>

    {{-- Jendela percakapan --}}
    <section
        x-show="open"
        x-cloak
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="translate-y-4 scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 scale-100 opacity-100"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="translate-y-0 scale-100 opacity-100"
        x-transition:leave-end="translate-y-4 scale-95 opacity-0"
        role="dialog"
        aria-label="{{ __('EduMind AI Assistant') }}"
        class="fixed bottom-[calc(5rem+env(safe-area-inset-bottom))] left-[max(0.75rem,env(safe-area-inset-left))] right-[max(0.75rem,env(safe-area-inset-right))] z-50 flex h-[min(31rem,calc(100dvh_-_7rem_-_env(safe-area-inset-bottom)))] flex-col overflow-hidden rounded-3xl border border-white/10 bg-night-900/95 shadow-[0_30px_90px_-25px_rgba(0,0,0,0.95)] backdrop-blur-2xl sm:bottom-[calc(6rem+env(safe-area-inset-bottom))] sm:left-auto sm:right-[max(1.5rem,env(safe-area-inset-right))] sm:w-[24rem]"
    >
        {{-- Header --}}
        <header class="flex shrink-0 items-center gap-3 border-b border-white/10 bg-night-900/80 px-3.5 py-3">
            <div class="relative grid size-10 shrink-0 place-items-center overflow-hidden rounded-2xl bg-brand-600 ring-1 ring-white/20">
                <img
                    src="{{ asset('images/edumindai-logo.png') }}"
                    alt=""
                    width="1536"
                    height="1024"
                    class="size-full scale-[1.35] object-cover object-top"
                >
                <span aria-hidden="true" class="absolute bottom-0.5 right-0.5 size-2.5 rounded-full border-2 border-night-900 bg-emerald-400"></span>
            </div>

            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-sm font-semibold tracking-tight text-ink">
                    {{ __('EduMind AI Assistant') }}
                </p>
                <p class="mt-0.5 flex items-center gap-1.5 text-[0.7rem] font-medium text-emerald-300">
                    <span class="relative flex size-1.5">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex size-1.5 rounded-full bg-emerald-400"></span>
                    </span>
                    {{ __('Online') }}
                </p>
            </div>

            <button
                type="button"
                x-on:click="clearChat()"
                aria-label="{{ __('Hapus percakapan') }}"
                title="{{ __('Hapus percakapan') }}"
                class="grid size-11 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-brand-400/40 hover:text-brand-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:size-8"
            >
                <i data-lucide="rotate-ccw" class="size-4"></i>
            </button>

            <button
                type="button"
                x-on:click="closeChat()"
                aria-label="{{ __('Tutup chatbot') }}"
                title="{{ __('Tutup chatbot') }}"
                class="grid size-11 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400/60 lg:size-8"
            >
                <i data-lucide="x" class="size-4"></i>
            </button>
        </header>

        {{-- Pesan --}}
        <div
            x-ref="scroller"
            role="log"
            aria-live="polite"
            aria-label="{{ __('Percakapan dengan EduMind AI Assistant') }}"
            class="chat-scroll min-h-0 flex-1 space-y-3 overflow-y-auto overscroll-contain px-3 py-3.5"
        >
            <template x-for="message in messages" :key="message.id">
                <div>
                    {{-- Pesan AI --}}
                    <div x-show="message.role === 'assistant'" class="flex items-start gap-2">
                        <span aria-hidden="true" class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-lg bg-brand-600 text-white ring-1 ring-white/20">
                            <svg viewBox="0 0 24 24" fill="none" class="size-3.5">
                                <path d="M12 2.4c.72 4.62 3.26 6.9 7.6 7.6-4.34.7-6.88 2.98-7.6 7.6-.72-4.62-3.26-6.9-7.6-7.6 4.34-.7 6.88-2.98 7.6-7.6Z" fill="currentColor" />
                            </svg>
                        </span>

                        <div class="min-w-0 max-w-[85%]">
                            <div class="whitespace-pre-line break-words rounded-2xl rounded-tl-md border border-white/10 bg-night-800/90 px-3.5 py-2.5 text-sm leading-relaxed text-ink/90 lg:text-[0.8rem]" x-text="message.content"></div>
                            <p class="mt-1 pl-1 text-[0.7rem] text-muted/50" x-text="message.time"></p>
                        </div>
                    </div>

                    {{-- Pesan pengguna --}}
                    <div x-show="message.role === 'user'" class="flex justify-end">
                        <div class="min-w-0 max-w-[85%]">
                            <div class="whitespace-pre-line break-words rounded-2xl rounded-tr-md bg-brand-600 px-3.5 py-2.5 text-sm leading-relaxed text-white lg:text-[0.8rem]" x-text="message.content"></div>
                            <p class="mt-1 pr-1 text-right text-[0.7rem] text-muted/50" x-text="message.time"></p>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Indikator AI mengetik --}}
            <div x-show="sending" x-cloak class="flex items-start gap-2" role="status" aria-label="{{ __('AI sedang mengetik') }}">
                <span aria-hidden="true" class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-lg bg-brand-600 text-white ring-1 ring-white/20">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5">
                        <path d="M12 2.4c.72 4.62 3.26 6.9 7.6 7.6-4.34.7-6.88 2.98-7.6 7.6-.72-4.62-3.26-6.9-7.6-7.6 4.34-.7 6.88-2.98 7.6-7.6Z" fill="currentColor" />
                    </svg>
                </span>

                <div class="rounded-2xl rounded-tl-md border border-white/10 bg-night-800/90 px-3.5 py-3">
                    <span class="flex items-center gap-1">
                        <span class="typing-dot size-1.5 rounded-full bg-brand-300"></span>
                        <span class="typing-dot size-1.5 rounded-full bg-brand-300"></span>
                        <span class="typing-dot size-1.5 rounded-full bg-brand-300"></span>
                    </span>
                </div>
            </div>

            {{-- Pertanyaan cepat --}}
            <div x-show="!hasUserMessage && !sending" x-cloak class="space-y-2 pt-1">
                <p class="px-1 text-[0.7rem] font-semibold uppercase tracking-[0.08em] text-muted/60">
                    {{ __('Pertanyaan cepat') }}
                </p>

                <div class="flex flex-wrap gap-1.5">
                    <template x-for="question in quickQuestions" :key="question">
                        <button
                            type="button"
                            x-on:click="ask(question)"
                            class="rounded-full border border-brand-400/25 bg-brand-500/10 px-3 py-2 text-left text-xs font-medium text-brand-100 transition hover:border-brand-300/40 hover:bg-brand-500/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300/60"
                            x-text="question"
                        ></button>
                    </template>
                </div>
            </div>
        </div>

        {{-- Error --}}
        <div
            x-show="error"
            x-cloak
            role="alert"
            class="mx-3 mb-2 rounded-xl border border-rose-400/25 bg-rose-500/10 px-3 py-2.5 text-xs leading-relaxed text-rose-200"
        >
            <div class="flex items-start gap-2">
                <i data-lucide="circle-alert" class="mt-px size-3.5 shrink-0"></i>

                <div class="min-w-0 flex-1">
                    <p x-text="error"></p>

                    <button
                        type="button"
                        x-show="failedMessage"
                        x-on:click="retry()"
                        class="mt-1.5 inline-flex items-center gap-1 font-semibold text-rose-100 underline underline-offset-2 transition hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/60"
                    >
                        <i data-lucide="rotate-ccw" class="size-3"></i>
                        {{ __('Coba lagi') }}
                    </button>
                </div>

                <button
                    type="button"
                    x-on:click="error = ''"
                    aria-label="{{ __('Tutup pesan error') }}"
                    class="grid size-9 shrink-0 place-items-center rounded-md text-rose-300/70 transition hover:text-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300/60"
                >
                    <i data-lucide="x" class="size-3.5"></i>
                </button>
            </div>
        </div>

        {{-- Input --}}
        <form x-on:submit.prevent="send()" class="shrink-0 border-t border-white/10 bg-night-950/60 p-2.5">
            <div class="flex items-end gap-2 rounded-2xl border border-white/10 bg-night-950/70 p-1.5 transition focus-within:border-brand-400/50 focus-within:ring-2 focus-within:ring-brand-500/20">
                <textarea
                    x-ref="input"
                    x-model="input"
                    x-on:input="autosize()"
                    x-on:keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); send(); }"
                    x-bind:maxlength="maxLength"
                    rows="1"
                    aria-label="{{ __('Tulis pertanyaan') }}"
                    placeholder="{{ __('Tanyakan sesuatu tentang EduMindAI...') }}"
                    class="max-h-24 min-h-11 flex-1 resize-none bg-transparent px-2 py-1.5 text-base leading-relaxed text-ink outline-none placeholder:text-muted/50 lg:min-h-[2.4rem] lg:text-[0.8rem]"
                ></textarea>

                <button
                    type="submit"
                    x-bind:disabled="!canSend"
                    aria-label="{{ __('Kirim pertanyaan') }}"
                    title="{{ __('Kirim') }}"
                    class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-600 text-white transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-not-allowed disabled:opacity-40 lg:size-9"
                >
                    <i data-lucide="send" class="size-4"></i>
                </button>
            </div>

            <p class="mt-1.5 px-1 text-[0.7rem] leading-relaxed text-muted/50">
                {{ __('AI dapat membuat kesalahan. Jangan pernah membagikan password atau OTP.') }}
            </p>
        </form>
    </section>
</div>
