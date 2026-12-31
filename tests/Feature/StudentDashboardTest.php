<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialProgress;
use App\Models\User;
use App\Services\LibraryProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function publishedMaterial(): LibraryMaterial
    {
        $subject = LibrarySubject::create([
            'name' => 'Matematika',
            'slug' => 'matematika',
            'description' => 'Mapel uji.',
            'icon' => 'calculator',
            'color' => 'brand',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $chapter = LibraryChapter::create([
            'library_subject_id' => $subject->id,
            'title' => 'Bab Uji',
            'slug' => 'bab-uji',
            'description' => 'Bab uji.',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        return LibraryMaterial::create([
            'library_chapter_id' => $chapter->id,
            'title' => 'Materi Uji',
            'slug' => 'materi-uji',
            'description' => 'Deskripsi materi uji.',
            'content' => ['introduction' => 'Pengantar materi.'],
            'sort_order' => 1,
            'is_published' => true,
        ]);
    }

    public function test_dashboard_shows_empty_state_and_zero_stats_for_new_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $response->assertSee('Belum ada aktivitas belajar');
        $response->assertSee('Belum ada aktivitas 7 hari terakhir');
        $response->assertSee('Belum ada progres materi');
        $response->assertDontSee('Data dummy');
        $response->assertDontSee('Contoh data');
        $response->assertDontSee('6j 30m');
        $response->assertDontSee('82%');

        $stats = $response->viewData('stats');

        $this->assertSame(0, $stats['materialsStudied']);
        $this->assertSame(0, $stats['materialsCompleted']);
        $this->assertSame(0, $stats['conversationsCount']);
        $this->assertSame(0, $stats['attemptsCompleted']);
        $this->assertSame(0, $stats['averageScore']);
        $this->assertSame(0, $stats['totalStudySeconds']);
        $this->assertFalse($response->viewData('hasAnyActivity'));
        $this->assertFalse($response->viewData('hasChartActivity'));
    }

    public function test_dashboard_uses_real_data_and_never_includes_other_users_activity(): void
    {
        $material = $this->publishedMaterial();
        $chapter = $material->chapter;

        $user = User::factory()->create();
        $other = User::factory()->create();

        MaterialProgress::create([
            'user_id' => $user->id,
            'material_type' => LibraryProgressService::TYPE,
            'material_id' => $material->id,
            'status' => MaterialProgress::STATUS_COMPLETED,
            'progress' => 100,
            'time_spent_seconds' => 3600,
            'last_viewed_at' => now(),
            'completed_at' => now(),
        ]);

        Conversation::create([
            'user_id' => $user->id,
            'title' => 'Percakapan milik saya',
        ]);

        LibraryAttempt::create([
            'user_id' => $user->id,
            'library_chapter_id' => $chapter->id,
            'status' => LibraryAttempt::STATUS_COMPLETED,
            'question_count' => 10,
            'correct_count' => 8,
            'score' => 80,
            'started_at' => now()->subMinutes(10),
            'completed_at' => now(),
        ]);

        // Aktivitas pengguna lain tidak boleh terbaca di dashboard pengguna ini.
        MaterialProgress::create([
            'user_id' => $other->id,
            'material_type' => LibraryProgressService::TYPE,
            'material_id' => $material->id,
            'status' => MaterialProgress::STATUS_COMPLETED,
            'progress' => 100,
            'time_spent_seconds' => 7200,
            'last_viewed_at' => now(),
            'completed_at' => now(),
        ]);

        Conversation::create([
            'user_id' => $other->id,
            'title' => 'Percakapan pengguna lain',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $stats = $response->viewData('stats');

        $this->assertSame(1, $stats['materialsStudied']);
        $this->assertSame(1, $stats['materialsCompleted']);
        $this->assertSame(1, $stats['conversationsCount']);
        $this->assertSame(1, $stats['attemptsCompleted']);
        $this->assertSame(80, $stats['averageScore']);
        $this->assertSame(3600, $stats['totalStudySeconds']);
        $this->assertTrue($response->viewData('hasAnyActivity'));
        $this->assertTrue($response->viewData('hasChartActivity'));

        $subjectProgress = $response->viewData('subjectProgress');
        $this->assertCount(1, $subjectProgress);
        $this->assertSame('Matematika', $subjectProgress->first()['name']);
        $this->assertSame(100, $subjectProgress->first()['percent']);

        $recentActivities = $response->viewData('recentActivities');
        $titles = $recentActivities->pluck('description')->implode(' | ');
        $this->assertStringContainsString('Percakapan milik saya', $titles);
        $this->assertStringNotContainsString('Percakapan pengguna lain', $titles);

        $response->assertSee('Percakapan milik saya');
        $response->assertDontSee('Percakapan pengguna lain');
        $response->assertDontSee('Data dummy');
    }
}
