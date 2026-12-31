<?php

namespace App\Http\Controllers;

use App\Models\UserPreference;
use App\Services\AppSettings;
use App\Support\MailConfiguration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $preference = $user->preference()->first();

        return view('settings', [
            'preferences' => $preference?->toSettingsArray() ?? UserPreference::defaults(),
            'subjects' => UserPreference::SUBJECTS,
            'levels' => [
                '' => 'Belum diatur',
                'sd' => 'SD',
                'smp' => 'SMP',
                'sma' => 'SMA / SMK',
                'mahasiswa' => 'Mahasiswa',
                'umum' => 'Umum',
            ],
            'difficulties' => [
                'mudah' => 'Mudah',
                'sedang' => 'Sedang',
                'sulit' => 'Sulit',
            ],
            'explanationStyles' => UserPreference::EXPLANATION_STYLES,
            'timezones' => [
                'Asia/Jakarta' => 'WIB — Asia/Jakarta',
                'Asia/Makassar' => 'WITA — Asia/Makassar',
                'Asia/Jayapura' => 'WIT — Asia/Jayapura',
                'UTC' => 'UTC',
            ],
            'appVersion' => \App\Support\AppVersion::label(),
            'supportEmail' => (string) app(AppSettings::class)->get('support_email'),
            'mailConfigured' => MailConfiguration::isDeliveryConfigured(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'theme' => ['required', Rule::in(UserPreference::THEMES)],
            'notify_study' => ['sometimes', 'boolean'],
            'notify_schedule' => ['sometimes', 'boolean'],
            'notify_activity' => ['sometimes', 'boolean'],
            'learning_subjects' => ['nullable', 'array'],
            'learning_subjects.*' => ['string', Rule::in(UserPreference::SUBJECTS)],
            'learning_level' => ['nullable', Rule::in(array_merge([''], UserPreference::LEVELS))],
            'learning_difficulty' => ['required', Rule::in(UserPreference::DIFFICULTIES)],
            'explanation_style' => ['sometimes', Rule::in(array_keys(UserPreference::EXPLANATION_STYLES))],
            'reminder_enabled' => ['sometimes', 'boolean'],
            'reminder_time' => ['nullable', 'required_if:reminder_enabled,1', 'date_format:H:i'],
            'reminder_days' => ['nullable', 'array', 'required_if:reminder_enabled,1'],
            'reminder_days.*' => ['integer', 'between:1,7'],
            'reminder_timezone' => ['required', 'timezone'],
        ], [
            'theme.required' => 'Pilih tema tampilan.',
            'theme.in' => 'Tema tampilan tidak valid.',
            'learning_difficulty.required' => 'Pilih tingkat kesulitan.',
            'learning_difficulty.in' => 'Tingkat kesulitan tidak valid.',
            'reminder_time.required_if' => 'Waktu pengingat wajib diisi bila pengingat belajar diaktifkan.',
            'reminder_time.date_format' => 'Format waktu pengingat harus HH:MM.',
            'reminder_days.required_if' => 'Pilih minimal satu hari untuk pengingat belajar.',
            'reminder_days.*.between' => 'Hari pengingat tidak valid.',
            'reminder_timezone.required' => 'Zona waktu wajib dipilih.',
            'reminder_timezone.timezone' => 'Zona waktu tidak valid.',
        ]);

        $reminderEnabled = $request->boolean('reminder_enabled');
        $days = collect($data['reminder_days'] ?? [])->map(fn ($day) => (int) $day)->unique()->sort()->values()->all();
        $time = $reminderEnabled && filled($data['reminder_time'] ?? null)
            ? substr((string) $data['reminder_time'], 0, 5).':00'
            : null;

        $preference = $user->preference()->firstOrNew();
        $preference->fill([
            'theme' => $data['theme'],
            'notify_study' => $request->boolean('notify_study'),
            'notify_schedule' => $request->boolean('notify_schedule'),
            'notify_activity' => $request->boolean('notify_activity'),
            'learning_subjects' => array_values(array_intersect($data['learning_subjects'] ?? [], UserPreference::SUBJECTS)),
            'learning_level' => ($data['learning_level'] ?? '') !== '' ? $data['learning_level'] : null,
            'learning_difficulty' => $data['learning_difficulty'],
            'explanation_style' => $data['explanation_style'] ?? $preference->explanation_style ?? UserPreference::DEFAULT_EXPLANATION_STYLE,
            'reminder_enabled' => $reminderEnabled,
            'reminder_time' => $time,
            'reminder_days' => $reminderEnabled ? $days : [],
            'reminder_timezone' => $data['reminder_timezone'],
        ]);
        $user->preference()->save($preference);

        return redirect()
            ->route('settings')
            ->with('status', 'Pengaturan berhasil disimpan ke akunmu.');
    }
}
