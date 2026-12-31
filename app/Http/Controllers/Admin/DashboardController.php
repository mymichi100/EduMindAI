<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LibraryMaterial;
use App\Models\LoginAttempt;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\StudySession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $now = now();
        $failedToday = LoginAttempt::query()
            ->where('successful', false)
            ->where('created_at', '>=', $now->copy()->subDay())
            ->count();

        $suspiciousIps = LoginAttempt::query()
            ->where('successful', false)
            ->where('created_at', '>=', $now->copy()->subDay())
            ->selectRaw('ip_address, COUNT(*) as attempts')
            ->whereNotNull('ip_address')
            ->groupBy('ip_address')
            // PostgreSQL tidak mengizinkan alias kolom di HAVING; pakai ekspresi.
            ->havingRaw('COUNT(*) >= ?', [5])
            ->count();

        $start = $now->copy()->startOfDay()->subDays(13);
        $newUsers = User::query()
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn (User $user): string => $user->created_at->toDateString())
            ->map->count();

        $running = User::where('created_at', '<', $start)->count();
        $userGrowth = [];

        for ($date = $start->copy(); $date->lte($now); $date->addDay()) {
            $running += (int) ($newUsers[$date->toDateString()] ?? 0);
            $userGrowth[] = [
                'label' => $date->copy()->isoFormat('D MMM'),
                'title' => $date->copy()->translatedFormat('l, d F Y'),
                'value' => $running,
            ];
        }

        // Dua query terkelompok untuk 7 hari terakhir (bukan 14 query di dalam loop).
        $activityStart = $now->copy()->startOfDay()->subDays(6);
        $activityEnd = $now->copy()->startOfDay()->addDay();

        $quizCounts = QuizAttempt::query()
            ->whereBetween('completed_at', [$activityStart, $activityEnd])
            ->selectRaw('DATE(completed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $sessionCounts = StudySession::query()
            ->whereBetween('started_at', [$activityStart, $activityEnd])
            ->selectRaw('DATE(started_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $activityDays = collect(range(6, 0))->map(function (int $daysAgo) use ($now, $quizCounts, $sessionCounts): array {
            $date = $now->copy()->startOfDay()->subDays($daysAgo);
            $key = $date->toDateString();

            $quizzes = (int) ($quizCounts[$key] ?? 0);
            $sessions = (int) ($sessionCounts[$key] ?? 0);

            return [
                'label' => $date->copy()->isoFormat('ddd'),
                'title' => $date->copy()->translatedFormat('l, d F Y'),
                'value' => $quizzes + $sessions,
                'meta' => $quizzes.' kuis · '.$sessions.' sesi belajar',
            ];
        })->all();

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'activeUsers' => User::where('status', User::STATUS_ACTIVE)->count(),
                'admins' => User::whereIn('role', User::ADMIN_ROLES)->count(),
                'materials' => LibraryMaterial::count(),
                'questions' => Question::count(),
                'quizzes' => Quiz::count(),
                'failedToday' => $failedToday,
                'suspiciousIps' => $suspiciousIps,
            ],
            'publishedMaterials' => LibraryMaterial::where('is_published', true)->count(),
            'draftMaterials' => LibraryMaterial::where('is_published', false)->count(),
            'newThisWeek' => User::where('created_at', '>=', $now->copy()->subDays(7))->count(),
            'activeToday' => User::where('last_login_at', '>=', $now->copy()->startOfDay())->count(),
            'userGrowth' => $userGrowth,
            'platformActivity' => $activityDays,
            'recentUsers' => User::latest()->limit(5)->get(),
            'recentActivities' => ActivityLog::with('user')->latest('created_at')->limit(7)->get(),
            'lastUpdated' => Carbon::now(),
        ]);
    }
}
