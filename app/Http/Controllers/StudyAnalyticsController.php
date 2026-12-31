<?php

namespace App\Http\Controllers;

use App\Models\MaterialProgress;
use App\Models\StudyGoal;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Models\User;
use App\Services\SuperAdminDemoData;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Throwable;

class StudyAnalyticsController extends Controller
{
    /**
     * Available chart ranges, keyed by their query string value.
     *
     * @var array<string, string>
     */
    public const RANGES = [
        'harian' => 'Harian',
        'mingguan' => 'Mingguan',
        'bulanan' => 'Bulanan',
    ];

    /**
     * Number of buckets rendered for every range.
     */
    private const BUCKETS = [
        'harian' => 14,
        'mingguan' => 12,
        'bulanan' => 12,
    ];

    /**
     * Display study statistics for the authenticated user.
     */
    public function index(Request $request, SuperAdminDemoData $demo): View
    {
        $rawRange = $request->query('range');
        $range = is_string($rawRange) && array_key_exists($rawRange, self::RANGES)
            ? $rawRange
            : 'harian';

        try {
            $demoData = $demo->isActiveFor($request->user()) ? $demo->analytics() : null;
            $analytics = $this->buildAnalytics($request->user(), $range, $demoData);
        } catch (Throwable $exception) {
            report($exception);

            $analytics = $this->blankAnalytics($range);
            $analytics['error'] = 'Statistik belajar gagal dimuat. Silakan muat ulang halaman atau coba beberapa saat lagi.';
        }

        return view('study-analytics.index', $analytics);
    }

    /**
     * Build the chart data, summary cards, and indicator metadata.
     *
     * @return array<string, mixed>
     */
    /**
     * @param  array<string, mixed>|null  $demo  Dataset demo Super Admin; null untuk data siswa asli.
     */
    private function buildAnalytics(User $user, string $range, ?array $demo = null): array
    {
        [$start, $end] = $this->rangeWindow($range);

        if ($demo !== null) {
            $sessions = $demo['sessions']
                ->filter(fn (StudySession $session): bool => $session->type === StudySession::TYPE_FOCUS
                    && $session->started_at->betweenIncluded($start, $end))
                ->values();

            $completedTasks = $demo['tasks']
                ->filter(fn (StudyTask $task): bool => $task->status === StudyTask::STATUS_DONE
                    && $task->completed_at !== null
                    && $task->completed_at->betweenIncluded($start, $end))
                ->values();

            $goals = $demo['goals']
                ->filter(fn (StudyGoal $goal): bool => $goal->start_date->lte($end) && $goal->end_date->gte($start))
                ->values();

            $materialStats = $demo['materialStats'];
        } else {
            $sessions = $user->studySessions()
                ->with('subject:id,name,color')
                ->where('type', StudySession::TYPE_FOCUS)
                ->whereBetween('started_at', [$start, $end])
                ->get(['id', 'study_subject_id', 'duration_minutes', 'started_at']);

            $completedTasks = $user->studyTasks()
                ->where('status', StudyTask::STATUS_DONE)
                ->whereNotNull('completed_at')
                ->whereBetween('completed_at', [$start, $end])
                ->get(['id', 'study_subject_id', 'completed_at']);

            $goals = $user->studyGoals()
                ->with('subject:id,name')
                ->whereDate('start_date', '<=', $end)
                ->whereDate('end_date', '>=', $start)
                ->get();
        }

        $totalMinutes = (int) $sessions->sum('duration_minutes');
        $subjectTotals = $this->subjectTotals($sessions);
        $buckets = $this->buildBuckets($range, $start, $end, $sessions, $completedTasks, $goals);

        $completedCount = $completedTasks->count();
        $achievedGoals = $goals->filter(fn (StudyGoal $goal): bool => $goal->isComplete())->count();
        $achievement = $goals->isNotEmpty() ? (int) round($achievedGoals / $goals->count() * 100) : 0;
        $subjectCount = count($subjectTotals);

        $unitLabel = $this->bucketUnit($range);

        if ($demo === null) {
            $materialEntries = $user->materialProgress()->get(['status']);
            $materialStats = [
                'total' => $materialEntries->count(),
                'completed' => $materialEntries->where('status', MaterialProgress::STATUS_COMPLETED)->count(),
                'inProgress' => $materialEntries->where('status', MaterialProgress::STATUS_IN_PROGRESS)->count(),
                'favorites' => $user->materialFavorites()->count(),
            ];
        }

        return [
            'ranges' => self::RANGES,
            'range' => $range,
            'rangeLabel' => self::RANGES[$range],
            'rangeDescription' => $this->rangeDescription($range),
            'windowLabel' => $start->locale(app()->getLocale())->translatedFormat('d M Y').' – '.$end->locale(app()->getLocale())->translatedFormat('d M Y'),
            'rangeNavigations' => collect(self::RANGES)
                ->map(fn (string $label, string $value): array => [
                    'value' => $value,
                    'label' => $label,
                    'active' => $value === $range,
                ])
                ->values()
                ->all(),
            'indicators' => $this->indicators($buckets, $subjectTotals, $unitLabel, $totalMinutes, $completedCount, $goals, $achievedGoals, $achievement),
            'cards' => [
                [
                    'label' => 'Total Durasi Belajar',
                    'value' => $this->durationLabel($totalMinutes),
                    'unit' => null,
                    'hint' => $sessions->count().' sesi fokus pada '.$this->rangeDescription($range),
                    'icon' => 'clock',
                    'tone' => 'brand',
                ],
                [
                    'label' => 'Tugas Selesai',
                    'value' => number_format($completedCount, 0, ',', '.'),
                    'unit' => 'tugas',
                    'hint' => 'Diselesaikan pada '.$this->rangeDescription($range),
                    'icon' => 'circle-check',
                    'tone' => 'emerald',
                ],
                [
                    'label' => 'Target Tercapai',
                    'value' => number_format($achievement, 0, ',', '.'),
                    'unit' => '%',
                    'hint' => $goals->isNotEmpty()
                        ? $achievedGoals.' dari '.$goals->count().' target tercapai'
                        : 'Belum ada target pada rentang ini',
                    'icon' => 'target',
                    'tone' => 'sky',
                ],
                [
                    'label' => 'Mata Pelajaran',
                    'value' => number_format($subjectCount, 0, ',', '.'),
                    'unit' => 'mapel',
                    'hint' => $subjectCount > 0
                        ? 'Punya sesi belajar pada rentang ini'
                        : 'Belum ada sesi dengan mata pelajaran',
                    'icon' => 'book-open',
                    'tone' => 'amber',
                ],
            ],
            'hasActivity' => $sessions->isNotEmpty() || $completedTasks->isNotEmpty() || $goals->isNotEmpty(),
            'materialStats' => $materialStats,
            'practiceStats' => $demo['practiceStats'] ?? null,
            'recentActivities' => $demo['recentActivities'] ?? collect(),
            'demoMode' => $demo !== null,
            'error' => null,
        ];
    }

    /**
     * Payload for every selectable chart indicator.
     *
     * @param  array<int, array<string, mixed>>  $buckets
     * @param  array<int, array<string, mixed>>  $subjects
     * @param  Collection<int, StudyGoal>  $goals
     * @return array<string, array<string, mixed>>
     */
    private function indicators(
        array $buckets,
        array $subjects,
        string $unitLabel,
        int $totalMinutes,
        int $completedCount,
        Collection $goals,
        int $achievedGoals,
        int $achievement,
    ): array {
        $activitySeries = array_map(fn (array $bucket): array => [
            'label' => $bucket['label'],
            'title' => $bucket['title'],
            'value' => $bucket['minutes'],
            'meta' => $bucket['sessions'].' sesi',
        ], $buckets);

        $taskSeries = array_map(fn (array $bucket): array => [
            'label' => $bucket['label'],
            'title' => $bucket['title'],
            'value' => $bucket['completed'],
            'meta' => $bucket['completed'].' tugas selesai',
        ], $buckets);

        $goalSeries = array_map(fn (array $bucket): array => [
            'label' => $bucket['label'],
            'title' => $bucket['title'],
            'value' => $bucket['goal_progress'],
            'meta' => $bucket['goal_total'] > 0
                ? $bucket['goal_achieved'].'/'.$bucket['goal_total'].' target tercapai'
                : 'Belum ada target',
        ], $buckets);

        $subjectSeries = array_map(fn (array $subject): array => [
            'label' => $subject['name'],
            'title' => $subject['name'],
            'value' => $subject['minutes'],
            'meta' => $subject['sessions'].' sesi · '.$subject['share'].'% dari total',
        ], $subjects);

        $topSubject = $subjects[0] ?? null;

        return [
            'activity' => [
                'label' => 'Aktivitas Belajar',
                'description' => 'Durasi sesi fokus per '.$unitLabel.' pada rentang ini.',
                'icon' => 'clock',
                'tone' => 'brand',
                'unit' => 'menit',
                'max' => null,
                'series' => $activitySeries,
                'empty' => 'Belum ada sesi fokus pada rentang ini. Mulai Focus Timer agar grafik terisi.',
                'stats' => [
                    ['label' => 'Total durasi', 'value' => $this->durationLabel($totalMinutes)],
                    ['label' => 'Rata-rata per '.$unitLabel, 'value' => $this->durationLabel((int) round($totalMinutes / max(1, count($buckets))))],
                ],
            ],
            'subject' => [
                'label' => 'Distribusi Mata Pelajaran',
                'description' => 'Perbandingan waktu belajar setiap mata pelajaran pada rentang ini.',
                'icon' => 'book-open',
                'tone' => 'sky',
                'unit' => 'menit',
                'max' => null,
                'series' => $subjectSeries,
                'empty' => 'Belum ada sesi yang dihubungkan dengan mata pelajaran pada rentang ini.',
                'stats' => [
                    ['label' => 'Mata pelajaran', 'value' => count($subjects).' mapel'],
                    ['label' => 'Terbanyak', 'value' => $topSubject ? $topSubject['name'] : 'Belum ada'],
                ],
            ],
            'tasks' => [
                'label' => 'Penyelesaian Tugas',
                'description' => 'Jumlah tugas yang diselesaikan per '.$unitLabel.' pada rentang ini.',
                'icon' => 'circle-check',
                'tone' => 'emerald',
                'unit' => 'tugas',
                'max' => null,
                'series' => $taskSeries,
                'empty' => 'Belum ada tugas yang diselesaikan pada rentang ini.',
                'stats' => [
                    ['label' => 'Tugas selesai', 'value' => $completedCount.' tugas'],
                    ['label' => 'Rata-rata per '.$unitLabel, 'value' => number_format($completedCount / max(1, count($buckets)), 1, ',', '.').' tugas'],
                ],
            ],
            'goals' => [
                'label' => 'Pencapaian Target',
                'description' => 'Rata-rata progres target belajar yang berakhir per '.$unitLabel.'.',
                'icon' => 'target',
                'tone' => 'amber',
                'unit' => '%',
                'max' => 100,
                'series' => $goalSeries,
                'empty' => 'Belum ada target belajar yang berakhir pada rentang ini.',
                'stats' => [
                    ['label' => 'Target tercapai', 'value' => $achievement.'%'],
                    ['label' => 'Total target', 'value' => $goals->count().' target ('.$achievedGoals.' tercapai)'],
                ],
            ],
        ];
    }

    /**
     * Resolve the reporting window for the selected range.
     *
     * @return array{0: CarbonInterface, 1: CarbonInterface}
     */
    private function rangeWindow(string $range): array
    {
        $now = now();

        return match ($range) {
            'mingguan' => [
                $now->copy()->startOfWeek()->subWeeks(self::BUCKETS['mingguan'] - 1)->startOfDay(),
                $now->copy()->endOfDay(),
            ],
            'bulanan' => [
                $now->copy()->startOfMonth()->subMonths(self::BUCKETS['bulanan'] - 1)->startOfDay(),
                $now->copy()->endOfDay(),
            ],
            default => [
                $now->copy()->subDays(self::BUCKETS['harian'] - 1)->startOfDay(),
                $now->copy()->endOfDay(),
            ],
        };
    }

    /**
     * Empty buckets covering the selected range, filled with real activity.
     *
     * @param  Collection<int, StudySession>  $sessions
     * @param  Collection<int, StudyTask>  $tasks
     * @param  Collection<int, StudyGoal>  $goals
     * @return array<int, array<string, mixed>>
     */
    private function buildBuckets(
        string $range,
        CarbonInterface $start,
        CarbonInterface $end,
        Collection $sessions,
        Collection $tasks,
        Collection $goals,
    ): array {
        $buckets = [];
        $cursor = $start->copy();

        for ($index = 0; $index < self::BUCKETS[$range]; $index++) {
            if ($cursor->gt($end)) {
                break;
            }

            $buckets[$this->bucketKey($cursor, $range)] = $this->bucketTemplate($cursor, $range);

            $cursor = match ($range) {
                'mingguan' => $cursor->copy()->addWeek(),
                'bulanan' => $cursor->copy()->addMonth(),
                default => $cursor->copy()->addDay(),
            };
        }

        foreach ($sessions as $session) {
            $key = $this->bucketKey($session->started_at, $range);

            if (isset($buckets[$key])) {
                $buckets[$key]['minutes'] += (int) $session->duration_minutes;
                $buckets[$key]['sessions']++;
            }
        }

        foreach ($tasks as $task) {
            $key = $this->bucketKey($task->completed_at, $range);

            if (isset($buckets[$key])) {
                $buckets[$key]['completed']++;
            }
        }

        foreach ($goals as $goal) {
            $key = $this->bucketKey($goal->end_date, $range);

            if (! isset($buckets[$key])) {
                continue;
            }

            $buckets[$key]['goal_total']++;
            $buckets[$key]['goal_progress'] += $goal->progressPercentage();
            $buckets[$key]['goal_achieved'] += $goal->isComplete() ? 1 : 0;
        }

        return array_values(array_map(function (array $bucket): array {
            $bucket['goal_progress'] = $bucket['goal_total'] > 0
                ? (int) round($bucket['goal_progress'] / $bucket['goal_total'])
                : 0;

            return $bucket;
        }, $buckets));
    }

    /**
     * Display data for a single bucket before it is filled with activity.
     *
     * @return array<string, mixed>
     */
    private function bucketTemplate(CarbonInterface $cursor, string $range): array
    {
        if ($range === 'bulanan') {
            $label = $cursor->copy()->locale(app()->getLocale())->translatedFormat('M Y');
            $title = $cursor->copy()->locale(app()->getLocale())->translatedFormat('F Y');
        } elseif ($range === 'mingguan') {
            $label = $cursor->copy()->locale(app()->getLocale())->translatedFormat('d M');
            $title = $cursor->copy()->locale(app()->getLocale())->translatedFormat('d M').' – '.$cursor->copy()->endOfWeek()->locale(app()->getLocale())->translatedFormat('d M Y');
        } else {
            $label = $cursor->copy()->locale(app()->getLocale())->translatedFormat('d M');
            $title = $cursor->copy()->locale(app()->getLocale())->translatedFormat('l, d F Y');
        }

        return [
            'label' => $label,
            'title' => $title,
            'minutes' => 0,
            'sessions' => 0,
            'completed' => 0,
            'goal_progress' => 0,
            'goal_total' => 0,
            'goal_achieved' => 0,
        ];
    }

    /**
     * Key of the bucket a moment belongs to.
     */
    private function bucketKey(CarbonInterface $moment, string $range): string
    {
        return match ($range) {
            'mingguan' => $moment->copy()->startOfWeek()->format('Y-m-d'),
            'bulanan' => $moment->format('Y-m'),
            default => $moment->format('Y-m-d'),
        };
    }

    /**
     * Total focus time per subject, ordered by the most studied.
     *
     * @param  Collection<int, StudySession>  $sessions
     * @return array<int, array<string, mixed>>
     */
    private function subjectTotals(Collection $sessions): array
    {
        $totals = $sessions
            ->groupBy(fn (StudySession $session): string => (string) ($session->study_subject_id ?? 'general'))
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

        return $totals->map(fn (array $subject): array => $subject + [
            'share' => (int) round($subject['minutes'] / $grandTotal * 100),
        ])->all();
    }

    /**
     * Human readable unit for one bucket of the selected range.
     */
    private function bucketUnit(string $range): string
    {
        return match ($range) {
            'mingguan' => 'minggu',
            'bulanan' => 'bulan',
            default => 'hari',
        };
    }

    /**
     * Human readable description of the selected range.
     */
    private function rangeDescription(string $range): string
    {
        return self::BUCKETS[$range].' '.$this->bucketUnit($range).' terakhir';
    }

    /**
     * Short duration label such as "2j 15m".
     */
    private function durationLabel(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0) {
            return $remaining > 0 ? "{$hours}j {$remaining}m" : "{$hours}j";
        }

        return "{$remaining}m";
    }

    /**
     * Empty dataset used when statistics cannot be loaded.
     *
     * @return array<string, mixed>
     */
    private function blankAnalytics(string $range): array
    {
        $emptyIndicator = fn (string $label, string $icon, string $tone, string $unit, string $empty): array => [
            'label' => $label,
            'description' => '',
            'icon' => $icon,
            'tone' => $tone,
            'unit' => $unit,
            'max' => null,
            'series' => [],
            'empty' => $empty,
            'stats' => [],
        ];

        return [
            'ranges' => self::RANGES,
            'range' => $range,
            'rangeLabel' => self::RANGES[$range],
            'rangeDescription' => $this->rangeDescription($range),
            'windowLabel' => 'Statistik tidak tersedia',
            'rangeNavigations' => collect(self::RANGES)
                ->map(fn (string $label, string $value): array => [
                    'value' => $value,
                    'label' => $label,
                    'active' => $value === $range,
                ])
                ->values()
                ->all(),
            'indicators' => [
                'activity' => $emptyIndicator('Aktivitas Belajar', 'clock', 'brand', 'menit', 'Statistik tidak tersedia.'),
                'subject' => $emptyIndicator('Distribusi Mata Pelajaran', 'book-open', 'sky', 'menit', 'Statistik tidak tersedia.'),
                'tasks' => $emptyIndicator('Penyelesaian Tugas', 'circle-check', 'emerald', 'tugas', 'Statistik tidak tersedia.'),
                'goals' => $emptyIndicator('Pencapaian Target', 'target', 'amber', '%', 'Statistik tidak tersedia.'),
            ],
            'cards' => [
                ['label' => 'Total Durasi Belajar', 'value' => '0m', 'unit' => null, 'hint' => 'Statistik tidak tersedia', 'icon' => 'clock', 'tone' => 'brand'],
                ['label' => 'Tugas Selesai', 'value' => '0', 'unit' => 'tugas', 'hint' => 'Statistik tidak tersedia', 'icon' => 'circle-check', 'tone' => 'emerald'],
                ['label' => 'Target Tercapai', 'value' => '0', 'unit' => '%', 'hint' => 'Statistik tidak tersedia', 'icon' => 'target', 'tone' => 'sky'],
                ['label' => 'Mata Pelajaran', 'value' => '0', 'unit' => 'mapel', 'hint' => 'Statistik tidak tersedia', 'icon' => 'book-open', 'tone' => 'amber'],
            ],
            'hasActivity' => false,
            'materialStats' => ['total' => 0, 'completed' => 0, 'inProgress' => 0, 'favorites' => 0],
            'practiceStats' => null,
            'recentActivities' => collect(),
            'demoMode' => false,
            'error' => null,
        ];
    }
}
