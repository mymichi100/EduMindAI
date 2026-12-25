<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'google_id', 'password', 'avatar_path', 'role', 'status', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_USER = 'user';

    /**
     * Semua role yang boleh membuka Admin Panel.
     *
     * @var list<string>
     */
    public const ADMIN_ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_ADMIN,
    ];

    public const STATUS_ACTIVE = 'aktif';

    public const STATUS_INACTIVE = 'nonaktif';

    /**
     * @var array<string, string>
     */
    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_USER => 'Pengguna',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_ACTIVE => 'Aktif',
        self::STATUS_INACTIVE => 'Nonaktif',
    ];

    public function isAdmin(): bool
    {
        return in_array($this->role, self::ADMIN_ROLES, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function roleLabel(): string
    {
        return __(self::ROLES[$this->role] ?? ucfirst((string) $this->role));
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        // Versi unik per file agar browser tidak memakai gambar lama setelah foto diganti.
        return route('profile.avatar.show', $this).'?v='.substr(md5($this->avatar_path), 0, 12);
    }

    /**
     * @return HasOne<UserPreference, $this>
     */
    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class);
    }

    public function studySubjects(): HasMany
    {
        return $this->hasMany(StudySubject::class);
    }

    /**
     * @return HasMany<StudySchedule, $this>
     */
    public function studySchedules(): HasMany
    {
        return $this->hasMany(StudySchedule::class);
    }

    /**
     * @return HasMany<StudyTask, $this>
     */
    public function studyTasks(): HasMany
    {
        return $this->hasMany(StudyTask::class);
    }

    /**
     * @return HasMany<StudyGoal, $this>
     */
    public function studyGoals(): HasMany
    {
        return $this->hasMany(StudyGoal::class);
    }

    /**
     * @return HasMany<StudySession, $this>
     */
    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }

    /**
     * @return HasMany<StudyProgress, $this>
     */
    public function studyProgressEntries(): HasMany
    {
        return $this->hasMany(StudyProgress::class);
    }

    /**
     * @return HasMany<QuizAttempt, $this>
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * @return HasMany<AiSummary, $this>
     */
    public function aiSummaries(): HasMany
    {
        return $this->hasMany(AiSummary::class);
    }

    /**
     * @return HasMany<StudyMaterial, $this>
     */
    public function studyMaterials(): HasMany
    {
        return $this->hasMany(StudyMaterial::class);
    }

    /**
     * @return HasMany<MaterialProgress, $this>
     */
    public function materialProgress(): HasMany
    {
        return $this->hasMany(MaterialProgress::class);
    }

    /**
     * @return HasMany<UserNotification, $this>
     */
    public function appNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    /**
     * @return HasMany<MaterialFavorite, $this>
     */
    public function materialFavorites(): HasMany
    {
        return $this->hasMany(MaterialFavorite::class);
    }

    /**
     * @return HasMany<MaterialSummary, $this>
     */
    public function materialSummaries(): HasMany
    {
        return $this->hasMany(MaterialSummary::class);
    }

    /**
     * @return HasMany<MaterialTutorMessage, $this>
     */
    public function materialTutorMessages(): HasMany
    {
        return $this->hasMany(MaterialTutorMessage::class);
    }

    /**
     * @return HasMany<LibraryAttempt, $this>
     */
    public function libraryAttempts(): HasMany
    {
        return $this->hasMany(LibraryAttempt::class);
    }

    /**
     * Percakapan WhatsApp CS yang sedang ditangani admin ini.
     *
     * @return HasMany<WhatsappConversation, $this>
     */
    public function whatsappConversations(): HasMany
    {
        return $this->hasMany(WhatsappConversation::class, 'assigned_admin_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
