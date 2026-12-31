<?php

namespace App\Http\Requests;

use App\Models\AiSummary;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAiSummaryRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:80'],
            'summary_length' => ['required', 'string', Rule::in(array_keys(AiSummary::LENGTHS))],
            'material' => ['nullable', 'string', 'max:50000'],
            'file' => ['nullable', 'file', 'mimes:pdf,txt', 'max:5120'],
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

                if (! $this->hasFile('file') && mb_strlen(trim((string) $this->input('material'))) < 200) {
                    $validator->errors()->add(
                        'material',
                        'Tempelkan materi minimal 200 karakter, atau unggah file PDF/TXT.',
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
            'title.required' => 'Judul materi wajib diisi.',
            'title.max' => 'Judul materi maksimal 150 karakter.',
            'subject.required' => 'Pilih mata pelajaran.',
            'summary_length.required' => 'Pilih panjang rangkuman.',
            'summary_length.in' => 'Panjang rangkuman tidak valid.',
            'material.max' => 'Materi terlalu panjang. Maksimal 50.000 karakter; pecah materi menjadi beberapa bagian.',
            'file.mimes' => 'File harus berformat PDF atau TXT.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'file.file' => 'File yang diunggah tidak valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'material' => 'materi',
            'file' => 'file materi',
        ];
    }
}
