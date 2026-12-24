@extends('layouts.app')

@section('title', 'Hasil Latihan: '.$chapter->title)

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $scoreTone = $attempt->score >= 75 ? 'emerald' : ($attempt->score >= 60 ? 'amber' : 'rose');
    $durationMinutes = intdiv((int) $attempt->duration_seconds, 60);
    $durationSeconds = (int) $attempt->duration_seconds % 60;
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('library.index') }}" class="transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('library.subject', $subject) }}" class="transition hover:text-ink">{{ $subject->name }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">Hasil latihan</span>
    </nav>

    <header class="relative mt-3 overflow-hidden rounded-3xl border border-white/10 bg-night-800/60 p-5 shadow-[0_25px_70px_-25px_rgba(0,0,0,0.85)] backdrop-blur-xl sm:p-7">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -right-20 -top-24 size-64 rounded-full bg-brand-500/15 blur-[90px]"></div>
        </div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.14em] text-brand-200/80">{{ $subject->name }} · Hasil latihan</p>
                <h1 class="mt-1 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">{{ $chapter->title }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-brand-100/75">{{ $motivation }}</p>
                <p class="mt-2 text-xs text-muted">
                    Dikumpulkan {{ $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') }} · Durasi {{ $durationMinutes }} menit {{ $durationSeconds }} detik
                    @if ($attempt->score >= 60)
                        · Materi bab ditandai selesai
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 items-center gap-4">
                <div class="grid size-28 place-items-center rounded-full border-4 {{ $scoreTone === 'emerald' ? 'border-emerald-400/40 bg-emerald-400/10' : ($scoreTone === 'amber' ? 'border-amber-400/40 bg-amber-400/10' : 'border-rose-400/40 bg-rose-400/10') }}">
                    <div class="text-center">
                        <p class="text-3xl font-semibold text-ink">{{ $attempt->score }}</p>
                        <p class="text-[0.6rem] font-semibold uppercase tracking-[0.12em] text-muted">Nilai</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Ringkasan hasil') }}">
        @foreach ([
            ['Total soal', $attempt->question_count, 'list-checks', 'text-brand-200'],
            ['Benar / terjawab tepat', $attempt->correct_count, 'circle-check', 'text-emerald-200'],
            ['Belum tepat', max(0, $attempt->question_count - $attempt->correct_count), 'circle-x', 'text-rose-200'],
            ['Nilai akhir', $attempt->score, 'award', 'text-amber-200'],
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

    @if (count($typeBreakdown) > 0)
        <section class="mt-5 {{ $card }}" aria-labelledby="rincian-jenis">
            <h2 id="rincian-jenis" class="text-base font-semibold tracking-tight text-ink">{{ __('Rincian per jenis soal') }}</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($typeBreakdown as $typeLabel => $breakdown)
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-muted">
                        {{ $typeLabel }}
                        <span class="font-semibold text-ink">{{ $breakdown['correct'] }}/{{ $breakdown['total'] }}</span>
                    </span>
                @endforeach
            </div>
            <p class="mt-3 text-xs leading-relaxed text-muted">
                Pilihan ganda, benar/salah, dan isian singkat dinilai otomatis. Soal uraian, studi kasus, dan penerapan dinilai berdasarkan jawaban yang kamu tulis, lalu dibandingkan dengan contoh jawaban pada pembahasan.
            </p>
        </section>
    @endif

    <section class="mt-6 space-y-4" aria-labelledby="pembahasan">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="pembahasan" class="text-lg font-semibold tracking-tight text-ink">{{ __('Pembahasan jawaban') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Pelajari alasan setiap jawaban, bukan hanya nilainya.') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('library.practice.start', $chapter) }}" class="{{ $primary }}">
                    <i data-lucide="rotate-ccw" class="size-4"></i>
                    Ulangi latihan
                </a>
                @if ($firstMaterial)
                    <a href="{{ route('library.material', $firstMaterial) }}" class="{{ $secondary }}">
                        <i data-lucide="book-open" class="size-4"></i>
                        Baca materi
                    </a>
                @endif
            </div>
        </div>

        @foreach ($details as $index => $detail)
            @php
                $isOpen = (bool) ($detail['is_open'] ?? false);
                $isCorrect = (bool) ($detail['is_correct'] ?? false);
                $given = (string) ($detail['given'] ?? '');
            @endphp
            <article class="{{ $card }}" aria-labelledby="pembahasan-soal-{{ $index }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/5 text-xs font-semibold text-ink">{{ $index + 1 }}</span>
                        <div>
                            <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-[0.1em] text-muted">{{ $detail['type_label'] ?? '' }}</span>
                            <h3 id="pembahasan-soal-{{ $index }}" class="mt-2 whitespace-pre-line text-sm font-medium leading-relaxed text-ink">{{ $detail['question'] }}</h3>
                        </div>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-[0.62rem] font-semibold uppercase tracking-[0.1em] {{ $isCorrect ? ($isOpen ? 'border-sky-400/25 bg-sky-400/10 text-sky-200' : 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200') : 'border-rose-400/25 bg-rose-400/10 text-rose-200' }}">
                        <i data-lucide="{{ $isCorrect ? ($isOpen ? 'pencil-line' : 'check') : 'x' }}" class="size-3"></i>
                        {{ $isCorrect ? ($isOpen ? 'Terjawab' : 'Benar') : 'Belum tepat' }}
                    </span>
                </div>

                @if (($detail['options'] ?? []) !== [])
                    <ul class="mt-3 space-y-1.5">
                        @foreach ($detail['options'] as $optionIndex => $option)
                            @php
                                $isKey = ($detail['correct_index'] ?? null) === $optionIndex;
                                $isChosen = (string) $given === (string) $optionIndex;
                            @endphp
                            <li class="flex items-start gap-2 rounded-xl border px-3.5 py-2 text-sm {{ $isKey ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-100' : ($isChosen ? 'border-rose-400/30 bg-rose-400/10 text-rose-100' : 'border-white/5 bg-night-900/40 text-muted') }}">
                                <span class="font-semibold">{{ chr(65 + $optionIndex) }}.</span>
                                <span class="flex-1">{{ $option }}</span>
                                @if ($isKey)
                                    <span class="text-[0.62rem] font-semibold uppercase tracking-[0.1em] text-emerald-200">Kunci</span>
                                @elseif ($isChosen)
                                    <span class="text-[0.62rem] font-semibold uppercase tracking-[0.1em] text-rose-200">Pilihanmu</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    @if ($given === '')
                        <p class="mt-2 text-xs text-rose-200">Kamu tidak memilih jawaban untuk soal ini.</p>
                    @endif
                @else
                    <div class="mt-3 rounded-xl border border-white/5 bg-night-900/40 p-3.5">
                        <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">Jawabanmu</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed {{ $given === '' ? 'text-rose-200' : 'text-ink' }}">{{ $given === '' ? 'Tidak dijawab.' : $given }}</p>
                    </div>
                    @if (($detail['correct_answer'] ?? '') !== '')
                        <div class="mt-3 rounded-xl border border-emerald-400/15 bg-emerald-400/[0.05] p-3.5">
                            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-emerald-200/80">{{ $isOpen ? 'Contoh jawaban' : 'Jawaban benar' }}</p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-emerald-50/85">{{ $detail['correct_answer'] }}</p>
                        </div>
                    @endif
                @endif

                @if (! empty($detail['explanation']))
                    <div class="mt-3 rounded-xl border border-brand-400/15 bg-brand-500/[0.06] p-3.5">
                        <p class="flex items-center gap-1.5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-brand-200/80">
                            <i data-lucide="lightbulb" class="size-3.5"></i>
                            Pembahasan
                        </p>
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-50/85">{{ $detail['explanation'] }}</p>
                    </div>
                @endif
            </article>
        @endforeach
    </section>

    <div class="mt-6 flex flex-wrap justify-center gap-2">
        <a href="{{ route('library.subject', $subject) }}" class="{{ $secondary }}">
            <i data-lucide="layers" class="size-4"></i>
            Kembali ke {{ $subject->name }}
        </a>
        <a href="{{ route('library.history') }}" class="{{ $secondary }}">
            <i data-lucide="history" class="size-4"></i>
            Riwayat latihan
        </a>
    </div>
@endsection
