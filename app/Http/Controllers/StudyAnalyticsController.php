<?php

namespace App\Http\Controllers;

use App\Models\StudyGoal;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Throwable;

class StudyAnalyticsController extends Controller
{
    /**
     * Available reporting periods, keyed by their query string value.
     *
     * @var array<string, string>
     */
    public const PERIODS = [
        '7' => '7 Hari Terakhir',
        '30' => '30 Hari Terakhir',
        '90' => '3 Bulan Terakhir',
        'all' => 'Semua Waktu',
    ];

    /**
     * Available activity history filters.
     *
     * @var array<string, string>
     */
    public const HISTORY_TYPES = [
        'all' => 'Semua Aktivitas',
        'focus' => 'Sesi Fokus',
        'task' => 'Tugas Selesai',
        'goal' => 'Target Diperbarui',
    ];

    /**
     * Display study analytics for the authenticated user.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'history_from' => ['nullable', 'date'],
            'history_to' => ['nullable', 'date'],
            'history_type' => ['nullable', 'in:all,focus,task,goal'],
        ]);

        $rawPeriod = $request->query('period');
        $period = is_string($rawPeriod) && array_key_exists($rawPeriod, self::PERIODS)
            ? $rawPeriod
            : '7';

        $filters = [
            'history_from' => $request->query('history_from'),
            'history_to' => $request->query('history_to'),
            'history_type' => $request->query('history_type', 'all'),
        ];

        try {
            $analytics = $this->buildAnalytics($request->user(), $period, $filters);
        } catch (Throwable $exception) {
            report($exception);

            $analytics = $this->blankAnalytics($period, $filters);
            $analytics['error'] = 'Statistik belajar gagal dimuat. Silakan muat ulang halaman atau coba beberapa saat lagi.';
        }

        return view('study-analytics.index', $analytics);
    }

    /**
     * Build every statistic shown on the page from the signed-in user's data.
     *
     * @param  array{history_from: ?string, history_to: ?string, history_type: ?string}  $filters
     * @return array<string, mixed>
     */
    private function buildAnalytics(User $user, string $period, array $filters): array
    {
        [$start, $end, $granularity] = $this->periodWindow($period);

        $focusSessions = $user->studySessions()
            ->with('subject:id,name,color')
            ->where('type', StudySession::TYPE_FOCUS)
            ->when($start, fn ($query) => $query->whereBetween('started_at', [$start, $end]))
            ->get(['id', 'study_subject_id', 'duration_minutes', 'started_at']);

        $completedTasks = $user->studyTasks()
            ->with('subject:id,name,color')
            ->where('status', StudyTask::STATUS_DONE)
            ->whereNotNull('completed_at')
            ->when($start, fn ($query) => $query->whereBetween('completed_at', [$start, $end]))
            ->get(['id', 'study_subject_id', 'title', 'due_date', 'completed_at']);

        $openTasks = $user->studyTasks()
            ->where('status', '!=', StudyTask::STATUS_DONE)
            ->when($start, fn ($query) => $query->whereBetween('created_at', [$start, $end]))
            ->get(['id', 'title', 'status', 'due_date', 'created_at']);

        $goals = $user->studyGoals()
            ->with('subject:id,name')
            ->when($start, fn ($query) => $query->whereBetween('created_at', [$start, $end]))
            ->orderBy('end_date')
            ->get();

        $totalMinutes = (int) $focusSessions->sum('duration_minutes');
        $sessionCount = $focusSessions->count();
        $activeDays = $focusSessions
            ->filter(fn (StudySession $session): bool => $session->duration_minutes > 0)
            ->map(fn (StudySession $session): string => $session->started_at->toDateString())
            ->unique()
            ->count();

        $subjects = $this->subjectStats($focusSessions);
        $taskStats = $this->taskStats($openTasks, $completedTasks);
        $goalStats = $this->goalStats($goals);

        $buckets = $this->buildBuckets($start, $end, $granularity, $focusSessions, $completedTasks);

        $trendDelta = $this->trendDelta($user, $period, $start, $end, $totalMinutes);

        $windowDays = $start ? (int) $start->diffInDays($end) + 1 : null;
        $topSubject = $subjects[0] ?? null;

        $insights = $this->buildInsights(
            $period,
            self::PERIODS[$period],
            $totalMinutes,
            $sessionCount,
            $activeDays,
            $windowDays,
            $trendDelta,
            $topSubject,
            $subjects,
            $taskStats,
            $goalStats,
        );

        return [
            'periods' => self::PERIODS,
            'historyTypes' => self::HISTORY_TYPES,
            'period' => $period,
            'periodLabel' => self::PERIODS[$period],
            'rangeLabel' => $this->rangeLabel($start, $end, $user),
            'chartGranularity' => $granularity === 'month' ? 'bulan' : 'hari',
            'windowDays' => $windowDays,
            'summary' => [
                'total_minutes' => $totalMinutes,
                'total_sessions' => $sessionCount,
                'completed_tasks' => $taskStats['done'],
                'pending_tasks' => $taskStats['open'],
                'goal_achievement' => $goalStats['achievement'],
                'active_days' => $activeDays,
            ],
            'trend' => [
                'delta' => $trendDelta,
                'current' => $totalMinutes,
            ],
            'activityChart' => [
                'series' => array_map(fn (array $bucket): array => [
                    'label' => $bucket['label'],
                    'title' => $bucket['title'],
                    'value' => $bucket['minutes'],
                    'meta' => $bucket['sessions'].' sesi',
                ], $buckets),
                'peak' => (int) collect($buckets)->max('minutes'),
            ],
            'taskChart' => [
                'series' => array_map(fn (array $bucket): array => [
                    'label' => $bucket['label'],
                    'title' => $bucket['title'],
                    'value' => $bucket['completed'],
                    'meta' => $bucket['completed'].' tugas selesai',
                ], $buckets),
            ],
            'subjects' => $subjects,
            'taskStats' => $taskStats,
            'goalStats' => $goalStats,
            'history' => $this->historyEvents($user, $filters, $start, $end),
            'insights' => $insights,
            'hasActivity' => $sessionCount > 0 || $taskStats['total'] > 0 || $goalStats['total'] > 0,
            'error' => null,
        ];
    }

    /**
     * Resolve the time range for the selected period.
     *
     * @return array{0: ?CarbonInterface, 1: CarbonInterface, 2: string}
     */
    private function periodWindow(string $period): array
    {
        $now = now();

        return match ($period) {
            '7' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), 'day'],
            '30' => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay(), 'day'],
            '90' => [$now->copy()->startOfMonth()->subMonths(2)->startOfDay(), $now->copy()->endOfDay(), 'month'],
            default => [null, $now->copy()->endOfDay(), 'month'],
        };
    }

    /**
     * Compare the selected period against the equivalent preceding period.
     */
    private function trendDelta(User $user, string $period, ?CarbonInterface $start, CarbonInterface $end, int $currentMinutes): ?int
    {
        if ($period === 'all') {
            $currentStart = $end->copy()->subDays(29)->startOfDay();
            $previousStart = $end->copy()->subDays(59)->startOfDay();
            $previousEnd = $end->copy()->subDays(30)->endOfDay();

            $currentMinutes = (int) $user->studySessions()
                ->where('type', StudySession::TYPE_FOCUS)
                ->whereBetween('started_at', [$currentStart, $end])
                ->sum('duration_minutes');
        } else {
            if (! $start) {
                return null;
            }

            $previousEnd = $start->copy()->subSecond();
            $previousStart = $start->copy()->subDays((int) $start->diffInDays($end) + 1);
        }

        $previousMinutes = (int) $user->studySessions()
            ->where('type', StudySession::TYPE_FOCUS)
            ->whereBetween('started_at', [$previousStart, $previousEnd])
            ->sum('duration_minutes');

        if ($previousMinutes === 0) {
            return null;
        }

        return (int) round((($currentMinutes - $previousMinutes) / $previousMinutes) * 100);
    }

    /**
     * Format the human readable range for the active period.
     */
    private function rangeLabel(?CarbonInterface $start, CarbonInterface $end, User $user): string
    {
        if (! $start) {
            $firstSession = $user->studySessions()
                ->where('type', StudySession::TYPE_FOCUS)
                ->min('started_at');

            if (! $firstSession) {
                return 'Seluruh riwayat aktivitas';
            }

            return 'Sejak '.Carbon::parse($firstSession)->locale('id')->translatedFormat('d M Y');
        }

        return $start->locale('id')->translatedFormat('d M Y').' – '.$end->locale('id')->translatedFormat('d M Y');
    }

    /**
     * Group focus sessions by subject.
     *
     * @param  Collection<int, StudySession>  $sessions
     * @return array<int, array<string, mixed>>
     */
    private function subjectStats(Collection $sessions): array
    {
        $totals = $sessions->groupBy(fn (StudySession $session): string => (string) ($session->study_subject_id ?? 'general'))
            ->map(function (Collection $group): array {
                /** @var StudySession $first */
                $first = $group->first();

                return [
                    'name' => $first->subject?->name ?? 'Umum',
                    'color' => $first->subject?->color ?? 'brand',
                    'minutes' => (int) $group->sum('duration_minutes'),
                    'sessions' => $group->count(),
                ];
            })
            ->sortByDesc('minutes')
            ->values();

        $grandTotal = max(1, (int) $totals->sum('minutes'));
        $largest = max(1, (int) ($totals->max('minutes') ?? 0));

        return $totals->map(fn (array $subject): array => $subject + [
            'share' => (int) round($subject['minutes'] / $grandTotal * 100),
            'bar' => (int) round($subject['minutes'] / $largest * 100),
        ])->all();
    }

    /**
     * Summarise task completion for the selected period.
     *
     * @param  Collection<int, StudyTask>  $openTasks
     * @param  Collection<int, StudyTask>  $completedTasks
     * @return array<string, int|string>
     */
    private function taskStats(Collection $openTasks, Collection $completedTasks): array
    {
        $done = $completedTasks->count();
        $open = $openTasks->count();
        $inProgress = $openTasks->where('status', StudyTask::STATUS_IN_PROGRESS)->count();
        $todo = $openTasks->where('status', StudyTask::STATUS_TODO)->count();
        $overdue = $openTasks
            ->filter(fn (StudyTask $task): bool => $task->due_date && $task->due_date->lt(today()))
            ->count();

        $total = $done + $open;
        $completion = $total > 0 ? (int) round($done / $total * 100) : 0;

        $doneEnd = $total > 0 ? $done / $total * 100 : 0;
        $inProgressEnd = $total > 0 ? ($done + $inProgress) / $total * 100 : 0;

        $donut = $total > 0
            ? sprintf(
                'conic-gradient(from -90deg, #34d399 0%% %.2f%%, #38bdf8 %.2f%% %.2f%%, #fbbf24 %.2f%% 100%%)',
                $doneEnd,
                $doneEnd,
                $inProgressEnd,
                $inProgressEnd,
            )
            : 'conic-gradient(from -90deg, rgba(148,163,184,0.18) 0% 100%)';

        return [
            'total' => $total,
            'done' => $done,
            'open' => $open,
            'in_progress' => $inProgress,
            'todo' => $todo,
            'overdue' => $overdue,
            'completion' => $completion,
            'donut' => $donut,
        ];
    }

    /**
     * Summarise goal achievement for the selected period.
     *
     * @param  Collection<int, StudyGoal>  $goals
     * @return array<string, mixed>
     */
    private function goalStats(Collection $goals): array
    {
        $rows = $goals->map(function (StudyGoal $goal): array {
            $status = $goal->isComplete()
                ? 'achieved'
                : ($goal->end_date->lt(today()) ? 'missed' : 'running');

            return [
                'title' => $goal->title,
                'subject' => $goal->subject?->name ?? 'Umum',
                'unit' => $goal->unit,
                'current_value' => $goal->current_value,
                'target_value' => $goal->target_value,
                'progress' => $goal->progressPercentage(),
                'end_date' => $goal->end_date,
                'status' => $status,
            ];
        })->values();

        $total = $rows->count();
        $achieved = $rows->where('status', 'achieved')->count();
        $running = $rows->where('status', 'running')->count();
        $missed = $rows->where('status', 'missed')->count();

        $targetSum = (int) $goals->sum('target_value');
        $progressSum = (int) $goals->sum(fn (StudyGoal $goal): int => min($goal->current_value, $goal->target_value));

        return [
            'rows' => $rows->all(),
            'total' => $total,
            'achieved' => $achieved,
            'running' => $running,
            'missed' => $missed,
            'achievement' => $total > 0 ? (int) round($achieved / $total * 100) : 0,
            'progress' => $targetSum > 0 ? (int) round($progressSum / $targetSum * 100) : 0,
        ];
    }

    /**
     * Build chart buckets for the selected period.
     *
     * @param  Collection<int, StudySession>  $sessions
     * @param  Collection<int, StudyTask>  $completions
     * @return array<int, array<string, mixed>>
     */
    private function buildBuckets(?CarbonInterface $start, CarbonInterface $end, string $granularity, Collection $sessions, Collection $completions): array
    {
        if (! $start) {
            $start = $this->earliestMoment($sessions, $completions) ?? $end->copy()->startOfMonth();
        }

        $buckets = [];
        $keyFormat = $granularity === 'day' ? 'Y-m-d' : 'Y-m';
        $guard = 0;

        $cursor = $start->copy();

        if ($granularity === 'day') {
            $cursor = $cursor->startOfDay();
            $limit = $end->copy()->startOfDay();

            while ($cursor->lte($limit) && $guard < 400) {
                $buckets[$cursor->format($keyFormat)] = [
                    'key' => $cursor->format($keyFormat),
                    'label' => $cursor->locale('id')->translatedFormat('d M'),
                    'title' => $cursor->locale('id')->translatedFormat('l, d F Y'),
                    'minutes' => 0,
                    'sessions' => 0,
                    'completed' => 0,
                ];

                $cursor = $cursor->copy()->addDay();
                $guard++;
            }
        } else {
            $cursor = $cursor->startOfMonth();
            $limit = $end->copy()->startOfMonth();

            while ($cursor->lte($limit) && $guard < 240) {
                $buckets[$cursor->format($keyFormat)] = [
                    'key' => $cursor->format($keyFormat),
                    'label' => $cursor->locale('id')->translatedFormat('M Y'),
                    'title' => $cursor->locale('id')->translatedFormat('F Y'),
                    'minutes' => 0,
                    'sessions' => 0,
                    'completed' => 0,
                ];

                $cursor = $cursor->copy()->addMonth();
                $guard++;
            }
        }

        foreach ($sessions as $session) {
            $key = $session->started_at->format($keyFormat);

            if (isset($buckets[$key])) {
                $buckets[$key]['minutes'] += (int) $session->duration_minutes;
                $buckets[$key]['sessions']++;
            }
        }

        foreach ($completions as $task) {
            $key = $task->completed_at->format($keyFormat);

            if (isset($buckets[$key])) {
                $buckets[$key]['completed']++;
            }
        }

        return array_values($buckets);
    }

    /**
     * Find the earliest study moment in the given collections.
     *
     * @param  Collection<int, StudySession>  $sessions
     * @param  Collection<int, StudyTask>  $completions
     */
    private function earliestMoment(Collection $sessions, Collection $completions): ?CarbonInterface
    {
        $moments = $sessions
            ->map(fn (StudySession $session): ?CarbonInterface => $session->started_at)
            ->merge($completions->map(fn (StudyTask $task): ?CarbonInterface => $task->completed_at))
            ->filter();

        $earliest = null;

        foreach ($moments as $moment) {
            if ($earliest === null || $moment->lt($earliest)) {
                $earliest = $moment;
            }
        }

        return $earliest;
    }

    /**
     * Merge focus sessions, completed tasks, and goal updates into one timeline.
     *
     * @param  array{history_from: ?string, history_to: ?string, history_type: ?string}  $filters
     * @return array<string, mixed>
     */
    private function historyEvents(User $user, array $filters, ?CarbonInterface $start, CarbonInterface $end): array
    {
        $type = in_array($filters['history_type'] ?? 'all', array_keys(self::HISTORY_TYPES), true)
            ? ($filters['history_type'] ?? 'all')
            : 'all';

        $from = $filters['history_from']
            ? Carbon::parse($filters['history_from'])->startOfDay()
            : $start;

        $to = $filters['history_to']
            ? Carbon::parse($filters['history_to'])->endOfDay()
            : $end;

        if ($from && $to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $events = collect();

        if (in_array($type, ['all', 'focus'], true)) {
            $events = $events->concat(
                $user->studySessions()
                    ->with('subject:id,name')
                    ->where('type', StudySession::TYPE_FOCUS)
                    ->when($from, fn ($query) => $query->where('started_at', '>=', $from))
                    ->when($to, fn ($query) => $query->where('started_at', '<=', $to))
                    ->latest('started_at')
                    ->limit(150)
                    ->get(['id', 'study_subject_id', 'duration_minutes', 'started_at'])
                    ->map(fn (StudySession $session): array => [
                        'type' => 'focus',
                        'at' => $session->started_at,
                        'title' => 'Sesi fokus',
                        'subject' => $session->subject?->name ?? 'Umum',
                        'minutes' => (int) $session->duration_minutes,
                        'detail' => 'Focus Timer',
                    ])
            );
        }

        if (in_array($type, ['all', 'task'], true)) {
            $events = $events->concat(
                $user->studyTasks()
                    ->with('subject:id,name')
                    ->where('status', StudyTask::STATUS_DONE)
                    ->whereNotNull('completed_at')
                    ->when($from, fn ($query) => $query->where('completed_at', '>=', $from))
                    ->when($to, fn ($query) => $query->where('completed_at', '<=', $to))
                    ->latest('completed_at')
                    ->limit(150)
                    ->get(['id', 'study_subject_id', 'title', 'completed_at'])
                    ->map(fn (StudyTask $task): array => [
                        'type' => 'task',
                        'at' => $task->completed_at,
                        'title' => $task->title,
                        'subject' => $task->subject?->name ?? 'Umum',
                        'minutes' => null,
                        'detail' => 'Tugas diselesaikan',
                    ])
            );
        }

        if (in_array($type, ['all', 'goal'], true)) {
            $events = $events->concat(
                $user->studyGoals()
                    ->with('subject:id,name')
                    ->whereColumn('updated_at', '>', 'created_at')
                    ->when($from, fn ($query) => $query->where('updated_at', '>=', $from))
                    ->when($to, fn ($query) => $query->where('updated_at', '<=', $to))
                    ->latest('updated_at')
                    ->limit(150)
                    ->get(['id', 'study_subject_id', 'title', 'current_value', 'target_value', 'unit', 'updated_at'])
                    ->map(fn (StudyGoal $goal): array => [
                        'type' => 'goal',
                        'at' => $goal->updated_at,
                        'title' => $goal->title,
                        'subject' => $goal->subject?->name ?? 'Umum',
                        'minutes' => null,
                        'detail' => 'Progres '.number_format($goal->current_value, 0, ',', '.').' / '.number_format($goal->target_value, 0, ',', '.').' '.$goal->unit,
                    ])
            );
        }

        $sorted = $events
            ->filter(fn (array $event): bool => $event['at'] !== null)
            ->sortByDesc(fn (array $event): int => $event['at']->getTimestamp())
            ->values();

        return [
            'events' => $sorted->take(50)->all(),
            'truncated' => $sorted->count() > 50,
            'type' => $type,
            'from' => $filters['history_from'],
            'to' => $filters['history_to'],
            'count' => $sorted->count(),
        ];
    }

    /**
     * Build plain-language insights from the computed statistics.
     *
     * @param  array<int, array<string, mixed>>  $subjects
     * @param  array<string, int|string>  $taskStats
     * @param  array<string, mixed>  $goalStats
     * @return array<int, array{icon: string, tone: string, title: string, text: string}>
     */
    private function buildInsights(
        string $period,
        string $periodLabel,
        int $totalMinutes,
        int $sessionCount,
        int $activeDays,
        ?int $windowDays,
        ?int $trendDelta,
        ?array $topSubject,
        array $subjects,
        array $taskStats,
        array $goalStats,
    ): array {
        $duration = $this->durationLabel($totalMinutes);
        $insights = [];

        if ($sessionCount === 0) {
            $insights[] = [
                'icon' => 'clock',
                'tone' => 'amber',
                'title' => 'Belum ada waktu belajar tercatat',
                'text' => "Belum ada sesi fokus pada {$periodLabel}. Waktu belajar akan muncul setelah kamu menyelesaikan Focus Timer atau mencatat sesi belajar.",
            ];
        } elseif ($trendDelta === null) {
            $insights[] = [
                'icon' => 'clock',
                'tone' => 'brand',
                'title' => 'Waktu belajar periode ini',
                'text' => "Kamu belajar selama {$duration} dalam {$sessionCount} sesi pada {$periodLabel}.",
            ];
        } elseif ($period === 'all' && $trendDelta === 0) {
            $insights[] = [
                'icon' => 'clock',
                'tone' => 'brand',
                'title' => 'Waktu belajar stabil',
                'text' => "Waktu belajar 30 hari terakhir sama dengan 30 hari sebelumnya. Total seluruh waktu belajar yang tercatat {$duration}.",
            ];
        } elseif ($period === 'all') {
            $movement = $trendDelta > 0 ? 'naik' : 'turun';

            $insights[] = [
                'icon' => $trendDelta > 0 ? 'trending-up' : 'trending-down',
                'tone' => $trendDelta > 0 ? 'emerald' : 'amber',
                'title' => $trendDelta > 0 ? 'Waktu belajar meningkat' : 'Waktu belajar menurun',
                'text' => 'Waktu belajar 30 hari terakhir '.$movement.' '.abs($trendDelta)."% dibanding 30 hari sebelumnya. Total seluruh waktu belajar yang tercatat {$duration}.",
            ];
        } elseif ($trendDelta > 0) {
            $insights[] = [
                'icon' => 'trending-up',
                'tone' => 'emerald',
                'title' => 'Waktu belajar meningkat',
                'text' => "Waktu belajarmu naik {$trendDelta}% dibanding periode sebelumnya, dengan total {$duration} pada {$periodLabel}.",
            ];
        } elseif ($trendDelta < 0) {
            $insights[] = [
                'icon' => 'trending-down',
                'tone' => 'amber',
                'title' => 'Waktu belajar menurun',
                'text' => 'Waktu belajarmu turun '.abs($trendDelta)."% dibanding periode sebelumnya. Total periode ini {$duration}.",
            ];
        } else {
            $insights[] = [
                'icon' => 'clock',
                'tone' => 'brand',
                'title' => 'Waktu belajar stabil',
                'text' => "Waktu belajarmu sama dengan periode sebelumnya, dengan total {$duration} pada {$periodLabel}.",
            ];
        }

        if ($topSubject !== null) {
            $insights[] = [
                'icon' => 'book-open',
                'tone' => 'sky',
                'title' => 'Mata pelajaran paling sering dipelajari',
                'text' => "{$topSubject['name']} menempati urutan pertama dengan {$this->durationLabel($topSubject['minutes'])} dari {$topSubject['sessions']} sesi ({$topSubject['share']}% dari total waktu belajar).",
            ];
        }

        if ((int) $taskStats['total'] === 0) {
            $insights[] = [
                'icon' => 'list-checks',
                'tone' => 'amber',
                'title' => 'Belum ada tugas pada periode ini',
                'text' => 'Tugas yang kamu buat akan muncul di statistik penyelesaian tugas beserta perkembangannya.',
            ];
        } else {
            $overdueText = (int) $taskStats['overdue'] > 0
                ? " Masih ada {$taskStats['overdue']} tugas yang melewati deadline."
                : ' Tidak ada tugas yang melewati deadline.';

            $insights[] = [
                'icon' => 'list-checks',
                'tone' => 'emerald',
                'title' => 'Penyelesaian tugas',
                'text' => "{$taskStats['done']} dari {$taskStats['total']} tugas pada periode ini sudah selesai ({$taskStats['completion']}%).{$overdueText}",
            ];
        }

        if ($goalStats['total'] === 0) {
            $insights[] = [
                'icon' => 'target',
                'tone' => 'amber',
                'title' => 'Belum ada target belajar',
                'text' => 'Buat target di Study Planner agar pencapaian dan progresnya bisa dipantau di sini.',
            ];
        } else {
            $insights[] = [
                'icon' => 'target',
                'tone' => 'brand',
                'title' => 'Pencapaian target',
                'text' => "{$goalStats['achieved']} dari {$goalStats['total']} target tercapai. Progres keseluruhan seluruh target mencapai {$goalStats['progress']}%.",
            ];
        }

        $recommendation = null;

        if ((int) $taskStats['overdue'] > 0) {
            $recommendation = "Selesaikan {$taskStats['overdue']} tugas yang sudah lewat deadline, mulai dari yang paling dekat tenggatnya.";
        } elseif ($sessionCount === 0) {
            $recommendation = 'Mulai dengan satu sesi fokus 25 menit hari ini agar statistik belajarmu mulai terbentuk.';
        } elseif ($windowDays !== null && $activeDays < (int) ceil($windowDays * 0.4)) {
            $recommendation = "Kamu aktif di {$activeDays} dari {$windowDays} hari pada periode ini. Coba jadwalkan sesi singkat yang konsisten setiap hari.";
        } elseif ((int) $taskStats['total'] > 0 && (int) $taskStats['completion'] < 50) {
            $recommendation = 'Pecah tugas besar menjadi langkah kecil dan tandai selesai satu per satu agar progres lebih terlihat.';
        } elseif (count($subjects) === 1 && $sessionCount > 0) {
            $recommendation = "Belajarmu masih terpusat pada {$subjects[0]['name']}. Selingi dengan mata pelajaran lain agar persiapan tetap seimbang.";
        } else {
            $recommendation = 'Ritme belajarmu sudah baik. Pertahankan jadwal yang konsisten dan review materi secara berkala.';
        }

        $insights[] = [
            'icon' => 'sparkles',
            'tone' => 'brand',
            'title' => 'Rekomendasi belajar berikutnya',
            'text' => $recommendation,
        ];

        return $insights;
    }

    /**
     * Human readable duration for insight text.
     */
    private function durationLabel(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0) {
            return $remaining > 0 ? "{$hours} jam {$remaining} menit" : "{$hours} jam";
        }

        return "{$remaining} menit";
    }

    /**
     * Empty dataset used when analytics cannot be loaded.
     *
     * @param  array{history_from: ?string, history_to: ?string, history_type: ?string}  $filters
     * @return array<string, mixed>
     */
    private function blankAnalytics(string $period, array $filters): array
    {
        $taskStats = [
            'total' => 0,
            'done' => 0,
            'open' => 0,
            'in_progress' => 0,
            'todo' => 0,
            'overdue' => 0,
            'completion' => 0,
            'donut' => 'conic-gradient(from -90deg, rgba(148,163,184,0.18) 0% 100%)',
        ];

        return [
            'periods' => self::PERIODS,
            'historyTypes' => self::HISTORY_TYPES,
            'period' => $period,
            'periodLabel' => self::PERIODS[$period],
            'rangeLabel' => 'Statistik tidak tersedia',
            'chartGranularity' => 'hari',
            'windowDays' => null,
            'summary' => [
                'total_minutes' => 0,
                'total_sessions' => 0,
                'completed_tasks' => 0,
                'pending_tasks' => 0,
                'goal_achievement' => 0,
                'active_days' => 0,
            ],
            'trend' => ['delta' => null, 'current' => 0],
            'activityChart' => ['series' => [], 'peak' => 0],
            'taskChart' => ['series' => []],
            'subjects' => [],
            'taskStats' => $taskStats,
            'goalStats' => [
                'rows' => [],
                'total' => 0,
                'achieved' => 0,
                'running' => 0,
                'missed' => 0,
                'achievement' => 0,
                'progress' => 0,
            ],
            'history' => [
                'events' => [],
                'truncated' => false,
                'type' => 'all',
                'from' => $filters['history_from'],
                'to' => $filters['history_to'],
                'count' => 0,
            ],
            'insights' => [],
            'hasActivity' => false,
            'error' => null,
        ];
    }
}
