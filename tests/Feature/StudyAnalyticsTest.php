<?php

namespace Tests\Feature;

use App\Models\StudyTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyAnalyticsTest extends TestCase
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

    public function test_guests_are_redirected_to_login_from_study_analytics(): void
    {
        $this->get('/study-analytics')->assertRedirect('/login');
    }

    public function test_it_builds_every_indicator_and_summary_card_from_the_users_activity(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics');

        $response->assertOk();
        $response->assertViewHas('range', 'harian');
        $response->assertViewHas('rangeLabel', 'Harian');

        $indicators = $response->viewData('indicators');

        $this->assertSame(['activity', 'subject', 'tasks', 'goals'], array_keys($indicators));
        $this->assertSame(['brand', 'sky', 'emerald', 'amber'], array_values(array_map(
            fn (array $indicator): string => $indicator['tone'],
            $indicators,
        )));

        $this->assertSame(135, $this->seriesTotal($indicators['activity']['series']));
        $this->assertSame(2, $this->seriesTotal($indicators['tasks']['series']));
        $this->assertSame(135, $this->seriesTotal($indicators['subject']['series']));
        $this->assertSame(100, $this->seriesTotal($indicators['goals']['series']));

        $this->assertSame('Matematika', $indicators['subject']['series'][0]['label']);
        $this->assertSame(75, $indicators['subject']['series'][0]['value']);
        $this->assertSame([100], collect($indicators['goals']['series'])->pluck('value')->filter()->values()->all());

        $cards = collect($response->viewData('cards'))->keyBy('label');

        $this->assertSame('2j 15m', $cards['Total Durasi Belajar']['value']);
        $this->assertSame('2', $cards['Tugas Selesai']['value']);
        $this->assertSame('33', $cards['Target Tercapai']['value']);
        $this->assertSame('2', $cards['Mata Pelajaran']['value']);

        $response->assertSee('Statistik Belajar');
        $response->assertSee('Matematika');
        $response->assertSee('Grafik Statistik Belajar');
    }

    public function test_it_never_includes_another_users_activity(): void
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

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics');

        $response->assertOk();
        $response->assertDontSee('Astronomi');
        $response->assertDontSee('Tugas Pengguna Lain');

        $cards = collect($response->viewData('cards'))->keyBy('label');

        $this->assertSame('2j 15m', $cards['Total Durasi Belajar']['value']);
        $this->assertSame('2', $cards['Tugas Selesai']['value']);
    }

    public function test_range_filter_rebuilds_the_chart_and_the_summary_cards(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $expected = [
            'mingguan' => [
                'bucket_count' => 12,
                'minutes' => 225,
                'tasks' => 3,
                'achievement' => '25',
                'duration' => '3j 45m',
            ],
            'bulanan' => [
                'bucket_count' => 12,
                'minutes' => 345,
                'tasks' => 3,
                'achievement' => '25',
                'duration' => '5j 45m',
            ],
        ];

        foreach ($expected as $range => $values) {
            $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?range='.$range);

            $response->assertOk();
            $response->assertViewHas('range', $range);

            $indicators = $response->viewData('indicators');

            $this->assertCount($values['bucket_count'], $indicators['activity']['series'], $range);
            $this->assertSame($values['minutes'], $this->seriesTotal($indicators['activity']['series']), $range);
            $this->assertSame($values['tasks'], $this->seriesTotal($indicators['tasks']['series']), $range);

            $cards = collect($response->viewData('cards'))->keyBy('label');

            $this->assertSame($values['duration'], $cards['Total Durasi Belajar']['value'], $range);
            $this->assertSame((string) $values['tasks'], $cards['Tugas Selesai']['value'], $range);
            $this->assertSame($values['achievement'], $cards['Target Tercapai']['value'], $range);
        }
    }

    public function test_goal_indicator_only_scores_goals_that_end_inside_the_range(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $daily = $this->actingAs($user)->withoutVite()->get('/study-analytics');
        $dailyGoals = $daily->viewData('indicators')['goals'];

        $this->assertSame(100, $this->seriesTotal($dailyGoals['series']));
        $this->assertSame(100, $dailyGoals['max']);

        $monthly = $this->actingAs($user)->withoutVite()->get('/study-analytics?range=bulanan');
        $monthlyGoals = $monthly->viewData('indicators')['goals'];

        $valuesByLabel = collect($monthlyGoals['series'])->mapWithKeys(
            fn (array $point): array => [$point['label'] => $point['value']],
        )->all();

        // November: target 20 Nov 100% dan target 28 Nov 50% (rata-rata 75).
        // Oktober: satu target belum bergerak (0%). Target Desember belum masuk rentang.
        $this->assertSame(75, $valuesByLabel['Nov 2026']);
        $this->assertSame(0, $valuesByLabel['Okt 2026']);
        $this->assertSame(75, $this->seriesTotal($monthlyGoals['series']));
    }

    public function test_invalid_range_falls_back_to_daily(): void
    {
        $user = User::factory()->create();
        $this->createActivity($user);

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics?range=tidak-valid');

        $response->assertOk();
        $response->assertViewHas('range', 'harian');
        $response->assertViewHas('rangeLabel', 'Harian');
    }

    public function test_it_shows_an_empty_state_when_no_activity_exists(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->withoutVite()->get('/study-analytics');

        $response->assertOk();
        $response->assertViewHas('hasActivity', false);
        $response->assertSee('Statistik masih kosong');

        $indicators = $response->viewData('indicators');

        $this->assertSame(0, $this->seriesTotal($indicators['activity']['series']));
        $this->assertSame([], $indicators['subject']['series']);

        $cards = collect($response->viewData('cards'))->keyBy('label');

        $this->assertSame('0m', $cards['Total Durasi Belajar']['value']);
        $this->assertSame('0', $cards['Tugas Selesai']['value']);
        $this->assertSame('0', $cards['Target Tercapai']['value']);
        $this->assertSame('0', $cards['Mata Pelajaran']['value']);
    }

    /**
     * @param  array<int, array<string, mixed>>  $series
     */
    private function seriesTotal(array $series): int
    {
        return (int) array_sum(array_map(fn (array $point): int => (int) $point['value'], $series));
    }

    private function createActivity(User $user): void
    {
        $matematika = $user->studySubjects()->create(['name' => 'Matematika', 'color' => 'brand']);
        $fisika = $user->studySubjects()->create(['name' => 'Fisika', 'color' => 'sky']);

        $sessions = [
            [$matematika, 45, '2026-11-26 09:00:00'],
            [$matematika, 30, '2026-11-25 20:00:00'],
            [$fisika, 60, '2026-11-20 09:00:00'],
            [$fisika, 90, '2026-10-28 09:00:00'],
            [$fisika, 120, '2026-08-15 09:00:00'],
            [$matematika, 100, '2025-01-05 09:00:00'],
        ];

        foreach ($sessions as [$subject, $minutes, $startedAt]) {
            $user->studySessions()->create([
                'study_subject_id' => $subject->id,
                'type' => 'focus',
                'duration_minutes' => $minutes,
                'started_at' => $startedAt,
            ]);
        }

        $tasks = [
            [$matematika, 'Latihan Integral', '2026-11-26 08:00:00'],
            [$fisika, 'Ringkasan Bab 3', '2026-11-19 20:00:00'],
            [$matematika, 'Tugas Lama', '2026-10-28 20:00:00'],
        ];

        foreach ($tasks as [$subject, $title, $completedAt]) {
            $user->studyTasks()->create([
                'study_subject_id' => $subject->id,
                'title' => $title,
                'status' => StudyTask::STATUS_DONE,
                'completed_at' => $completedAt,
            ]);
        }

        $user->studyTasks()->create([
            'study_subject_id' => $fisika->id,
            'title' => 'PR Trigonometri',
            'status' => StudyTask::STATUS_TODO,
            'due_date' => '2026-11-30',
        ]);

        $goals = [
            ['Selesaikan 10 soal', 10, 5, '2026-11-20', '2026-11-28'],
            ['Target Selesai', 5, 5, '2026-11-01', '2026-11-20'],
            ['Target Oktober', 100, 0, '2026-10-01', '2026-10-30'],
            ['Target Desember', 4, 1, '2026-11-01', '2026-12-31'],
        ];

        foreach ($goals as [$title, $target, $current, $start, $end]) {
            $user->studyGoals()->create([
                'study_subject_id' => $matematika->id,
                'title' => $title,
                'target_value' => $target,
                'current_value' => $current,
                'unit' => 'soal',
                'start_date' => $start,
                'end_date' => $end,
            ]);
        }
    }
}
