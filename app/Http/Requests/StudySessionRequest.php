<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudySessionRequest extends FormRequest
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
            'study_subject' => ['nullable', 'string', 'max:80'],
            'study_date' => ['required', 'date', 'before_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'study_date.required' => 'Tanggal aktivitas wajib diisi.',
            'study_date.before_or_equal' => 'Tanggal aktivitas tidak boleh melewati hari ini.',
            'start_time.required' => 'Waktu mulai belajar wajib diisi.',
            'end_time.required' => 'Waktu selesai belajar wajib diisi.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'duration_minutes.integer' => 'Durasi belajar harus berupa angka menit.',
            'duration_minutes.min' => 'Durasi belajar minimal 1 menit.',
            'duration_minutes.max' => 'Durasi belajar maksimal 24 jam.',
            'notes.max' => 'Catatan aktivitas maksimal 1000 karakter.',
        ];
    }
}
