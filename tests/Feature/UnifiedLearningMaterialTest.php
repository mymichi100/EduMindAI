<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\User;
use App\Services\LegacyMaterialImporter;
use Database\Seeders\LibrarySeeder;
use Database\Seeders\MaterialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UnifiedLearningMaterialTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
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

    private function subject(string $name = 'Fisika', string $slug = 'fisika'): LibrarySubject
    {
        return LibrarySubject::query()->create([
            'name' => $name,
            'slug' => $slug,
            'description' => 'Materi '.$name.'.',
            'icon' => 'atom',
            'color' => 'brand',
            'sort_order' => 1,
            'is_published' => true,
            'content_version' => 1,
            'is_customized' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function materialPayload(LibrarySubject $subject, array $overrides = []): array
    {
        return array_merge([
            'title' => 'Hukum Newton dan Gaya',
            'description' => 'Mengenal konsep gaya dan hukum Newton.',
            'subject_id' => $subject->id,
            'new_category' => '',
            'chapter_title' => 'Dinamika',
            'sort_order' => 1,
            'is_published' => '1',
            'objectives' => "Menjelaskan pengertian gaya\nMenerapkan hukum Newton",
            'competencies' => 'Menganalisis gerak benda',
            'introduction' => 'Gaya adalah tarikan atau dorongan yang bekerja pada benda.',
            'theory' => "## Pengertian Gaya\nGaya adalah tarikan atau dorongan. Satuan gaya adalah newton.\n\n## Hukum Newton I\nBenda mempertahankan keadaannya bila resultan gaya nol.",
            'key_terms' => "Gaya: tarikan atau dorongan\nInersia: kecenderungan benda mempertahankan keadaan gerak",
            'applications' => "Mendorong meja\nMengerem sepeda",
            'examples' => "Soal: Sebuah benda bermassa 2 kg dipercepat 3 m/s^2. Berapa gayanya?\nPembahasan: F = m x a = 2 x 3 = 6 newton.",
            'common_mistakes' => 'Mengira benda bergerak selalu memiliki gaya resultan.',
            'summary' => 'Gaya adalah tarikan atau dorongan. Hukum Newton menjelaskan hubungan gaya dan gerak.',
            'references' => 'Buku Fisika SMA Kemendikdasmen',
        ], $overrides);
    }

    public function test_only_one_materi_belajar_menu_exists_for_admin_and_student(): void
    {
        $this->subject();
        $admin = $this->admin();
        $student = $this->student();

        $this->actingAs($admin)
            ->get(route('admin.learning.index'))
            ->assertOk()
            ->assertSee('Materi Belajar')
            ->assertSee('Tambah Materi')
            ->assertDontSee('Perpustakaan Materi')
            ->assertDontSee('Materi Belajar AI')
            ->assertDontSee('Materi Pembelajaran');

        $this->actingAs($student)
            ->get(route('library.index'))
            ->assertOk()
            ->assertSee('Materi Belajar')
            ->assertDontSee('Perpustakaan Materi')
            ->assertDontSee('Materi Belajar AI');
    }

    public function test_admin_can_create_edit_publish_and_delete_material_and_manage_categories(): void
    {
        $admin = $this->admin();
        $student = $this->student();
        $subject = $this->subject();

        $this->actingAs($admin)->get(route('admin.learning.create'))->assertOk()->assertSee('Buat dengan AI');

        $this->actingAs($admin)
            ->post(route('admin.learning.store'), $this->materialPayload($subject))
            ->assertRedirect(route('admin.learning.index'));

        $material = LibraryMaterial::query()->where('title', 'Hukum Newton dan Gaya')->firstOrFail();
        $this->assertTrue($material->is_published);
        $this->assertSame('Dinamika', $material->chapter->title);
        $this->assertSame('fisika', $material->chapter->subject->slug);
        $this->assertSame('Pengertian Gaya', $material->theory()[0]['heading']);

        // Materi terbit langsung tersedia untuk siswa.
        $this->actingAs($student)
            ->get(route('library.index'))
            ->assertOk()
            ->assertSee('Hukum Newton dan Gaya')
            ->assertSee('Fisika')
            ->assertSee('Pelajari');

        $this->actingAs($student)
            ->get(route('library.material', $material))
            ->assertOk()
            ->assertSee('Hukum Newton dan Gaya')
            ->assertSee('Pengertian Gaya')
            ->assertSee('Hukum Newton I')
            ->assertSee('Mendorong meja')
            ->assertSee('Rangkuman')
            ->assertSee('Gaya adalah tarikan atau dorongan.')
            ->assertSee('AI Tutor');

        // Admin mengedit dan menyembunyikan materi.
        $this->actingAs($admin)
            ->get(route('admin.learning.edit', $material))
            ->assertOk()
            ->assertSee('Hukum Newton dan Gaya');

        $this->actingAs($admin)
            ->put(route('admin.learning.update', $material), $this->materialPayload($subject, [
                'title' => 'Hukum Newton (Revisi)',
                'summary' => 'Rangkuman revisi materi.',
                'is_published' => '0',
            ]))
            ->assertRedirect(route('admin.learning.index'));

        $material->refresh();
        $this->assertSame('Hukum Newton (Revisi)', $material->title);
        $this->assertFalse($material->is_published);
        $this->assertSame('Rangkuman revisi materi.', $material->summaryText());

        // Materi belum/tidak dipublikasikan tidak terlihat oleh siswa.
        $this->flushSession();
        $this->actingAs($student)
            ->get(route('library.index'))
            ->assertOk()
            ->assertDontSee('Hukum Newton (Revisi)');

        $this->actingAs($student)->get(route('library.material', $material))->assertNotFound();

        // Admin tetap bisa melihat materi yang belum dipublikasikan.
        $this->actingAs($admin)
            ->get(route('admin.learning.index'))
            ->assertOk()
            ->assertSee('Hukum Newton (Revisi)')
            ->assertSee('Draf');

        $this->actingAs($admin)
            ->delete(route('admin.learning.destroy', $material))
            ->assertRedirect(route('admin.learning.index'));

        $this->assertDatabaseMissing('library_materials', ['id' => $material->id]);
    }

    public function test_admin_can_create_material_with_new_category_and_default_chapter(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.learning.store'), $this->materialPayload($this->subject(), [
                'subject_id' => '',
                'new_category' => 'Geografi',
                'chapter_title' => '',
                'title' => 'Peta dan Skala',
            ]))
            ->assertRedirect(route('admin.learning.index'));

        $material = LibraryMaterial::query()->where('title', 'Peta dan Skala')->firstOrFail();
        $this->assertSame('Geografi', $material->chapter->subject->name);
        $this->assertSame('Materi Umum', $material->chapter->title);
    }

    public function test_admin_material_validation_requires_title_and_category(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from(route('admin.learning.create'))
            ->post(route('admin.learning.store'), [
                'title' => '',
                'subject_id' => '',
                'new_category' => '',
                'is_published' => '0',
            ])
            ->assertSessionHasErrors(['title', 'subject_id']);

        $this->assertDatabaseCount('library_materials', 0);
    }

    public function test_only_admin_can_manage_materials_and_students_cannot_access_admin_routes(): void
    {
        $subject = $this->subject();
        $material = LibraryMaterial::query()->create([
            'library_chapter_id' => LibraryChapter::query()->create([
                'library_subject_id' => $subject->id,
                'title' => 'Dinamika',
                'slug' => 'dinamika',
                'is_published' => true,
            ])->id,
            'title' => 'Materi Rahasia',
            'slug' => 'materi-rahasia',
            'content' => [],
            'is_published' => false,
        ]);
        $student = $this->student();

        $this->get(route('admin.learning.index'))->assertRedirect('/login');

        $this->actingAs($student)->get(route('admin.learning.index'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.learning.create'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.learning.store'), $this->materialPayload($subject))->assertForbidden();
        $this->actingAs($student)->get(route('admin.learning.edit', $material))->assertForbidden();
        $this->actingAs($student)->put(route('admin.learning.update', $material), $this->materialPayload($subject))->assertForbidden();
        $this->actingAs($student)->delete(route('admin.learning.destroy', $material))->assertForbidden();
        $this->actingAs($student)->postJson(route('admin.learning.ai'), ['topic' => 'Peta'])->assertForbidden();

        $this->assertDatabaseHas('library_materials', ['id' => $material->id, 'title' => 'Materi Rahasia']);
    }

    public function test_student_search_and_category_filter_use_the_same_published_source(): void
    {
        $fisika = $this->subject('Fisika', 'fisika');
        $biologi = $this->subject('Biologi', 'biologi');
        $student = $this->student();

        $chapterFisika = LibraryChapter::query()->create([
            'library_subject_id' => $fisika->id,
            'title' => 'Dinamika',
            'slug' => 'dinamika',
            'is_published' => true,
        ]);
        $chapterBiologi = LibraryChapter::query()->create([
            'library_subject_id' => $biologi->id,
            'title' => 'Ekosistem',
            'slug' => 'ekosistem',
            'is_published' => true,
        ]);

        LibraryMaterial::query()->create([
            'library_chapter_id' => $chapterFisika->id,
            'title' => 'Hukum Newton',
            'slug' => 'hukum-newton',
            'description' => 'Gaya dan gerak benda.',
            'content' => ['summary' => 'Ringkasan gaya.'],
            'is_published' => true,
        ]);
        LibraryMaterial::query()->create([
            'library_chapter_id' => $chapterBiologi->id,
            'title' => 'Rantai Makanan',
            'slug' => 'rantai-makanan',
            'description' => 'Aliran energi di ekosistem.',
            'content' => ['summary' => 'Ringkasan ekosistem.'],
            'is_published' => true,
        ]);

        $this->actingAs($student)
            ->get(route('library.index', ['q' => 'Newton']))
            ->assertOk()
            ->assertSee('Hasil pencarian')
            ->assertSee('Hukum Newton')
            ->assertDontSee('Rantai Makanan');

        $this->actingAs($student)
            ->get(route('library.index', ['kategori' => 'biologi']))
            ->assertOk()
            ->assertSee('Rantai Makanan')
            ->assertDontSee('Hukum Newton');

        $this->actingAs($student)
            ->get(route('library.index', ['q' => 'Newton', 'kategori' => 'biologi']))
            ->assertOk()
            ->assertSee('Materi tidak ditemukan');
    }

    public function test_admin_can_ask_ai_to_draft_material_content(): void
    {
        $admin = $this->admin();
        $subject = $this->subject();
        config()->set('services.gemini.key', 'test-key');

        $aiPayload = [
            'title' => 'Peta dan Skala',
            'description' => 'Mengenal peta dan cara menghitung skala.',
            'objectives' => ['Menghitung skala peta'],
            'competencies' => ['Menggunakan skala'],
            'introduction' => 'Peta menggambarkan permukaan bumi.',
            'theory' => [
                ['heading' => 'Pengertian Skala', 'body' => 'Skala adalah perbandingan jarak pada peta dengan jarak sebenarnya.'],
                ['heading' => 'Menghitung Jarak', 'body' => 'Jarak sebenarnya = jarak peta x penyebut skala.'],
            ],
            'key_terms' => [['term' => 'Skala', 'definition' => 'Perbandingan jarak peta dan jarak sebenarnya']],
            'applications' => ['Membaca skala peta jalan'],
            'examples' => [['question' => 'Jarak peta 2 cm, skala 1:100.000. Berapa jarak sebenarnya?', 'answer' => '2 x 100.000 = 200.000 cm = 2 km.']],
            'common_mistakes' => ['Lupa menyamakan satuan'],
            'summary' => 'Skala menghubungkan jarak peta dengan jarak sebenarnya.',
            'references' => ['Buku Geografi SMA Kemendikdasmen'],
        ];

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode($aiPayload)]]]]],
            ]),
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.learning.ai'), [
                'topic' => 'Peta dan skala',
                'category' => $subject->name,
            ])
            ->assertOk()
            ->assertJsonPath('title', 'Peta dan Skala')
            ->assertJsonPath('fields.theory', "## Pengertian Skala\nSkala adalah perbandingan jarak pada peta dengan jarak sebenarnya.\n\n## Menghitung Jarak\nJarak sebenarnya = jarak peta x penyebut skala.");

        $this->assertStringContainsString('Skala: Perbandingan jarak peta dan jarak sebenarnya', $response->json('fields.key_terms'));
        $this->assertSame(0, LibraryMaterial::query()->count(), 'Draf AI tidak boleh langsung disimpan tanpa persetujuan admin.');

        Http::assertSent(function ($request): bool {
            $body = $request->body();

            return str_contains($body, 'Peta dan skala')
                && str_contains($body, 'Bahasa Indonesia')
                && str_contains($body, 'Jangan mengarang fakta, rumus, angka, atau referensi');
        });
    }

    public function test_ai_draft_reports_missing_key_without_error_page(): void
    {
        $admin = $this->admin();
        config()->set('services.gemini.key', null);

        $this->actingAs($admin)
            ->postJson(route('admin.learning.ai'), ['topic' => 'Peta dan skala'])
            ->assertStatus(503)
            ->assertJsonStructure(['message']);
    }

    public function test_legacy_learning_materials_are_copied_to_the_unified_source_without_data_loss(): void
    {
        $this->seed(MaterialSeeder::class);

        $legacy = LearningMaterial::query()->firstOrFail();
        $legacyCount = LearningMaterial::query()->count();

        $this->seed(LibrarySeeder::class);
        $this->seed(LibrarySeeder::class);

        $this->assertSame($legacyCount, LearningMaterial::query()->count(), 'Materi lama tidak boleh dihapus.');
        $this->assertDatabaseHas('learning_materials', ['id' => $legacy->id, 'title' => $legacy->title]);

        $migrated = LibraryMaterial::query()
            ->where('source_key', 'legacy-learning-material-'.$legacy->id)
            ->first();

        $this->assertNotNull($migrated);
        $this->assertSame($legacy->title, $migrated->title);
        $this->assertTrue($migrated->is_published);
        $this->assertSame(1, LibraryMaterial::query()->where('source_key', 'legacy-learning-material-'.$legacy->id)->count());

        // Importer aman dijalankan berulang tanpa membuat duplikat.
        app(LegacyMaterialImporter::class)->importAll();
        $this->assertSame(1, LibraryMaterial::query()->where('source_key', 'legacy-learning-material-'.$legacy->id)->count());
    }

    public function test_legacy_import_keeps_draft_materials_hidden_from_students(): void
    {
        $this->seed(MaterialSeeder::class);
        $legacy = LearningMaterial::query()->firstOrFail();
        $legacy->update(['status' => LearningMaterial::STATUS_DRAFT]);

        app(LegacyMaterialImporter::class)->importAll();

        $student = $this->student();
        $migrated = LibraryMaterial::query()->where('source_key', 'legacy-learning-material-'.$legacy->id)->firstOrFail();

        $this->assertFalse($migrated->is_published);
        $this->actingAs($student)->get(route('library.material', $migrated))->assertNotFound();
        $this->actingAs($student)->get(route('library.index'))->assertOk()->assertDontSee($migrated->title);
    }
}
