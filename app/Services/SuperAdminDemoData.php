<?php

namespace App\Services;

use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizSubject;
use App\Models\QuizTopic;
use App\Models\StudyGoal;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudySubject;
use App\Models\StudyTask;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Sumber data demo terpusat untuk akun Super Admin.
 *
 * Semua data dibuat di memori sebagai model Eloquent yang belum disimpan
 * (ID negatif), sehingga tidak pernah menulis ke database dan tidak
 * memengaruhi statistik siswa mana pun. Dashboard, Statistik Belajar, dan
 * Study Planner membaca dataset yang sama agar angkanya konsisten.
 */
class SuperAdminDemoData
{
    /**
     * Progres materi per mata pelajaran untuk demo.
     *
     * @var list<array{name: string, icon: string, color: string, total: int, completed: int, in_progress: int}>
     */
    private const SUBJECT_PROGRESS = [
        ['name' => 'Matematika', 'icon' => 'calculator', 'color' => 'brand', 'total' => 8, 'completed' => 6, 'in_progress' => 1],
        ['name' => 'Bahasa Indonesia', 'icon' => 'book-open', 'color' => 'sky', 'total' => 6, 'completed' => 4, 'in_progress' => 1],
        ['name' => 'Bahasa Inggris', 'icon' => 'globe-2', 'color' => 'emerald', 'total' => 8, 'completed' => 5, 'in_progress' => 1],
        ['name' => 'Informatika', 'icon' => 'monitor', 'color' => 'amber', 'total' => 6, 'completed' => 4, 'in_progress' => 1],
        ['name' => 'IPA', 'icon' => 'flask-conical', 'color' => 'emerald', 'total' => 7, 'completed' => 4, 'in_progress' => 0],
    ];

    private const MATERIAL_READ_SECONDS = 7200;

    private const FAVORITES = 6;

    private const CONVERSATIONS = 6;

    /**
     * @var array<string, mixed>|null
     */
    private ?array $dataset = null;

    /**
     * Data demo hanya berlaku untuk akun dengan role Super Admin.
     */
    public function isActiveFor(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Dataset demo lengkap (kelas, sesi, jadwal, tugas, target, dan statistik).
     *
     * @return array<string, mixed>
     */
    public function dataset(): array
    {
        if ($this->dataset !== null) {
            return $this->dataset;
        }

        $now = now();
        $today = $now->copy()->startOfDay();
        $weekStart = $today->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $today->copy()->endOfWeek(Carbon::SUNDAY);
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $subjectIds = [
            'Matematika' => -1,
            'Bahasa Indonesia' => -2,
            'Bahasa Inggris' => -3,
            'Informatika' => -4,
            'IPA' => -5,
        ];

        $subjects = collect($subjectIds)->map(
            fn (int $id, string $name): StudySubject => $this->makeSubject($id, $name)
        )->values();

        // Dikunci berdasarkan nama agar definisi data demo mudah dibaca.
        $subjectById = $subjects->keyBy('name');

        $schedules = $this->schedules($weekStart, $today, $subjectById);
        $tasks = $this->tasks($today, $subjectById);
        $sessions = $this->sessions($today, $subjectById);
        $goals = $this->goals($today, $subjectById, $sessions, $tasks);

        $attempts = $this->attempts();
        $subjectsProgress = $this->subjectProgress();
        $materialStats = [
            'total' => array_sum(array_column($subjectsProgress, 'studied')),
            'completed' => array_sum(array_column($subjectsProgress, 'completed')),
            'inProgress' => array_sum(array_column($subjectsProgress, 'in_progress')),
            'favorites' => self::FAVORITES,
        ];
        $practiceStats = [
            'attemptsCompleted' => count($attempts),
            'quizzesCompleted' => count(array_filter($attempts, fn (array $attempt): bool => $attempt['type'] === 'quiz')),
            'averageScore' => (int) round(array_sum(array_column($attempts, 'score')) / max(1, count($attempts))),
        ];

        return $this->dataset = [
            'now' => $now,
            'today' => $today,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'subjects' => $subjects,
            'schedules' => $schedules,
            'tasks' => $tasks,
            'goals' => $goals,
            'sessions' => $sessions,
            'attempts' => $attempts,
            'subjectProgress' => $subjectsProgress,
            'materialStats' => $materialStats,
            'practiceStats' => $practiceStats,
            'recentActivities' => $this->recentActivities(),
        ];
    }

    /**
     * Data Study Planner untuk Super Admin, terpisah dari database.
     *
     * @return array{schedules: Collection<int, StudySchedule>, tasks: Collection<int, StudyTask>, goals: Collection<int, StudyGoal>, sessions: Collection<int, StudySession>, subjects: Collection<int, string>}
     */
    public function planner(): array
    {
        $data = $this->dataset();

        return [
            'schedules' => $data['schedules'],
            'tasks' => $data['tasks'],
            'goals' => $data['goals'],
            'sessions' => $data['sessions'],
            'subjects' => $data['subjects']->pluck('name')->values(),
        ];
    }

    /**
     * Data demo halaman Latihan Soal (statistik, grafik, dan riwayat).
     *
     * @return array{attemptCount: int, averageScore: int, bestScore: int, lastAttempt: Carbon, favoriteSubject: string, trend: list<array{label: string, title: string, value: int}>, recentAttempts: Collection<int, QuizAttempt>}
     */
    public function quiz(): array
    {
        $now = $this->dataset()['now'];
        $definitions = [
            ['Matematika', 'Persamaan Linear', 72, 10, 30],
            ['Bahasa Indonesia', 'Ide Pokok', 68, 10, 27],
            ['IPA', 'Wujud Zat', 75, 10, 24],
            ['Bahasa Inggris', 'Simple Present', 70, 10, 21],
            ['Matematika', 'Aljabar', 78, 10, 18],
            ['Bahasa Inggris', 'Tata Bahasa', 74, 10, 15],
            ['IPA', 'Klasifikasi Makhluk Hidup', 80, 10, 12],
            ['Bahasa Indonesia', 'Kalimat Utama', 82, 10, 10],
            ['Matematika', 'Persamaan Linear', 78, 10, 8],
            ['Bahasa Inggris', 'Tata Bahasa', 85, 10, 5],
            ['IPA', 'Wujud Zat', 88, 10, 3],
            ['Matematika', 'Aljabar', 90, 10, 0],
        ];

        $attempts = collect($definitions)->values()->map(function (array $definition, int $index) use ($now): QuizAttempt {
            [$subjectName, $topicName, $score, $questionCount, $daysAgo] = $definition;

            $subject = new QuizSubject([
                'name' => $subjectName,
                'slug' => 'demo-kuis-'.($index + 1),
                'description' => 'Data demo latihan soal.',
                'icon' => 'book-open',
                'color' => 'brand',
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
            $subject->setAttribute('id', -400 - $index);

            $topic = new QuizTopic([
                'quiz_subject_id' => $subject->id,
                'name' => $topicName,
                'description' => 'Data demo latihan soal.',
                'sort_order' => $index + 1,
            ]);
            $topic->setAttribute('id', -500 - $index);

            $quiz = new Quiz([
                'quiz_subject_id' => $subject->id,
                'quiz_topic_id' => $topic->id,
                'title' => 'Latihan '.$topicName.' — Sedang',
                'difficulty' => Quiz::DIFFICULTY_MEDIUM,
                'description' => 'Data demo latihan soal.',
                'seconds_per_question' => 60,
                'is_active' => true,
            ]);
            $quiz->setAttribute('id', -600 - $index);
            $quiz->setRelation('subject', $subject);
            $quiz->setRelation('topic', $topic);

            $completedAt = $now->copy()->subDays($daysAgo)->setTime(19 + ($index % 3), 15);
            $correct = (int) round($score / 100 * $questionCount);

            $attempt = new QuizAttempt([
                'user_id' => 0,
                'quiz_id' => $quiz->id,
                'status' => QuizAttempt::STATUS_COMPLETED,
                'question_count' => $questionCount,
                'correct_count' => $correct,
                'wrong_count' => $questionCount - $correct,
                'unanswered_count' => 0,
                'score' => $score,
                'duration_seconds' => 60 * (int) ($questionCount * 0.8),
                'time_limit_seconds' => null,
                'started_at' => $completedAt->copy()->subMinutes(8),
                'completed_at' => $completedAt,
            ]);
            $attempt->setAttribute('id', -700 - $index);
            $attempt->setRelation('quiz', $quiz);

            return $attempt;
        });

        $chronological = $attempts->sortBy(fn (QuizAttempt $attempt): int => $attempt->completed_at->getTimestamp())->values();
        $trendAttempts = $chronological->take(-8)->values();

        $trend = $trendAttempts->map(fn (QuizAttempt $attempt): array => [
            'label' => $attempt->completed_at->locale(app()->getLocale())->translatedFormat('d M'),
            'title' => $attempt->completed_at->locale(app()->getLocale())->translatedFormat('d F Y'),
            'value' => $attempt->score,
        ])->all();

        $favorite = $attempts
            ->countBy(fn (QuizAttempt $attempt): string => $attempt->quiz->subject->name)
            ->sortDesc()
            ->keys()
            ->first();

        return [
            'attemptCount' => $attempts->count(),
            'averageScore' => (int) round($attempts->avg('score')),
            'bestScore' => (int) $attempts->max('score'),
            'lastAttempt' => $chronological->last(),
            'favoriteSubject' => $favorite,
            'trend' => $trend,
            'recentAttempts' => $chronological->reverse()->take(5)->values(),
        ];
    }

    /**
     * Data pendukung halaman Statistik Belajar demo.
     *
     * @return array{sessions: Collection<int, StudySession>, tasks: Collection<int, StudyTask>, goals: Collection<int, StudyGoal>, materialStats: array{total: int, completed: int, inProgress: int, favorites: int}, practiceStats: array{attemptsCompleted: int, quizzesCompleted: int, averageScore: int}, recentActivities: Collection<int, array<string, mixed>>}
     */
    public function analytics(): array
    {
        $data = $this->dataset();

        return [
            'sessions' => $data['sessions'],
            'tasks' => $data['tasks'],
            'goals' => $data['goals'],
            'materialStats' => $data['materialStats'],
            'practiceStats' => $data['practiceStats'],
            'recentActivities' => $data['recentActivities'],
        ];
    }

    /**
     * Payload Dashboard Siswa untuk Super Admin (struktur sama dengan
     * StudentDashboardService::build).
     *
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        $data = $this->dataset();
        $today = $data['today'];
        $sessions = $data['sessions'];
        $attempts = $data['attempts'];
        $materialStats = $data['materialStats'];
        $practiceStats = $data['practiceStats'];

        $totalStudySeconds = ((int) $sessions->sum('duration_minutes') * 60) + self::MATERIAL_READ_SECONDS;
        [$studyValue, $studyUnit] = $this->studyTimeDisplay($totalStudySeconds);

        $buckets = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);

            $sessionCount = $sessions
                ->filter(fn (StudySession $session): bool => $session->started_at->toDateString() === $date->toDateString())
                ->count();

            $attemptCount = count(array_filter(
                $attempts,
                fn (array $attempt): bool => $attempt['days_ago'] === $i,
            ));

            $buckets[] = [
                'date' => $date,
                'label' => $date->locale(app()->getLocale())->translatedFormat('D'),
                'count' => $sessionCount + $attemptCount,
                'is_today' => $i === 0,
            ];
        }

        $activityBuckets = collect($buckets);
        $maxCount = (int) $activityBuckets->max('count');
        $chartPoints = $activityBuckets->map(function (array $bucket, int $index) use ($maxCount): array {
            $x = round(8 + $index * (624 / 6), 1);
            $y = $maxCount > 0 ? round(190 - ($bucket['count'] / $maxCount) * 150, 1) : 190;

            return $bucket + ['x' => $x, 'y' => $y];
        })->values();

        $chartLine = $chartPoints
            ->map(fn (array $point): string => $point['x'].' '.$point['y'])
            ->implode(' L ');
        $chartLine = $chartLine !== '' ? 'M '.$chartLine : '';
        $chartArea = $chartLine !== '' ? $chartLine.' L 632 198 L 8 198 Z' : '';

        $tones = [
            'brand' => ['icon' => 'text-brand-300', 'bar' => 'from-brand-400 to-brand-600'],
            'sky' => ['icon' => 'text-sky-300', 'bar' => 'from-sky-400 to-sky-500'],
            'emerald' => ['icon' => 'text-emerald-300', 'bar' => 'from-emerald-400 to-emerald-500'],
            'amber' => ['icon' => 'text-amber-300', 'bar' => 'from-amber-300 to-amber-500'],
            'rose' => ['icon' => 'text-rose-300', 'bar' => 'from-rose-400 to-rose-500'],
        ];

        $subjectProgress = collect($data['subjectProgress'])
            ->map(function (array $subject) use ($tones): array {
                $tone = $tones[$subject['color']] ?? $tones['brand'];

                return [
                    'name' => $subject['name'],
                    'icon' => $subject['icon'],
                    'iconClass' => $tone['icon'],
                    'barClass' => $tone['bar'],
                    'total' => $subject['total'],
                    'completed' => $subject['completed'],
                    'in_progress' => $subject['in_progress'],
                    'percent' => $subject['percent'],
                ];
            })
            ->sortByDesc('percent')
            ->take(5)
            ->values();

        $latestMaterials = $this->recommendedMaterials();

        return [
            'stats' => [
                'materialsStudied' => $materialStats['total'],
                'materialsCompleted' => $materialStats['completed'],
                'materialsAvailable' => $this->materialsAvailable(),
                'completionRate' => $materialStats['total'] > 0
                    ? (int) round($materialStats['completed'] / $materialStats['total'] * 100)
                    : 0,
                'averageScore' => $practiceStats['averageScore'],
                'attemptsCompleted' => $practiceStats['attemptsCompleted'],
                'quizzesCompleted' => $practiceStats['quizzesCompleted'],
                'conversationsCount' => self::CONVERSATIONS,
                'studySessionsCount' => $sessions->count(),
                'totalStudySeconds' => $totalStudySeconds,
                'studyValue' => $studyValue,
                'studyUnit' => $studyUnit,
                'studyDurationLabel' => $this->formatDuration($totalStudySeconds),
            ],
            'subjectProgress' => $subjectProgress,
            'activityBuckets' => $chartPoints,
            'chartLine' => $chartLine,
            'chartArea' => $chartArea,
            'hasChartActivity' => $activityBuckets->sum('count') > 0,
            'hasAnyActivity' => true,
            'recentActivities' => $data['recentActivities'],
            'latestMaterials' => $latestMaterials,
            'demoMode' => true,
        ];
    }

    /**
     * Materi rekomendasi: pakai materi perpustakaan nyata bila ada, atau
     * materi demo di memori agar daftar tidak kosong.
     *
     * @return Collection<int, array{material: LibraryMaterial, progress: int, url: string}>
     */
    private function recommendedMaterials(): Collection
    {
        $progressValues = [70, 45, 20];

        $published = LibraryMaterial::query()
            ->where('is_published', true)
            ->whereHas('chapter', fn ($chapter) => $chapter
                ->where('is_published', true)
                ->whereHas('subject', fn ($subject) => $subject->where('is_published', true)))
            ->with('chapter.subject')
            ->latest('updated_at')
            ->latest('id')
            ->limit(3)
            ->get();

        if ($published->isNotEmpty()) {
            return $published->values()->map(fn (LibraryMaterial $material, int $index): array => [
                'material' => $material,
                'progress' => $progressValues[$index] ?? 20,
                'url' => route('library.material', $material),
            ]);
        }

        $demoItems = [
            ['Matematika', 'calculator', 'brand', 'Persamaan Linear Satu Variabel', 'Menyelesaikan persamaan linear satu variabel dengan menjaga keseimbangan kedua ruas.'],
            ['Informatika', 'monitor', 'amber', 'Algoritma dan Flowchart', 'Menyusun langkah penyelesaian masalah dan menggambarkannya dalam diagram alur.'],
            ['IPA', 'flask-conical', 'emerald', 'Perubahan Wujud Zat', 'Memahami proses menguap, mengembun, membeku, dan menyublim beserta contohnya.'],
        ];

        return collect($demoItems)->values()->map(function (array $item, int $index) use ($progressValues): array {
            [$subjectName, $icon, $color, $title, $description] = $item;

            $subject = new LibrarySubject([
                'name' => $subjectName,
                'slug' => 'demo-'.($index + 1),
                'description' => $description,
                'icon' => $icon,
                'color' => $color,
                'sort_order' => $index + 1,
                'is_published' => true,
            ]);
            $subject->setAttribute('id', -100 - $index);

            $chapter = new LibraryChapter([
                'library_subject_id' => $subject->id,
                'title' => 'Bab '.($index + 1),
                'slug' => 'demo-bab-'.($index + 1),
                'description' => $description,
                'sort_order' => 1,
                'is_published' => true,
            ]);
            $chapter->setAttribute('id', -200 - $index);
            $chapter->setRelation('subject', $subject);

            $material = new LibraryMaterial([
                'library_chapter_id' => $chapter->id,
                'title' => $title,
                'slug' => 'demo-materi-'.($index + 1),
                'description' => $description,
                'content' => ['introduction' => $description],
                'sort_order' => 1,
                'is_published' => true,
            ]);
            $material->setAttribute('id', -300 - $index);
            $material->setRelation('chapter', $chapter);

            return [
                'material' => $material,
                'progress' => $progressValues[$index] ?? 20,
                'url' => route('library.index'),
            ];
        });
    }

    private function materialsAvailable(): int
    {
        return array_sum(array_column(self::SUBJECT_PROGRESS, 'total'));
    }

    /**
     * @param  Collection<int, StudySubject>  $subjectById
     * @return Collection<int, StudySchedule>
     */
    private function schedules(CarbonInterface $weekStart, CarbonInterface $today, Collection $subjectById): Collection
    {
        $definitions = [
            [0, '16:00', '17:30', 'Matematika', 'Persamaan Linear dan Latihan Soal', 'Mengulang persamaan linear satu variabel dan mengerjakan 10 soal latihan.'],
            [1, '16:00', '17:00', 'Bahasa Indonesia', 'Membaca Kritis Teks Argumentasi', 'Menemukan tesis dan argumen dalam teks argumentasi.'],
            [2, '19:00', '20:00', 'Bahasa Inggris', 'Simple Present Tense', 'Latihan membuat kalimat kebiasaan dan fakta umum.'],
            [3, '16:00', '17:15', 'IPA', 'Wujud Zat dan Rangkaian Listrik', 'Review perubahan wujud zat dan komponen rangkaian listrik.'],
            [4, '15:30', '17:00', 'Informatika', 'Algoritma dan Flowchart', 'Menyusun langkah algoritma dan menggambar flowchart.'],
            [5, '09:00', '10:00', 'Matematika', 'Review Pekanan Matematika', 'Mengulang materi pekan ini dan mengerjakan kuis singkat.'],
            [6, '10:00', '11:00', 'Bahasa Inggris', 'Menulis Descriptive Text', 'Menulis deskripsi singkat tentang perpustakaan sekolah.'],
        ];

        return collect($definitions)->values()->map(function (array $definition, int $index) use ($weekStart, $today, $subjectById): StudySchedule {
            [$offset, $start, $end, $subjectName, $title, $description] = $definition;

            $date = $weekStart->copy()->addDays($offset)->startOfDay();
            $status = $date->lt($today) ? 'Selesai' : ($date->isSameDay($today) ? 'Hari ini' : 'Akan datang');

            $schedule = new StudySchedule([
                'study_subject_id' => $subjectById[$subjectName]->id,
                'title' => $title,
                'description' => $description.' Status: '.$status.'.',
                'study_date' => $date->toDateString(),
                'start_time' => $start.':00',
                'end_time' => $end.':00',
            ]);
            $schedule->setAttribute('id', -101 - $index);
            $schedule->setAttribute('user_id', 0);
            $schedule->setRelation('subject', $subjectById[$subjectName]);

            return $schedule;
        });
    }

    /**
     * @param  Collection<int, StudySubject>  $subjectById
     * @return Collection<int, StudyTask>
     */
    private function tasks(CarbonInterface $today, Collection $subjectById): Collection
    {
        $definitions = [
            ['todo', 'high', 'Bahasa Indonesia', 'Menulis ringkasan teks argumentasi', 'Merangkum struktur tesis, argumen, dan penegasan ulang dari teks bacaan.', 1, 1, null],
            ['todo', 'medium', 'IPA', 'Latihan soal rangkaian listrik', 'Mengerjakan 10 soal rangkaian listrik tertutup dan terbuka.', 0, 2, null],
            ['in_progress', 'high', 'Informatika', 'Menyusun flowchart algoritma', 'Membuat flowchart untuk menentukan bilangan genap dan ganjil.', 2, 0, null],
            ['in_progress', 'medium', 'Matematika', 'Latihan soal persamaan linear', 'Menyelesaikan 12 soal persamaan linear satu variabel.', 1, 1, null],
            ['done', 'medium', 'Bahasa Inggris', 'Review simple present tense', 'Mengulang pola -s/-es dan membuat 10 kalimat contoh.', 3, 1, 1],
            ['done', 'low', 'IPA', 'Membaca bab klasifikasi makhluk hidup', 'Membaca materi dan mencatat ciri tiap kingdom.', 4, 2, 2],
            ['done', 'low', 'Matematika', 'Latihan peluang sederhana', 'Menghitung peluang dadu dan koin.', 6, 5, 5],
            ['done', 'medium', 'Bahasa Indonesia', 'Latihan ide pokok paragraf', 'Menemukan kalimat utama pada lima paragraf berbeda.', 4, 3, 3],
        ];

        return collect($definitions)->values()->map(function (array $definition, int $index) use ($today, $subjectById): StudyTask {
            [$status, $priority, $subjectName, $title, $description, $assignedDaysAgo, $dueOffset, $completedDaysAgo] = $definition;

            $completedAt = $completedDaysAgo !== null
                ? $today->copy()->subDays($completedDaysAgo)->setTime(17, 0)
                : null;

            $task = new StudyTask([
                'study_subject_id' => $subjectById[$subjectName]->id,
                'title' => $title,
                'description' => $description,
                'assigned_date' => $today->copy()->subDays($assignedDaysAgo)->toDateString(),
                'due_date' => $today->copy()->addDays($dueOffset)->toDateString(),
                'priority' => $priority,
                'status' => $status,
                'completed_at' => $completedAt,
            ]);
            $task->setAttribute('id', -201 - $index);
            $task->setAttribute('user_id', 0);
            $task->setRelation('subject', $subjectById[$subjectName]);

            return $task;
        });
    }

    /**
     * @param  Collection<int, StudySubject>  $subjectById
     * @return Collection<int, StudySession>
     */
    private function sessions(CarbonInterface $today, Collection $subjectById): Collection
    {
        $definitions = [
            [0, '08:00', 45, 'Informatika', 'Belajar algoritma dan flowchart'],
            [0, '19:00', 30, 'Matematika', 'Latihan persamaan linear'],
            [1, '16:00', 50, 'Bahasa Inggris', 'Latihan simple present tense'],
            [1, '19:30', 40, 'IPA', 'Review perubahan wujud zat'],
            [2, '17:00', 60, 'Matematika', 'Mengerjakan soal persamaan linear'],
            [3, '09:00', 45, 'Informatika', 'Menyusun flowchart'],
            [4, '16:00', 50, 'Bahasa Indonesia', 'Membaca teks argumentasi'],
            [4, '19:00', 35, 'Matematika', 'Mengulang konsep variabel'],
            [5, '17:30', 40, 'IPA', 'Mencatat klasifikasi makhluk hidup'],
            [6, '10:00', 55, 'Bahasa Inggris', 'Menulis descriptive text'],
        ];

        $subjectCycle = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'Informatika'];
        $minutePattern = [60, 45, 50, 55, 40, 65, 50, 45, 60, 50, 55];

        // Sesi minggu-minggu sebelumnya agar grafik mingguan/bulanan terisi.
        for ($week = 1; $week <= 11; $week++) {
            foreach ([1, 3] as $dayOffset => $extraDay) {
                $index = (($week - 1) * 2) + $dayOffset;
                $definitions[] = [
                    (7 * $week) + $extraDay,
                    $dayOffset === 0 ? '16:00' : '19:00',
                    $minutePattern[$index % count($minutePattern)],
                    $subjectCycle[$index % count($subjectCycle)],
                    'Belajar mandiri dan latihan soal',
                ];
            }
        }

        return collect($definitions)->values()->map(function (array $definition, int $index) use ($today, $subjectById): StudySession {
            [$daysAgo, $time, $minutes, $subjectName, $notes] = $definition;

            $startedAt = $today->copy()->subDays($daysAgo)->setTimeFromTimeString($time);

            $session = new StudySession([
                'study_subject_id' => $subjectById[$subjectName]->id,
                'type' => StudySession::TYPE_FOCUS,
                'duration_minutes' => $minutes,
                'started_at' => $startedAt,
                'ended_at' => $startedAt->copy()->addMinutes($minutes),
                'notes' => $notes,
            ]);
            $session->setAttribute('id', -301 - $index);
            $session->setAttribute('user_id', 0);
            $session->setRelation('subject', $subjectById[$subjectName]);

            return $session;
        });
    }

    /**
     * @param  Collection<int, StudySubject>  $subjectById
     * @param  Collection<int, StudySession>  $sessions
     * @param  Collection<int, StudyTask>  $tasks
     * @return Collection<int, StudyGoal>
     */
    private function goals(CarbonInterface $today, Collection $subjectById, Collection $sessions, Collection $tasks): Collection
    {
        $definitions = [
            ['Menyelesaikan materi Informatika', 'Menguasai algoritma dan flowchart dengan total belajar yang cukup.', 'duration', 'mingguan', 'Informatika', 150, 6],
            ['Mempelajari Bahasa Inggris', 'Memperkuat tata bahasa dan menulis teks deskriptif.', 'duration', 'bulanan', 'Bahasa Inggris', 400, 29],
            ['Menyelesaikan latihan IPA', 'Menuntaskan tugas IPA tentang klasifikasi dan wujud zat.', 'task', 'mingguan', 'IPA', 1, 6],
            ['Menyelesaikan latihan Matematika', 'Mengerjakan tugas latihan Matematika secara tuntas.', 'task', 'bulanan', 'Matematika', 2, 29],
        ];

        return collect($definitions)->values()->map(function (array $definition, int $index) use ($today, $subjectById, $sessions, $tasks): StudyGoal {
            [$title, $description, $type, $period, $subjectName, $target, $daysBack] = $definition;

            $start = $today->copy()->subDays($daysBack);
            $end = $today->copy();

            $goal = new StudyGoal([
                'study_subject_id' => $subjectById[$subjectName]->id,
                'title' => $title,
                'description' => $description,
                'type' => $type,
                'period' => $period,
                'target_value' => $target,
                'current_value' => 0,
                'unit' => $type === StudyGoal::TYPE_TASK ? 'tugas' : 'menit',
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
            ]);
            $goal->setAttribute('id', -401 - $index);
            $goal->setAttribute('user_id', 0);
            $goal->setRelation('subject', $subjectById[$subjectName]);

            $goal->current_value = $this->goalCurrent($goal, $sessions, $tasks);

            return $goal;
        });
    }

    /**
     * @param  Collection<int, StudySession>  $sessions
     * @param  Collection<int, StudyTask>  $tasks
     */
    private function goalCurrent(StudyGoal $goal, Collection $sessions, Collection $tasks): int
    {
        $start = $goal->start_date->copy()->startOfDay();
        $end = $goal->end_date->copy()->endOfDay();

        if ($goal->type === StudyGoal::TYPE_TASK) {
            return $tasks
                ->filter(fn (StudyTask $task): bool => $task->status === StudyTask::STATUS_DONE
                    && $task->completed_at !== null
                    && $task->completed_at->betweenIncluded($start, $end)
                    && ($goal->study_subject_id === null || $task->study_subject_id === $goal->study_subject_id))
                ->count();
        }

        return (int) $sessions
            ->filter(fn (StudySession $session): bool => $session->type === StudySession::TYPE_FOCUS
                && $session->started_at->betweenIncluded($start, $end)
                && ($goal->study_subject_id === null || $session->study_subject_id === $goal->study_subject_id))
            ->sum('duration_minutes');
    }

    /**
     * @return list<array{type: string, title: string, score: int, days_ago: int}>
     */
    private function attempts(): array
    {
        return [
            ['type' => 'quiz', 'title' => 'Latihan Aljabar — Sedang', 'score' => 85, 'days_ago' => 0],
            ['type' => 'library', 'title' => 'Algoritma dan Flowchart', 'score' => 80, 'days_ago' => 0],
            ['type' => 'quiz', 'title' => 'Latihan Persamaan Linear — Mudah', 'score' => 90, 'days_ago' => 1],
            ['type' => 'library', 'title' => 'Berpikir Komputasional', 'score' => 85, 'days_ago' => 1],
            ['type' => 'quiz', 'title' => 'Latihan Simple Present — Sedang', 'score' => 80, 'days_ago' => 2],
            ['type' => 'library', 'title' => 'Klasifikasi Makhluk Hidup', 'score' => 90, 'days_ago' => 2],
            ['type' => 'library', 'title' => 'Perubahan Wujud Zat', 'score' => 75, 'days_ago' => 3],
            ['type' => 'quiz', 'title' => 'Latihan Tata Bahasa Inggris — Mudah', 'score' => 75, 'days_ago' => 4],
            ['type' => 'library', 'title' => 'Ide Pokok dan Kalimat Utama', 'score' => 80, 'days_ago' => 4],
            ['type' => 'library', 'title' => 'Latihan Persamaan Linear Bab 1', 'score' => 88, 'days_ago' => 5],
            ['type' => 'quiz', 'title' => 'Latihan IPA: Wujud Zat — Sedang', 'score' => 85, 'days_ago' => 6],
            ['type' => 'library', 'title' => 'Latihan Campuran Bab 1', 'score' => 95, 'days_ago' => 6],
        ];
    }

    /**
     * @return list<array{name: string, icon: string, color: string, total: int, completed: int, in_progress: int, studied: int, percent: int}>
     */
    private function subjectProgress(): array
    {
        return array_map(function (array $subject): array {
            $studied = $subject['completed'] + $subject['in_progress'];

            return $subject + [
                'studied' => $studied,
                'percent' => $subject['total'] > 0
                    ? (int) round($subject['completed'] / $subject['total'] * 100)
                    : 0,
            ];
        }, self::SUBJECT_PROGRESS);
    }

    /**
     * @return Collection<int, array{icon: string, title: string, description: string, url: string|null, at: CarbonInterface}>
     */
    private function recentActivities(): Collection
    {
        $now = now();

        return collect([
            [
                'icon' => 'clock',
                'title' => 'Sesi belajar',
                'description' => 'Informatika · 45 menit',
                'url' => route('study-planner', ['tab' => 'aktivitas'], false),
                'at' => $now->copy()->subMinutes(45),
            ],
            [
                'icon' => 'circle-check',
                'title' => 'Menyelesaikan tugas',
                'description' => 'Review simple present tense',
                'url' => route('study-planner', ['tab' => 'tugas'], false),
                'at' => $now->copy()->subHours(3),
            ],
            [
                'icon' => 'list-checks',
                'title' => 'Menyelesaikan latihan bab',
                'description' => 'Algoritma dan Flowchart · Skor 90',
                'url' => route('library.index', [], false),
                'at' => $now->copy()->subHours(6),
            ],
            [
                'icon' => 'clipboard-list',
                'title' => 'Mengumpulkan latihan soal',
                'description' => 'Latihan Aljabar — Sedang · Skor 85',
                'url' => route('quiz.index', [], false),
                'at' => $now->copy()->subDay(),
            ],
            [
                'icon' => 'book-open',
                'title' => 'Menyelesaikan materi',
                'description' => 'Berpikir Komputasional',
                'url' => route('library.index', [], false),
                'at' => $now->copy()->subDays(2),
            ],
            [
                'icon' => 'message-circle',
                'title' => 'Bercakap dengan AI Assistant',
                'description' => 'Strategi belajar mingguan',
                'url' => route('ai-assistant.index', [], false),
                'at' => $now->copy()->subDays(2)->subHours(4),
            ],
        ]);
    }

    private function makeSubject(int $id, string $name): StudySubject
    {
        $subject = new StudySubject([
            'name' => $name,
            'color' => match ($name) {
                'Matematika', 'Bahasa Inggris' => 'emerald',
                'Bahasa Indonesia' => 'sky',
                'Informatika' => 'amber',
                default => 'brand',
            },
        ]);
        $subject->setAttribute('id', $id);
        $subject->setAttribute('user_id', 0);

        return $subject;
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    private function studyTimeDisplay(int $seconds): array
    {
        $minutes = intdiv(max(0, $seconds), 60);

        if ($minutes >= 60) {
            return [sprintf('%dj %02dm', intdiv($minutes, 60), $minutes % 60), null];
        }

        return [(string) $minutes, 'menit'];
    }

    private function formatDuration(int $seconds): string
    {
        $minutes = intdiv(max(0, $seconds), 60);

        if ($minutes >= 60) {
            return sprintf('%dj %02dm', intdiv($minutes, 60), $minutes % 60);
        }

        return $minutes.'m';
    }
}
