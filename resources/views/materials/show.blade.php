@extends('layouts.app')

@section('title', $document->title)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-wait disabled:opacity-70';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink disabled:cursor-wait disabled:opacity-70';
    $chatMessages = $messages->map(fn ($message) => ['role' => $message->role, 'content' => $message->content])->values();
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('materials.index') }}" class="rounded transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="truncate text-brand-200">{{ \Illuminate\Support\Str::limit($document->title, 60) }}</span>
    </nav>

    <header class="relative mt-3 overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-7">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -right-20 -top-24 size-64 rounded-full bg-brand-500/15 blur-[90px]"></div>
            <div class="absolute inset-x-10 top-0 h-px bg-linear-to-r from-transparent via-brand-400/60 to-transparent"></div>
        </div>

        <div class="relative">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-brand-200">
                    <i data-lucide="{{ $document->isAi ? 'sparkles' : 'book-open' }}" class="size-3"></i>
                    {{ $document->category ?? 'Materi' }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted">
                    <i data-lucide="graduation-cap" class="size-3"></i>
                    {{ $document->gradeLabel() }}
                </span>
                @if ($document->isAi)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-400/25 bg-sky-400/10 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-sky-200">
                        <i data-lucide="brain-circuit" class="size-3"></i>
                        {{ __('Dibuat AI') }}
                    </span>
                @endif
                @if ($progress->isCompleted())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-emerald-200">
                        <i data-lucide="circle-check" class="size-3"></i>
                        {{ __('Selesai') }}
                    </span>
                @endif
            </div>

            <h1 class="mt-3 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">{{ $document->title }}</h1>

            @if ($document->description)
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-brand-100/75">{{ $document->description }}</p>
            @endif
        </div>
    </header>

    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            @if ($document->objectives !== [])
                <section class="{{ $card }}" aria-labelledby="tujuan-belajar">
                    <h2 id="tujuan-belajar" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="target" class="size-4 text-brand-300"></i>
                        {{ __('Tujuan pembelajaran') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($document->objectives as $objective)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="mt-0.5 size-4 shrink-0 text-emerald-300"></i>
                                <span>{{ $objective }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @foreach ($document->sections as $index => $section)
                <section class="{{ $card }}" @if ($section['heading']) aria-labelledby="materi-subbab-{{ $index }}" @endif>
                    @if ($section['heading'])
                        <h2 id="materi-subbab-{{ $index }}" class="text-base font-semibold tracking-tight text-ink">{{ $section['heading'] }}</h2>
                    @else
                        <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Pembahasan materi') }}</h2>
                    @endif
                    <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $section['body'] }}</div>
                </section>
            @endforeach

            @if ($document->examples !== [])
                <section class="{{ $card }}" aria-labelledby="contoh-soal">
                    <h2 id="contoh-soal" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="file-question" class="size-4 text-brand-300"></i>
                        {{ __('Contoh soal dan pembahasan') }}
                    </h2>

                    <div class="mt-3 space-y-3">
                        @foreach ($document->examples as $example)
                            <div class="rounded-xl border border-white/5 bg-night-900/40 p-4">
                                <p class="text-sm font-medium text-ink">{{ $example['question'] }}</p>
                                <div class="mt-2 border-t border-white/5 pt-2">
                                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-brand-200/80">{{ __('Pembahasan') }}</p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $example['answer'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($document->applications !== [])
                <section class="{{ $card }}" aria-labelledby="penerapan">
                    <h2 id="penerapan" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="globe-2" class="size-4 text-brand-300"></i>
                        {{ __('Penerapan dalam kehidupan sehari-hari') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($document->applications as $application)
                            <li class="flex items-start gap-2">
                                <i data-lucide="arrow-right" class="mt-0.5 size-4 shrink-0 text-brand-300"></i>
                                <span>{{ $application }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($document->keyPoints !== [])
                <section class="rounded-2xl border border-amber-300/20 bg-amber-300/[0.06] p-5 backdrop-blur-xl sm:p-6" aria-labelledby="poin-penting">
                    <h2 id="poin-penting" class="flex items-center gap-2 text-base font-semibold tracking-tight text-amber-100">
                        <i data-lucide="lightbulb" class="size-4 text-amber-200"></i>
                        {{ __('Poin penting') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-amber-50/80">
                        @foreach ($document->keyPoints as $point)
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-amber-300"></span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($document->conclusion)
                <section class="{{ $card }}" aria-labelledby="kesimpulan">
                    <h2 id="kesimpulan" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="flag" class="size-4 text-brand-300"></i>
                        {{ __('Kesimpulan') }}
                    </h2>
                    <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $document->conclusion }}</div>
                </section>
            @endif

            <section class="{{ $card }}" aria-labelledby="rangkuman-materi">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="rangkuman-materi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="notebook-pen" class="size-4 text-brand-300"></i>
                        {{ __('Rangkuman AI') }}
                    </h2>

                    <form method="POST" action="{{ route('materials.summary', [$document->type, $document->id]) }}" x-data="{ busy: false }" x-on:submit="busy = true">
                        @csrf
                        <button type="submit" class="{{ $secondary }}" x-bind:disabled="busy">
                            <i data-lucide="sparkles" class="size-4"></i>
                            <span x-text="busy ? __t('Menyusun rangkuman...') : __t('{{ $summary ? 'Buat ulang' : 'Buat rangkuman' }}')">{{ $summary ? __('Buat ulang') : __('Buat rangkuman') }}</span>
                        </button>
                    </form>
                </div>

                @error('summary')
                    <p class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-3 py-2 text-xs leading-relaxed text-rose-200">{{ $message }}</p>
                @enderror

                @if ($summary)
                    <div class="mt-3 whitespace-pre-line rounded-xl border border-white/5 bg-night-900/40 p-4 text-sm leading-relaxed text-muted">{{ $summary->content }}</div>
                    <p class="mt-2 text-[0.68rem] text-muted/60">{{ __('Disimpan di akunmu. Kamu juga bisa mengelola rangkuman di halaman Rangkuman AI.') }}</p>
                @else
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ __('Belum ada rangkuman. Klik "Buat rangkuman" dan AI akan merangkum materi ini untukmu.') }}</p>
                @endif
            </section>

            @if ($related->isNotEmpty())
                <section aria-labelledby="materi-terkait">
                    <h2 id="materi-terkait" class="text-base font-semibold tracking-tight text-ink">{{ __('Materi terkait') }}</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach ($related as $item)
                            <a href="{{ $item->url() }}" class="group rounded-xl border border-white/10 bg-night-800/40 p-4 transition hover:border-brand-400/30 hover:bg-white/[0.04]">
                                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-brand-200">{{ $item->category }}</p>
                                <p class="mt-1 text-sm font-medium leading-snug text-ink group-hover:text-brand-100">{{ $item->title }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $item->gradeLabel() }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-5">
            <section class="{{ $card }}" aria-labelledby="progres-materi">
                <h2 id="progres-materi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="chart-column" class="size-4 text-brand-300"></i>
                    {{ __('Progresmu') }}
                </h2>

                <div class="mt-3">
                    <div class="flex items-center justify-between text-xs text-muted">
                        <span>{{ $progress->isCompleted() ? 'Sudah selesai dipelajari' : 'Sedang dipelajari' }}</span>
                        <span class="font-semibold text-ink">{{ $progress->progress }}%</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuenow="{{ $progress->progress }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600" style="width: {{ min(100, (int) $progress->progress) }}%"></div>
                    </div>
                </div>

                <div class="mt-4 grid gap-2">
                    <form method="POST" action="{{ route('materials.progress', [$document->type, $document->id]) }}">
                        @csrf
                        <input type="hidden" name="status" value="{{ $progress->isCompleted() ? 'in_progress' : 'completed' }}">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-medium transition {{ $progress->isCompleted() ? 'border-white/10 bg-white/5 text-muted hover:border-white/20 hover:text-ink' : 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/15' }}">
                            <i data-lucide="{{ $progress->isCompleted() ? 'rotate-ccw' : 'check' }}" class="size-4"></i>
                            {{ $progress->isCompleted() ? 'Tandai belum selesai' : 'Tandai selesai' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('materials.favorite', [$document->type, $document->id]) }}">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-medium transition {{ $favorite ? 'border-amber-300/30 bg-amber-300/10 text-amber-200 hover:bg-amber-300/15' : 'border-white/10 bg-white/5 text-muted hover:border-white/20 hover:text-ink' }}">
                            <i data-lucide="star" class="size-4"></i>
                            {{ $favorite ? 'Hapus dari favorit' : 'Simpan ke favorit' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('materials.planner', [$document->type, $document->id]) }}">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink">
                            <i data-lucide="calendar-days" class="size-4"></i>
                            {{ __('Tambah ke Study Planner') }}
                        </button>
                    </form>
                </div>
            </section>

            <section class="{{ $card }}" aria-labelledby="uji-pemahaman">
                <h2 id="uji-pemahaman" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="list-checks" class="size-4 text-brand-300"></i>
                    {{ __('Uji pemahaman') }}
                </h2>
                <p class="mt-1 text-xs leading-relaxed text-muted">{{ __('Buat 5 soal pilihan ganda dari materi ini. Nilai dan pembahasan muncul setelah selesai.') }}</p>

                @error('quiz')
                    <p class="mt-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-3 py-2 text-xs leading-relaxed text-rose-200">{{ $message }}</p>
                @enderror

                <form method="POST" action="{{ route('materials.quiz', [$document->type, $document->id]) }}" x-data="{ busy: false }" x-on:submit="busy = true" class="mt-3">
                    @csrf
                    <button type="submit" class="{{ $primary }} w-full" x-bind:disabled="busy">
                        <i data-lucide="sparkles" class="size-4"></i>
                        <span x-text="busy ? __t('AI menyusun soal...') : __t('Buat kuis dari materi ini')">{{ __('Buat kuis dari materi ini') }}</span>
                    </button>
                </form>
            </section>

            <section
                class="{{ $card }}"
                aria-labelledby="ai-tutor"
                x-data="{
                    endpoint: '{{ route('materials.ask', [$document->type, $document->id]) }}',
                    messages: JSON.parse(document.getElementById('tutor-initial').textContent),
                    question: '',
                    loading: false,
                    error: '',
                    async send() {
                        const text = this.question.trim();
                        if (text === '' || this.loading) {
                            return;
                        }
                        this.error = '';
                        this.messages.push({ role: 'user', content: text });
                        this.question = '';
                        this.loading = true;
                        this.scrollToBottom();
                        try {
                            const response = await fetch(this.endpoint, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: JSON.stringify({ question: text }),
                            });
                            const data = await response.json().catch(() => ({}));
                            if (!response.ok) {
                                throw new Error(data.message || 'AI Tutor sedang tidak tersedia. Coba lagi.');
                            }
                            this.messages.push({ role: 'assistant', content: data.answer });
                        } catch (error) {
                            this.error = error.message;
                        } finally {
                            this.loading = false;
                            this.scrollToBottom();
                        }
                    },
                    scrollToBottom() {
                        this.$nextTick(() => {
                            if (this.$refs.list) {
                                this.$refs.list.scrollTop = this.$refs.list.scrollHeight;
                            }
                        });
                    },
                }"
            >
                <h2 id="ai-tutor" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="message-circle" class="size-4 text-brand-300"></i>
                    {{ __('AI Tutor') }}
                </h2>
                <p class="mt-1 text-xs leading-relaxed text-muted">{{ __('Tanya apa pun tentang materi ini. AI menjawab berdasarkan isi materi yang sedang kamu buka.') }}</p>

                <script type="application/json" id="tutor-initial">{!! json_encode($chatMessages, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

                <div x-ref="list" class="mt-3 max-h-80 space-y-2 overflow-y-auto pr-1" aria-live="polite">
                    <template x-if="messages.length === 0">
                        <p class="rounded-xl border border-dashed border-white/10 px-3 py-3 text-xs leading-relaxed text-muted">
                            {{ __('Contoh: "Jelaskan dengan bahasa yang lebih sederhana", "Beri satu contoh tambahan", atau "Mengapa jawabannya begitu?"') }}
                        </p>
                    </template>

                    <template x-for="(message, index) in messages" :key="index">
                        <div class="flex" x-bind:class="message.role === 'user' ? 'justify-end' : 'justify-start'">
                            <p
                                class="max-w-[92%] whitespace-pre-line rounded-xl px-3 py-2 text-xs leading-relaxed"
                                x-bind:class="message.role === 'user' ? 'bg-brand-500/20 text-brand-50' : 'border border-white/5 bg-night-900/50 text-muted'"
                                x-text="message.content"
                            ></p>
                        </div>
                    </template>

                    <template x-if="loading">
                        <div class="flex items-center gap-1.5 rounded-xl border border-white/5 bg-night-900/50 px-3 py-2 text-xs text-muted">
                            <span class="size-1.5 animate-bounce rounded-full bg-brand-300"></span>
                            <span class="size-1.5 animate-bounce rounded-full bg-brand-300 [animation-delay:120ms]"></span>
                            <span class="size-1.5 animate-bounce rounded-full bg-brand-300 [animation-delay:240ms]"></span>
                            <span class="ml-1">{{ __('AI sedang mengetik...') }}</span>
                        </div>
                    </template>
                </div>

                <p x-show="error" x-cloak x-text="error" class="mt-2 rounded-xl border border-rose-400/20 bg-rose-400/10 px-3 py-2 text-xs leading-relaxed text-rose-200"></p>

                <form x-on:submit.prevent="send" class="mt-3 space-y-2">
                    <label for="tutor-question" class="sr-only">{{ __('Pertanyaan untuk AI Tutor') }}</label>
                    <textarea
                        id="tutor-question"
                        x-model="question"
                        rows="2"
                        maxlength="1000"
                        placeholder="{{ __('Tulis pertanyaanmu...') }}"
                        class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3 py-2 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30"
                        x-on:keydown.enter.prevent="if (! $event.shiftKey) send()"
                    ></textarea>
                    <button type="submit" class="{{ $primary }} w-full" x-bind:disabled="loading || question.trim() === ''">
                        <i data-lucide="send" class="size-4"></i>
                        <span x-text="loading ? __t('Menunggu jawaban...') : __t('Tanya AI')">{{ __('Tanya AI') }}</span>
                    </button>
                </form>
            </section>
        </aside>
    </div>
@endsection
