<?php

namespace Tests\Feature;

use App\Models\StudyGoal;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyPlannerCrudTest extends TestCase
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

    public function test_guests_cannot_reach_planner_forms_or_endpoints(): void
    {
        $this->get('/study-planner/schedules/create')->assertRedirect('/login');
        $this->post('/study-planner/tasks', [])->assertRedirect('/login');
        $this->post('/study-planner/goals', [])->assertRedirect('/login');
        $this->post('/study-planner/sessions', [])->assertRedirect('/login');
    }

    public function test_a_schedule_can_be_created_updated_and_deleted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/study-planner/schedules', [
                'title' => 'Latihan Integral',
                'study_subject' => 'Matematika',
                'study_date' => '2026-11-27',
                'start_time' => '18:00',
                'end_time' => '19:00',
                'duration_minutes' => 90,
                'description' => 'Bab 3 halaman 45.',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $schedule = $user->studySchedules()->with('subject')->sole();

        $this->assertSame('Latihan Integral', $schedule->title);
        $this->assertSame('Matematika', $schedule->subject->name);
        // The explicit duration wins over the submitted end time.
        $this->assertSame('19:30:00', $schedule->end_time);
        $this->assertSame(90, $schedule->durationMinutes());

        $this->actingAs($user)
            ->put("/study-planner/schedules/{$schedule->id}", [
                'title' => 'Latihan Integral (revisi)',
                'study_subject' => 'Matematika',
                'study_date' => '2026-11-27',
                'start_time' => '20:00',
                'end_time' => '21:00',
                'duration_minutes' => 60,
                'description' => null,
            ])
            ->assertRedirect();

        $schedule->refresh();

        $this->assertSame('Latihan Integral (revisi)', $schedule->title);
        $this->assertSame('20:00:00', $schedule->start_time);
        $this->assertSame(60, $schedule->durationMinutes());

        $this->actingAs($user)
            ->delete("/study-planner/schedules/{$schedule->id}")
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertModelMissing($schedule);
    }

    public function test_schedule_form_is_rendered_with_existing_subjects(): void
    {
        $user = User::factory()->create();
        $user->studySubjects()->create(['name' => 'Fisika']);

        $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner/schedules/create')
            ->assertOk()
            ->assertSee('Tambah Jadwal Belajar')
            ->assertSee('Fisika');
    }

    public function test_schedule_validation_rejects_an_end_before_the_start(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/study-planner/schedules', [
                'title' => 'Sesi Malam',
                'study_date' => '2026-11-27',
                'start_time' => '20:00',
                'end_time' => '19:00',
            ])
            ->assertSessionHasErrors('end_time');

        $this->assertSame(0, StudySchedule::count());
    }

    public function test_a_task_can_be_created_and_marked_done_and_reopened(): void
    {
        $user = User::factory()->create();

        $goal = $user->studyGoals()->create([
            'title' => 'Selesaikan 2 tugas',
            'type' => StudyGoal::TYPE_TASK,
            'period' => StudyGoal::PERIOD_WEEKLY,
            'target_value' => 2,
            'current_value' => 0,
            'unit' => 'tugas',
            'start_date' => '2026-11-20',
            'end_date' => '2026-11-30',
        ]);

        $this->actingAs($user)
            ->post('/study-planner/tasks', [
                'title' => 'PR Trigonometri',
                'study_subject' => 'Matematika',
                'description' => 'Halaman 45.',
                'assigned_date' => '2026-11-25',
                'due_date' => '2026-11-28',
                'status' => StudyTask::STATUS_TODO,
                'priority' => StudyTask::PRIORITY_HIGH,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $task = $user->studyTasks()->with('subject')->sole();

        $this->assertSame(StudyTask::STATUS_TODO, $task->status);
        $this->assertNull($task->completed_at);
        $this->assertSame('Matematika', $task->subject->name);
        $this->assertSame('2026-11-25', $task->assigned_date->toDateString());
        $this->assertSame(0, $goal->fresh()->current_value);

        $this->actingAs($user)
            ->patch("/study-planner/tasks/{$task->id}/status", ['status' => StudyTask::STATUS_DONE])
            ->assertRedirect();

        $this->assertSame(StudyTask::STATUS_DONE, $task->fresh()->status);
        $this->assertNotNull($task->fresh()->completed_at);
        $this->assertSame(1, $goal->fresh()->current_value);

        $this->actingAs($user)
            ->patch("/study-planner/tasks/{$task->id}/status", ['status' => StudyTask::STATUS_TODO])
            ->assertRedirect();

        $this->assertNull($task->fresh()->completed_at);
        $this->assertSame(0, $goal->fresh()->current_value);
    }

    public function test_task_validation_requires_a_valid_status_and_deadline_order(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/study-planner/tasks', [
                'title' => 'Tugas Salah',
                'assigned_date' => '2026-11-28',
                'due_date' => '2026-11-25',
                'status' => 'selesai',
                'priority' => 'urgent',
            ])
            ->assertSessionHasErrors(['status', 'priority', 'due_date']);

        $this->assertSame(0, StudyTask::count());
    }

    public function test_a_goal_derives_its_progress_from_real_activity_and_ignores_manual_values(): void
    {
        $user = User::factory()->create();

        $user->studySessions()->create([
            'type' => StudySession::TYPE_FOCUS,
            'duration_minutes' => 60,
            'started_at' => '2026-11-25 18:00:00',
            'ended_at' => '2026-11-25 19:00:00',
        ]);

        $this->actingAs($user)
            ->post('/study-planner/goals', [
                'title' => 'Belajar 2 jam',
                'type' => StudyGoal::TYPE_DURATION,
                'period' => StudyGoal::PERIOD_WEEKLY,
                'target_value' => 120,
                'current_value' => 999,
                'start_date' => '2026-11-24',
                'end_date' => '2026-11-30',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $goal = $user->studyGoals()->sole();

        $this->assertSame(60, $goal->current_value);
        $this->assertSame(50, $goal->progressPercentage());
        $this->assertSame('menit', $goal->unit);

        // A second session on the same week raises the derived progress.
        $this->actingAs($user)
            ->post('/study-planner/sessions', [
                'study_subject' => 'Matematika',
                'study_date' => '2026-11-26',
                'start_time' => '19:00',
                'end_time' => '19:45',
                'duration_minutes' => 45,
                'notes' => 'Latihan soal.',
            ])
            ->assertRedirect();

        $this->assertSame(105, $goal->fresh()->current_value);

        // Deleting the activity lowers it again.
        $session = $user->studySessions()->latest('id')->first();

        $this->actingAs($user)
            ->delete("/study-planner/sessions/{$session->id}")
            ->assertRedirect();

        $this->assertSame(60, $goal->fresh()->current_value);
    }

    public function test_goal_validation_rejects_an_end_date_before_the_start(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/study-planner/goals', [
                'title' => 'Target Salah',
                'type' => StudyGoal::TYPE_DURATION,
                'period' => StudyGoal::PERIOD_WEEKLY,
                'target_value' => 120,
                'start_date' => '2026-11-30',
                'end_date' => '2026-11-20',
            ])
            ->assertSessionHasErrors('end_date');

        $this->assertSame(0, StudyGoal::count());
    }

    public function test_logging_an_activity_stores_the_session_and_feeds_statistics(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/study-planner/sessions', [
                'study_subject' => 'Fisika',
                'study_date' => '2026-11-26',
                'start_time' => '16:00',
                'end_time' => '17:30',
                'duration_minutes' => 60,
                'notes' => 'Materi gerak lurus.',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $session = $user->studySessions()->with('subject')->sole();

        $this->assertSame(StudySession::TYPE_FOCUS, $session->type);
        $this->assertSame(60, $session->duration_minutes);
        $this->assertSame('16:00', $session->started_at->format('H:i'));
        $this->assertSame('17:00', $session->ended_at->format('H:i'));
        $this->assertSame('Fisika', $session->subject->name);
        $this->assertSame('Materi gerak lurus.', $session->notes);

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-analytics');

        $response->assertOk();

        $cards = collect($response->viewData('cards'))->keyBy('label');

        $this->assertSame('1j', $cards['Total Durasi Belajar']['value']);
        $this->assertSame('1', $cards['Mata Pelajaran']['value']);
    }

    public function test_activity_date_cannot_be_in_the_future(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/study-planner/sessions', [
                'study_date' => '2026-11-27',
                'start_time' => '16:00',
                'end_time' => '17:00',
            ])
            ->assertSessionHasErrors('study_date');

        $this->assertSame(0, StudySession::count());
    }

    public function test_users_cannot_manage_another_users_planner_data(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $schedule = $other->studySchedules()->create([
            'title' => 'Jadwal Orang Lain',
            'study_date' => '2026-11-27',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $task = $other->studyTasks()->create([
            'title' => 'Tugas Orang Lain',
            'due_date' => '2026-11-28',
            'priority' => StudyTask::PRIORITY_LOW,
            'status' => StudyTask::STATUS_TODO,
        ]);

        $goal = $other->studyGoals()->create([
            'title' => 'Target Orang Lain',
            'type' => StudyGoal::TYPE_DURATION,
            'period' => StudyGoal::PERIOD_DAILY,
            'target_value' => 60,
            'current_value' => 0,
            'unit' => 'menit',
            'start_date' => '2026-11-26',
            'end_date' => '2026-11-26',
        ]);

        $session = $other->studySessions()->create([
            'type' => StudySession::TYPE_FOCUS,
            'duration_minutes' => 30,
            'started_at' => '2026-11-26 08:00:00',
        ]);

        $this->actingAs($user)->get("/study-planner/schedules/{$schedule->id}/edit")->assertNotFound();
        $this->actingAs($user)->delete("/study-planner/schedules/{$schedule->id}")->assertNotFound();
        $this->actingAs($user)->get("/study-planner/tasks/{$task->id}/edit")->assertNotFound();
        $this->actingAs($user)->patch("/study-planner/tasks/{$task->id}/status", ['status' => 'done'])->assertNotFound();
        $this->actingAs($user)->delete("/study-planner/tasks/{$task->id}")->assertNotFound();
        $this->actingAs($user)->get("/study-planner/goals/{$goal->id}/edit")->assertNotFound();
        $this->actingAs($user)->delete("/study-planner/goals/{$goal->id}")->assertNotFound();
        $this->actingAs($user)->delete("/study-planner/sessions/{$session->id}")->assertNotFound();

        $this->assertModelExists($schedule);
        $this->assertModelExists($task);
        $this->assertModelExists($goal);
        $this->assertModelExists($session);
        $this->assertSame(StudyTask::STATUS_TODO, $task->fresh()->status);
    }

    public function test_planner_data_is_still_available_after_logging_back_in(): void
    {
        $user = User::factory()->create();

        $user->studySchedules()->create([
            'title' => 'Jadwal Persisten',
            'study_date' => '2026-11-27',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->actingAs($user->fresh())
            ->withoutVite()
            ->get('/study-planner?tab=jadwal&month=2026-11&date=2026-11-27')
            ->assertOk()
            ->assertSee('Jadwal Persisten');
    }
}
