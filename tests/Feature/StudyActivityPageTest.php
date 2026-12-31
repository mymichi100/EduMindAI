<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyActivityPageTest extends TestCase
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

    public function test_guests_are_redirected_from_the_activity_page(): void
    {
        $this->get('/study-planner?tab=aktivitas')->assertRedirect('/login');
    }

    public function test_activity_page_shows_the_signed_in_users_own_history(): void
    {
        $user = User::factory()->create();

        $math = $user->studySubjects()->create(['name' => 'Matematika', 'color' => 'brand']);
        $english = $user->studySubjects()->create(['name' => 'Bahasa Inggris', 'color' => 'sky']);

        $user->studySessions()->create([
            'study_subject_id' => $math->id,
            'type' => 'focus',
            'duration_minutes' => 45,
            'started_at' => '2026-11-26 09:00:00',
            'ended_at' => '2026-11-26 09:45:00',
            'notes' => 'Latihan integral tentu',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $english->id,
            'type' => 'focus',
            'duration_minutes' => 30,
            'started_at' => '2026-11-24 20:00:00',
            'ended_at' => '2026-11-24 20:30:00',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $math->id,
            'type' => 'break',
            'duration_minutes' => 15,
            'started_at' => '2026-11-26 09:45:00',
        ]);

        $other = User::factory()->create();
        $otherSubject = $other->studySubjects()->create(['name' => 'Astronomi']);
        $other->studySessions()->create([
            'study_subject_id' => $otherSubject->id,
            'type' => 'focus',
            'duration_minutes' => 90,
            'started_at' => '2026-11-26 07:00:00',
            'notes' => 'Sesi milik orang lain',
        ]);

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas');

        $response->assertOk();
        $response->assertViewIs('study-planner.aktivitas');
        $response->assertSee('Aktivitas Belajar');
        $response->assertSee('Riwayat Aktivitas');
        $response->assertSee('Latihan integral tentu');
        $response->assertSee('Sesi belajar Bahasa Inggris');
        $response->assertSee('Matematika');
        $response->assertSee('Bahasa Inggris');
        $response->assertSee('45m');
        $response->assertSee('1j 15m');
        $response->assertSee('09:00');
        $response->assertSee('Kamis, 26 November 2026');
        $response->assertSee('Selasa, 24 November 2026');
        $response->assertSee('Focus Timer');

        // Data sesi istirahat dan milik pengguna lain tidak ikut tampil.
        $response->assertDontSee('Sesi milik orang lain');
        $response->assertDontSee('Astronomi');

        // Konten tab lain tidak tercampur ke halaman Aktivitas.
        $response->assertDontSee('Tugas Belum Selesai');
        $response->assertDontSee('Target Belajar yang sedang berjalan');
        $this->assertSame(2, $response->viewData('sessionCount'));
        $this->assertSame(75, $response->viewData('totalMinutes'));
        $this->assertCount(2, $response->viewData('groups'));
    }

    public function test_activity_history_can_be_filtered_by_subject_and_date_range(): void
    {
        $user = User::factory()->create();

        $math = $user->studySubjects()->create(['name' => 'Matematika', 'color' => 'brand']);
        $english = $user->studySubjects()->create(['name' => 'Bahasa Inggris', 'color' => 'sky']);
        $physics = $user->studySubjects()->create(['name' => 'Fisika', 'color' => 'emerald']);

        $user->studySessions()->create([
            'study_subject_id' => $math->id,
            'type' => 'focus',
            'duration_minutes' => 40,
            'started_at' => '2026-11-20 08:00:00',
            'notes' => 'Aljabar dasar',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $math->id,
            'type' => 'focus',
            'duration_minutes' => 50,
            'started_at' => '2026-11-25 08:00:00',
            'notes' => 'Limit fungsi',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $english->id,
            'type' => 'focus',
            'duration_minutes' => 25,
            'started_at' => '2026-11-25 10:00:00',
            'notes' => 'Reading comprehension',
        ]);

        $user->studySessions()->create([
            'study_subject_id' => $physics->id,
            'type' => 'focus',
            'duration_minutes' => 60,
            'started_at' => '2026-11-25 13:00:00',
            'notes' => 'Hukum Newton',
        ]);

        $bySubject = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas&subject=Matematika');

        $bySubject->assertOk();
        $bySubject->assertViewIs('study-planner.aktivitas');
        $bySubject->assertSee('Aljabar dasar');
        $bySubject->assertSee('Limit fungsi');
        $bySubject->assertDontSee('Reading comprehension');
        $bySubject->assertDontSee('Hukum Newton');
        $this->assertSame(2, $bySubject->viewData('sessionCount'));
        $this->assertSame(90, $bySubject->viewData('filteredMinutes'));

        $byDate = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas&from=2026-11-25&to=2026-11-25');

        $byDate->assertOk();
        $byDate->assertSee('Limit fungsi');
        $byDate->assertSee('Reading comprehension');
        $byDate->assertSee('Hukum Newton');
        $byDate->assertDontSee('Aljabar dasar');
        $this->assertSame(3, $byDate->viewData('sessionCount'));

        $combined = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas&subject=Matematika&from=2026-11-21&to=2026-11-30');

        $combined->assertOk();
        $combined->assertSee('Limit fungsi');
        $combined->assertDontSee('Aljabar dasar');
        $this->assertSame(1, $combined->viewData('sessionCount'));

        $empty = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas&subject=Matematika&from=2026-01-01&to=2026-01-31');

        $empty->assertOk();
        $empty->assertSee('Aktivitas tidak ditemukan');
        $empty->assertSee('Reset Filter');
        $this->assertSame(0, $empty->viewData('sessionCount'));

        // Mapel dan tanggal tidak valid diabaikan, bukan error.
        $invalid = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas&subject=Tidak%20Ada&from=bukan-tanggal&to=2026-13-40');

        $invalid->assertOk();
        $this->assertSame(4, $invalid->viewData('sessionCount'));
    }

    public function test_activity_page_shows_an_empty_state_without_any_sessions(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas');

        $response->assertOk();
        $response->assertViewIs('study-planner.aktivitas');
        $response->assertSee('Belum ada aktivitas belajar');
        $this->assertSame(0, $response->viewData('sessionCount'));
    }

    public function test_super_admin_sees_demo_history_without_writing_to_database_or_mutating(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)
            ->withoutVite()
            ->get('/study-planner?tab=aktivitas');

        $response->assertOk();
        $response->assertViewIs('study-planner.aktivitas');
        $response->assertViewHas('demoMode', true);
        $response->assertSee('Mode demo Super Admin');
        $response->assertSee('Riwayat Aktivitas');

        $this->assertGreaterThan(0, $response->viewData('sessionCount'));
        $this->assertDatabaseCount('study_sessions', 0);
        $this->assertDatabaseCount('study_subjects', 0);

        // Focus Timer dan tombol hapus tidak ditampilkan untuk mode demo.
        $response->assertDontSee('Mulai Belajar');
        $response->assertDontSee('Focus Timer');
        $response->assertDontSee('Hapus aktivitas');

        // Filter tetap bekerja pada koleksi data demo.
        $demoSubjects = collect($response->viewData('subjectOptions'));

        if ($demoSubjects->isNotEmpty()) {
            $filtered = $this->actingAs($admin)
                ->withoutVite()
                ->get('/study-planner?tab=aktivitas&subject='.urlencode($demoSubjects->first()));

            $filtered->assertOk();
            $this->assertLessThanOrEqual(
                $response->viewData('sessionCount'),
                $filtered->viewData('sessionCount'),
            );
        }
    }

    public function test_planner_tab_links_to_the_dedicated_activity_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withoutVite()
            ->get('/study-planner');

        $response->assertOk();
        $response->assertViewIs('study-planner.index');
        $response->assertSee(route('study-planner', ['tab' => 'aktivitas']), false);
    }
}
