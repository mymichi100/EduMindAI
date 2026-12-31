<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $actor = $this->user();

        if (! $actor?->isAdmin()) {
            return false;
        }

        $target = $this->route('user');

        // Hanya Super Admin yang boleh mengubah akun Super Admin.
        if ($target instanceof User && $target->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            return false;
        }

        return true;
    }

    /**
     * Samakan format email dengan alur login/registrasi (huruf kecil tanpa
     * spasi) agar pencarian email tetap konsisten di PostgreSQL yang peka
     * huruf besar/kecil.
     */
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge(['email' => mb_strtolower(trim($email))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User|null $user */
        $user = $this->route('user');
        $creating = $user === null;

        // Hanya Super Admin yang boleh memberikan role Super Admin.
        $roles = array_keys(User::ROLES);

        if (! $this->user()?->isSuperAdmin()) {
            $roles = array_values(array_diff($roles, [User::ROLE_SUPER_ADMIN]));
        }

        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:191',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => [
                $creating ? 'required' : 'nullable',
                'string',
                Password::min(8),
                'confirmed',
            ],
            'role' => ['required', Rule::in($roles)],
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi untuk pengguna baru.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak diizinkan untuk akunmu.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }
}
