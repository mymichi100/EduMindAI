<?php

namespace App\Http\Requests;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StartQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'quiz_id' => ['required', 'integer', 'exists:quizzes,id'],
            'question_count' => ['required', 'integer', Rule::in(QuizAttempt::QUESTION_COUNTS)],
            'mode' => ['required', 'string', Rule::in(array_keys(QuizAttempt::MODES))],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $quiz = Quiz::query()->find($this->integer('quiz_id'));
                $canRepeat = $quiz !== null
                    && $this->user() !== null
                    && $quiz->attempts()->where('user_id', $this->user()->id)->exists();

                if ($quiz === null || (! $quiz->is_active && ! $canRepeat)) {
                    $validator->errors()->add('quiz_id', 'Latihan yang dipilih tidak tersedia.');

                    return;
                }

                $available = $quiz->questions()->where('type', Question::TYPE_MULTIPLE_CHOICE)->count();

                if ($available < $this->integer('question_count')) {
                    $validator->errors()->add(
                        'question_count',
                        'Jumlah soal yang tersedia hanya '.$available.'. Pilih jumlah soal yang lebih sedikit.',
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'quiz_id.required' => 'Pilih materi latihan terlebih dahulu.',
            'quiz_id.exists' => 'Materi latihan tidak ditemukan.',
            'question_count.required' => 'Pilih jumlah soal.',
            'question_count.in' => 'Jumlah soal harus 5, 10, 15, atau 20.',
            'mode.required' => 'Pilih mode pengerjaan.',
            'mode.in' => 'Mode pengerjaan tidak valid.',
        ];
    }
}
