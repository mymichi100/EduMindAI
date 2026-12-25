<?php

namespace App\Http\Controllers;

use App\Support\MailConfiguration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil untuk pengguna yang sedang login.
     */
    public function edit(Request $request): View
    {
        return view('profile', ['user' => $request->user()]);
    }

    /**
     * Simpan nama dan email profil milik pengguna yang sedang login.
     * Hanya kolom name dan email yang boleh diubah dari form ini.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->only(['name', 'email']), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'email.max' => 'Email maksimal 255 karakter.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only(['name', 'email']));
        }

        $data = $validator->validated();

        $user->forceFill([
            'name' => trim((string) $data['name']),
            'email' => Str::lower(trim((string) $data['email'])),
        ]);

        if (! $user->isDirty()) {
            return redirect()->route('profile')->with('status', 'Tidak ada perubahan profil yang perlu disimpan.');
        }

        $emailChanged = $user->isDirty('email');

        if ($emailChanged) {
            // Email baru harus diverifikasi ulang; jangan anggap terverifikasi.
            $user->forceFill(['email_verified_at' => null]);
        }

        $user->save();
        $warning = null;

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (Throwable $exception) {
                report($exception);
                $warning = 'Email berhasil diubah, tetapi email verifikasi gagal dikirim. Buka halaman verifikasi untuk mencoba lagi.';
            }

            if ($warning === null && ! MailConfiguration::isDeliveryConfigured()) {
                $warning = 'Email berhasil diubah. Pengiriman email verifikasi belum dikonfigurasi di server, jadi tautan verifikasi belum dikirim ke kotak masuk. Fitur AI baru bisa dipakai setelah email diverifikasi.';
            }
        }

        $redirect = redirect()->route('profile')->with('status', 'Profil berhasil diperbarui.');

        return $warning !== null ? $redirect->with('warning', $warning) : $redirect;
    }
}
