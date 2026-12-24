<?php

namespace App\Http\Requests\Admin;

use App\Models\LibraryQuestion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class LibraryQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = (string) $this->input('type');
        $isMultipleChoice = $type === LibraryQuestion::TYPE_MULTIPLE_CHOICE;
        $isTrueFalse = $type === LibraryQuestion::TYPE_TRUE_FALSE;

        return [
            'type' => ['required', Rule::in(array_keys(LibraryQuestion::TYPES))],
            'question' => ['required', 'string', 'min:5'],
            'options' => [$isMultipleChoice ? 'required' : 'nullable', 'array', $isMultipleChoice ? 'size:4' : 'max:4'],
            'options.*' => [$isMultipleChoice ? 'required' : 'nullable', 'string', 'max:1000'],
            'correct_answer' => [
                'required',
                $isMultipleChoice ? 'integer' : 'string',
                ...($isMultipleChoice ? ['min:0', 'max:3'] : []),
                ...($isTrueFalse ? [Rule::in(['benar', 'salah'])] : []),
            ],
            'explanation' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * Pastikan pilihan ganda memiliki empat pilihan terisi.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('type') !== LibraryQuestion::TYPE_MULTIPLE_CHOICE) {
                    return;
                }

                $options = $this->input('options', []);

                if (is_array($options)) {
                    foreach ($options as $index => $option) {
                        if (trim((string) $option) === '') {
                            $validator->errors()->add('options.'.$index, 'Pilihan jawaban '.chr(65 + (int) $index).' wajib diisi.');
                        }
                    }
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
            'type.required' => 'Jenis soal wajib dipilih.',
            'question.required' => 'Pertanyaan wajib diisi.',
            'options.required' => 'Empat pilihan jawaban wajib diisi untuk soal pilihan ganda.',
            'options.size' => 'Soal pilihan ganda harus memiliki tepat 4 pilihan jawaban.',
            'correct_answer.required' => 'Kunci jawaban wajib diisi.',
            'correct_answer.in' => 'Jawaban benar atau salah harus dipilih dengan benar.',
        ];
    }
}
