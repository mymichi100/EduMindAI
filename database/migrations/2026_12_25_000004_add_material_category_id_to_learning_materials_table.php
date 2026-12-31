<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Menyambungkan materi lama (learning_materials) ke kategori materi yang
     * sama dengan StudyMaterial. Data lama tidak diubah isinya selain kolom
     * relasi baru; materi tidak pernah dihapus.
     */
    public function up(): void
    {
        Schema::table('learning_materials', function (Blueprint $table) {
            if (! Schema::hasColumn('learning_materials', 'material_category_id')) {
                $table->foreignId('material_category_id')
                    ->nullable()
                    ->constrained('material_categories')
                    ->nullOnDelete();
            }
        });

        $this->backfillExistingMaterials();
    }

    public function down(): void
    {
        Schema::table('learning_materials', function (Blueprint $table) {
            if (Schema::hasColumn('learning_materials', 'material_category_id')) {
                $table->dropConstrainedForeignId('material_category_id');
            }
        });
    }

    private function backfillExistingMaterials(): void
    {
        if (! Schema::hasTable('learning_materials') || ! Schema::hasTable('material_categories')) {
            return;
        }

        $now = now();

        DB::table('learning_materials')
            ->whereNull('material_category_id')
            ->whereNotNull('category')
            ->orderBy('id')
            ->chunkById(100, function ($materials) use ($now): void {
                foreach ($materials as $material) {
                    $name = trim((string) $material->category);

                    if ($name === '') {
                        continue;
                    }

                    $slug = Str::slug($name) ?: 'kategori';

                    $categoryId = DB::table('material_categories')
                        ->where('slug', $slug)
                        ->orWhere('name', $name)
                        ->value('id');

                    if ($categoryId === null) {
                        $uniqueSlug = $this->uniqueCategorySlug($slug);

                        $categoryId = DB::table('material_categories')->insertGetId([
                            'name' => mb_substr($name, 0, 80),
                            'slug' => $uniqueSlug,
                            'description' => 'Kategori materi dari data lama.',
                            'icon' => 'book-open',
                            'sort_order' => ((int) DB::table('material_categories')->max('sort_order')) + 1,
                            'is_active' => true,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    DB::table('learning_materials')
                        ->where('id', $material->id)
                        ->update([
                            'material_category_id' => $categoryId,
                            'updated_at' => $now,
                        ]);
                }
            });
    }

    private function uniqueCategorySlug(string $base): string
    {
        $slug = $base;
        $counter = 2;

        while (DB::table('material_categories')->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
};
