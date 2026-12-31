<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Percakapan AI Assistant pribadi siswa.
        Schema::table('conversations', function (Blueprint $table) {
            $table->timestamp('escalated_at')->nullable()->after('title');
            $table->string('escalation_reason', 255)->nullable()->after('escalated_at');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['escalated_at', 'escalation_reason']);
        });
    }
};
