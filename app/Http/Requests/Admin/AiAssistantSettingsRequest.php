<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AiAssistantSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ai_enabled' => ['nullable', 'boolean'],
            'knowledge_base_enabled' => ['nullable', 'boolean'],
            'admin_name' => ['required', 'string', 'max:100'],
            'admin_whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s().-]+$/'],
            'handoff_message' => ['required', 'string', 'min:20', 'max:2000'],
            'min_confidence' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'admin_name.required' => 'Nama admin wajib diisi karena ditampilkan saat eskalasi.',
            'admin_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, tanda hubung, titik, atau kurung.',
            'handoff_message.required' => 'Pesan pengalihan wajib diisi.',
            'handoff_message.min' => 'Pesan pengalihan minimal 20 karakter.',
            'min_confidence.required' => 'Tingkat keyakinan minimum wajib diisi.',
            'min_confidence.min' => 'Tingkat keyakinan minimum tidak boleh negatif.',
            'min_confidence.max' => 'Tingkat keyakinan minimum maksimal 100.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ai_enabled' => $this->boolean('ai_enabled'),
            'knowledge_base_enabled' => $this->boolean('knowledge_base_enabled'),
            'min_confidence' => (int) $this->input('min_confidence', 60),
        ]);
    }
}
