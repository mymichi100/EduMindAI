@extends('layouts.app')

@section('title', $material->title)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-wait disabled:opacity-70';
    $chip = 'inline-flex items-center justify-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-muted transition hover:border-brand-400/40 hover:text-ink disabled:cursor-wait disabled:opacity-70';
    $chatMessages = $messages->map(fn ($message) => ['role' => $message->role, 'content' => $message->content])->values();
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('library.index') }}" class="rounded transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        @if ($subject)
            <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
            <a href="{{ route('library.index', ['kategori' => $subject->slug]) }}" class="rounded transition hover:text-ink">{{ $subject->name }}</a>
        @endif
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="truncate text-brand-200">{{ $material->title }}</span>
    </nav>

    <header class="relative mt-3 overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-7">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -right-20 -top-24 size-64 rounded-full bg-brand-500/15 blur-[90px]"></div>
            <div class="absolute inset-x-10 top-0 h-px bg-linear-to-r from-transparent via-brand-400/60 to-transparent"></div>
        </div>

        <div class="relative">
            <div class="flex flex-wrap items-center gap-2">
                @if ($subject)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-brand-200">
                        <i data-lucide="book-open" class="size-3"></i>
                        {{ $subject->name }}
                    </span>
                @endif
                @if ($chapter)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted">
                        <i data-lucide="layers" class="size-3"></i>
                        {{ $chapter->title }}
                    </span>
                @endif
                @if ($progress->isCompleted())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-emerald-200">
                        <i data-lucide="circle-check" class="size-3"></i>
                        {{ __('Selesai') }}
                    </span>
                @endif
            </div>

            <h1 class="mt-3 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">{{ $material->title }}</h1>

            @if ($material->description)
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-brand-100/75">{{ $material->description }}</p>
            @endif

            @if ($material->imageUrl())
                <img src="{{ $material->imageUrl() }}" alt="Ilustrasi {{ $material->title }}" class="mt-4 max-h-80 w-full rounded-2xl border border-white/10 object-cover" loading="lazy">
            @endif

            <div class="mt-4">
                <div class="flex items-center justify-between text-xs text-muted">
                    <span>{{ $progress->isCompleted() ? 'Materi sudah selesai dipelajari' : 'Progres materi' }}</span>
                    <span class="font-semibold text-ink">{{ $progress->progress }}%</span>
                </div>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuenow="{{ $progress->progress }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-linear-to-r from-brand-400 to-brand-600" style="width: {{ min(100, (int) $progress->progress) }}%"></div>
                </div>
            </div>
        </div>
    </header>

    <div class="mt-6 grid gap-5 lg:grid-cols-12">
        <main class="space-y-5 lg:col-span-8">
            @if ($material->objectives() !== [])
                <section class="{{ $card }}" id="tujuan" aria-labelledby="tujuan-pembelajaran">
                    <h2 id="tujuan-pembelajaran" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="target" class="size-4 text-brand-300"></i>
                        {{ __('Tujuan pembelajaran') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($material->objectives() as $objective)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="mt-1 size-3.5 shrink-0 text-brand-300"></i>
                                <span>{{ $objective }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($material->competencies() !== [])
                <section class="{{ $card }}" id="kompetensi" aria-labelledby="kompetensi-materi">
                    <h2 id="kompetensi-materi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="award" class="size-4 text-brand-300"></i>
                        {{ __('Kompetensi yang akan diperoleh') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($material->competencies() as $competency)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="mt-1 size-3.5 shrink-0 text-brand-300"></i>
                                <span>{{ $competency }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($material->introduction() !== '')
                <section class="{{ $card }}" id="pengantar" aria-labelledby="pengantar-materi">
                    <h2 id="pengantar-materi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="info" class="size-4 text-brand-300"></i>
                        {{ __('Materi pengantar') }}
                    </h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $material->introduction() }}</div>
                </section>
            @endif

            @foreach ($material->theory() as $index => $section)
                <section class="{{ $card }}" id="teori-{{ $index }}" aria-labelledby="teori-judul-{{ $index }}">
                    <h2 id="teori-judul-{{ $index }}" class="text-base font-semibold tracking-tight text-ink">{{ $section['heading'] }}</h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $section['body'] }}</div>
                </section>
            @endforeach

            @if ($material->keyTerms() !== [])
                <section class="{{ $card }}" id="istilah" aria-labelledby="istilah-penting">
                    <h2 id="istilah-penting" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="bookmark" class="size-4 text-brand-300"></i>
                        {{ __('Istilah penting') }}
                    </h2>
                    <dl class="mt-3 divide-y divide-white/5">
                        @foreach ($material->keyTerms() as $term)
                            <div class="py-2.5 first:pt-0 last:pb-0">
                                <dt class="text-sm font-medium text-ink">{{ $term['term'] }}</dt>
                                <dd class="mt-0.5 text-sm leading-relaxed text-muted">{{ $term['definition'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            @if ($material->applications() !== [])
                <section class="{{ $card }}" id="penerapan" aria-labelledby="penerapan-sehari-hari">
                    <h2 id="penerapan-sehari-hari" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="globe-2" class="size-4 text-brand-300"></i>
                        {{ __('Penerapan dalam kehidupan sehari-hari') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($material->applications() as $application)
                            <li class="flex items-start gap-2">
                                <i data-lucide="arrow-right" class="mt-1 size-3.5 shrink-0 text-brand-300"></i>
                                <span>{{ $application }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($material->examples() !== [])
                <section class="{{ $card }}" id="contoh" aria-labelledby="contoh-soal-pembahasan">
                    <h2 id="contoh-soal-pembahasan" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="file-question" class="size-4 text-brand-300"></i>
                        {{ __('Contoh soal dan pembahasan') }}
                    </h2>
                    <div class="mt-3 space-y-3">
                        @foreach ($material->examples() as $example)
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

            @if ($material->commonMistakes() !== [])
                <section class="{{ $card }}" id="kesalahan" aria-labelledby="kesalahan-umum">
                    <h2 id="kesalahan-umum" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="circle-alert" class="size-4 text-amber-300"></i>
                        {{ __('Kesalahan umum yang sering dilakukan siswa') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($material->commonMistakes() as $mistake)
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-amber-300/70"></span>
                                <span>{{ $mistake }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($material->summaryText() !== '')
                <section class="rounded-2xl border border-amber-300/20 bg-amber-300/[0.06] p-5 backdrop-blur-xl sm:p-6" id="rangkuman" aria-labelledby="rangkuman-materi">
                    <h2 id="rangkuman-materi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-amber-100">
                        <i data-lucide="lightbulb" class="size-4 text-amber-200"></i>
                        {{ __('Rangkuman') }}
                    </h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-amber-100/80">{{ $material->summaryText() }}</div>
                </section>
            @endif

            @if ($questionsCount > 0 && $chapter)
                <section class="{{ $card }}" id="latihan" aria-labelledby="latihan-evaluasi">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 id="latihan-evaluasi" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                                <i data-lucide="list-checks" class="size-4 text-brand-300"></i>
                                {{ __('Latihan soal dan evaluasi pemahaman') }}
                            </h2>
                            <p class="mt-1 text-xs text-muted">Uji pemahamanmu dengan {{ $questionsCount }} soal beserta pembahasannya.</p>
                        </div>
                        <a href="{{ route('library.practice.start', $chapter) }}" class="{{ $primary }}">
                            <i data-lucide="pencil" class="size-4"></i>
                            {{ __('Kerjakan latihan') }}
                        </a>
                    </div>
                </section>
            @endif

            @if ($material->referencesList() !== [])
                <section class="{{ $card }}" id="referensi" aria-labelledby="sumber-bacaan">
                    <h2 id="sumber-bacaan" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                        <i data-lucide="library" class="size-4 text-brand-300"></i>
                        {{ __('Referensi dan sumber bacaan') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-xs leading-relaxed text-muted">
                        @foreach ($material->referencesList() as $reference)
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-muted/50"></span>
                                <span>{{ $reference }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($previous || $next)
                <nav class="grid gap-3 sm:grid-cols-2" aria-label="{{ __('Navigasi materi') }}">
                    @if ($previous)
                        <a href="{{ route('library.material', $previous) }}" class="{{ $card }} group flex items-center gap-4 p-4 transition duration-300 hover:border-brand-400/30 hover:bg-night-800/70">
                            <span class="grid size-10 shrink-0 place-items-center rounded-full border border-white/10 bg-white/5 text-brand-200 transition duration-300 group-hover:-translate-x-0.5 group-hover:border-brand-400/40 group-hover:bg-brand-500/15">
                                <i data-lucide="arrow-left" class="size-4"></i>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-1.5 text-xs font-medium text-muted/80">
                                    <i data-lucide="book-open" class="size-3.5"></i>
                                    {{ __('Materi sebelumnya') }}
                                </span>
                                <span class="mt-1 block truncate text-sm font-semibold tracking-tight text-ink transition group-hover:text-brand-100">{{ $previous->title }}</span>
                            </span>
                        </a>
                    @endif

                    @if ($next)
                        <a href="{{ route('library.material', $next) }}" class="{{ $card }} group flex items-center justify-between gap-4 p-4 transition duration-300 hover:border-brand-400/30 hover:bg-night-800/70 {{ $previous ? '' : 'sm:col-start-2' }}">
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-1.5 text-xs font-medium text-muted/80">
                                    <i data-lucide="book-open" class="size-3.5"></i>
                                    {{ __('Materi selanjutnya') }}
                                </span>
                                <span class="mt-1 block truncate text-sm font-semibold tracking-tight text-ink transition group-hover:text-brand-100">{{ $next->title }}</span>
                            </span>
                            <span class="grid size-10 shrink-0 place-items-center rounded-full border border-white/10 bg-white/5 text-brand-200 transition duration-300 group-hover:translate-x-0.5 group-hover:border-brand-400/40 group-hover:bg-brand-500/15">
                                <i data-lucide="arrow-right" class="size-4"></i>
                            </span>
                        </a>
                    @endif
                </nav>
            @endif
        </main>

        <aside class="space-y-5 lg:col-span-4">
            <script type="application/json" id="tutor-initial">@json($chatMessages)</script>
            <section class="{{ $card }} lg:sticky lg:top-6" aria-labelledby="ai-tutor" x-data="{
                messages: JSON.parse(document.getElementById('tutor-initial').textContent),
                question: '',
                loading: false,
                error: '',
                async ask(action = 'tanya') {
                    if (this.loading) return;
                    const question = action === 'tanya' ? this.question.trim() : '';
                    if (action === 'tanya' && question.length < 3) {
                        this.error = 'Tulis pertanyaanmu terlebih dahulu (minimal 3 karakter).';
                        return;
                    }
                    this.error = '';
                    this.loading = true;
                    const label = action === 'sederhana' ? 'Jelaskan dengan bahasa sederhana' : action === 'contoh' ? 'Berikan contoh tambahan' : action === 'ringkasan' ? 'Buat rangkuman materi' : question;
                    this.messages.push({ role: 'user', content: label });
                    try {
                        const response = await fetch('{{ route('library.material.tutor', $material) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
                            },
                            body: JSON.stringify({ action, question }),
                        });
                        const data = await response.json().catch(() => ({}));
                        if (!response.ok) {
                            this.error = data.message || 'AI belum dapat dihubungi. Coba lagi beberapa saat lagi.';
                            return;
                        }
                        this.messages.push({ role: 'assistant', content: data.answer || '' });
                        this.question = '';
                    } catch (error) {
                        this.error = 'Koneksi ke layanan AI gagal. Coba lagi.';
                    } finally {
                        this.loading = false;
                    }
                },
            }">
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-400/20 bg-brand-500/10 text-brand-200">
                        <i data-lucide="sparkles" class="size-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="ai-tutor" class="text-base font-semibold tracking-tight text-ink">{{ __('AI Tutor') }}</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">Tanyakan bagian yang belum dipahami. AI menjawab berdasarkan isi materi ini.</p>
                    </div>
                </div>

                <div class="mt-4 max-h-72 space-y-2.5 overflow-y-auto pr-1" role="log" aria-live="polite">
                    <template x-for="(message, index) in messages" :key="index">
                        <div class="rounded-xl border px-3.5 py-2.5 text-sm leading-relaxed" :class="message.role === 'assistant' ? 'border-white/5 bg-night-900/50 text-muted' : 'border-brand-400/25 bg-brand-500/10 text-brand-100'">
                            <p class="mb-1 text-[0.6rem] font-semibold uppercase tracking-[0.12em]" :class="message.role === 'assistant' ? 'text-brand-200/80' : 'text-brand-200'" x-text="message.role === 'assistant' ? 'AI Tutor' : 'Kamu'"></p>
                            <p class="whitespace-pre-line" x-text="message.content"></p>
                        </div>
                    </template>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" class="{{ $chip }}" x-on:click="ask('sederhana')" :disabled="loading">Jelaskan sederhana</button>
                    <button type="button" class="{{ $chip }}" x-on:click="ask('contoh')" :disabled="loading">Contoh tambahan</button>
                    <button type="button" class="{{ $chip }}" x-on:click="ask('ringkasan')" :disabled="loading">Rangkum</button>
                </div>

                <form class="mt-3 flex gap-2" x-on:submit.prevent="ask('tanya')">
                    <label for="ai-question" class="sr-only">Pertanyaan untuk AI Tutor</label>
                    <input id="ai-question" type="text" x-model="question" maxlength="1000" placeholder="Tulis pertanyaanmu..." class="w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30">
                    <button type="submit" class="{{ $primary }} shrink-0 px-3.5" :disabled="loading" aria-label="Kirim pertanyaan">
                        <i data-lucide="send" class="size-4"></i>
                    </button>
                </form>

                <p class="mt-2.5 text-[0.68rem] leading-relaxed text-muted/60" x-show="error" x-text="error" role="alert"></p>
            </section>
        </aside>
    </div>

    <script>
        (function () {
            const endpoint = @json(route('library.material.time', $material));
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            let seconds = 0;

            if (!token) {
                return;
            }

            window.setInterval(function () {
                if (document.visibilityState === 'visible') {
                    seconds += 5;
                }
            }, 5000);

            function flush() {
                if (seconds < 5) {
                    return;
                }

                const chunk = seconds;
                seconds = 0;

                fetch(endpoint, {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ seconds: chunk }),
                }).catch(function () {});
            }

            window.setInterval(flush, 15000);
            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'hidden') {
                    flush();
                }
            });
            window.addEventListener('pagehide', flush);
        })();
    </script>
@endsection
