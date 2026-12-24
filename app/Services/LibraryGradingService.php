<?php

namespace App\Services;

use App\Models\LibraryAttempt;
use App\Models\LibraryQuestion;
use Illuminate\Support\Facades\DB;

/**
 * Menilai latihan bab di backend. Pilihan ganda, benar/salah, dan isian singkat
 * dinilai otomatis. Jawaban terbuka (uraian, studi kasus, penerapan) dianggap
 * terjawab bila siswa menulis jawaban, lalu pembandingnya adalah contoh jawaban
 * dan pembahasan.
 */
class LibraryGradingService
{
    public function __construct(private readonly LibraryProgressService $progress) {}

    /**
     * @param  array<int|string, mixed>  $answers
     */
    public function grade(LibraryAttempt $attempt, array $answers): LibraryAttempt
    {
        return DB::transaction(function () use ($attempt, $answers): LibraryAttempt {
            if ($attempt->isCompleted()) {
                return $attempt;
            }

            $ids = array_map('intval', (array) ($attempt->question_ids ?? []));
            $questions = LibraryQuestion::query()->whereIn('id', $ids)->get()->keyBy('id');
            $details = [];
            $responses = [];
            $correct = 0;

            foreach ($ids as $questionId) {
                $question = $questions->get($questionId);

                if ($question === null) {
                    continue;
                }

                $raw = $answers[$questionId] ?? $answers[(string) $questionId] ?? '';
                $given = is_array($raw) ? implode(', ', array_map('strval', $raw)) : trim((string) $raw);
                $isOpen = $question->isOpenAnswer();
                $isCorrect = $this->evaluate($question, $given);

                if ($isCorrect) {
                    $correct++;
                }

                $responses[(string) $questionId] = $given;
                $details[] = [
                    'question_id' => $question->id,
                    'type' => $question->type,
                    'question' => $question->question,
                    'options' => $question->optionsList(),
                    'given' => $given,
                    'correct_answer' => $question->correct_answer,
                    'explanation' => $question->explanation,
                    'is_correct' => $isCorrect,
                    'is_open' => $isOpen,
                ];
            }

            $questionCount = count($details);
            $score = $questionCount > 0 ? (int) round($correct / $questionCount * 100) : 0;
            $duration = $attempt->started_at !== null
                ? max(0, now()->getTimestamp() - $attempt->started_at->getTimestamp())
                : 0;

            $attempt->update([
                'status' => LibraryAttempt::STATUS_COMPLETED,
                'question_count' => $questionCount,
                'correct_count' => $correct,
                'score' => $score,
                'responses' => $responses,
                'details' => $details,
                'completed_at' => now(),
                'duration_seconds' => $duration,
            ]);

            $attempt->loadMissing('chapter.materials', 'user');

            if ($score >= 60 && $attempt->user !== null && $attempt->chapter !== null) {
                // Nilai latihan minimal 60 menandai materi bab sudah dikuasai.
                $this->progress->markChapterCompleted($attempt->user, $attempt->chapter);
            }

            return $attempt->refresh();
        });
    }

    public function evaluate(LibraryQuestion $question, string $given): bool
    {
        $given = trim($given);

        if ($given === '') {
            return false;
        }

        return match ($question->type) {
            LibraryQuestion::TYPE_MULTIPLE_CHOICE => $this->evaluateMultipleChoice($question, $given),
            LibraryQuestion::TYPE_TRUE_FALSE => mb_strtolower($given) === mb_strtolower(trim((string) $question->correct_answer)),
            LibraryQuestion::TYPE_SHORT_ANSWER => $this->evaluateShortAnswer($question, $given),
            default => mb_strlen($given) >= 10,
        };
    }

    private function evaluateMultipleChoice(LibraryQuestion $question, string $given): bool
    {
        $correct = $question->correctIndex();

        if ($correct === null) {
            return false;
        }

        $value = strtoupper(trim($given));

        if (strlen($value) === 1 && $value >= 'A' && $value <= 'D') {
            return (ord($value) - 65) === $correct;
        }

        return is_numeric($value) && (int) $value === $correct;
    }

    private function evaluateShortAnswer(LibraryQuestion $question, string $given): bool
    {
        $normalized = $this->normalizeShort($given);

        foreach ($question->shortAnswerOptions() as $option) {
            if ($this->normalizeShort($option) === $normalized) {
                return true;
            }
        }

        return false;
    }

    private function normalizeShort(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9\s]/u', ' ', $value) ?? $value;
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return trim($value);
    }
}
