<?php

namespace App\Http\Requests\Admin;

use App\Models\LearningMaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'quiz_subject_id' => ['required', 'integer', Rule::exists('quiz_subjects', 'id')],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['nullable', 'string', 'max:80'],
            'material_category_id' => ['nullable', 'integer', Rule::exists('material_categories', 'id')],
            'grade_level' => ['nullable', Rule::in(array_keys(LearningMaterial::GRADE_LEVELS))],
            'content' => ['nullable', 'string', 'max:100000'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
            'status' => ['required', Rule::in(array_keys(LearningMaterial::STATUSES))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul materi wajib diisi.',
            'title.min' => 'Judul materi minimal 3 karakter.',
            'quiz_subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'quiz_subject_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'material_category_id.exists' => 'Kategori materi tidak ditemukan.',
            'document.mimes' => 'Dokumen harus berformat PDF, DOC, DOCX, PPT, atau PPTX.',
            'document.max' => 'Ukuran dokumen maksimal 10 MB.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}
