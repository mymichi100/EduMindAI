<?php

namespace App\Support;

use App\Models\User;

/**
 * Resolves a free-text subject name into the user's subject records.
 */
class StudySubjectResolver
{
    /**
     * @var array<int, string>
     */
    private const COLORS = ['brand', 'sky', 'emerald', 'amber', 'rose'];

    /**
     * Find or create the subject, returning its id (or null for an empty name).
     */
    public static function resolve(User $user, ?string $name): ?int
    {
        $name = trim((string) $name);

        if ($name === '') {
            return null;
        }

        $subject = $user->studySubjects()->firstOrCreate(
            ['name' => $name],
            ['color' => self::COLORS[$user->studySubjects()->count() % count(self::COLORS)]],
        );

        return $subject->id;
    }
}
