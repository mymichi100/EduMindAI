<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_contacts', function (Blueprint $table) {
            $table->id();

            // Nomor dalam format internasional tanpa "+" (mis. 6281234567890).
            $table->string('wa_id', 32)->unique();

            // Meta dapat mengirim business-scoped user ID tanpa nomor telepon.
            $table->string('bsuid', 64)->nullable()->index();

            $table->string('profile_name', 120)->nullable();

            // Tautan opsional ke akun siswa. Tidak pernah dibuat otomatis.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamp('last_inbound_at')->nullable();
            $table->timestamp('opted_in_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')
                ->constrained('whatsapp_contacts')
                ->cascadeOnDelete();

            // bot | menunggu_admin | ditangani | selesai
            $table->string('status', 20)->default('bot');

            $table->foreignId('assigned_admin_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('last_message_at')->nullable();

            // Batas jendela layanan 24 jam Meta, disimpan dalam UTC.
            $table->timestamp('window_expires_at')->nullable();

            $table->string('last_message_preview', 200)->nullable();
            $table->unsignedInteger('unread_for_admin')->default(0);
            $table->timestamps();

            // Daftar inbox admin diurutkan per status lalu aktivitas terakhir.
            $table->index(['status', 'last_message_at']);
        });

        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')
                ->constrained('whatsapp_conversations')
                ->cascadeOnDelete();

            // ID pesan dari Meta; unique untuk menolak event duplikat.
            $table->string('wamid', 191)->nullable()->unique();

            // in | out
            $table->string('direction', 10);

            // contact | bot | admin | system
            $table->string('sender_type', 20);

            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20)->default('text');
            $table->text('body')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 20)->default('received');
            $table->string('error_code', 20)->nullable();
            $table->unsignedInteger('ai_tokens')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Riwayat pesan selalu diambil berurutan dalam satu percakapan.
            $table->index(['conversation_id', 'id']);
        });

        Schema::create('whatsapp_webhook_events', function (Blueprint $table) {
            $table->id();

            // wamid untuk pesan, atau status:{wamid}:{status} untuk update status.
            $table->string('event_key', 191)->unique();
            $table->string('field', 40)->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            // Dipakai perintah pembersihan retensi event lama.
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_webhook_events');
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('whatsapp_conversations');
        Schema::dropIfExists('whatsapp_contacts');
    }
};
