<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perpustakaan materi pembelajaran permanen:
     * mapel -> bab -> materi (isi terstruktur) + bank soal latihan bab.
     */
    public function up(): void
    {
        Schema::create('library_subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 110)->unique();
            $table->text('description')->nullable();
            $table->string('icon', 40)->default('book-open');
            $table->string('color', 30)->default('brand');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->string('source_key', 120)->nullable()->unique();
            $table->unsignedInteger('content_version')->default(1);
            $table->timestamp('synced_at')->nullable();
            $table->boolean('is_customized')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('library_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_subject_id')->constrained('library_subjects')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('slug', 190);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->string('source_key', 160)->nullable()->unique();
            $table->unsignedInteger('content_version')->default(1);
            $table->timestamp('synced_at')->nullable();
            $table->boolean('is_customized')->default(false);
            $table->timestamps();

            $table->unique(['library_subject_id', 'slug'], 'library_chapters_subject_slug_unique');
            $table->index(['library_subject_id', 'sort_order']);
        });

        Schema::create('library_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_chapter_id')->constrained('library_chapters')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('slug', 190);
            $table->text('description')->nullable();
            $table->json('content')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->string('source_key', 200)->nullable()->unique();
            $table->unsignedInteger('content_version')->default(1);
            $table->timestamp('synced_at')->nullable();
            $table->boolean('is_customized')->default(false);
            $table->timestamps();

            $table->unique(['library_chapter_id', 'slug'], 'library_materials_chapter_slug_unique');
            $table->index(['library_chapter_id', 'sort_order']);
        });

        Schema::create('library_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_chapter_id')->constrained('library_chapters')->cascadeOnDelete();
            $table->string('type', 30);
            $table->text('question');
            $table->json('options')->nullable();
            $table->text('correct_answer')->nullable();
            $table->text('explanation')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['library_chapter_id', 'sort_order'], 'library_questions_chapter_order_index');
        });

        Schema::create('library_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('library_chapter_id')->constrained('library_chapters')->cascadeOnDelete();
            $table->string('status', 20)->default('in_progress');
            $table->unsignedSmallInteger('question_count')->default(0);
            $table->unsignedSmallInteger('correct_count')->default(0);
            $table->unsignedTinyInteger('score')->default(0);
            $table->json('question_ids')->nullable();
            $table->json('responses')->nullable();
            $table->json('details')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'library_chapter_id'], 'library_attempts_user_chapter_index');
            $table->index(['user_id', 'completed_at'], 'library_attempts_user_completed_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_attempts');
        Schema::dropIfExists('library_questions');
        Schema::dropIfExists('library_materials');
        Schema::dropIfExists('library_chapters');
        Schema::dropIfExists('library_subjects');
    }
};
