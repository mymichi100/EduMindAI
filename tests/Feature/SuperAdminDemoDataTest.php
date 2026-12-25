<?php

namespace Tests\Feature;

use App\Models\StudyTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminDemoDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-11-26 10:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function superAdmin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function student(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function assertNoDemoRowsInDatabase(): void
    {
        $this->assertDatabaseCount('study_schedules', 0);
        $this->assertDatabaseCount('study_tasks', 0);
        $this->assertDatabaseCount('study_goals', 0);
        $this->assertDatabaseCount('study_sessions', 0);
        $this->assertDatabaseCount('study_subjects', 0);
        $this->assertDatabaseCount('material_progress', 0);
        $this->assertDatabaseCount('library_attempts', 0);
        $this->assertDatabaseCount('quiz_attempts', 0);
    }

    public function test_super_admin_dashboard_shows_consistent_demo_data_without_writing_to_database(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->withoutVite()->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('hasAnyActivity', true);
        $response->assertViewHas('hasChartActivity', true);

        $stats = $response->viewData('stats');

        $this->assertSame(27, $stats['materialsStudied']);
        $this->assertSame(23, $stats['materialsCompleted']);
        $this->assertSame(12, $stats['attemptsCompleted']);
        $this->assertSame(84, $stats['averageScore']);
        $this->assertSame(6, $stats['conversationsCount']);
        $this->assertGreaterThan(0, $stats['totalStudySeconds']);

        $this->assertCount(5, $response->viewData('subjectProgress'));
        $this->assertCount(7, $response->viewData('activityBuckets'));
        $this->assertCount(6, $response->viewData('recentActivities'));
        $this->assertCount(3, $response->viewData('latestMaterials'));

        $this->assertSame(85, $stats['completionRate']);
        $this->assertNoDemoRowsInDatabase();
    }

    public function test_student_dashboard_keeps_real_data_and_never_sees_demo_data(): void
    {
        $student = $this->student();

        $response = $this->actingAs($student)->withoutVite()->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Belum ada aktivitas belajar');
        $response->assertDontSee('Mode demo Super Admin');

        $stats = $response->viewData('stats');

        $this->assertSame(0, $stats['materialsStudied']);
        $this->assertSame(0, $stats['attemptsCompleted']);
        $this->assertSame(0, $stats['averageScore']);
        $this->assertSame(0, $stats['totalStudySeconds']);
        $this->assertFalse($response->viewData('hasAnyActivity'));
        $this->assertFalse($response->viewData('hasChartActivity'));
        $this->assertNoDemoRowsInDatabase();
    }

    public function test_regular_admin_does_not_receive_demo_data(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)->withoutVite()->get(route('dashboard'));

        $response->assertOk();

        $stats = $response->viewData('stats');

        $this->assertSame(0, $stats['materialsStudied']);
        $this->assertFalse($response->viewData('hasAnyActivity'));
        $this->assertNoDemoRowsInDatabase();
    }

    public function test_super_admin_analytics_fills_all_ranges_and_indicators_without_mixing_student_data(): void
    {
        $admin = $this->superAdmin();

        foreach (['harian' => 14, 'mingguan' => 12, 'bulanan' => 12] as $range => $bucketCount) {
            $response = $this->actingAs($admin)->withoutVite()->get('/study-analytics?range='.$range);

            $response->assertOk();
            $response->assertViewHas('range', $range);
            $response->assertViewHas('hasActivity', true);
            $response->assertViewHas('demoMode', true);

            $indicators = $response->viewData('indicators');

            $this->assertCount($bucketCount, $indicators['activity']['series'], $range);
            $this->assertGreaterThan(0, $this->seriesTotal($indicators['activity']['series']), $range);
            $this->assertGreaterThan(0, $this->seriesTotal($indicators['tasks']['series']), $range);
            $this->assertGreaterThan(0, $this->seriesTotal($indicators['subject']['series']), $range);
            $this->assertGreaterThan(0, $this->seriesTotal($indicators['goals']['series']), $range);

            $cards = collect($response->viewData('cards'))->keyBy('label');

            $this->assertNotSame('0m', $cards['Total Durasi Belajar']['value'], $range);
            $this->assertGreaterThan(0, (int) $cards['Tugas Selesai']['value'], $range);
            $this->assertGreaterThan(0, (int) $cards['Mata Pelajaran']['value'], $range);

            $materialStats = $response->viewData('materialStats');

            $this->assertSame(27, $materialStats['total']);
            $this->assertSame(23, $materialStats['completed']);
            $this->assertSame(4, $materialStats['inProgress']);
            $this->assertSame(6, $materialStats['favorites']);

            $practiceStats = $response->viewData('practiceStats');

            $this->assertNotNull($practiceStats);
            $this->assertSame(12, $practiceStats['attemptsCompleted']);
            $this->assertSame(5, $practiceStats['quizzesCompleted']);
            $this->assertSame(84, $practiceStats['averageScore']);
            $this->assertNotEmpty($response->viewData('recentActivities'));
        }

        $this->assertNoDemoRowsInDatabase();
    }

    public function test_student_analytics_never_shows_super_admin_demo_data(): void
    {
        $student = $this->student();

        $response = $this->actingAs($student)->withoutVite()->get('/study-analytics');

        $response->assertOk();
        $response->assertViewHas('hasActivity', false);
        $response->assertViewHas('demoMode', false);
        $response->assertDontSee('Mode demo Super Admin');
        $response->assertDontSee('Latihan Selesai');

        $materialStats = $response->viewData('materialStats');

        $this->assertSame(0, $materialStats['total']);
        $this->assertNull($response->viewData('practiceStats'));
        $this->assertNoDemoRowsInDatabase();
    }

    public function test_super_admin_study_planner_shows_demo_schedules_tasks_goals_and_sessions(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->withoutVite()->get('/study-planner');

        $response->assertOk();
        $response->assertSee('Mode demo Super Admin');
        $response->assertViewHas('demoMode', true);

        $summary = $response->viewData('summary');

        $this->assertSame(1, $summary['today_schedules']);
        $this->assertSame(4, $summary['pending_tasks']);
        $this->assertSame(4, $summary['completed_tasks']);
        $this->assertGreaterThan(0, $summary['active_goals']);
        $this->assertGreaterThan(0, $summary['total_minutes']);

        $this->assertCount(8, $response->viewData('tasks'));
        $this->assertCount(4, $response->viewData('goals'));
        $this->assertNotEmpty($response->viewData('sessions'));
        $this->assertGreaterThan(0, $response->viewData('monthScheduleCount'));

        $daySchedules = $response->viewData('daySchedules');
        $this->assertCount(1, $daySchedules);
        $this->assertStringContainsString('Status: Hari ini', (string) $daySchedules->first()->description);

        foreach (['tugas', 'target', 'aktivitas'] as $tab) {
            $this->actingAs($admin)
                ->withoutVite()
                ->get('/study-planner?tab='.$tab)
                ->assertOk();
        }

        $this->assertNoDemoRowsInDatabase();
    }

    public function test_super_admin_cannot_mutate_study_planner_data_in_demo_mode(): void
    {
        $admin = $this->superAdmin();

        foreach ([
            '/study-planner/schedules/create',
            '/study-planner/tasks/create',
            '/study-planner/goals/create',
            '/study-planner/sessions/create',
        ] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertRedirect(route('study-planner', ['tab' => match (true) {
                    str_contains($url, 'schedules') => 'jadwal',
                    str_contains($url, 'tasks') => 'tugas',
                    str_contains($url, 'goals') => 'target',
                    default => 'aktivitas',
                }]));
        }

        $this->assertNoDemoRowsInDatabase();
    }

    public function test_student_study_planner_uses_only_the_students_own_data(): void
    {
        $student = $this->student();
        $other = $this->student();

        $subject = $student->studySubjects()->create(['name' => 'Astronomi', 'color' => 'sky']);

        $student->studySchedules()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Belajar Rasi Bintang',
            'description' => 'Mengenal rasi bintang malam.',
            'study_date' => '2026-11-26',
            'start_time' => '18:00',
            'end_time' => '19:00',
        ]);

        $student->studyTasks()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Tugas Pengamatan Bulan',
            'priority' => StudyTask::PRIORITY_HIGH,
            'status' => StudyTask::STATUS_TODO,
            'due_date' => '2026-11-27',
        ]);

        $student->studySessions()->create([
            'study_subject_id' => $subject->id,
            'type' => 'focus',
            'duration_minutes' => 45,
            'started_at' => '2026-11-25 18:00:00',
            'ended_at' => '2026-11-25 18:45:00',
            'notes' => 'Sesi milik siswa sendiri',
        ]);

        $other->studySchedules()->create([
            'title' => 'Jadwal Siswa Lain',
            'study_date' => '2026-11-26',
            'start_time' => '20:00',
            'end_time' => '21:00',
        ]);

        $response = $this->actingAs($student)->withoutVite()->get('/study-planner');

        $response->assertOk();
        $response->assertViewHas('demoMode', false);
        $response->assertSee('Belajar Rasi Bintang');
        $response->assertSee('Tugas Pengamatan Bulan');
        $response->assertDontSee('Mode demo Super Admin');
        $response->assertDontSee('Jadwal Siswa Lain');
        $response->assertDontSee('Persamaan Linear dan Latihan Soal');

        $summary = $response->viewData('summary');

        $this->assertSame(1, $summary['today_schedules']);
        $this->assertSame(1, $summary['pending_tasks']);
        $this->assertSame(0, $summary['completed_tasks']);
        $this->assertSame(45, $summary['total_minutes']);
        $this->assertDatabaseCount('study_schedules', 2);
        $this->assertDatabaseCount('study_tasks', 1);
        $this->assertDatabaseCount('study_sessions', 1);
    }

    public function test_super_admin_quiz_page_shows_demo_progress_and_history_without_writing_to_database(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->withoutVite()->get(route('quiz.index'));

        $response->assertOk();
        $response->assertViewIs('quiz.index');
        $response->assertViewHas('demoMode', true);
        $response->assertSee('Mode demo Super Admin');
        $response->assertSee('Perkembangan Nilai');
        $response->assertSee('Riwayat Terbaru');
        $response->assertDontSee('Belum ada perkembangan nilai');
        $response->assertDontSee('Belum ada riwayat');
        $response->assertDontSee('Lihat semua');

        $this->assertSame(12, $response->viewData('attemptCount'));
        $this->assertSame(78, $response->viewData('averageScore'));
        $this->assertSame(90, $response->viewData('bestScore'));
        $this->assertSame('Matematika', $response->viewData('favoriteSubject'));
        $this->assertCount(8, $response->viewData('trend'));
        $this->assertCount(5, $response->viewData('recentAttempts'));

        $recent = $response->viewData('recentAttempts');
        $this->assertSame(90, $recent->first()->score);
        $this->assertSame('Matematika', $recent->first()->quiz->subject->name);

        $this->assertDatabaseCount('quiz_attempts', 0);
        $this->assertDatabaseCount('quiz_subjects', 0);
    }

    public function test_student_quiz_page_keeps_real_data_and_never_sees_demo_data(): void
    {
        $student = $this->student();

        $response = $this->actingAs($student)->withoutVite()->get(route('quiz.index'));

        $response->assertOk();
        $response->assertViewHas('demoMode', false);
        $response->assertSee('Belum ada perkembangan nilai');
        $response->assertSee('Belum ada riwayat');
        $response->assertDontSee('Mode demo Super Admin');
        $response->assertDontSee('Sering dilatih');

        $this->assertSame(0, $response->viewData('attemptCount'));
        $this->assertCount(0, $response->viewData('trend'));
        $this->assertCount(0, $response->viewData('recentAttempts'));
        $this->assertDatabaseCount('quiz_attempts', 0);
    }

    public function test_regular_admin_does_not_get_demo_quiz_data(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)->withoutVite()->get(route('quiz.index'));

        $response->assertOk();
        $response->assertViewHas('demoMode', false);
        $response->assertSee('Belum ada riwayat');
        $response->assertDontSee('Mode demo Super Admin');
    }

    /**
     * @param  array<int, array{value: int|float|string}>  $series
     */
    private function seriesTotal(array $series): int|float
    {
        return collect($series)->sum('value');
    }
}
