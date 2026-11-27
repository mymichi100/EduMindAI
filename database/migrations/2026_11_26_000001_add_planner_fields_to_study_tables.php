<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('study_tasks', function (Blueprint $table) {
            $table->date('assigned_date')->nullable()->after('description');
        });

        Schema::table('study_goals', function (Blueprint $table) {
            $table->string('type', 20)->default('duration')->after('description');
            $table->string('period', 10)->default('mingguan')->after('type');
        });

        Schema::table('study_sessions', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('ended_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('study_sessions', function (Blueprint $table) {
            $table->dropColumn('notes');
        });

        Schema::table('study_goals', function (Blueprint $table) {
            $table->dropColumn(['type', 'period']);
        });

        Schema::table('study_tasks', function (Blueprint $table) {
            $table->dropColumn('assigned_date');
        });
    }
};
