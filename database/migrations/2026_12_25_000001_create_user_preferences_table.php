<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('theme', 10)->default('dark');
            $table->boolean('notify_study')->default(false);
            $table->boolean('notify_schedule')->default(false);
            $table->boolean('notify_activity')->default(false);
            $table->json('learning_subjects')->nullable();
            $table->string('learning_level', 20)->nullable();
            $table->string('learning_difficulty', 20)->default('sedang');
            $table->boolean('reminder_enabled')->default(false);
            $table->time('reminder_time')->nullable();
            $table->json('reminder_days')->nullable();
            $table->string('reminder_timezone', 64)->default('Asia/Jakarta');
            $table->date('reminder_last_sent_on')->nullable();
            $table->timestamps();

            $table->index(['reminder_enabled', 'reminder_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
