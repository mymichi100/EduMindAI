<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('subject', 80);
            $table->string('summary_length', 20)->default('sedang');
            $table->string('source_type', 20)->default('teks');
            $table->longText('source_text')->nullable();
            $table->string('source_file_name')->nullable();
            $table->unsignedInteger('source_file_size')->nullable();
            $table->longText('summary')->nullable();
            $table->json('key_points')->nullable();
            $table->json('concepts')->nullable();
            $table->json('terms')->nullable();
            $table->longText('conclusion')->nullable();
            $table->string('model', 60)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_summaries');
    }
};
