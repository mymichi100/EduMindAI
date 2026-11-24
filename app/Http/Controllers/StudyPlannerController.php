<?php

namespace App\Http\Controllers;

use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudyTask;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyPlannerController extends Controller
{
    /**
     * Display the Study Planner overview for the authenticated user.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = today();
        $weekStart = now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = now()->endOfWeek(Carbon::SUNDAY);

        $todaySchedules = $user->studySchedules()
            ->with('subject')
            ->whereDate('study_date', $today)
            ->orderBy('start_time')
            ->get();

        $weekSchedules = $user->studySchedules()
            ->whereBetween('study_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get();

        $taskBase = $user->studyTasks();

        $pendingTasksCount = (clone $taskBase)
            ->where('status', '!=', StudyTask::STATUS_DONE)
            ->count();

        $completedTasksCount = (clone $taskBase)
            ->where('status', StudyTask::STATUS_DONE)
            ->count();

        $upcomingTasks = (clone $taskBase)
            ->with('subject')
            ->where('status', '!=', StudyTask::STATUS_DONE)
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->limit(5)
            ->get();

        $activeGoalsQuery = fn () => $user->studyGoals()
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->whereColumn('current_value', '<', 'target_value');

        $activeGoalsCount = $activeGoalsQuery()->count();

        $activeGoals = $activeGoalsQuery()
            ->with('subject')
            ->orderBy('end_date')
            ->limit(4)
            ->get();

        $focusSessions = $user->studySessions()
            ->where('type', StudySession::TYPE_FOCUS);

        $totalMinutes = (int) (clone $focusSessions)->sum('duration_minutes');

        $weeklySessions = (clone $focusSessions)
            ->whereBetween('started_at', [$weekStart, $weekEnd])
            ->get(['started_at', 'duration_minutes']);

        $weeklyMinutes = (int) $weeklySessions->sum('duration_minutes');

        $weeklyScheduledMinutes = $weekSchedules->sum(
            fn (StudySchedule $schedule): int => $schedule->durationMinutes()
        );

        $weeklyProgress = $weeklyScheduledMinutes > 0
            ? (int) min(100, round($weeklyMinutes / $weeklyScheduledMinutes * 100))
            : 0;

        $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

        $weeklyDays = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $weeklySessions, $dayLabels): array {
            $date = $weekStart->copy()->addDays($offset);

            return [
                'label' => $dayLabels[$offset],
                'date' => $date,
                'is_today' => $date->isSameDay(today()),
                'minutes' => (int) $weeklySessions
                    ->filter(fn (StudySession $session): bool => $session->started_at->isSameDay($date))
                    ->sum('duration_minutes'),
            ];
        });

        $summary = [
            'today_schedules' => $todaySchedules->count(),
            'pending_tasks' => $pendingTasksCount,
            'completed_tasks' => $completedTasksCount,
            'active_goals' => $activeGoalsCount,
            'total_minutes' => $totalMinutes,
            'weekly_minutes' => $weeklyMinutes,
            'weekly_scheduled_minutes' => $weeklyScheduledMinutes,
            'weekly_progress' => $weeklyProgress,
        ];

        return view('study-planner.index', compact(
            'today',
            'todaySchedules',
            'upcomingTasks',
            'activeGoals',
            'weeklyDays',
            'summary',
        ));
    }
}
