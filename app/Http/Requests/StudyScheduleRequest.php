<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyScheduleRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:120'],
            'study_subject' => ['nullable', 'string', 'max:80'],
            'study_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nama kegiatan atau mata pelajaran wajib diisi.',
            'title.max' => 'Nama kegiatan maksimal 120 karakter.',
            'study_date.required' => 'Tanggal belajar wajib diisi.',
            'study_date.date' => 'Tanggal belajar tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai harus jam:menit.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.date_format' => 'Format waktu selesai harus jam:menit.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'duration_minutes.integer' => 'Durasi belajar harus berupa angka menit.',
            'duration_minutes.min' => 'Durasi belajar minimal 1 menit.',
            'duration_minutes.max' => 'Durasi belajar maksimal 24 jam.',
            'description.max' => 'Catatan tambahan maksimal 1000 karakter.',
        ];
    }
}
