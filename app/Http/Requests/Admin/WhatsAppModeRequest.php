<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WhatsAppModeRequest extends FormRequest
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
            // ai = bot membalas otomatis, admin = admin mengambil alih.
            'mode' => ['required', 'string', Rule::in(['ai', 'admin'])],
        ];
    }
}
