<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\QuizSubject;
use App\Models\StudyMaterial;
use App\Models\User;
use Database\Seeders\MaterialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MaterialSystemUnificationTest extends TestCase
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

    private function officialMaterial(string $title, ?MaterialCategory $category = null, ?string $legacyCategory = null): LearningMaterial
    {
        $subject = QuizSubject::query()->firstOrCreate(
            ['slug' => 'matematika'],
            [
                'name' => 'Matematika',
                'icon' => 'calculator',
                'color' => 'brand',
                'sort_order' => 1,
                'is_active' => true,
            ],
        );

        return LearningMaterial::query()->create([
            'quiz_subject_id' => $subject->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => 'Deskripsi '.$title,
            'category' => $category?->name ?? $legacyCategory,
            'material_category_id' => $category?->id,
            'grade_level' => 'sma',
            'content' => 'Isi materi '.$title.'.',
            'status' => LearningMaterial::STATUS_PUBLISHED,
        ]);
    }

    public function test_material_seeder_links_legacy_materials_to_shared_categories_and_is_idempotent(): void
    {
        $this->seed(MaterialSeeder::class);
        $this->seed(MaterialSeeder::class);

        $this->assertSame(8, LearningMaterial::query()->count());
        $this->assertSame(13, MaterialCategory::query()->count());

        foreach (LearningMaterial::query()->with('materialCategory')->get() as $material) {
            $this->assertNotNull($material->materialCategory, 'Materi lama harus punya kategori bersama.');
            $this->assertSame($material->materialCategory->name, $material->category);
        }

        $this->assertSame(0, LearningMaterial::query()->whereNull('material_category_id')->count());
    }

    public function test_student_search_and_category_filter_cover_official_ai_and_unlinked_legacy_materials(): void
    {
        $this->seed(MaterialSeeder::class);

        $fisika = MaterialCategory::where('name', 'Fisika')->firstOrFail();
        $biologi = MaterialCategory::where('name', 'Biologi')->firstOrFail();
        $student = $this->student();

        $linked = $this->officialMaterial('Gerak Lurus Terpadu', $fisika);
        $this->officialMaterial('Sel Tumbuhan Lama', null, 'Biologi');

        $user = $student;
        $ai = $user->studyMaterials()->create([
            'material_category_id' => $fisika->id,
            'title' => 'Materi AI Gerak Lurus',
            'topic' => 'Gerak lurus',
            'description' => 'Materi AI.',
            'grade_level' => 'sma',
            'depth' => 'standar',
            'content' => ['sections' => [['heading' => 'Gerak', 'body' => 'Isi gerak lurus.']]],
            'status' => 'siap',
        ]);

        $response = $this->actingAs($student)
            ->get(route('materials.index', ['kategori' => $fisika->id]))
            ->assertOk()
            ->assertSee('Gerak Lurus Terpadu')
            ->assertSee('Materi AI Gerak Lurus')
            ->assertDontSee('Sel Tumbuhan Lama');

        $official = $response->viewData('official');
        $this->assertSame(1, $official->total());
        $this->assertSame($linked->id, $official->first()['document']->id);

        $categories = collect($response->viewData('categories'))->keyBy(fn (array $item): int => $item['model']->id);
        $this->assertSame(2, $categories[$fisika->id]['total']);
        $this->assertGreaterThanOrEqual(1, $categories[$biologi->id]['total']);

        // Filter lama tanpa relasi tetap menemukan materi berdasarkan nama kategori.
        $this->actingAs($student)
            ->get(route('materials.index', ['kategori' => $biologi->id]))
            ->assertOk()
            ->assertSee('Sel Tumbuhan Lama')
            ->assertDontSee('Gerak Lurus Terpadu');

        $this->actingAs($student)
            ->get(route('materials.index', ['q' => 'Biologi']))
            ->assertOk()
            ->assertSee('Sel Tumbuhan Lama')
            ->assertDontSee('Gerak Lurus Terpadu');

        $this->actingAs($student)
            ->get(route('materials.index', ['q' => 'Gerak Lurus']))
            ->assertOk()
            ->assertSee('Gerak Lurus Terpadu')
            ->assertSee('Materi AI Gerak Lurus')
            ->assertDontSee('Sel Tumbuhan Lama');

        $this->assertSame($user->id, $ai->user_id);
    }

    public function test_admin_manages_legacy_material_with_shared_category_and_filters_work(): void
    {
        $this->seed(MaterialSeeder::class);

        $admin = $this->admin();
        $subject = QuizSubject::firstOrFail();
        $fisika = MaterialCategory::where('name', 'Fisika')->firstOrFail();
        $kimia = MaterialCategory::where('name', 'Kimia')->firstOrFail();

        $payload = [
            'title' => 'Hukum Newton Terpadu',
            'quiz_subject_id' => $subject->id,
            'description' => 'Materi hukum Newton.',
            'material_category_id' => $fisika->id,
            'grade_level' => 'sma',
            'content' => 'Isi hukum Newton.',
            'status' => LearningMaterial::STATUS_PUBLISHED,
        ];

        $this->actingAs($admin)
            ->post(route('admin.materials.store'), $payload)
            ->assertRedirect(route('admin.materials.index'));

        $material = LearningMaterial::where('title', 'Hukum Newton Terpadu')->firstOrFail();
        $this->assertSame($fisika->id, $material->material_category_id);
        $this->assertSame('Fisika', $material->category);

        $this->actingAs($admin)
            ->get(route('admin.materials.index', ['category_id' => $fisika->id]))
            ->assertOk()
            ->assertSee('Hukum Newton Terpadu');

        $this->actingAs($admin)
            ->get(route('admin.materials.index', ['category_id' => $kimia->id]))
            ->assertOk()
            ->assertDontSee('Hukum Newton Terpadu');

        $this->actingAs($admin)
            ->get(route('admin.materials.index', ['search' => 'Fisika']))
            ->assertOk()
            ->assertSee('Hukum Newton Terpadu');

        $this->actingAs($admin)
            ->put(route('admin.materials.update', $material), array_merge($payload, [
                'title' => 'Hukum Newton Terpadu Revisi',
                'material_category_id' => $kimia->id,
            ]))
            ->assertRedirect(route('admin.materials.index'));

        $material->refresh();
        $this->assertSame($kimia->id, $material->material_category_id);
        $this->assertSame('Kimia', $material->category);

        $this->actingAs($admin)
            ->get(route('admin.materials.show', $material))
            ->assertOk()
            ->assertSee('Hukum Newton Terpadu Revisi')
            ->assertSee('Kimia');
    }

    public function test_admin_legacy_category_text_creates_or_reuses_shared_category(): void
    {
        $admin = $this->admin();
        $subject = QuizSubject::query()->create([
            'name' => 'Matematika',
            'slug' => 'matematika-lama',
            'icon' => 'calculator',
            'color' => 'brand',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.materials.store'), [
            'title' => 'Aljabar Dasar Lama',
            'quiz_subject_id' => $subject->id,
            'description' => 'Materi aljabar.',
            'category' => 'Aljabar Baru',
            'grade_level' => 'smp',
            'content' => 'Isi aljabar.',
            'status' => LearningMaterial::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.materials.index'));

        $category = MaterialCategory::where('name', 'Aljabar Baru')->firstOrFail();
        $material = LearningMaterial::where('title', 'Aljabar Dasar Lama')->firstOrFail();

        $this->assertSame($category->id, $material->material_category_id);
        $this->assertSame('Aljabar Baru', $material->category);

        // Kategori yang sama dipakai ulang, bukan dibuat ganda.
        $this->actingAs($admin)->post(route('admin.materials.store'), [
            'title' => 'Aljabar Dasar Lama 2',
            'quiz_subject_id' => $subject->id,
            'description' => 'Materi aljabar kedua.',
            'category' => 'Aljabar Baru',
            'grade_level' => 'smp',
            'content' => 'Isi aljabar kedua.',
            'status' => LearningMaterial::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.materials.index'));

        $this->assertSame(1, MaterialCategory::where('name', 'Aljabar Baru')->count());
        $this->assertSame(2, LearningMaterial::where('material_category_id', $category->id)->count());
    }

    public function test_category_rename_and_delete_keep_legacy_materials_safe(): void
    {
        $this->seed(MaterialSeeder::class);

        $admin = $this->admin();
        $category = MaterialCategory::where('name', 'Fisika')->firstOrFail();
        $legacyMaterial = $this->officialMaterial('Gerak Lurus Lama', $category);

        // Ganti nama kategori: materi lama tetap terhubung dan nama teks ikut sinkron.
        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Fisika Terpadu',
            'description' => $category->description,
            'icon' => $category->icon,
            'sort_order' => $category->sort_order,
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame('Fisika Terpadu', $category->name);

        $linked = $legacyMaterial->fresh();
        $this->assertNotNull($linked);
        $this->assertSame($category->id, $linked->material_category_id);
        $this->assertSame('Fisika Terpadu', $linked->category);

        // Kategori yang masih dipakai materi lama tidak bisa dihapus.
        $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('material_categories', ['id' => $category->id]);
        $this->assertDatabaseHas('learning_materials', [
            'id' => $linked->id,
            'material_category_id' => $category->id,
        ]);

        // Materi boleh dihapus; kategori tetap ada.
        $this->actingAs($admin)
            ->delete(route('admin.materials.destroy', $linked))
            ->assertRedirect(route('admin.materials.index'));

        $this->assertDatabaseHas('material_categories', ['id' => $category->id]);

        // Relasi FK aman: menghapus kategori di level database tidak menghapus materi.
        $standalone = MaterialCategory::create([
            'name' => 'Kategori Mandiri',
            'slug' => 'kategori-mandiri',
            'is_active' => true,
        ]);
        $material = $this->officialMaterial('Materi Mandiri', $standalone);
        $standalone->delete();

        $this->assertDatabaseHas('learning_materials', [
            'id' => $material->id,
            'material_category_id' => null,
            'title' => 'Materi Mandiri',
        ]);
    }
}
