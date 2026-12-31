<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitQuizAttemptRequest extends FormRequest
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
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer', 'exists:question_options,id'],
            'marked' => ['nullable', 'array'],
            'marked.*' => ['integer', 'exists:questions,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'answers.array' => 'Format jawaban tidak valid.',
            'answers.*.integer' => 'Pilihan jawaban tidak valid.',
            'answers.*.exists' => 'Pilihan jawaban tidak ditemukan.',
            'marked.array' => 'Format tanda tinjau tidak valid.',
            'marked.*.exists' => 'Soal yang ditandai tidak ditemukan.',
        ];
    }
}
