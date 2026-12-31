<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel keterlibatan siswa dengan materi. Semua data diikat ke user_id agar
     * setiap siswa hanya bisa membaca dan mengubah miliknya sendiri.
     */
    public function up(): void
    {
        Schema::create('material_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('material_type', 20);
            $table->unsignedBigInteger('material_id');
            $table->string('status', 20)->default('in_progress');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->timestamp('last_viewed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'material_type', 'material_id'], 'material_progress_unique');
        });

        Schema::create('material_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('material_type', 20);
            $table->unsignedBigInteger('material_id');
            $table->timestamps();

            $table->unique(['user_id', 'material_type', 'material_id'], 'material_favorites_unique');
        });

        Schema::create('material_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('material_type', 20);
            $table->unsignedBigInteger('material_id');
            $table->longText('content');
            $table->timestamps();

            $table->unique(['user_id', 'material_type', 'material_id'], 'material_summaries_unique');
        });

        Schema::create('material_tutor_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('material_type', 20);
            $table->unsignedBigInteger('material_id');
            $table->string('role', 20);
            $table->text('content');
            $table->timestamps();

            $table->index(['user_id', 'material_type', 'material_id'], 'material_tutor_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_tutor_messages');
        Schema::dropIfExists('material_summaries');
        Schema::dropIfExists('material_favorites');
        Schema::dropIfExists('material_progress');
    }
};
