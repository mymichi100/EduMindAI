<?php

namespace Tests\Feature;

use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function createPublishedMaterial(bool $published = true): LibraryMaterial
    {
        $subject = LibrarySubject::query()->create([
            'name' => 'Fisika',
            'slug' => 'fisika',
            'description' => 'Materi Fisika.',
            'icon' => 'atom',
            'color' => 'brand',
            'sort_order' => 1,
            'is_published' => true,
            'content_version' => 1,
            'is_customized' => true,
        ]);

        $chapter = LibraryChapter::query()->create([
            'library_subject_id' => $subject->id,
            'title' => 'Dinamika',
            'slug' => 'dinamika',
            'description' => 'Bab dinamika.',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        return LibraryMaterial::query()->create([
            'library_chapter_id' => $chapter->id,
            'title' => 'Hukum Newton dan Gaya',
            'slug' => 'hukum-newton-dan-gaya',
            'description' => 'Mengenal konsep gaya dan hukum Newton.',
            'content' => [],
            'sort_order' => 1,
            'is_published' => $published,
            'content_version' => 1,
            'is_customized' => true,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function materialPayload(LibrarySubject $subject, array $overrides = []): array
    {
        return array_merge([
            'title' => 'Hukum Newton dan Gaya',
            'description' => 'Mengenal konsep gaya dan hukum Newton.',
            'subject_id' => (string) $subject->id,
            'new_category' => '',
            'chapter_title' => 'Dinamika',
            'sort_order' => '1',
            'is_published' => '1',
            'objectives' => "Menjelaskan pengertian gaya\nMenerapkan hukum Newton",
            'competencies' => 'Menganalisis gerak benda',
            'introduction' => 'Gaya adalah tarikan atau dorongan yang bekerja pada benda.',
            'theory' => "## Pengertian Gaya\nGaya adalah tarikan atau dorongan.",
            'key_terms' => 'Gaya: tarikan atau dorongan',
            'applications' => 'Mendorong meja',
            'examples' => 'Soal: Benda bermassa 2 kg dipercepat 3 m/s^2. Berapa gayanya?',
            'common_mistakes' => 'Mengira benda bergerak selalu memiliki gaya resultan.',
            'summary' => 'Gaya adalah tarikan atau dorongan.',
            'references' => 'Buku Fisika SMA',
        ], $overrides);
    }

    public function test_navbar_notifications_display_and_read_actions_work_for_owner_only(): void
    {
        $student = $this->student();
        $other = $this->student();

        $unread = UserNotification::query()->create([
            'user_id' => $student->id,
            'type' => UserNotification::TYPE_MATERIAL,
            'title' => 'Materi belajar tersedia',
            'message' => 'Materi baru sudah bisa dipelajari.',
            'url' => '/perpustakaan',
        ]);

        $read = UserNotification::query()->create([
            'user_id' => $student->id,
            'type' => UserNotification::TYPE_INFO,
            'title' => 'Notifikasi lama',
            'message' => 'Sudah dibaca sebelumnya.',
            'url' => '/perpustakaan/riwayat',
            'read_at' => now(),
        ]);

        $otherNotification = UserNotification::query()->create([
            'user_id' => $other->id,
            'type' => UserNotification::TYPE_INFO,
            'title' => 'Rahasia pengguna lain',
            'message' => 'Tidak boleh terlihat.',
            'url' => '/perpustakaan',
        ]);

        $dashboard = $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi')
            ->assertSee('belum dibaca')
            ->assertSee('Tandai semua dibaca')
            ->assertSee($unread->title)
            ->assertSee($read->title)
            ->assertDontSee($otherNotification->title)
            ->assertSee(route('notifications.open', $unread));

        // Penghitung notifikasi belum dibaca tampil di lonceng navbar.
        $this->assertMatchesRegularExpression('/bg-brand-500[^>]*>\s*1\s*</', $dashboard->getContent());

        // Membuka notifikasi menandai sudah dibaca dan mengarah ke url internal.
        $this->actingAs($student)
            ->get(route('notifications.open', $unread))
            ->assertRedirect('/perpustakaan');
        $this->assertNotNull($unread->fresh()->read_at);

        // Url eksternal tidak dipakai; pengalihan kembali ke dashboard.
        $external = UserNotification::query()->create([
            'user_id' => $student->id,
            'type' => UserNotification::TYPE_INFO,
            'title' => 'Tautan eksternal',
            'message' => 'Tidak boleh mengalihkan ke luar aplikasi.',
            'url' => 'https://example.test/phishing',
        ]);
        $this->actingAs($student)
            ->get(route('notifications.open', $external))
            ->assertRedirect(route('dashboard'));

        // Pengguna lain tidak boleh membuka notifikasi milik siswa ini.
        $this->actingAs($student)
            ->get(route('notifications.open', $otherNotification))
            ->assertNotFound();

        // Tandai satu dibaca tanpa berpindah halaman.
        $another = UserNotification::query()->create([
            'user_id' => $student->id,
            'type' => UserNotification::TYPE_QUIZ,
            'title' => 'Latihan selesai',
            'message' => 'Skor kamu 80.',
            'url' => '/perpustakaan/riwayat',
        ]);
        $this->actingAs($student)
            ->from(route('dashboard'))
            ->post(route('notifications.read', $another))
            ->assertRedirect(route('dashboard'));
        $this->assertNotNull($another->fresh()->read_at);

        // Tandai semua dibaca.
        $lastUnread = UserNotification::query()->create([
            'user_id' => $student->id,
            'type' => UserNotification::TYPE_INFO,
            'title' => 'Notifikasi terakhir',
            'message' => 'Belum dibaca.',
            'url' => '/perpustakaan',
        ]);
        $this->actingAs($student)
            ->from(route('dashboard'))
            ->post(route('notifications.read-all'))
            ->assertRedirect(route('dashboard'));

        $this->assertSame(0, $student->appNotifications()->whereNull('read_at')->count());
        $this->assertNotNull($lastUnread->fresh()->read_at);
    }

    public function test_completing_material_creates_one_notification(): void
    {
        $student = $this->student();
        $material = $this->createPublishedMaterial();

        $this->actingAs($student)
            ->from(route('library.material', $material))
            ->post(route('library.material.progress', $material), ['status' => 'completed'])
            ->assertRedirect(route('library.material', $material));

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $student->id,
            'type' => UserNotification::TYPE_MATERIAL,
            'title' => 'Materi selesai dipelajari',
            'url' => route('library.material', $material, false),
        ]);

        // Menandai selesai berulang tidak membuat notifikasi ganda.
        $this->actingAs($student)
            ->post(route('library.material.progress', $material), ['status' => 'completed']);
        $this->assertSame(1, $student->appNotifications()->count());
    }

    public function test_publishing_material_notifies_active_students_only(): void
    {
        $admin = $this->admin();
        $activeStudent = $this->student();
        $inactiveStudent = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_INACTIVE,
        ]);
        $material = $this->createPublishedMaterial(published: false);
        $material->loadMissing('chapter.subject');

        $this->actingAs($admin)
            ->put(route('admin.learning.update', $material), $this->materialPayload($material->chapter->subject, [
                'title' => $material->title,
                'chapter_title' => $material->chapter->title,
            ]))
            ->assertRedirect(route('admin.learning.index'));

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $activeStudent->id,
            'type' => UserNotification::TYPE_MATERIAL,
            'title' => 'Materi baru tersedia',
            'url' => route('library.material', $material, false),
        ]);
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $inactiveStudent->id,
        ]);
    }
}
