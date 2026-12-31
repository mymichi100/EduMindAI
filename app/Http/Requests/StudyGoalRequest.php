<?php

namespace App\Http\Requests;

use App\Models\StudyGoal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyGoalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
            'study_subject' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', Rule::in(array_keys(StudyGoal::TYPES))],
            'period' => ['required', Rule::in(array_keys(StudyGoal::PERIODS))],
            'target_value' => ['required', 'integer', 'min:1', 'max:100000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nama target wajib diisi.',
            'title.max' => 'Nama target maksimal 150 karakter.',
            'type.required' => 'Jenis target wajib dipilih.',
            'type.in' => 'Jenis target tidak valid.',
            'period.required' => 'Periode target wajib dipilih.',
            'period.in' => 'Periode target tidak valid.',
            'target_value.required' => 'Nilai target wajib diisi.',
            'target_value.integer' => 'Nilai target harus berupa angka bulat.',
            'target_value.min' => 'Nilai target minimal 1.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal berakhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
            'description.max' => 'Deskripsi target maksimal 2000 karakter.',
        ];
    }
}
