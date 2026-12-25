<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AiKnowledgeEntry;
use App\Models\AiSummary;
use App\Models\Conversation;
use App\Models\LearningMaterial;
use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibraryQuestion;
use App\Models\LibrarySubject;
use App\Models\LoginAttempt;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\StudyGoal;
use App\Models\StudyProgress;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudySubject;
use App\Models\StudyTask;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\WhatsappConversation;
use App\Services\DummyDataService;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DummyDataTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_EMAIL = 'superadmin@edumindai.test';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('admin.initial_email', self::ADMIN_EMAIL);
        config()->set('admin.initial_password', 'RahasiaAwal123!');
    }

    private function seedDummy(): void
    {
        $this->artisan('dummy:seed')->assertSuccessful();
    }

    public function test_dummy_seeder_fills_all_tables_and_is_idempotent(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seedDummy();

        $mainAdmin = User::query()->where('email', self::ADMIN_EMAIL)->firstOrFail();
        $this->assertFalse((bool) $mainAdmin->is_dummy);
        $this->assertTrue($mainAdmin->isSuperAdmin());

        $this->assertSame(25, User::query()->where('is_dummy', true)->where('role', User::ROLE_USER)->count());
        $this->assertSame(3, User::query()->where('is_dummy', true)->whereIn('role', User::ADMIN_ROLES)->count());
        $this->assertSame(5, User::query()->where('is_dummy', true)->where('role', User::ROLE_USER)->where('status', User::STATUS_INACTIVE)->count());
        $this->assertSame(20, User::query()->where('is_dummy', true)->where('role', User::ROLE_USER)->where('status', User::STATUS_ACTIVE)->count());

        // Data materi belajar terpadu: 12 kategori, 36 materi (28 terbit, 8 draf), 36 soal.
        $this->assertSame(12, LibrarySubject::query()->where('is_dummy', true)->count());
        $this->assertSame(12, LibraryChapter::query()->where('is_dummy', true)->count());
        $this->assertSame(36, LibraryMaterial::query()->where('is_dummy', true)->count());
        $this->assertSame(28, LibraryMaterial::query()->where('is_dummy', true)->where('is_published', true)->count());
        $this->assertSame(8, LibraryMaterial::query()->where('is_dummy', true)->where('is_published', false)->count());
        $this->assertSame(36, LibraryQuestion::query()->where('is_dummy', true)->count());

        // Materi lama & bank soal dummy tetap terisi.
        $this->assertSame(12, LearningMaterial::query()->where('is_dummy', true)->count());
        $this->assertSame(8, LearningMaterial::query()->where('is_dummy', true)->where('status', LearningMaterial::STATUS_PUBLISHED)->count());
        $this->assertSame(4, LearningMaterial::query()->where('is_dummy', true)->where('status', LearningMaterial::STATUS_DRAFT)->count());
        $this->assertSame(1, Quiz::query()->where('is_dummy', true)->count());
        $this->assertSame(37, QuizAttempt::query()->where('is_dummy', true)->count());
        $this->assertSame(185, QuizAnswer::query()->where('is_dummy', true)->count());

        // Aktivitas belajar, planner, dan materi.
        $this->assertSame(100, \App\Models\MaterialProgress::query()->where('is_dummy', true)->count());
        $this->assertSame(25, \App\Models\MaterialFavorite::query()->where('is_dummy', true)->count());
        $this->assertSame(24, LibraryAttempt::query()->where('is_dummy', true)->count());
        $this->assertSame(75, StudySubject::query()->where('is_dummy', true)->count());
        $this->assertSame(75, StudySession::query()->where('is_dummy', true)->count());
        $this->assertSame(75, StudyProgress::query()->where('is_dummy', true)->count());
        $this->assertSame(50, StudySchedule::query()->where('is_dummy', true)->count());
        $this->assertSame(75, StudyTask::query()->where('is_dummy', true)->count());
        $this->assertSame(50, StudyGoal::query()->where('is_dummy', true)->count());

        // AI, WhatsApp, keamanan, dan log aktivitas.
        $this->assertSame(8, AiSummary::query()->where('is_dummy', true)->count());
        $this->assertSame(6, Conversation::query()->where('is_dummy', true)->count());
        $this->assertSame(6, AiKnowledgeEntry::query()->where('is_dummy', true)->count());
        $this->assertSame(4, WhatsappConversation::query()->where('is_dummy', true)->count());
        $this->assertSame(8, LoginAttempt::query()->where('is_dummy', true)->where('successful', false)->count());
        $this->assertSame(6, LoginAttempt::query()->where('is_dummy', true)->where('successful', true)->count());
        $this->assertSame(14, ActivityLog::query()->where('is_dummy', true)->count());
        $this->assertSame(79, UserNotification::query()->where('is_dummy', true)->count());
        $this->assertGreaterThan(0, UserNotification::query()->where('is_dummy', true)->whereNull('read_at')->count());

        // Isi materi lengkap dan relasi utama valid.
        $material = LibraryMaterial::query()->where('is_dummy', true)->where('is_published', true)->firstOrFail();
        $this->assertNotEmpty($material->theory());
        $this->assertNotEmpty($material->objectives());
        $this->assertNotEmpty($material->applications());
        $this->assertNotEmpty($material->examples());
        $this->assertNotEmpty($material->keyTerms());
        $this->assertNotEmpty($material->summaryText());

        $student = User::query()->where('email', 'dummy.siswa01@'.DummyDataService::EMAIL_DOMAIN)->firstOrFail();
        $this->assertSame(3, $student->studySubjects()->where('is_dummy', true)->count());
        $this->assertSame(3, $student->studySessions()->where('is_dummy', true)->count());
        $this->assertGreaterThanOrEqual(4, $student->materialProgress()->where('is_dummy', true)->count());
        $this->assertGreaterThanOrEqual(1, $student->libraryAttempts()->where('is_dummy', true)->count());
        $this->assertGreaterThanOrEqual(1, $student->quizAttempts()->where('is_dummy', true)->count());
        $this->assertSame(1, $student->aiSummaries()->where('is_dummy', true)->count());

        // Jalankan ulang: jumlah harus sama, tidak ada duplikasi.
        $before = [
            'users' => User::query()->where('is_dummy', true)->count(),
            'library_materials' => LibraryMaterial::query()->where('is_dummy', true)->count(),
            'study_sessions' => StudySession::query()->where('is_dummy', true)->count(),
            'quiz_attempts' => QuizAttempt::query()->where('is_dummy', true)->count(),
            'activity_logs' => ActivityLog::query()->where('is_dummy', true)->count(),
            'user_notifications' => UserNotification::query()->where('is_dummy', true)->count(),
        ];

        $this->artisan('dummy:seed')->assertSuccessful();

        $this->assertSame($before, [
            'users' => User::query()->where('is_dummy', true)->count(),
            'library_materials' => LibraryMaterial::query()->where('is_dummy', true)->count(),
            'study_sessions' => StudySession::query()->where('is_dummy', true)->count(),
            'quiz_attempts' => QuizAttempt::query()->where('is_dummy', true)->count(),
            'activity_logs' => ActivityLog::query()->where('is_dummy', true)->count(),
            'user_notifications' => UserNotification::query()->where('is_dummy', true)->count(),
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $mainAdmin->id,
            'email' => self::ADMIN_EMAIL,
            'is_dummy' => false,
        ]);
    }

    public function test_dummy_clear_removes_only_dummy_rows_and_keeps_real_data(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seedDummy();

        $mainAdmin = User::query()->where('email', self::ADMIN_EMAIL)->firstOrFail();

        $realUser = User::factory()->create([
            'name' => 'Siswa Asli',
            'email' => 'siswa.asli@example.test',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $realSubject = LibrarySubject::query()->create([
            'name' => 'Materi Asli',
            'slug' => 'materi-asli',
            'description' => 'Materi asli yang tidak boleh terhapus.',
            'icon' => 'book-open',
            'color' => 'brand',
            'sort_order' => 0,
            'is_published' => true,
            'source_key' => 'asli-materi',
            'content_version' => 1,
            'is_customized' => true,
        ]);
        $realChapter = LibraryChapter::query()->create([
            'library_subject_id' => $realSubject->id,
            'title' => 'Bab Asli',
            'slug' => 'bab-asli',
            'sort_order' => 1,
            'is_published' => true,
            'source_key' => 'asli-bab',
            'content_version' => 1,
            'is_customized' => true,
        ]);
        $realMaterial = LibraryMaterial::query()->create([
            'library_chapter_id' => $realChapter->id,
            'title' => 'Materi Belajar Asli',
            'slug' => 'materi-belajar-asli',
            'content' => ['summary' => 'Ringkasan materi asli.'],
            'sort_order' => 1,
            'is_published' => true,
            'source_key' => 'asli-materi-belajar',
            'content_version' => 1,
            'is_customized' => true,
        ]);

        $this->artisan('dummy:clear')->assertSuccessful();

        $this->assertSame(0, User::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LibraryMaterial::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LibraryChapter::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LibrarySubject::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LibraryQuestion::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LibraryAttempt::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LearningMaterial::query()->where('is_dummy', true)->count());
        $this->assertSame(0, Quiz::query()->where('is_dummy', true)->count());
        $this->assertSame(0, QuizAttempt::query()->where('is_dummy', true)->count());
        $this->assertSame(0, QuizAnswer::query()->where('is_dummy', true)->count());
        $this->assertSame(0, StudySubject::query()->where('is_dummy', true)->count());
        $this->assertSame(0, StudySession::query()->where('is_dummy', true)->count());
        $this->assertSame(0, StudyTask::query()->where('is_dummy', true)->count());
        $this->assertSame(0, StudyGoal::query()->where('is_dummy', true)->count());
        $this->assertSame(0, AiSummary::query()->where('is_dummy', true)->count());
        $this->assertSame(0, Conversation::query()->where('is_dummy', true)->count());
        $this->assertSame(0, AiKnowledgeEntry::query()->where('is_dummy', true)->count());
        $this->assertSame(0, WhatsappConversation::query()->where('is_dummy', true)->count());
        $this->assertSame(0, LoginAttempt::query()->where('is_dummy', true)->count());
        $this->assertSame(0, ActivityLog::query()->where('is_dummy', true)->count());

        // Data asli dan akun admin utama tetap ada.
        $this->assertDatabaseHas('users', ['id' => $mainAdmin->id, 'email' => self::ADMIN_EMAIL]);
        $this->assertDatabaseHas('users', ['id' => $realUser->id, 'email' => 'siswa.asli@example.test']);
        $this->assertDatabaseHas('library_subjects', ['id' => $realSubject->id]);
        $this->assertDatabaseHas('library_chapters', ['id' => $realChapter->id]);
        $this->assertDatabaseHas('library_materials', ['id' => $realMaterial->id]);

        // Membersihkan lagi saat sudah kosong tetap aman.
        $this->artisan('dummy:clear')->assertSuccessful();
    }

    public function test_dummy_data_is_blocked_in_production_environment(): void
    {
        $this->seed(AdminSeeder::class);
        $originalEnvironment = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->artisan('dummy:seed')->assertExitCode(1);
            $this->artisan('dummy:clear')->assertExitCode(1);

            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('production');
            app(DummyDataService::class)->seed();
        } finally {
            $this->app['env'] = $originalEnvironment;
        }

        $this->assertSame(0, User::query()->where('is_dummy', true)->count());
    }

    public function test_dummy_records_can_be_edited_and_deleted_through_existing_features(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seedDummy();

        $admin = User::query()->where('email', self::ADMIN_EMAIL)->firstOrFail();
        $student = User::query()->where('email', 'dummy.siswa02@'.DummyDataService::EMAIL_DOMAIN)->firstOrFail();
        $material = LibraryMaterial::query()->where('is_dummy', true)->where('is_published', true)->firstOrFail();

        // Edit data siswa dummy.
        $this->actingAs($admin)
            ->put(route('admin.users.update', $student), [
                'name' => 'Aisyah Putri Diperbarui',
                'email' => $student->email,
                'role' => User::ROLE_USER,
                'status' => User::STATUS_ACTIVE,
            ])
            ->assertRedirect();

        $student->refresh();
        $this->assertSame('Aisyah Putri Diperbarui', $student->name);
        $this->assertTrue((bool) $student->is_dummy);

        // Ubah status aktif/nonaktif siswa dummy.
        $this->actingAs($admin)->patch(route('admin.users.status', $student))->assertRedirect();
        $this->assertSame(User::STATUS_INACTIVE, $student->refresh()->status);

        // Edit materi dummy: penanda is_dummy tetap terjaga.
        $payload = [
            'title' => 'Materi Dummy Diperbarui',
            'description' => 'Deskripsi diperbarui untuk pengujian.',
            'subject_id' => $material->chapter->library_subject_id,
            'chapter_title' => $material->chapter->title,
            'sort_order' => 5,
            'is_published' => '1',
            'objectives' => 'Menjelaskan konsep yang diperbarui.',
            'competencies' => 'Menerapkan konsep yang diperbarui.',
            'introduction' => 'Pengantar materi hasil pengujian.',
            'theory' => "## Subbab Baru\nIsi subbab baru hasil pengujian.",
            'key_terms' => 'Istilah: penjelasan istilah.',
            'applications' => 'Penerapan dalam kehidupan sehari-hari.',
            'examples' => "Soal: Contoh soal pengujian?\nPembahasan: Contoh pembahasan pengujian.",
            'common_mistakes' => 'Kesalahan umum saat belajar.',
            'summary' => 'Rangkuman materi pengujian.',
            'references' => 'Referensi pengujian.',
        ];

        $this->actingAs($admin)
            ->put(route('admin.learning.update', $material), $payload)
            ->assertRedirect(route('admin.learning.index'));

        $material->refresh();
        $this->assertSame('Materi Dummy Diperbarui', $material->title);
        $this->assertTrue((bool) $material->is_dummy);
        $this->assertSame('Subbab Baru', $material->theory()[0]['heading']);

        // Tambah materi baru di atas data dummy.
        $this->actingAs($admin)
            ->post(route('admin.learning.store'), array_merge($payload, ['title' => 'Materi Tambahan Pengujian']))
            ->assertRedirect(route('admin.learning.index'));
        $this->assertDatabaseHas('library_materials', ['title' => 'Materi Tambahan Pengujian', 'is_dummy' => false]);

        // Hapus materi dummy.
        $this->actingAs($admin)
            ->delete(route('admin.learning.destroy', $material))
            ->assertRedirect(route('admin.learning.index'));
        $this->assertDatabaseMissing('library_materials', ['id' => $material->id]);

        // Pembersihan hanya menghapus data dummy; materi baru tetap ada.
        $this->artisan('dummy:clear')->assertSuccessful();
        $this->assertDatabaseMissing('users', ['id' => $student->id]);
        $this->assertDatabaseHas('users', ['email' => self::ADMIN_EMAIL, 'is_dummy' => false]);
        $this->assertDatabaseHas('library_materials', ['title' => 'Materi Tambahan Pengujian', 'is_dummy' => false]);
    }

    public function test_admin_and_student_pages_render_with_dummy_data_and_filters_work(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seedDummy();

        $admin = User::query()->where('email', self::ADMIN_EMAIL)->firstOrFail();
        $student = User::query()->where('email', 'dummy.siswa01@'.DummyDataService::EMAIL_DOMAIN)->firstOrFail();
        $published = LibraryMaterial::query()->where('is_dummy', true)->where('is_published', true)->orderBy('id')->firstOrFail();
        $draft = LibraryMaterial::query()->where('is_dummy', true)->where('is_published', false)->firstOrFail();

        // Dashboard admin: semua angka berasal dari database.
        $dashboard = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Platform')
            ->assertSee('Materi Belajar')
            ->assertSee('terbit')
            ->assertSee('draf');

        $dashboard->assertViewHas('stats', function (array $stats): bool {
            return $stats['users'] >= 29
                && $stats['admins'] === 4
                && $stats['materials'] === 36
                && $stats['failedToday'] === 8
                && $stats['suspiciousIps'] === 1;
        });
        $this->assertSame(28, $dashboard->viewData('publishedMaterials'));
        $this->assertSame(8, $dashboard->viewData('draftMaterials'));
        $this->assertNotEmpty($dashboard->viewData('userGrowth'));
        $this->assertGreaterThan(0, collect($dashboard->viewData('platformActivity'))->sum('value'));
        $this->assertNotEmpty($dashboard->viewData('recentUsers'));
        $this->assertNotEmpty($dashboard->viewData('recentActivities'));

        // Manajemen pengguna: daftar, cari, filter status/role, pagination, detail, edit.
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('Manajemen Pengguna');
        $this->actingAs($admin)->get(route('admin.users.index', ['page' => 2]))->assertOk();

        $search = $this->actingAs($admin)->get(route('admin.users.index', ['search' => 'dummy.siswa01']))
            ->assertOk()
            ->assertSee('Aditya Pratama')
            ->assertSee('dummy.siswa01@'.DummyDataService::EMAIL_DOMAIN);
        $this->assertSame(1, $search->viewData('users')->total());

        $inactive = $this->actingAs($admin)->get(route('admin.users.index', ['status' => User::STATUS_INACTIVE]))->assertOk();
        $inactiveUsers = $inactive->viewData('users');
        $this->assertGreaterThanOrEqual(6, $inactiveUsers->total());
        $this->assertTrue($inactiveUsers->every(fn (User $user): bool => $user->status === User::STATUS_INACTIVE));

        $admins = $this->actingAs($admin)->get(route('admin.users.index', ['role' => User::ROLE_ADMIN]))->assertOk();
        $this->assertGreaterThanOrEqual(2, $admins->viewData('users')->total());

        $this->actingAs($admin)->get(route('admin.users.show', $student))->assertOk()->assertSee($student->name)->assertSee($student->email);
        $this->actingAs($admin)->get(route('admin.users.edit', $student))->assertOk()->assertSee($student->name);

        // Materi Belajar admin: daftar, pencarian, filter kategori, edit, pagination.
        $latestPublished = LibraryMaterial::query()->where('is_dummy', true)->where('is_published', true)->orderByDesc('id')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.learning.index'))->assertOk()->assertSee('Materi Belajar')->assertSee($latestPublished->title);
        $this->actingAs($admin)->get(route('admin.learning.index', ['page' => 2]))->assertOk();
        $learningSearch = $this->actingAs($admin)->get(route('admin.learning.index', ['q' => 'Persamaan Linear']))
            ->assertOk()
            ->assertSee('Persamaan Linear Satu Variabel');
        $this->assertGreaterThanOrEqual(1, $learningSearch->viewData('materials')->total());

        $filtered = $this->actingAs($admin)->get(route('admin.learning.index', ['mapel' => 'kecerdasan-buatan']))->assertOk();
        $this->assertSame(3, $filtered->viewData('materials')->total());
        $this->actingAs($admin)->get(route('admin.learning.edit', $draft))->assertOk()->assertSee($draft->title);

        // Bank soal, keamanan, dan halaman admin lain.
        $this->actingAs($admin)->get(route('admin.quizzes.index'))->assertOk()->assertSee('Latihan Soal');
        $this->actingAs($admin)->get(route('admin.quizzes.index', ['search' => 'Numerasi']))
            ->assertOk()
            ->assertSee('Latihan Numerasi Dasar');

        $security = $this->actingAs($admin)->get(route('admin.security.index'))->assertOk()->assertSee('Cyber Security');
        $this->assertGreaterThanOrEqual(8, $security->viewData('failedCount'));
        $this->assertNotEmpty($security->viewData('suspicious'));
        $this->assertNotEmpty($security->viewData('adminLogins'));
        $this->assertNotEmpty($security->viewData('changes'));

        $this->actingAs($admin)->get(route('admin.materials.index', ['search' => 'Persamaan Linear']))->assertOk()->assertSee('Panduan Persamaan Linear Satu Variabel');
        $this->actingAs($admin)->get(route('admin.ai-assistant.knowledge.index'))->assertOk()->assertSee('Membuat Jadwal Belajar di Study Planner');
        $this->actingAs($admin)->get(route('admin.ai-assistant.conversations.index'))->assertOk()->assertSee('Cara memahami persamaan linear');
        $this->actingAs($admin)->get(route('admin.whatsapp.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.whatsapp.inbox'))->assertOk();
        $this->actingAs($admin)->get(route('admin.library.subjects.index'))->assertOk();

        // Dashboard siswa: halaman utama, materi terbaru dari database, materi terbit terlihat, draf tersembunyi.
        $studentDashboard = $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Materi Terbaru')
            ->assertSee('Lihat semua')
            ->assertSee('Lihat Materi')
            ->assertSee(route('library.index'))
            ->assertDontSee('Contoh tampilan materi — belum diambil dari database.');

        $latestMaterials = $studentDashboard->viewData('latestMaterials');
        $this->assertCount(3, $latestMaterials);

        foreach ($latestMaterials as $item) {
            $this->assertTrue($item['material']->is_published);
            $progressRow = \App\Models\MaterialProgress::query()
                ->where('user_id', $student->id)
                ->where('material_type', 'library')
                ->where('material_id', $item['material']->id)
                ->first();
            $expectedProgress = $progressRow?->isCompleted() ? 100 : min(99, max(0, (int) ($progressRow?->progress ?? 0)));
            $this->assertSame($expectedProgress, $item['progress']);
        }

        $firstLatest = $latestMaterials->first();
        $studentDashboard->assertSee($firstLatest['material']->title);
        $studentDashboard->assertSee(route('library.material', $firstLatest['material']));

        $this->actingAs($student)->get(route('settings'))->assertOk();
        $this->actingAs($student)
            ->get(route('library.index'))
            ->assertOk()
            ->assertSee('Materi Belajar')
            ->assertSee($published->title)
            ->assertSee('Pelajari');

        $this->actingAs($student)
            ->get(route('library.material', $published))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee('AI Tutor');

        $this->actingAs($student)->get(route('library.material', $draft))->assertNotFound();

        $this->actingAs($student)
            ->get(route('library.index', ['kategori' => 'kecerdasan-buatan']))
            ->assertOk()
            ->assertSee('Etika Penggunaan AI');

        $this->actingAs($student)
            ->get(route('library.index', ['q' => 'Persamaan Linear']))
            ->assertOk()
            ->assertSee('Persamaan Linear Satu Variabel');

        $this->actingAs($student)
            ->get(route('library.index', ['q' => 'Hoaks']))
            ->assertOk()
            ->assertSee('Materi tidak ditemukan');

        $analytics = $this->actingAs($student)->get(route('study-analytics'))->assertOk()->assertSee('Statistik Belajar');
        $this->assertTrue($analytics->viewData('hasActivity'));
        $this->assertGreaterThanOrEqual(4, $analytics->viewData('materialStats')['total']);

        $this->actingAs($student)->get(route('study-planner'))->assertOk();
        $this->actingAs($student)->get(route('quiz.index'))->assertOk();
        $this->actingAs($student)->get(route('quiz.history'))->assertOk();
        $history = $this->actingAs($student)->get(route('library.history'))->assertOk();
        $this->assertGreaterThanOrEqual(1, $history->viewData('stats')['count']);

        $completedAttempt = LibraryAttempt::query()
            ->where('user_id', $student->id)
            ->where('status', LibraryAttempt::STATUS_COMPLETED)
            ->where('is_dummy', true)
            ->firstOrFail();
        $this->actingAs($student)->get(route('library.practice.result', $completedAttempt))->assertOk();

        $inProgressAttempt = LibraryAttempt::query()
            ->where('user_id', $student->id)
            ->where('status', LibraryAttempt::STATUS_IN_PROGRESS)
            ->where('is_dummy', true)
            ->firstOrFail();
        $this->actingAs($student)->get(route('library.practice.show', $inProgressAttempt))->assertOk();
    }
}
