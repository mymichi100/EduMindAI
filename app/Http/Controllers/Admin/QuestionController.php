<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionRequest;
use App\Models\ActivityLog;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function create(Quiz $quiz): View
    {
        return view('admin.questions.form', [
            'quiz' => $quiz,
            'question' => new Question(['type' => Question::TYPE_MULTIPLE_CHOICE]),
            'mode' => 'create',
        ]);
    }

    public function store(QuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validated();
        $position = (int) $quiz->questions()->max('position') + 1;

        $question = DB::transaction(function () use ($quiz, $data, $position): Question {
            $question = $quiz->questions()->create([
                'type' => $data['type'],
                'body' => $data['body'],
                'explanation' => $data['explanation'] ?? null,
                'position' => $position,
            ]);

            $this->syncOptions($question, $data);

            return $question;
        });

        ActivityLog::record('question.created', 'Menambah soal pada "'.$quiz->title.'"', $question);

        return redirect()
            ->route('admin.quizzes.show', $quiz)
            ->with('status', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function edit(Quiz $quiz, Question $question): View
    {
        abort_unless($question->quiz_id === $quiz->id, 404);

        $question->load('options');

        return view('admin.questions.form', [
            'quiz' => $quiz,
            'question' => $question,
            'mode' => 'edit',
        ]);
    }

    public function update(QuestionRequest $request, Quiz $quiz, Question $question): RedirectResponse
    {
        abort_unless($question->quiz_id === $quiz->id, 404);

        if (QuizAnswer::where('question_id', $question->id)->exists()) {
            return back()->withErrors([
                'question' => 'Soal ini sudah dijawab pengguna dan tidak dapat diubah agar riwayat latihan tetap utuh.',
            ]);
        }

        $data = $request->validated();

        DB::transaction(function () use ($question, $data): void {
            $question->update([
                'type' => $data['type'],
                'body' => $data['body'],
                'explanation' => $data['explanation'] ?? null,
            ]);

            $question->options()->delete();
            $this->syncOptions($question, $data);
        });

        ActivityLog::record('question.updated', 'Memperbarui soal pada "'.$quiz->title.'"', $question);

        return redirect()
            ->route('admin.quizzes.show', $quiz)
            ->with('status', 'Soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz, Question $question): RedirectResponse
    {
        abort_unless($question->quiz_id === $quiz->id, 404);

        if (QuizAnswer::where('question_id', $question->id)->exists()) {
            return back()->withErrors([
                'delete' => 'Soal ini sudah dijawab pengguna dan tidak dapat dihapus agar riwayat latihan tetap utuh.',
            ]);
        }

        ActivityLog::record('question.deleted', 'Menghapus soal pada "'.$quiz->title.'"', $question);
        $question->delete();

        return back()->with('status', 'Soal berhasil dihapus dari bank soal.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncOptions(Question $question, array $data): void
    {
        if ($data['type'] !== Question::TYPE_MULTIPLE_CHOICE) {
            return;
        }

        $correct = (int) ($data['correct_answer'] ?? 0);

        foreach (array_values($data['options'] ?? []) as $index => $body) {
            $question->options()->create([
                'label' => chr(65 + $index),
                'body' => $body,
                'is_correct' => $index === $correct,
                'position' => $index,
            ]);
        }
    }
}
