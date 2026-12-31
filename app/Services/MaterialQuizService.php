<?php

namespace App\Services;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\QuizSubject;
use App\Models\QuizTopic;
use App\Models\User;
use App\Support\MaterialDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Menyimpan kuis buatan AI ke mesin Latihan Soal yang sudah ada, lalu memulai
 * percobaan baru untuk siswa. Penilaian & pembahasan tetap memakai QuizGrader.
 */
class MaterialQuizService
{
    public function __construct(
        private readonly MaterialAiService $ai,
        private readonly QuizGrader $grader,
    ) {}

    public function startFromMaterial(User $user, MaterialDocument $document, int $count = 5): QuizAttempt
    {
        $questions = $this->ai->quiz($document, $count);

        return DB::transaction(function () use ($user, $document, $questions, $count): QuizAttempt {
            $subject = QuizSubject::query()->firstOrCreate(
                ['slug' => Str::slug($document->category ?: 'umum')],
                [
                    'name' => $document->category ?: 'Umum',
                    'icon' => 'book-open',
                    'color' => 'brand',
                    'is_active' => true,
                ],
            );

            $topic = QuizTopic::query()->firstOrCreate(
                ['quiz_subject_id' => $subject->id, 'name' => Str::limit($document->title, 115, '')],
                ['description' => 'Kuis AI dari materi belajar.'],
            );

            $quiz = Quiz::query()->firstOrCreate(
                ['quiz_topic_id' => $topic->id, 'difficulty' => Quiz::DIFFICULTY_MEDIUM],
                [
                    'quiz_subject_id' => $subject->id,
                    'title' => Str::limit('Kuis: '.$document->title, 145, ''),
                    'description' => 'Dibuat otomatis oleh AI dari materi yang sedang dipelajari.',
                    'seconds_per_question' => 60,
                    'is_active' => false,
                ],
            );

            $needed = min(5, $count);
            $existingQuestions = $quiz->questions()->get(['id', 'position']);

            if ($existingQuestions->count() < $needed) {
                $answeredQuestionIds = $existingQuestions->isEmpty()
                    ? collect()
                    : QuizAnswer::query()
                        ->whereIn('question_id', $existingQuestions->pluck('id'))
                        ->distinct()
                        ->pluck('question_id');

                $deletableIds = $existingQuestions->pluck('id')->diff($answeredQuestionIds);

                // Riwayat jawaban pengguna mengikat soal lewat foreign key cascade,
                // jadi soal yang sudah pernah dijawab tidak boleh dihapus.
                if ($deletableIds->isNotEmpty()) {
                    $quiz->questions()->whereIn('id', $deletableIds)->delete();
                }

                $remaining = $existingQuestions->count() - $deletableIds->count();
                $toCreate = max(0, $needed - $remaining);
                $nextPosition = $remaining > 0 ? ((int) $quiz->questions()->max('position') + 1) : 0;

                foreach (array_slice(array_values($questions), 0, $toCreate) as $offset => $item) {
                    $question = $quiz->questions()->create([
                        'type' => Question::TYPE_MULTIPLE_CHOICE,
                        'body' => $item['question'],
                        'explanation' => $item['explanation'] ?: null,
                        'position' => $nextPosition + $offset,
                    ]);

                    foreach ($item['options'] as $index => $option) {
                        $question->options()->create([
                            'label' => chr(65 + $index),
                            'body' => $option,
                            'is_correct' => $index === $item['answer_index'],
                            'position' => $index,
                        ]);
                    }
                }
            }

            $available = $quiz->questions()->where('type', Question::TYPE_MULTIPLE_CHOICE)->count();

            return $this->grader->start($user, $quiz, min($count, $available), false);
        });
    }
}
