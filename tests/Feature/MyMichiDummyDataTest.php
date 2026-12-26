<?php

namespace Tests\Feature;

use App\Models\AiSummary;
use App\Models\Conversation;
use App\Models\LibraryAttempt;
use App\Models\MaterialProgress;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\StudyGoal;
use App\Models\StudySession;
use App\Models\StudySubject;
use App\Models\StudyTask;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\TargetAccountDummyService;
use Database\Seeders\LibrarySeeder;
use Database\Seeders\MaterialSeeder;
use Database\Seeders\QuizSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class MyMichiDummyDataTest extends TestCase
{
    use RefreshDatabase;

    private User $target;

    private User $other;

    protected function setUp(): void
    {
        parent::setUp();

        $this->target = User::factory()->create([
            'name' => 'Mymichi',
            'email' => TargetAccountDummyService::TARGET_EMAIL,
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $this->other = User::factory()->create([
            'name' => 'Siswa Lain',
            'email' => 'siswa.lain@example.com',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);
    }

    public function test_seeder_only_fills_target_account_and_is_idempotent(): void
    {
        $this->seed([QuizSeeder::class, MaterialSeeder::class, LibrarySeeder::class]);

        $this->artisan('mymichi:seed-dummy')->assertSuccessful();
        $first = app(TargetAccountDummyService::class)->seed();

        $this->artisan('mymichi:seed-dummy')->assertSuccessful();
        $second = app(TargetAccountDummyService::class)->seed();

        $this->assertSame($first, $second, 'Seeder harus idempoten dan tidak menduplikasi data.');

        $this->assertGreaterThan(0, StudySession::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, MaterialProgress::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, LibraryAttempt::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, QuizAttempt::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, Conversation::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, AiSummary::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, UserNotification::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());

        // Akun lain tidak menerima data dummy apa pun.
        $this->assertSame(0, StudySession::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, StudySubject::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, StudyTask::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, StudyGoal::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, MaterialProgress::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, LibraryAttempt::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, QuizAttempt::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, Conversation::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, AiSummary::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, UserNotification::query()->where('user_id', $this->other->id)->count());

        // Data dummy hanya milik target.
        $this->assertSame(
            0,
            StudySession::query()->where('is_dummy', true)->where('user_id', '!=', $this->target->id)->count()
        );
        $this->assertSame(
            0,
            QuizAnswer::query()->where('is_dummy', true)
                ->whereNotIn('quiz_attempt_id', QuizAttempt::query()->where('user_id', $this->target->id)->pluck('id'))
                ->count()
        );

        // Akun target tidak diubah dan tidak ditandai dummy.
        $this->target->refresh();
        $this->assertSame('Mymichi', $this->target->name);
        $this->assertSame(User::ROLE_USER, $this->target->role);
        $this->assertSame(User::STATUS_ACTIVE, $this->target->status);
        $this->assertFalse((bool) $this->target->is_dummy);

        // Target belajar sinkron dengan sesi dan tugas.
        $weeklyGoal = StudyGoal::query()->where('user_id', $this->target->id)->where('title', 'Target belajar mingguan')->firstOrFail();
        $this->assertGreaterThan(0, $weeklyGoal->current_value);

        $libraryCompleted = LibraryAttempt::query()->where('user_id', $this->target->id)->where('status', LibraryAttempt::STATUS_COMPLETED)->get();
        $this->assertTrue($libraryCompleted->every(fn (LibraryAttempt $attempt): bool => $attempt->score === (int) round($attempt->correct_count / $attempt->question_count * 100)));

        $quizCompleted = QuizAttempt::query()->where('user_id', $this->target->id)->where('status', QuizAttempt::STATUS_COMPLETED)->get();
        $this->assertTrue($quizCompleted->every(fn (QuizAttempt $attempt): bool => $attempt->score === (int) round($attempt->correct_count / $attempt->question_count * 100)));
    }

    public function test_clear_only_removes_target_dummy_rows_and_keeps_real_data(): void
    {
        $this->seed([QuizSeeder::class, MaterialSeeder::class, LibrarySeeder::class]);

        // Data asli milik target dan pengguna lain.
        $realSubject = StudySubject::query()->forceCreate(['user_id' => $this->target->id, 'name' => 'Mapel Asli', 'color' => 'sky']);
        $realTask = StudyTask::query()->forceCreate([
            'user_id' => $this->target->id,
            'title' => 'Tugas asli',
            'status' => StudyTask::STATUS_TODO,
            'priority' => StudyTask::PRIORITY_LOW,
        ]);
        $otherSubject = StudySubject::query()->forceCreate(['user_id' => $this->other->id, 'name' => 'Mapel Lain', 'color' => 'brand']);

        $this->artisan('mymichi:seed-dummy')->assertSuccessful();

        $this->assertTrue(StudySubject::query()->find($realSubject->id) !== null);
        $this->assertTrue(StudyTask::query()->find($realTask->id) !== null);

        $this->artisan('mymichi:seed-dummy --clear')->assertSuccessful();

        $this->assertSame(0, StudySession::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertSame(0, StudySubject::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertSame(0, MaterialProgress::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertSame(0, LibraryAttempt::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertSame(0, QuizAttempt::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertSame(0, Conversation::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());
        $this->assertSame(0, UserNotification::query()->where('user_id', $this->target->id)->where('is_dummy', true)->count());

        // Data asli tetap ada.
        $this->assertSame('Mapel Asli', StudySubject::query()->find($realSubject->id)?->name);
        $this->assertSame('Tugas asli', StudyTask::query()->find($realTask->id)?->title);
        $this->assertSame('Mapel Lain', StudySubject::query()->find($otherSubject->id)?->name);
    }

    public function test_refuses_when_target_missing_or_not_regular_user(): void
    {
        $this->target->delete();

        try {
            app(TargetAccountDummyService::class)->seed();
            $this->fail('Seeder seharusnya menolak bila akun target tidak ada.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString(TargetAccountDummyService::TARGET_EMAIL, $exception->getMessage());
        }

        $admin = User::factory()->create([
            'name' => 'Bukan Target',
            'email' => TargetAccountDummyService::TARGET_EMAIL,
            'role' => User::ROLE_ADMIN,
        ]);

        try {
            app(TargetAccountDummyService::class)->seed();
            $this->fail('Seeder seharusnya menolak akun admin.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('role Pengguna', $exception->getMessage());
        } finally {
            $admin->delete();
        }
    }

    public function test_target_can_open_all_student_pages_with_seeded_data(): void
    {
        $this->seed([QuizSeeder::class, MaterialSeeder::class, LibrarySeeder::class]);
        $this->artisan('mymichi:seed-dummy')->assertSuccessful();

        $this->actingAs($this->target);

        foreach ([
            '/dashboard',
            '/study-planner?tab=jadwal',
            '/study-planner?tab=tugas',
            '/study-planner?tab=target',
            '/study-planner?tab=aktivitas',
            '/study-analytics?range=harian',
            '/study-analytics?range=mingguan',
            '/study-analytics?range=bulanan',
            '/perpustakaan',
            '/perpustakaan/riwayat',
            '/materi-belajar',
            '/ai-assistant',
            '/rangkuman',
            '/quiz',
            '/quiz/history',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_other_user_does_not_see_target_dummy_data(): void
    {
        $this->seed([QuizSeeder::class, MaterialSeeder::class, LibrarySeeder::class]);
        $this->artisan('mymichi:seed-dummy')->assertSuccessful();

        $this->actingAs($this->other);

        $response = $this->get('/dashboard')->assertOk();
        $response->assertDontSee('Mymichi');

        $this->get('/study-planner?tab=aktivitas')->assertOk()->assertSee('Belum ada aktivitas belajar');
        $this->get('/perpustakaan/riwayat')->assertOk()->assertSee('Belum ada riwayat latihan');
        $this->get('/quiz/history')->assertOk();

        $this->assertSame(0, StudySession::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, LibraryAttempt::query()->where('user_id', $this->other->id)->count());
        $this->assertSame(0, QuizAttempt::query()->where('user_id', $this->other->id)->count());
    }
}
