<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class KnowledgeEntryRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'category_id' => ['nullable', 'integer', 'exists:ai_knowledge_categories,id'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string', 'min:20', 'max:20000'],
            'source' => ['nullable', 'string', 'max:255'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengetahuan wajib diisi.',
            'title.min' => 'Judul pengetahuan minimal 5 karakter.',
            'content.required' => 'Isi pengetahuan wajib diisi.',
            'content.min' => 'Isi pengetahuan minimal 20 karakter agar AI punya konteks yang cukup.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'priority' => $this->input('priority', 0) === null ? 0 : (int) $this->input('priority', 0),
        ]);
    }
}
