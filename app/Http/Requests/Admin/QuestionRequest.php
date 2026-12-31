<?php

namespace App\Http\Requests\Admin;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class QuestionRequest extends FormRequest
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
        $isMultipleChoice = $this->input('type') === Question::TYPE_MULTIPLE_CHOICE;

        return [
            'type' => ['required', Rule::in(array_keys(Question::TYPES))],
            'body' => ['required', 'string', 'min:5'],
            'explanation' => ['nullable', 'string'],
            'options' => [$isMultipleChoice ? 'required' : 'nullable', 'array', $isMultipleChoice ? 'size:4' : 'max:4'],
            'options.*' => [$isMultipleChoice ? 'required' : 'nullable', 'string', 'max:1000'],
            'correct_answer' => [$isMultipleChoice ? 'required' : 'nullable', 'integer', 'min:0', 'max:3'],
        ];
    }

    /**
     * Pastikan pilihan ganda benar-benar memiliki 4 opsi terisi dan satu kunci.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('type') !== Question::TYPE_MULTIPLE_CHOICE) {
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
            'body.required' => 'Pertanyaan wajib diisi.',
            'options.required' => 'Empat pilihan jawaban wajib diisi untuk soal pilihan ganda.',
            'options.size' => 'Soal pilihan ganda harus memiliki tepat 4 pilihan jawaban.',
            'correct_answer.required' => 'Kunci jawaban wajib dipilih.',
        ];
    }
}
