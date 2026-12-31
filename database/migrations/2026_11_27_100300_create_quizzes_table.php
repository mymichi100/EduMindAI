<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quiz_topic_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('difficulty', 10)->default('sedang');
            $table->string('description', 255)->nullable();
            $table->unsignedSmallInteger('seconds_per_question')->default(60);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['quiz_topic_id', 'difficulty']);
            $table->index(['quiz_subject_id', 'difficulty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
