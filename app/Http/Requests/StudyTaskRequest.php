<?php

namespace App\Http\Requests;

use App\Models\StudyTask;
use Carbon\Carbon;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyTaskRequest extends FormRequest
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
            'assigned_date' => ['nullable', 'date'],
            'due_date' => [
                'nullable',
                'date',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $assigned = $this->input('assigned_date');

                    if ($value && $assigned && Carbon::parse($value)->lt(Carbon::parse($assigned))) {
                        $fail('Deadline tidak boleh lebih awal dari tanggal pemberian tugas.');
                    }
                },
            ],
            'status' => ['required', Rule::in(array_keys(StudyTask::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(StudyTask::PRIORITIES))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nama tugas wajib diisi.',
            'title.max' => 'Nama tugas maksimal 150 karakter.',
            'assigned_date.date' => 'Tanggal pemberian tugas tidak valid.',
            'due_date.date' => 'Deadline tidak valid.',
            'status.required' => 'Status tugas wajib dipilih.',
            'status.in' => 'Status tugas tidak valid.',
            'priority.in' => 'Prioritas tugas tidak valid.',
            'description.max' => 'Deskripsi tugas maksimal 2000 karakter.',
        ];
    }
}
