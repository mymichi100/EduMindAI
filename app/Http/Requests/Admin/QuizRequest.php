<?php

namespace App\Http\Requests\Admin;

use App\Models\Quiz;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'quiz_subject_id' => ['required', 'integer', Rule::exists('quiz_subjects', 'id')],
            'quiz_topic_id' => [
                'required',
                'integer',
                Rule::exists('quiz_topics', 'id')->where('quiz_subject_id', $this->integer('quiz_subject_id')),
            ],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'difficulty' => ['required', Rule::in(array_keys(Quiz::DIFFICULTIES))],
            'description' => ['nullable', 'string', 'max:255'],
            'seconds_per_question' => ['required', 'integer', 'min:15', 'max:600'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'quiz_subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'quiz_topic_id.required' => 'Kategori/topik wajib dipilih.',
            'quiz_topic_id.exists' => 'Topik yang dipilih tidak sesuai dengan mata pelajaran.',
            'title.required' => 'Judul bank soal wajib diisi.',
            'difficulty.required' => 'Tingkat kesulitan wajib dipilih.',
            'seconds_per_question.required' => 'Durasi per soal wajib diisi.',
        ];
    }
}
