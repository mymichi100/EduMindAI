<?php

namespace App\Http\Controllers;

use App\Models\StudyGoal;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Services\StudyGoalProgress;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StudyPlannerController extends Controller
{
    /**
     * Display the Study Planner for the authenticated user.
     */
    public function index(Request $request, StudyGoalProgress $goalProgress): View
    {
        $user = $request->user();

        $goalProgress->sync($user);

        $today = today();
        $weekStart = now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = now()->endOfWeek(Carbon::SUNDAY);

        $tab = $this->resolveTab($request->query('tab'));
        [$monthStart, $monthLabel, $monthValue, $previousMonth, $nextMonth] = $this->resolveMonth($request->query('month'));

        $schedules = $user->studySchedules()
            ->with('subject:id,name')
            ->whereBetween('study_date', [$monthStart->toDateString(), $monthStart->copy()->endOfMonth()->toDateString()])
            ->orderBy('study_date')
            ->orderBy('start_time')
            ->get();

        /** @var Collection<string, Collection<int, StudySchedule>> $schedulesByDate */
        $schedulesByDate = $schedules->groupBy(
            fn (StudySchedule $schedule): string => $schedule->study_date->format('Y-m-d')
        );

        $selectedDate = $this->resolveSelectedDate($request->query('date'), $monthStart, $schedulesByDate);
        $daySchedules = $schedulesByDate->get($selectedDate->format('Y-m-d'), collect());

        $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);

        $calendarDays = collect(range(0, 41))->map(function (int $offset) use ($gridStart, $monthStart, $today, $selectedDate, $schedulesByDate): array {
            $date = $gridStart->copy()->addDays($offset);
            $key = $date->format('Y-m-d');

            return [
                'date' => $date,
                'key' => $key,
                'day' => $date->day,
                'in_month' => $date->month === $monthStart->month && $date->year === $monthStart->year,
                'is_today' => $date->isSameDay($today),
                'is_selected' => $date->isSameDay($selectedDate),
                'count' => $schedulesByDate->get($key)?->count() ?? 0,
                'link' => route('study-planner', ['tab' => 'jadwal', 'month' => $date->format('Y-m'), 'date' => $key]),
            ];
        });

        $calendarWeeks = $calendarDays->chunk(7);

        $tasks = $user->studyTasks()
            ->with('subject:id,name')
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        $taskColumns = [
            ['status' => StudyTask::STATUS_TODO, 'label' => 'Belum Dikerjakan', 'icon' => 'list-checks', 'tone' => 'sky'],
            ['status' => StudyTask::STATUS_IN_PROGRESS, 'label' => 'Sedang Dikerjakan', 'icon' => 'timer', 'tone' => 'amber'],
            ['status' => StudyTask::STATUS_DONE, 'label' => 'Selesai', 'icon' => 'circle-check', 'tone' => 'emerald'],
        ];

        $tasksByStatus = collect($taskColumns)->mapWithKeys(
            fn (array $column): array => [$column['status'] => $tasks->where('status', $column['status'])->values()]
        );

        $goals = $user->studyGoals()
            ->with('subject:id,name')
            ->orderByRaw('end_date < ?', [$today->toDateString()])
            ->orderBy('end_date')
            ->get();

        $sessions = $user->studySessions()
            ->with('subject:id,name')
            ->where('type', StudySession::TYPE_FOCUS)
            ->orderByDesc('started_at')
            ->limit(50)
            ->get();

        $pendingTasksCount = $tasks->where('status', '!=', StudyTask::STATUS_DONE)->count();
        $completedTasksCount = $tasks->where('status', StudyTask::STATUS_DONE)->count();

        $activeGoalsCount = $goals->filter(fn (StudyGoal $goal): bool => $goal->isActive())->count();

        $focusSessions = $user->studySessions()->where('type', StudySession::TYPE_FOCUS);
        $totalMinutes = (int) (clone $focusSessions)->sum('duration_minutes');

        $weeklySessions = (clone $focusSessions)
            ->whereBetween('started_at', [$weekStart, $weekEnd])
            ->get(['started_at', 'duration_minutes']);

        $weeklyMinutes = (int) $weeklySessions->sum('duration_minutes');

        $weekSchedules = $user->studySchedules()
            ->whereBetween('study_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get();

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
            'today_schedules' => $user->studySchedules()->whereDate('study_date', $today)->count(),
            'pending_tasks' => $pendingTasksCount,
            'completed_tasks' => $completedTasksCount,
            'active_goals' => $activeGoalsCount,
            'total_minutes' => $totalMinutes,
            'weekly_minutes' => $weeklyMinutes,
            'weekly_scheduled_minutes' => $weeklyScheduledMinutes,
            'weekly_progress' => $weeklyProgress,
        ];

        $scheduleDetails = $schedules->mapWithKeys(fn (StudySchedule $schedule): array => [
            $schedule->id => [
                'title' => $schedule->title,
                'subject' => $schedule->subject?->name ?? 'Umum',
                'date' => $schedule->study_date->locale(app()->getLocale())->translatedFormat('l, d F Y'),
                'time' => $schedule->startTimeLabel().' – '.$schedule->endTimeLabel(),
                'duration' => $schedule->durationMinutes().' menit',
                'description' => $schedule->description ?: 'Tidak ada catatan tambahan.',
                'edit' => route('study-planner.schedules.edit', $schedule),
                'delete' => route('study-planner.schedules.destroy', $schedule),
            ],
        ])->all();

        return view('study-planner.index', [
            'tab' => $tab,
            'today' => $today,
            'summary' => $summary,
            'subjects' => $user->studySubjects()->orderBy('name')->pluck('name'),
            'monthLabel' => $monthLabel,
            'monthValue' => $monthValue,
            'previousMonth' => $previousMonth,
            'nextMonth' => $nextMonth,
            'calendarWeeks' => $calendarWeeks,
            'selectedDate' => $selectedDate,
            'daySchedules' => $daySchedules,
            'monthScheduleCount' => $schedules->count(),
            'scheduleDetails' => $scheduleDetails,
            'taskColumns' => $taskColumns,
            'tasksByStatus' => $tasksByStatus,
            'tasks' => $tasks,
            'goals' => $goals,
            'sessions' => $sessions,
            'weeklyDays' => $weeklyDays,
        ]);
    }

    /**
     * Only the four planner tabs are valid.
     */
    private function resolveTab(mixed $value): string
    {
        return is_string($value) && in_array($value, ['jadwal', 'tugas', 'target', 'aktivitas'], true)
            ? $value
            : 'jadwal';
    }

    /**
     * Resolve the requested month and the links around it.
     *
     * @return array{0: Carbon, 1: string, 2: string, 3: string, 4: string}
     */
    private function resolveMonth(mixed $value): array
    {
        $start = now()->startOfMonth();

        if (is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) {
            $start = Carbon::createFromFormat('Y-m-d', $value.'-01')->startOfMonth();
        }

        return [
            $start,
            $start->locale(app()->getLocale())->translatedFormat('F Y'),
            $start->format('Y-m'),
            $start->copy()->subMonth()->format('Y-m'),
            $start->copy()->addMonth()->format('Y-m'),
        ];
    }

    /**
     * Pick the day whose schedules are listed next to the calendar.
     *
     * @param  Collection<string, Collection<int, StudySchedule>>  $schedulesByDate
     */
    private function resolveSelectedDate(mixed $value, Carbon $monthStart, Collection $schedulesByDate): Carbon
    {
        if (is_string($value)
            && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $matches)
            && checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1])) {
            return Carbon::createFromFormat('Y-m-d', $value)->startOfDay();
        }

        $today = today();

        if ($today->month === $monthStart->month && $today->year === $monthStart->year) {
            return $today->copy();
        }

        $firstScheduled = $schedulesByDate->keys()->first();

        return $firstScheduled ? Carbon::parse($firstScheduled)->startOfDay() : $monthStart->copy();
    }
}
