<?php

namespace Tests\Feature;

use App\Models\StudyGoal;
use App\Models\StudyTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyPlannerOverviewTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_guests_are_redirected_to_login_from_the_study_planner(): void
    {
        $this->get('/study-planner')->assertRedirect('/login');
    }

    public function test_overview_summarizes_only_the_authenticated_users_study_data(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-24 10:00:00'));

        $user = User::factory()->create();

        $subject = $user->studySubjects()->create([
            'name' => 'Matematika',
            'color' => 'brand',
        ]);

        $user->studySchedules()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Latihan Integral',
            'description' => 'Mengerjakan soal integral tentu.',
            'study_date' => '2026-11-24',
            'start_time' => '18:00',
            'end_time' => '19:30',
        ]);

        $user->studySchedules()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Review Bab 3',
            'study_date' => '2026-11-26',
            'start_time' => '14:00',
            'end_time' => '15:00',
        ]);

        $user->studyTasks()->create([
            'study_subject_id' => $subject->id,
            'title' => 'PR Trigonometri',
            'due_date' => '2026-11-25',
            'priority' => StudyTask::PRIORITY_HIGH,
            'status' => StudyTask::STATUS_TODO,
        ]);

        $user->studyTasks()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Ringkasan Bab 3',
            'due_date' => '2026-11-27',
            'priority' => StudyTask::PRIORITY_LOW,
            'status' => StudyTask::STATUS_IN_PROGRESS,
        ]);

        $user->studyTasks()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Kuis Lama',
            'due_date' => '2026-11-20',
            'priority' => StudyTask::PRIORITY_MEDIUM,
            'status' => StudyTask::STATUS_DONE,
            'completed_at' => '2026-11-19 20:00:00',
        ]);

        $user->studyGoals()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Belajar 5 jam Matematika',
            'type' => StudyGoal::TYPE_DURATION,
            'period' => StudyGoal::PERIOD_WEEKLY,
            'target_value' => 300,
            'current_value' => 0,
            'unit' => 'menit',
            'start_date' => '2026-11-20',
            'end_date' => '2026-11-30',
        ]);

        $user->studyGoals()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Selesaikan 3 tugas',
            'type' => StudyGoal::TYPE_TASK,
            'period' => StudyGoal::PERIOD_MONTHLY,
            'target_value' => 3,
            'current_value' => 0,
            'unit' => 'tugas',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]);

        $user->studyGoals()->create([
            'study_subject_id' => $subject->id,
            'title' => 'Target harian selesai',
            'type' => StudyGoal::TYPE_DURATION,
            'period' => StudyGoal::PERIOD_DAILY,
            'target_value' => 30,
            'current_value' => 0,
            'unit' => 'menit',
            'start_date' => '2026-11-24',
            'end_date' => '2026-11-24',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $subject->id,
            'type' => 'focus',
            'duration_minutes' => 45,
            'started_at' => '2026-11-24 09:00:00',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $subject->id,
            'type' => 'focus',
            'duration_minutes' => 30,
            'started_at' => '2026-11-23 20:00:00',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $subject->id,
            'type' => 'focus',
            'duration_minutes' => 120,
            'started_at' => '2026-11-16 10:00:00',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $subject->id,
            'type' => 'break',
            'duration_minutes' => 60,
            'started_at' => '2026-11-24 09:45:00',
        ]);

        $otherUser = User::factory()->create();
        $otherSubject = $otherUser->studySubjects()->create(['name' => 'Astronomi']);

        $otherUser->studySchedules()->create([
            'study_subject_id' => $otherSubject->id,
            'title' => 'Jadwal Pengguna Lain',
            'study_date' => '2026-11-24',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $otherUser->studyTasks()->create([
            'study_subject_id' => $otherSubject->id,
            'title' => 'Tugas Pengguna Lain',
            'due_date' => '2026-11-24',
        ]);

        $otherUser->studyGoals()->create([
            'study_subject_id' => $otherSubject->id,
            'title' => 'Target Pengguna Lain',
            'target_value' => 10,
            'current_value' => 1,
            'unit' => 'soal',
            'start_date' => '2026-11-01',
            'end_date' => '2026-12-31',
        ]);

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner');

        $response->assertOk();

        $response->assertViewHas('summary', fn (array $summary): bool => $summary === [
            'today_schedules' => 1,
            'pending_tasks' => 2,
            'completed_tasks' => 1,
            'active_goals' => 2,
            'total_minutes' => 195,
            'weekly_minutes' => 75,
            'weekly_scheduled_minutes' => 150,
            'weekly_progress' => 50,
        ]);

        // Progress targets are derived from the seeded activity, not the stored value.
        $this->assertSame(75, $user->studyGoals()->where('title', 'Belajar 5 jam Matematika')->value('current_value'));
        $this->assertSame(1, $user->studyGoals()->where('title', 'Selesaikan 3 tugas')->value('current_value'));
        $this->assertSame(45, $user->studyGoals()->where('title', 'Target harian selesai')->value('current_value'));

        $response->assertSee('Latihan Integral');
        $response->assertSee('PR Trigonometri');
        $response->assertSee('Kuis Lama');
        $response->assertSee('Belajar 5 jam Matematika');
        $response->assertSee('Selesaikan 3 tugas');

        $response->assertDontSee('Jadwal Pengguna Lain');
        $response->assertDontSee('Tugas Pengguna Lain');
        $response->assertDontSee('Target Pengguna Lain');
        $response->assertDontSee('Astronomi');
    }
}
