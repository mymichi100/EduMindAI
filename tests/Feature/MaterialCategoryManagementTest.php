<?php

namespace Tests\Feature;

use App\Models\MaterialCategory;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_guest_and_student_cannot_manage_categories(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));

        $student = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($student)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.categories.store'), ['name' => 'Curang'])->assertForbidden();
        $this->actingAs($student)->get(route('admin.settings.edit'))->assertForbidden();
    }

    public function test_admin_can_view_empty_category_index_and_create_form(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Kategori Materi')
            ->assertSee('Belum ada kategori');

        $this->actingAs($admin)
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('Tambah Kategori Baru');
    }

    public function test_admin_can_create_category(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Matematika Dasar',
            'description' => 'Kategori untuk materi matematika dasar.',
            'icon' => 'calculator',
            'sort_order' => 3,
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $category = MaterialCategory::where('name', 'Matematika Dasar')->firstOrFail();

        $this->assertSame('matematika-dasar', $category->slug);
        $this->assertSame('calculator', $category->icon);
        $this->assertSame(3, $category->sort_order);
        $this->assertTrue($category->is_active);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertSee('Matematika Dasar');
    }

    public function test_duplicate_category_names_get_unique_slugs(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Fisika']);
        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Fisika']);

        $slugs = MaterialCategory::where('name', 'Fisika')->orderBy('id')->pluck('slug')->all();

        $this->assertSame(['fisika', 'fisika-2'], $slugs);
        $this->assertSame(2, MaterialCategory::where('name', 'Fisika')->count());
    }

    public function test_category_validation_rejects_invalid_input(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => '',
            'description' => str_repeat('a', 300),
            'sort_order' => 999,
        ])->assertSessionHasErrors(['name', 'description', 'sort_order']);

        $this->assertSame(0, MaterialCategory::count());
    }

    public function test_admin_can_update_category(): void
    {
        $category = MaterialCategory::create([
            'name' => 'Nama Lama',
            'slug' => 'nama-lama',
            'description' => 'Deskripsi lama',
            'icon' => 'book-open',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())->put(route('admin.categories.update', $category), [
            'name' => 'Nama Baru',
            'description' => 'Deskripsi baru',
            'icon' => 'languages',
            'sort_order' => 5,
            'is_active' => '0',
        ])->assertRedirect(route('admin.categories.index'));

        $category->refresh();

        $this->assertSame('Nama Baru', $category->name);
        $this->assertSame('nama-baru', $category->slug);
        $this->assertSame('Deskripsi baru', $category->description);
        $this->assertSame('languages', $category->icon);
        $this->assertSame(5, $category->sort_order);
        $this->assertFalse($category->is_active);

        $this->actingAs($this->admin())
            ->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->assertSee('Edit Kategori')
            ->assertSee('Nama Baru');
    }

    public function test_admin_can_delete_unused_category(): void
    {
        $category = MaterialCategory::create([
            'name' => 'Kategori Kosong',
            'slug' => 'kategori-kosong',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('material_categories', ['id' => $category->id]);
    }

    public function test_category_in_use_cannot_be_deleted_and_material_stays_safe(): void
    {
        $category = MaterialCategory::create([
            'name' => 'Kategori Terpakai',
            'slug' => 'kategori-terpakai',
            'is_active' => true,
        ]);

        $student = User::factory()->create(['role' => User::ROLE_USER]);
        $material = StudyMaterial::create([
            'user_id' => $student->id,
            'material_category_id' => $category->id,
            'title' => 'Materi Penting',
            'topic' => 'Topik Penting',
            'depth' => 'standar',
            'status' => 'siap',
        ]);

        $this->actingAs($this->admin())
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('material_categories', ['id' => $category->id]);
        $this->assertDatabaseHas('study_materials', [
            'id' => $material->id,
            'material_category_id' => $category->id,
            'title' => 'Materi Penting',
        ]);
    }
}
