<?php

namespace App\Http\Controllers;

use App\Services\AppSettings;
use App\Services\StudentDashboardService;
use App\Services\StudyReminderService;
use App\Services\SuperAdminDemoData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard siswa berdasarkan aktivitas nyata pengguna yang login.
     */
    public function __invoke(
        Request $request,
        StudentDashboardService $dashboard,
        StudyReminderService $reminders,
        AppSettings $settings,
        SuperAdminDemoData $demo,
    ): View {
        $user = $request->user();

        if ($demo->isActiveFor($user)) {
            // Super Admin melihat data demonstrasi yang tidak disimpan ke database.
            $data = $demo->dashboard();
            $data['studyReminder'] = null;
        } else {
            // Kirim pengingat belajar bila pengguna sedang berada dalam jadwalnya.
            $reminders->dispatchFor($user);

            $data = $dashboard->build($user);
            $data['studyReminder'] = $reminders->today($user);
        }

        $appSettings = $settings->all();
        $announcementMessage = trim((string) $appSettings['announcement_message']);

        $data['announcement'] = $appSettings['announcement_enabled'] && $announcementMessage !== ''
            ? [
                'title' => trim((string) $appSettings['announcement_title']) ?: 'Pengumuman',
                'message' => $announcementMessage,
            ]
            : null;

        return view('dashboard', $data);
    }
}
