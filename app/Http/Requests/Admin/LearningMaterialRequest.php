<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class LearningMaterialRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'subject_id' => ['nullable', 'integer', 'exists:library_subjects,id'],
            'new_category' => ['nullable', 'string', 'max:100'],
            'chapter_title' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'objectives' => ['nullable', 'string', 'max:5000'],
            'competencies' => ['nullable', 'string', 'max:5000'],
            'introduction' => ['nullable', 'string', 'max:10000'],
            'theory' => ['nullable', 'string', 'max:60000'],
            'key_terms' => ['nullable', 'string', 'max:10000'],
            'applications' => ['nullable', 'string', 'max:10000'],
            'examples' => ['nullable', 'string', 'max:60000'],
            'common_mistakes' => ['nullable', 'string', 'max:10000'],
            'summary' => ['nullable', 'string', 'max:20000'],
            'references' => ['nullable', 'string', 'max:10000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $hasExistingCategory = filled($this->input('subject_id'));
            $hasNewCategory = trim((string) $this->input('new_category')) !== '';

            if (! $hasExistingCategory && ! $hasNewCategory) {
                $validator->errors()->add('subject_id', 'Pilih kategori materi terlebih dahulu, atau isi kategori baru.');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul materi wajib diisi.',
            'title.min' => 'Judul materi minimal 3 karakter.',
            'subject_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'new_category.max' => 'Nama kategori maksimal 100 karakter.',
            'image.image' => 'Berkas gambar tidak valid.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
