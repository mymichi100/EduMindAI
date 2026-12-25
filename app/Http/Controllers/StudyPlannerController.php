<?php

namespace App\Http\Controllers;

use App\Models\StudyGoal;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Services\StudyGoalProgress;
use App\Services\SuperAdminDemoData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StudyPlannerController extends Controller
{
    /**
     * Display the Study Planner for the authenticated user.
     */
    public function index(Request $request, StudyGoalProgress $goalProgress, SuperAdminDemoData $demo): View
    {
        $user = $request->user();
        $demoMode = $demo->isActiveFor($user);

        $today = today();
        $weekStart = now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = now()->endOfWeek(Carbon::SUNDAY);

        $tab = $this->resolveTab($request->query('tab'));
        [$monthStart, $monthLabel, $monthValue, $previousMonth, $nextMonth] = $this->resolveMonth($request->query('month'));

        if ($demoMode) {
            // Super Admin memakai data demo di memori, bukan data database pengguna.
            $source = $demo->planner();
            $allSchedules = $source['schedules'];
            $allSessions = $source['sessions'];
            $tasks = $source['tasks'];
            $goals = $source['goals'];
            $subjectNames = $source['subjects'];
        } else {
            $goalProgress->sync($user);

            $allSchedules = $user->studySchedules()
                ->with('subject:id,name')
                ->orderBy('study_date')
                ->orderBy('start_time')
                ->get();

            $allSessions = $user->studySessions()
                ->with('subject:id,name')
                ->where('type', StudySession::TYPE_FOCUS)
                ->orderByDesc('started_at')
                ->get();

            $tasks = $user->studyTasks()
                ->with('subject:id,name')
                ->orderByRaw('due_date IS NULL')
                ->orderBy('due_date')
                ->orderBy('id')
                ->get();

            $goals = $user->studyGoals()
                ->with('subject:id,name')
                ->orderByRaw('end_date < ?', [$today->toDateString()])
                ->orderBy('end_date')
                ->get();

            $subjectNames = $user->studySubjects()->orderBy('name')->pluck('name');
        }

        $monthEnd = $monthStart->copy()->endOfMonth();

        $schedules = $allSchedules
            ->filter(fn (StudySchedule $schedule): bool => $schedule->study_date->betweenIncluded($monthStart, $monthEnd))
            ->sortBy([['study_date', 'asc'], ['start_time', 'asc']])
            ->values();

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

        $taskColumns = [
            ['status' => StudyTask::STATUS_TODO, 'label' => 'Belum Dikerjakan', 'icon' => 'list-checks', 'tone' => 'sky'],
            ['status' => StudyTask::STATUS_IN_PROGRESS, 'label' => 'Sedang Dikerjakan', 'icon' => 'timer', 'tone' => 'amber'],
            ['status' => StudyTask::STATUS_DONE, 'label' => 'Selesai', 'icon' => 'circle-check', 'tone' => 'emerald'],
        ];

        $tasksByStatus = collect($taskColumns)->mapWithKeys(
            fn (array $column): array => [$column['status'] => $tasks->where('status', $column['status'])->values()]
        );

        $sessions = $allSessions
            ->sortByDesc(fn (StudySession $session): int => $session->started_at->getTimestamp())
            ->take(50)
            ->values();

        $pendingTasksCount = $tasks->where('status', '!=', StudyTask::STATUS_DONE)->count();
        $completedTasksCount = $tasks->where('status', StudyTask::STATUS_DONE)->count();

        $activeGoalsCount = $goals->filter(fn (StudyGoal $goal): bool => $goal->isActive())->count();

        $totalMinutes = (int) $allSessions->sum('duration_minutes');

        $weeklySessions = $allSessions->filter(
            fn (StudySession $session): bool => $session->started_at->betweenIncluded($weekStart, $weekEnd)
        )->values();

        $weeklyMinutes = (int) $weeklySessions->sum('duration_minutes');

        $weekSchedules = $allSchedules->filter(
            fn (StudySchedule $schedule): bool => $schedule->study_date->betweenIncluded($weekStart->copy()->startOfDay(), $weekEnd->copy()->endOfDay())
        )->values();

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
            'today_schedules' => $allSchedules
                ->filter(fn (StudySchedule $schedule): bool => $schedule->study_date->isSameDay($today))
                ->count(),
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
                'edit' => $demoMode ? null : route('study-planner.schedules.edit', $schedule),
                'delete' => $demoMode ? null : route('study-planner.schedules.destroy', $schedule),
            ],
        ])->all();

        if ($tab === 'aktivitas') {
            return $this->activityView($request, $allSessions, $subjectNames, $summary, $demoMode);
        }

        return view('study-planner.index', [
            'tab' => $tab,
            'today' => $today,
            'summary' => $summary,
            'subjects' => $subjectNames,
            'demoMode' => $demoMode,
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
     * Halaman Aktivitas tersendiri: riwayat sesi belajar dengan filter mapel
     * dan rentang tanggal, dikelompokkan per hari.
     *
     * @param  Collection<int, StudySession>  $allSessions
     * @param  Collection<int, string>  $subjectNames
     * @param  array<string, int>  $summary
     */
    private function activityView(
        Request $request,
        Collection $allSessions,
        Collection $subjectNames,
        array $summary,
        bool $demoMode,
    ): View {
        $filters = [
            'subject' => trim((string) $request->query('subject', '')),
            'from' => $this->validDate($request->query('from')),
            'to' => $this->validDate($request->query('to')),
        ];

        if ($filters['from'] !== null && $filters['to'] !== null && $filters['from'] > $filters['to']) {
            [$filters['from'], $filters['to']] = [$filters['to'], $filters['from']];
        }

        $sorted = $allSessions
            ->sortByDesc(fn (StudySession $session): int => $session->started_at->getTimestamp())
            ->values();

        $usedSubjects = $sorted
            ->map(fn (StudySession $session): string => $session->subject?->name ?? 'Umum')
            ->unique()
            ->values();

        $subjectOptions = $subjectNames->merge($usedSubjects)->unique()->sort()->values();

        if ($filters['subject'] !== '' && ! $subjectOptions->contains($filters['subject'])) {
            $filters['subject'] = '';
        }

        $filtered = $sorted->filter(function (StudySession $session) use ($filters): bool {
            $subject = $session->subject?->name ?? 'Umum';

            if ($filters['subject'] !== '' && $subject !== $filters['subject']) {
                return false;
            }

            $date = $session->started_at->toDateString();

            if ($filters['from'] !== null && $date < $filters['from']) {
                return false;
            }

            if ($filters['to'] !== null && $date > $filters['to']) {
                return false;
            }

            return true;
        })->values();

        $groups = $filtered
            ->groupBy(fn (StudySession $session): string => $session->started_at->toDateString())
            ->map(function (Collection $sessions, string $date): array {
                $day = Carbon::parse($date);

                return [
                    'date' => $day,
                    'label' => $day->locale(app()->getLocale())->translatedFormat('l, d F Y'),
                    'total_minutes' => (int) $sessions->sum('duration_minutes'),
                    'sessions' => $sessions->values(),
                ];
            })
            ->values();

        $subjectIcons = $subjectOptions
            ->mapWithKeys(fn (string $name): array => [$name => $this->subjectIcon($name)])
            ->all();

        return view('study-planner.aktivitas', [
            'tab' => 'aktivitas',
            'today' => today(),
            'summary' => $summary,
            'subjects' => $subjectNames,
            'demoMode' => $demoMode,
            'filters' => $filters,
            'subjectOptions' => $subjectOptions,
            'subjectIcons' => $subjectIcons,
            'groups' => $groups,
            'sessionCount' => $filtered->count(),
            'totalSessionsCount' => $sorted->count(),
            'filteredMinutes' => (int) $filtered->sum('duration_minutes'),
            'totalMinutes' => (int) $summary['total_minutes'],
            'hasActiveFilters' => $filters['subject'] !== '' || $filters['from'] !== null || $filters['to'] !== null,
        ]);
    }

    /**
     * Validasi tanggal query string dengan format Y-m-d.
     */
    private function validDate(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $matches)) {
            return null;
        }

        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]) ? $value : null;
    }

    /**
     * Ikon Lucide yang sesuai dengan nama mata pelajaran.
     */
    private function subjectIcon(?string $name): string
    {
        $name = strtolower(trim((string) $name));

        return match (true) {
            str_contains($name, 'matematika'), str_contains($name, 'math') => 'calculator',
            str_contains($name, 'inggris'), str_contains($name, 'english') => 'languages',
            str_contains($name, 'indonesia') => 'book-open',
            str_contains($name, 'ipa'), str_contains($name, 'fisika'), str_contains($name, 'biologi'), str_contains($name, 'kimia'), str_contains($name, 'sains') => 'flask-conical',
            str_contains($name, 'informatika'), str_contains($name, 'komputer'), str_contains($name, 'pemrograman') => 'monitor',
            str_contains($name, 'ips'), str_contains($name, 'sejarah'), str_contains($name, 'geografi'), str_contains($name, 'sosiologi'), str_contains($name, 'ekonomi') => 'landmark',
            default => 'book-open',
        };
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
