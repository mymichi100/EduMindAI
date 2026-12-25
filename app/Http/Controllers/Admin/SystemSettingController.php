<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\AppSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemSettingController extends Controller
{
    public function edit(AppSettings $settings): View
    {
        return view('admin.settings', [
            'settings' => $settings->all(),
        ]);
    }

    public function update(Request $request, AppSettings $settings): RedirectResponse
    {
        $data = $request->validate([
            'announcement_enabled' => ['sometimes', 'boolean'],
            'announcement_title' => ['nullable', 'string', 'max:120'],
            'announcement_message' => ['nullable', 'string', 'max:1000'],
            'support_email' => ['nullable', 'email', 'max:255'],
        ], [
            'announcement_title.max' => 'Judul pengumuman maksimal 120 karakter.',
            'announcement_message.max' => 'Isi pengumuman maksimal 1000 karakter.',
            'support_email.email' => 'Format email dukungan tidak valid.',
            'support_email.max' => 'Email dukungan maksimal 255 karakter.',
        ]);

        $settings->setMany([
            'announcement_enabled' => $request->boolean('announcement_enabled'),
            'announcement_title' => $data['announcement_title'] ?? '',
            'announcement_message' => $data['announcement_message'] ?? '',
            'support_email' => $data['support_email'] ?? '',
        ], $request->user());

        ActivityLog::record('settings.updated', 'Memperbarui pengaturan sistem');

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan sistem berhasil disimpan.');
    }
}
