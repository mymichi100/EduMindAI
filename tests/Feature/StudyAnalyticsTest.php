<?php

namespace Tests\Feature;

use App\Models\StudyGoal;
use App\Models\StudyTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_guests_are_redirected_to_login_from_study_analytics(): void
    {
        $this->get('/study-analytics')->assertRedirect('/login');
    }

    public function test_it_summarizes_only_the_authenticated_users_activity(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $otherUser = User::factory()->create();
        $otherSubject = $otherUser->studySubjects()->create(['name' => 'Astronomi']);

        $otherUser->studySessions()->create([
            'study_subject_id' => $otherSubject->id,
            'type' => 'focus',
            'duration_minutes' => 999,
            'started_at' => '2026-11-24 08:00:00',
        ]);

        $otherUser->studyTasks()->create([
            'study_subject_id' => $otherSubject->id,
            'title' => 'Tugas Pengguna Lain',
            'status' => StudyTask::STATUS_DONE,
            'completed_at' => '2026-11-24 08:00:00',
        ]);

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-analytics?period=7');

        $response->assertOk();

        $response->assertViewHas('summary', fn (array $summary): bool => $summary === [
            'total_minutes' => 75,
            'total_sessions' => 2,
            'completed_tasks' => 1,
            'pending_tasks' => 2,
            'goal_achievement' => 50,
            'active_days' => 2,
        ]);

        $response->assertViewHas('subjects', function (array $subjects): bool {
            return count($subjects) === 1
                && $subjects[0]['name'] === 'Matematika'
                && $subjects[0]['minutes'] === 75
                && $subjects[0]['sessions'] === 2;
        });

        $response->assertViewHas('taskStats', fn (array $stats): bool => $stats['total'] === 3
            && $stats['done'] === 1
            && $stats['in_progress'] === 1
            && $stats['todo'] === 1
            && $stats['overdue'] === 1
            && $stats['completion'] === 33);

        $response->assertViewHas('goalStats', fn (array $stats): bool => $stats['total'] === 2
            && $stats['achieved'] === 1
            && $stats['running'] === 1
            && $stats['missed'] === 0
            && $stats['achievement'] === 50);

        $response->assertSee('Statistik Belajar');
        $response->assertSee('Matematika');
        $response->assertDontSee('Astronomi');
        $response->assertDontSee('Tugas Pengguna Lain');
    }

    public function test_period_filter_scopes_every_statistic(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $expected = [
            '30' => [
                'summary' => [
                    'total_minutes' => 195,
                    'total_sessions' => 3,
                    'completed_tasks' => 1,
                    'pending_tasks' => 3,
                    'goal_achievement' => 50,
                    'active_days' => 3,
                ],
                'top_subject' => 'Fisika',
            ],
            '90' => [
                'summary' => [
                    'total_minutes' => 255,
                    'total_sessions' => 4,
                    'completed_tasks' => 2,
                    'pending_tasks' => 3,
                    'goal_achievement' => 33,
                    'active_days' => 4,
                ],
                'top_subject' => 'Fisika',
            ],
            'all' => [
                'summary' => [
                    'total_minutes' => 345,
                    'total_sessions' => 5,
                    'completed_tasks' => 2,
                    'pending_tasks' => 3,
                    'goal_achievement' => 33,
                    'active_days' => 5,
                ],
                'top_subject' => 'Fisika',
            ],
        ];

        foreach ($expected as $period => $values) {
            $response = $this->actingAs($user)
                ->withoutVite()
                ->get('/study-analytics?period='.$period);

            $response->assertOk();
            $response->assertViewHas('summary', fn (array $summary): bool => $summary === $values['summary']);
            $response->assertViewHas('subjects', fn (array $subjects): bool => ($subjects[0]['name'] ?? null) === $values['top_subject']);
            $response->assertViewHas('period', fn (string $active): bool => $active === (string) $period);
        }
    }

    public function test_activity_history_can_be_filtered_by_type_and_date(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?period=7');
        $response->assertViewHas('history', fn (array $history): bool => $history['count'] === 4);

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?period=7&history_type=focus');
        $response->assertViewHas('history', fn (array $history): bool => $history['count'] === 2
            && $history['events'][0]['type'] === 'focus');

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?period=7&history_type=task');
        $response->assertViewHas('history', fn (array $history): bool => $history['count'] === 1
            && $history['events'][0]['type'] === 'task');

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?period=7&history_type=goal');
        $response->assertViewHas('history', fn (array $history): bool => $history['count'] === 1
            && $history['events'][0]['type'] === 'goal');

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?period=7&history_type=all&history_from=2026-10-01&history_to=2026-10-31');
        $response->assertViewHas('history', fn (array $history): bool => $history['count'] === 1
            && $history['events'][0]['type'] === 'task'
            && $history['events'][0]['title'] === 'Tugas Lama');
    }

    public function test_invalid_period_falls_back_to_seven_days(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-analytics?period=tidak-valid');

        $response->assertOk();
        $response->assertViewHas('period', '7');
        $response->assertViewHas('periodLabel', '7 Hari Terakhir');
    }

    public function test_it_shows_an_empty_state_when_no_activity_exists(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-analytics');

        $response->assertOk();
        $response->assertViewHas('hasActivity', false);
        $response->assertViewHas('summary', fn (array $summary): bool => $summary['total_minutes'] === 0
            && $summary['total_sessions'] === 0);
        $response->assertSee('Statistik masih kosong');
    }

    private function createActivity(User $user): void
    {
        $matematika = $user->studySubjects()->create(['name' => 'Matematika', 'color' => 'brand']);
        $fisika = $user->studySubjects()->create(['name' => 'Fisika', 'color' => 'sky']);

        Carbon::setTestNow(Carbon::parse('2025-01-10 10:00:00'));
        $user->studySessions()->create([
            'study_subject_id' => $matematika->id,
            'type' => 'focus',
            'duration_minutes' => 90,
            'started_at' => '2025-01-10 09:00:00',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-09-10 10:00:00'));
        $user->studySessions()->create([
            'study_subject_id' => $fisika->id,
            'type' => 'focus',
            'duration_minutes' => 60,
            'started_at' => '2026-09-10 09:00:00',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-10-01 09:00:00'));
        $user->studySessions()->create([
            'study_subject_id' => $fisika->id,
            'type' => 'break',
            'duration_minutes' => 60,
            'started_at' => '2026-10-01 11:00:00',
        ]);

        $user->studyTasks()->create([
            'study_subject_id' => $matematika->id,
            'title' => 'Tugas Lama',
            'due_date' => '2026-10-04',
            'status' => StudyTask::STATUS_DONE,
            'completed_at' => '2026-10-05 20:00:00',
        ]);

        $oldGoal = $user->studyGoals()->create([
            'study_subject_id' => $matematika->id,
            'title' => 'Target Lama',
            'target_value' => 10,
            'current_value' => 0,
            'unit' => 'soal',
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-31',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-10 09:00:00'));
        $user->studyTasks()->create([
            'study_subject_id' => $fisika->id,
            'title' => 'Tugas Menumpuk',
            'due_date' => '2026-11-12',
            'status' => StudyTask::STATUS_TODO,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-16 10:00:00'));
        $user->studySessions()->create([
            'study_subject_id' => $fisika->id,
            'type' => 'focus',
            'duration_minutes' => 120,
            'started_at' => '2026-11-16 09:00:00',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-20 09:00:00'));
        $user->studyTasks()->create([
            'study_subject_id' => $matematika->id,
            'title' => 'PR Trigonometri',
            'due_date' => '2026-11-24',
            'status' => StudyTask::STATUS_DONE,
            'completed_at' => '2026-11-21 20:00:00',
        ]);

        $runningGoal = $user->studyGoals()->create([
            'study_subject_id' => $matematika->id,
            'title' => 'Selesaikan 40 soal',
            'target_value' => 40,
            'current_value' => 5,
            'unit' => 'soal',
            'start_date' => '2026-11-20',
            'end_date' => '2026-11-30',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-21 09:00:00'));
        $user->studyGoals()->create([
            'study_subject_id' => $matematika->id,
            'title' => 'Target Selesai',
            'target_value' => 5,
            'current_value' => 5,
            'unit' => 'bab',
            'start_date' => '2026-11-01',
            'end_date' => '2026-12-31',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-22 09:00:00'));
        $user->studyTasks()->create([
            'study_subject_id' => $fisika->id,
            'title' => 'Ringkasan Bab 3',
            'due_date' => '2026-11-23',
            'status' => StudyTask::STATUS_IN_PROGRESS,
        ]);

        $runningGoal->update(['current_value' => 10]);

        Carbon::setTestNow(Carbon::parse('2026-11-23 09:00:00'));
        $user->studyTasks()->create([
            'study_subject_id' => $matematika->id,
            'title' => 'Latihan Integral',
            'due_date' => '2026-11-25',
            'status' => StudyTask::STATUS_TODO,
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $matematika->id,
            'type' => 'focus',
            'duration_minutes' => 30,
            'started_at' => '2026-11-23 20:00:00',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-24 10:00:00'));
        $user->studySessions()->create([
            'study_subject_id' => $matematika->id,
            'type' => 'focus',
            'duration_minutes' => 45,
            'started_at' => '2026-11-24 09:00:00',
        ]);

        unset($oldGoal);
    }
}
