<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'action', 'description', 'subject_type', 'subject_id', 'ip_address'])]
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    /**
     * @var array<string, string>
     */
    public const ACTION_LABELS = [
        'login' => 'Login',
        'user.created' => 'Menambah pengguna',
        'user.updated' => 'Memperbarui pengguna',
        'user.status' => 'Mengubah status pengguna',
        'user.deleted' => 'Menghapus pengguna',
        'material.created' => 'Menambah materi',
        'material.updated' => 'Memperbarui materi',
        'material.deleted' => 'Menghapus materi',
        'quiz.created' => 'Menambah bank soal',
        'quiz.updated' => 'Memperbarui bank soal',
        'quiz.deleted' => 'Menghapus bank soal',
        'question.created' => 'Menambah soal',
        'question.updated' => 'Memperbarui soal',
        'question.deleted' => 'Menghapus soal',
        'password.changed' => 'Mengganti password',
        'session.revoked' => 'Mengakhiri sesi',
        'whatsapp.replied' => 'Membalas WhatsApp',
        'whatsapp.reply_blocked' => 'Balasan WhatsApp gagal dikirim',
        'whatsapp.takeover' => 'Mengambil alih percakapan WhatsApp',
        'whatsapp.mode' => 'Mengubah mode percakapan WhatsApp',
        'whatsapp.status' => 'Mengubah status percakapan WhatsApp',
        'ai.settings.updated' => 'Memperbarui pengaturan AI Assistant',
        'ai.knowledge.created' => 'Menambah pengetahuan AI',
        'ai.knowledge.updated' => 'Memperbarui pengetahuan AI',
        'ai.knowledge.deleted' => 'Menghapus pengetahuan AI',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return __(self::ACTION_LABELS[$this->action] ?? ucfirst(str_replace('.', ' ', $this->action)));
    }

    public static function record(
        string $action,
        string $description,
        ?Model $subject = null,
        ?int $userId = null,
    ): self {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
