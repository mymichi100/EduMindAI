<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kategori pengetahuan. Entri boleh tanpa kategori (nullable).
        Schema::create('ai_knowledge_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('ai_knowledge_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('ai_knowledge_categories')->nullOnDelete();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            // Kata kunci tambahan untuk pencarian berbasis kata kunci.
            $table->text('keywords')->nullable();
            $table->longText('content');
            $table->string('source', 255)->nullable();
            $table->unsignedSmallInteger('priority')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'category_id']);
        });

        // Catatan pencarian untuk evaluasi kualitas Knowledge Base.
        Schema::create('ai_knowledge_searches', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 20);
            $table->text('query');
            $table->json('matched_entry_ids')->nullable();
            $table->unsignedTinyInteger('top_score')->default(0);
            $table->boolean('answered')->default(false);
            $table->boolean('escalated')->default(false);
            $table->timestamps();

            $table->index(['channel', 'created_at']);
        });

        // Pengaturan AI yang bisa diubah admin (key/value).
        Schema::create('ai_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_settings');
        Schema::dropIfExists('ai_knowledge_searches');
        Schema::dropIfExists('ai_knowledge_entries');
        Schema::dropIfExists('ai_knowledge_categories');
    }
};
