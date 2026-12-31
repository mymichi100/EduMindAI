<?php

namespace App\Services;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Membuat latihan, menilai jawaban, dan menangani batas waktu — semuanya di backend.
 */
class QuizGrader
{
    public function start(User $user, Quiz $quiz, int $questionCount, bool $timed): QuizAttempt
    {
        return DB::transaction(function () use ($user, $quiz, $questionCount, $timed): QuizAttempt {
            // Soal esai disimpan di bank soal admin tanpa kunci pilihan ganda,
            // sehingga latihan otomatis hanya memakai soal pilihan ganda.
            $questionIds = $quiz->questions()
                ->where('type', Question::TYPE_MULTIPLE_CHOICE)
                ->inRandomOrder()
                ->limit($questionCount)
                ->pluck('id');

            if ($questionIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'quiz_id' => 'Latihan ini belum memiliki soal pilihan ganda yang bisa dikerjakan.',
                ]);
            }

            // Latihan yang belum selesai dihapus agar tidak menumpuk dan tidak bisa
            // diselesaikan dua kali.
            $user->quizAttempts()
                ->where('status', QuizAttempt::STATUS_IN_PROGRESS)
                ->delete();

            $attempt = $user->quizAttempts()->create([
                'quiz_id' => $quiz->id,
                'status' => QuizAttempt::STATUS_IN_PROGRESS,
                'question_count' => $questionIds->count(),
                'time_limit_seconds' => $timed ? $questionIds->count() * $quiz->seconds_per_question : null,
                'started_at' => now(),
            ]);

            foreach ($questionIds->values() as $position => $questionId) {
                $attempt->answers()->create([
                    'question_id' => $questionId,
                    'position' => $position,
                ]);
            }

            return $attempt;
        });
    }

    /**
     * @param  array<int|string, int|string|null>  $answers  [question_id => option_id]
     * @param  list<int|string>  $marked  question_id yang ditandai untuk ditinjau
     */
    public function grade(QuizAttempt $attempt, array $answers = [], array $marked = []): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $answers, $marked): QuizAttempt {
            if ($attempt->isCompleted()) {
                return $attempt;
            }

            $attempt->load(['answers.question.options']);
            $marked = array_map('intval', $marked);

            $correct = 0;
            $wrong = 0;
            $unanswered = 0;

            foreach ($attempt->answers as $answer) {
                $questionId = (int) $answer->question_id;
                $selected = $answers[$questionId] ?? $answers[(string) $questionId] ?? null;

                // Hanya terima pilihan yang benar-benar milik soal ini.
                $option = $selected === null
                    ? null
                    : $answer->question->options->firstWhere('id', (int) $selected);

                if ($option === null) {
                    $unanswered++;
                    $answer->update([
                        'question_option_id' => null,
                        'is_correct' => null,
                        'marked_for_review' => in_array($questionId, $marked, true),
                    ]);

                    continue;
                }

                $option->is_correct ? $correct++ : $wrong++;

                $answer->update([
                    'question_option_id' => $option->id,
                    'is_correct' => $option->is_correct,
                    'marked_for_review' => in_array($questionId, $marked, true),
                ]);
            }

            $total = max(1, (int) $attempt->question_count);
            $elapsed = max(0, now()->getTimestamp() - $attempt->started_at->getTimestamp());
            $duration = $attempt->isTimed()
                ? min($elapsed, (int) $attempt->time_limit_seconds)
                : $elapsed;

            $attempt->update([
                'status' => QuizAttempt::STATUS_COMPLETED,
                'correct_count' => $correct,
                'wrong_count' => $wrong,
                'unanswered_count' => $unanswered,
                'score' => (int) round($correct / $total * 100),
                'duration_seconds' => $duration,
                'completed_at' => now(),
            ]);

            return $attempt->refresh();
        });
    }

    /**
     * Selesaikan otomatis bila batas waktu (menurut jam server) sudah habis.
     */
    public function expireIfNeeded(QuizAttempt $attempt): QuizAttempt
    {
        if ($attempt->isCompleted()) {
            return $attempt;
        }

        if ($attempt->isTimed() && $attempt->remainingSeconds() === 0) {
            return $this->grade($attempt);
        }

        return $attempt;
    }
}
