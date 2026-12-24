<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penanda data dummy pengujian. Semua data asli tetap is_dummy = false
     * sehingga bisa dibersihkan secara selektif tanpa menyentuh data asli.
     *
     * @var list<string>
     */
    private array $tables = [
        'users',
        'activity_logs',
        'login_attempts',
        'library_subjects',
        'library_chapters',
        'library_materials',
        'library_questions',
        'library_attempts',
        'learning_materials',
        'quiz_subjects',
        'quiz_topics',
        'quizzes',
        'questions',
        'question_options',
        'quiz_attempts',
        'quiz_answers',
        'material_progress',
        'material_favorites',
        'material_summaries',
        'material_tutor_messages',
        'study_subjects',
        'study_schedules',
        'study_tasks',
        'study_goals',
        'study_sessions',
        'study_progress',
        'study_materials',
        'ai_summaries',
        'conversations',
        'messages',
        'ai_knowledge_categories',
        'ai_knowledge_entries',
        'ai_knowledge_searches',
        'whatsapp_contacts',
        'whatsapp_conversations',
        'whatsapp_messages',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'is_dummy')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->boolean('is_dummy')->default(false)->after('id')->index();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'is_dummy')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropIndex(['is_dummy']);
                $table->dropColumn('is_dummy');
            });
        }
    }
};
