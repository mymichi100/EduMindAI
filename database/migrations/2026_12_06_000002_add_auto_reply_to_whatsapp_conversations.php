<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whatsapp_conversations', function (Blueprint $table) {
            // Penanda bahwa auto-reply sederhana sudah dikirim pada sesi ini.
            // Null berarti pelanggan belum menerima balasan otomatis.
            $table->timestamp('auto_replied_at')->nullable()->after('last_message_preview');
        });

        // AI Gemini dinonaktifkan untuk sementara. Percakapan lama yang masih
        // berstatus "bot" dipindahkan ke antrean admin agar tetap terlihat.
        DB::table('whatsapp_conversations')
            ->where('status', 'bot')
            ->update(['status' => 'menunggu_admin', 'updated_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('whatsapp_conversations', function (Blueprint $table) {
            $table->dropColumn('auto_replied_at');
        });
    }
};
