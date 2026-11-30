<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 180);
            $table->string('topic', 180);
            $table->text('description')->nullable();
            $table->string('grade_level', 20)->nullable();
            $table->string('class_level', 20)->nullable();
            $table->string('depth', 20)->default('standar');
            $table->json('content')->nullable();
            $table->string('status', 20)->default('siap');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['material_category_id', 'grade_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_materials');
    }
};
