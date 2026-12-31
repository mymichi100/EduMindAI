<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitQuizAttemptRequest;
use App\Models\QuizAttempt;
use App\Models\UserNotification;
use App\Services\NotificationService;
use App\Services\QuizGrader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizAttemptController extends Controller
{
    public function show(Request $request, QuizAttempt $attempt, QuizGrader $grader): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        $attempt = $grader->expireIfNeeded($attempt);

        if ($attempt->isCompleted()) {
            return redirect()
                ->route('quiz.attempt.result', $attempt)
                ->with('status', 'Waktu pengerjaan sudah habis. Latihan dikumpulkan otomatis.');
        }

        $attempt->load([
            'quiz.subject',
            'quiz.topic',
            'answers.question' => fn ($query) => $query->select(['id', 'quiz_id', 'body', 'position']),
            'answers.question.options' => fn ($query) => $query->select(['id', 'question_id', 'label', 'body', 'position']),
        ]);

        return view('quiz.attempt', [
            'attempt' => $attempt,
            'deadline' => $attempt->deadlineTimestamp(),
        ]);
    }

    public function submit(SubmitQuizAttemptRequest $request, QuizAttempt $attempt, QuizGrader $grader, NotificationService $notifications): RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        $wasCompleted = $attempt->isCompleted();

        if (! $wasCompleted) {
            $attempt = $grader->expireIfNeeded($attempt);
        }

        if ($attempt->isCompleted()) {
            return redirect()
                ->route('quiz.attempt.result', $attempt)
                ->with('status', $wasCompleted
                    ? 'Latihan ini sudah dikumpulkan sebelumnya.'
                    : 'Waktu pengerjaan sudah habis. Latihan dikumpulkan otomatis.');
        }

        $attempt = $grader->grade(
            $attempt,
            $request->input('answers', []),
            $request->input('marked', []),
        );

        $attempt->refresh()->loadMissing('quiz');

        $notifications->sendTo(
            $request->user(),
            UserNotification::TYPE_QUIZ,
            'Latihan soal selesai',
            'Skor kamu '.$attempt->score.' pada latihan "'.($attempt->quiz?->title ?? 'Latihan').'".',
            route('quiz.attempt.result', $attempt, false),
        );

        return redirect()
            ->route('quiz.attempt.result', $attempt)
            ->with('status', 'Jawaban berhasil dikumpulkan dan dinilai.');
    }

    public function result(Request $request, QuizAttempt $attempt): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        if (! $attempt->isCompleted()) {
            return redirect()
                ->route('quiz.attempt', $attempt)
                ->with('status', 'Selesaikan latihan terlebih dahulu untuk melihat hasil.');
        }

        $attempt->load(['quiz.subject', 'quiz.topic']);

        return view('quiz.result', [
            'attempt' => $attempt,
            'motivation' => $this->motivation($attempt->score),
        ]);
    }

    public function review(Request $request, QuizAttempt $attempt): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        if (! $attempt->isCompleted()) {
            return redirect()
                ->route('quiz.attempt', $attempt)
                ->with('status', 'Pembahasan tersedia setelah latihan selesai.');
        }

        $attempt->load([
            'quiz.subject',
            'quiz.topic',
            'answers.question.options',
            'answers.option',
        ]);

        return view('quiz.review', ['attempt' => $attempt]);
    }

    private function ensureOwner(Request $request, QuizAttempt $attempt): void
    {
        abort_unless($attempt->user_id === $request->user()->id, 404);
    }

    private function motivation(int $score): string
    {
        return match (true) {
            $score >= 90 => 'Luar biasa! Pemahamanmu sudah sangat kuat. Pertahankan dan coba tingkat kesulitan berikutnya.',
            $score >= 75 => 'Bagus sekali! Sedikit latihan lagi dan kamu akan menguasai materi ini sepenuhnya.',
            $score >= 60 => 'Cukup baik. Pelajari kembali pembahasan soal yang salah agar hasilmu meningkat.',
            $score >= 40 => 'Jangan menyerah. Baca ulang materi lalu ulangi latihan ini — kamu pasti bisa lebih baik.',
            default => 'Tetap semangat! Mulai dari materi dasar dan ulangi latihan secara bertahap.',
        };
    }
}
