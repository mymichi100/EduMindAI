<?php

namespace App\Http\Requests;

use App\Models\LearningMaterial;
use App\Models\StudyMaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateMaterialRequest extends FormRequest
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
            'material_category_id' => ['required', 'integer', Rule::exists('material_categories', 'id')->where('is_active', true)],
            'topic' => ['required', 'string', 'min:3', 'max:150'],
            'grade_level' => ['required', Rule::in(array_keys(LearningMaterial::GRADE_LEVELS))],
            'class_level' => ['nullable', 'string', 'max:20'],
            'depth' => ['required', Rule::in(array_keys(StudyMaterial::DEPTHS))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'material_category_id.required' => 'Pilih mata pelajaran terlebih dahulu.',
            'material_category_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'topic.required' => 'Topik yang ingin dipelajari wajib diisi.',
            'topic.min' => 'Topik minimal 3 karakter agar AI memahami permintaanmu.',
            'grade_level.required' => 'Pilih jenjang pendidikan.',
            'grade_level.in' => 'Jenjang pendidikan tidak valid.',
            'depth.required' => 'Pilih tingkat kedalaman materi.',
            'depth.in' => 'Tingkat kedalaman tidak valid.',
        ];
    }
}
