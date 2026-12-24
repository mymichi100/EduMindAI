<?php

namespace App\Http\Controllers;

use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibraryQuestion;
use App\Models\UserNotification;
use App\Services\LibraryGradingService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LibraryQuizController extends Controller
{
    public function start(Request $request, LibraryChapter $chapter): RedirectResponse
    {
        $chapter->loadMissing('subject');

        abort_unless($chapter->is_published && $chapter->subject?->is_published, 404);

        $questionIds = $chapter->questions()->pluck('id')->shuffle()->values();

        if ($questionIds->isEmpty()) {
            return redirect()
                ->route('library.subject', $chapter->subject)
                ->withErrors(['quiz' => 'Latihan bab ini belum memiliki soal. Coba lagi nanti.']);
        }

        $attempt = LibraryAttempt::query()->create([
            'user_id' => $request->user()->id,
            'library_chapter_id' => $chapter->id,
            'status' => LibraryAttempt::STATUS_IN_PROGRESS,
            'question_count' => $questionIds->count(),
            'question_ids' => $questionIds->all(),
            'started_at' => now(),
        ]);

        return redirect()
            ->route('library.practice.show', $attempt)
            ->with('status', 'Latihan dimulai. Baca setiap soal dengan teliti, lalu kumpulkan jawabanmu.');
    }

    public function show(Request $request, LibraryAttempt $attempt): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        if ($attempt->isCompleted()) {
            return redirect()->route('library.practice.result', $attempt);
        }

        $attempt->loadMissing('chapter.subject');

        $ids = array_map('intval', (array) ($attempt->question_ids ?? []));
        $found = LibraryQuestion::query()->whereIn('id', $ids)->get()->keyBy('id');

        /** @var Collection<int, LibraryQuestion> $questions */
        $questions = collect($ids)
            ->map(fn (int $id): ?LibraryQuestion => $found->get($id))
            ->filter()
            ->values();

        return view('library.practice', [
            'attempt' => $attempt,
            'chapter' => $attempt->chapter,
            'subject' => $attempt->chapter->subject,
            'questions' => $questions,
            'questionTypes' => LibraryQuestion::TYPES,
        ]);
    }

    public function submit(Request $request, LibraryAttempt $attempt, LibraryGradingService $grader, NotificationService $notifications): RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        if ($attempt->isCompleted()) {
            return redirect()
                ->route('library.practice.result', $attempt)
                ->with('status', 'Latihan ini sudah dikumpulkan sebelumnya.');
        }

        $answers = $request->input('answers', []);
        $attempt = $grader->grade($attempt, is_array($answers) ? $answers : []);
        $attempt->loadMissing('chapter.subject');

        $notifications->sendTo(
            $request->user(),
            UserNotification::TYPE_QUIZ,
            'Latihan bab selesai',
            'Skor kamu '.$attempt->score.' untuk bab "'.($attempt->chapter?->title ?? 'Latihan').'".',
            route('library.practice.result', $attempt, false),
        );

        return redirect()
            ->route('library.practice.result', $attempt)
            ->with('status', 'Jawaban berhasil dikumpulkan. Pelajari pembahasan setiap soal di bawah ini.');
    }

    public function result(Request $request, LibraryAttempt $attempt): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        if (! $attempt->isCompleted()) {
            return redirect()
                ->route('library.practice.show', $attempt)
                ->with('status', 'Kumpulkan jawaban terlebih dahulu untuk melihat hasil.');
        }

        $attempt->loadMissing('chapter.subject', 'chapter.materials');
        $details = collect((array) ($attempt->details ?? []))->map(function (array $detail): array {
            $type = (string) ($detail['type'] ?? LibraryQuestion::TYPE_MULTIPLE_CHOICE);
            $correctAnswer = (string) ($detail['correct_answer'] ?? '');
            $options = array_values((array) ($detail['options'] ?? []));
            $correctIndex = $type === LibraryQuestion::TYPE_MULTIPLE_CHOICE && is_numeric($correctAnswer)
                ? (int) $correctAnswer
                : null;

            return $detail + [
                'type_label' => LibraryQuestion::TYPES[$type] ?? ucfirst($type),
                'correct_index' => $correctIndex,
                'correct_label' => $correctIndex !== null ? (chr(65 + $correctIndex).'. '.($options[$correctIndex] ?? '')) : null,
                'options' => $options,
            ];
        });

        $typeBreakdown = $details
            ->groupBy('type_label')
            ->map(fn (Collection $group): array => [
                'total' => $group->count(),
                'correct' => $group->where('is_correct', true)->count(),
            ])
            ->all();

        return view('library.result', [
            'attempt' => $attempt,
            'chapter' => $attempt->chapter,
            'subject' => $attempt->chapter->subject,
            'details' => $details,
            'typeBreakdown' => $typeBreakdown,
            'firstMaterial' => $attempt->chapter->materials->first(),
            'motivation' => $this->motivation($attempt->score),
        ]);
    }

    public function history(Request $request): View
    {
        $completed = $request->user()
            ->libraryAttempts()
            ->where('status', LibraryAttempt::STATUS_COMPLETED);

        return view('library.history', [
            'attempts' => (clone $completed)
                ->with(['chapter.subject'])
                ->latest('completed_at')
                ->paginate(10),
            'stats' => [
                'count' => (clone $completed)->count(),
                'average' => (int) round((clone $completed)->avg('score') ?? 0),
                'best' => (int) ((clone $completed)->max('score') ?? 0),
            ],
        ]);
    }

    private function ensureOwner(Request $request, LibraryAttempt $attempt): void
    {
        abort_unless($attempt->user_id === $request->user()->id, 404);
    }

    private function motivation(int $score): string
    {
        return match (true) {
            $score >= 90 => 'Luar biasa! Pemahamanmu sudah sangat kuat. Coba bantu temanmu atau lanjut ke bab berikutnya.',
            $score >= 75 => 'Bagus sekali! Pelajari kembali pembahasan soal yang belum tepat agar makin mantap.',
            $score >= 60 => 'Cukup baik. Materi bab ini sudah kamu kuasai dasar-dasarnya. Baca ulang bagian yang salah.',
            $score >= 40 => 'Jangan menyerah. Baca ulang materi, lalu ulangi latihan ini — kamu pasti bisa lebih baik.',
            default => 'Tetap semangat! Pelajari kembali materi dari awal dan tanyakan bagian yang sulit kepada AI Tutor.',
        };
    }
}
