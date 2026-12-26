<?php

namespace App\Services;

use App\Models\AiSummary;
use App\Models\Conversation;
use App\Models\LibraryAttempt;
use App\Models\LibraryMaterial;
use App\Models\LibraryQuestion;
use App\Models\MaterialCategory;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\MaterialSummary;
use App\Models\MaterialTutorMessage;
use App\Models\Message;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\StudyGoal;
use App\Models\StudyMaterial;
use App\Models\StudyProgress;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudySubject;
use App\Models\StudyTask;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\MyMichiDummyCatalog;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Mengisi dan membersihkan data dummy khusus satu akun target (MyMichi).
 *
 * Isolasi:
 * - Semua baris memakai user_id akun target dan is_dummy = true.
 * - Pembersihan hanya menghapus baris is_dummy = true milik akun target.
 * - Data asli (is_dummy = false) dan akun lain tidak disentuh.
 * - Akun target tidak diubah (role, status, password, dan profil tetap).
 */
class TargetAccountDummyService
{
    public const TARGET_EMAIL = 'mymichi2007@gmail.com';

    /**
     * Tabel milik pengguna yang dibersihkan (anak ke induk).
     *
     * @var list<string>
     */
    private const USER_TABLES = [
        'user_notifications',
        'ai_summaries',
        'material_tutor_messages',
        'material_summaries',
        'material_favorites',
        'material_progress',
        'library_attempts',
        'study_materials',
        'study_tasks',
        'study_goals',
        'study_schedules',
        'study_sessions',
        'study_progress',
        'study_subjects',
    ];

    /**
     * @return array<string, int>
     */
    public function seed(): array
    {
        $this->ensureAllowed();
        $user = $this->targetUser();

        return Model::unguarded(fn (): array => DB::transaction(function () use ($user): array {
            $this->deleteDummyFor($user);
            $this->createFor($user);

            return $this->countDummyFor($user);
        }));
    }

    /**
     * @return array<string, int>
     */
    public function clear(): array
    {
        $this->ensureAllowed();
        $user = $this->targetUser();

        return Model::unguarded(fn (): array => DB::transaction(function () use ($user): array {
            $deleted = $this->countDummyFor($user);
            $this->deleteDummyFor($user);

            return $deleted;
        }));
    }

    public function targetUser(): User
    {
        $user = User::query()->where('email', self::TARGET_EMAIL)->first();

        if ($user === null) {
            throw new RuntimeException('Akun target '.self::TARGET_EMAIL.' tidak ditemukan. Tidak ada data yang dibuat.');
        }

        if ($user->role !== User::ROLE_USER) {
            throw new RuntimeException('Akun target bukan role Pengguna. Data dummy dibatalkan demi keamanan.');
        }

        return $user;
    }

    private function ensureAllowed(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Data dummy tidak boleh dibuat atau dihapus di lingkungan production.');
        }
    }

    /**
     * @return array<string, int>
     */
    private function countDummyFor(User $user): array
    {
        $counts = [];

        foreach (self::USER_TABLES as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'is_dummy')) {
                continue;
            }

            $counts[$table] = (int) DB::table($table)
                ->where('user_id', $user->id)
                ->where('is_dummy', true)
                ->count();
        }

        $conversationIds = DB::table('conversations')
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->pluck('id')
            ->all();

        $counts['messages'] = $conversationIds === [] ? 0 : (int) DB::table('messages')
            ->where('is_dummy', true)
            ->whereIn('conversation_id', $conversationIds)
            ->count();

        $counts['conversations'] = (int) DB::table('conversations')
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->count();

        $attemptIds = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->pluck('id')
            ->all();

        $counts['quiz_answers'] = $attemptIds === [] ? 0 : (int) DB::table('quiz_answers')
            ->where('is_dummy', true)
            ->whereIn('quiz_attempt_id', $attemptIds)
            ->count();

        $counts['quiz_attempts'] = (int) DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->count();

        ksort($counts);

        return $counts;
    }

    private function deleteDummyFor(User $user): void
    {
        $conversationIds = DB::table('conversations')
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->pluck('id')
            ->all();

        if ($conversationIds !== []) {
            DB::table('messages')->where('is_dummy', true)->whereIn('conversation_id', $conversationIds)->delete();
        }

        DB::table('conversations')->where('user_id', $user->id)->where('is_dummy', true)->delete();

        $attemptIds = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->pluck('id')
            ->all();

        if ($attemptIds !== []) {
            DB::table('quiz_answers')->where('is_dummy', true)->whereIn('quiz_attempt_id', $attemptIds)->delete();
        }

        DB::table('quiz_attempts')->where('user_id', $user->id)->where('is_dummy', true)->delete();

        foreach (self::USER_TABLES as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'is_dummy')) {
                continue;
            }

            DB::table($table)->where('user_id', $user->id)->where('is_dummy', true)->delete();
        }
    }

    private function createFor(User $user): void
    {
        $now = now();
        $today = $now->copy()->startOfDay();

        $references = $this->createPlanner($user, $now, $today);
        $references += $this->createLibraryEngagement($user, $now, $today);
        $references += $this->createAiContent($user, $now);
        $references += $this->createQuizAttempts($user, $now, $today);
        $this->createNotifications($user, $now, $today, $references);
    }

    /**
     * Mengisi Study Planner, aktivitas, statistik, dan target belajar.
     *
     * @return array<string, mixed>
     */
    private function createPlanner(User $user, CarbonInterface $now, CarbonInterface $today): array
    {
        $subjects = collect();

        foreach (MyMichiDummyCatalog::subjects() as $definition) {
            $subjects->push(StudySubject::query()->create([
                'user_id' => $user->id,
                'name' => $definition['name'],
                'color' => $definition['color'],
                'created_at' => $now->copy()->subDays(30),
                'updated_at' => $now->copy()->subDays(30),
                'is_dummy' => true,
            ]));
        }

        $subjectByName = $subjects->keyBy('name');
        $subjectValues = $subjects->values();
        $subjectCount = max(1, $subjectValues->count());

        // Sesi fokus 30 hari terakhir, termasuk hari ini, agar grafik terisi.
        for ($daysAgo = 29; $daysAgo >= 0; $daysAgo--) {
            $date = $today->copy()->subDays($daysAgo);

            if (! in_array($daysAgo % 7, [0, 1, 3, 5, 6], true)) {
                continue;
            }

            $perDay = $daysAgo === 0 ? 2 : (($daysAgo % 3 === 0) ? 2 : 1);

            for ($index = 0; $index < $perDay; $index++) {
                $subject = $subjectValues[($daysAgo + $index) % $subjectCount];
                $start = $date->copy()->setTime($index === 0 ? 16 : 19, $index === 0 ? 10 : 30);
                $minutes = 30 + (($daysAgo * 7 + $index * 13) % 31);

                StudySession::query()->create([
                    'user_id' => $user->id,
                    'study_subject_id' => $subject->id,
                    'type' => StudySession::TYPE_FOCUS,
                    'duration_minutes' => $minutes,
                    'started_at' => $start,
                    'ended_at' => $start->copy()->addMinutes($minutes),
                    'notes' => 'Sesi fokus '.$subject->name.' — '.($minutes >= 45 ? 'latihan soal dan ringkasan materi.' : 'membaca ulang materi.'),
                    'created_at' => $start,
                    'updated_at' => $start->copy()->addMinutes($minutes),
                    'is_dummy' => true,
                ]);
            }
        }

        // Tugas belajar dengan status dan tanggal selesai yang selaras.
        foreach (MyMichiDummyCatalog::tasks() as $task) {
            $subject = $subjectByName->get($task['subject']);
            $completedAt = $task['done_days_ago'] !== null
                ? $today->copy()->subDays($task['done_days_ago'])->setTime(17, 0)
                : null;

            StudyTask::query()->create([
                'user_id' => $user->id,
                'study_subject_id' => $subject?->id,
                'title' => $task['title'],
                'description' => 'Tugas '.$task['subject'].' dari rencana belajar.',
                'assigned_date' => $today->copy()->subDays(10)->toDateString(),
                'due_date' => $task['due_offset'] === null
                    ? null
                    : $today->copy()->addDays($task['due_offset'])->toDateString(),
                'priority' => $task['priority'],
                'status' => $task['status'],
                'completed_at' => $completedAt,
                'created_at' => $today->copy()->subDays(10),
                'updated_at' => $completedAt ?? $today->copy()->subDays(1),
                'is_dummy' => true,
            ]);
        }

        // Jadwal belajar: riwayat, hari ini, dan hari mendatang.
        foreach (MyMichiDummyCatalog::schedules() as $schedule) {
            $subject = $subjectByName->get($schedule['subject']);

            StudySchedule::query()->create([
                'user_id' => $user->id,
                'study_subject_id' => $subject?->id,
                'title' => $schedule['title'],
                'description' => $schedule['description'],
                'study_date' => $today->copy()->addDays($schedule['offset'])->toDateString(),
                'start_time' => $schedule['start'],
                'end_time' => $schedule['end'],
                'created_at' => $today->copy()->subDays(10),
                'updated_at' => $today->copy()->subDays(10),
                'is_dummy' => true,
            ]);
        }

        // Progres harian per mapel dihitung dari sesi dan tugas yang dibuat.
        $sessions = StudySession::query()
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->where('type', StudySession::TYPE_FOCUS)
            ->get();

        $doneTasks = StudyTask::query()
            ->where('user_id', $user->id)
            ->where('is_dummy', true)
            ->where('status', StudyTask::STATUS_DONE)
            ->whereNotNull('completed_at')
            ->get();

        $groups = [];

        foreach ($sessions as $session) {
            $key = $session->started_at->toDateString().'|'.$session->study_subject_id;
            $groups[$key] ??= ['date' => $session->started_at->toDateString(), 'subject_id' => $session->study_subject_id, 'minutes' => 0, 'sessions' => 0, 'tasks' => 0];
            $groups[$key]['minutes'] += (int) $session->duration_minutes;
            $groups[$key]['sessions']++;
        }

        foreach ($doneTasks as $task) {
            if ($task->completed_at === null) {
                continue;
            }

            $key = $task->completed_at->toDateString().'|'.$task->study_subject_id;
            $groups[$key] ??= ['date' => $task->completed_at->toDateString(), 'subject_id' => $task->study_subject_id, 'minutes' => 0, 'sessions' => 0, 'tasks' => 0];
            $groups[$key]['tasks']++;
        }

        foreach ($groups as $group) {
            $date = Carbon::parse($group['date']);

            StudyProgress::query()->create([
                'user_id' => $user->id,
                'study_subject_id' => $group['subject_id'],
                'recorded_on' => $group['date'],
                'minutes_studied' => $group['minutes'],
                'tasks_completed' => $group['tasks'],
                'sessions_completed' => $group['sessions'],
                'created_at' => $date->copy()->setTime(21, 0),
                'updated_at' => $date->copy()->setTime(21, 0),
                'is_dummy' => true,
            ]);
        }

        // Target belajar; current_value dihitung ulang oleh StudyGoalProgress.
        foreach (MyMichiDummyCatalog::goals() as $goal) {
            $subject = $goal['subject'] !== null ? $subjectByName->get($goal['subject']) : null;

            [$startDate, $endDate] = match ($goal['period']) {
                StudyGoal::PERIOD_DAILY => [$today->copy(), $today->copy()],
                StudyGoal::PERIOD_MONTHLY => [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()],
                default => [$today->copy()->startOfWeek(), $today->copy()->endOfWeek()],
            };

            StudyGoal::query()->create([
                'user_id' => $user->id,
                'study_subject_id' => $subject?->id,
                'title' => $goal['title'],
                'description' => $goal['description'],
                'type' => $goal['type'],
                'period' => $goal['period'],
                'target_value' => $goal['target'],
                'current_value' => 0,
                'unit' => $goal['unit'],
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'created_at' => $today->copy()->subDays(20),
                'updated_at' => $now,
                'is_dummy' => true,
            ]);
        }

        app(StudyGoalProgress::class)->sync($user);

        return [];
    }

    /**
     * Progres materi perpustakaan, favorit, rangkuman, tutor, dan latihan bab.
     *
     * @return array<string, mixed>
     */
    private function createLibraryEngagement(User $user, CarbonInterface $now, CarbonInterface $today): array
    {
        $materials = LibraryMaterial::query()
            ->where('is_published', true)
            ->whereHas('chapter', fn ($query) => $query
                ->where('is_published', true)
                ->whereHas('subject', fn ($subject) => $subject->where('is_published', true)))
            ->with('chapter.subject')
            ->orderBy('id')
            ->get()
            ->values();

        if ($materials->isEmpty()) {
            return ['materials' => collect()];
        }

        $completedOffsets = [0 => 18, 2 => 14, 8 => 11, 10 => 8, 11 => 5, 12 => 2];
        $completed = collect();

        foreach ($completedOffsets as $index => $daysAgo) {
            $material = $materials[$index % $materials->count()];

            if ($completed->contains('id', $material->id)) {
                continue;
            }

            $completedAt = $today->copy()->subDays($daysAgo)->setTime(16, 30);

            MaterialProgress::query()->create([
                'user_id' => $user->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $material->id,
                'status' => MaterialProgress::STATUS_COMPLETED,
                'progress' => 100,
                'time_spent_seconds' => 480 + ($daysAgo * 25),
                'last_viewed_at' => $completedAt,
                'completed_at' => $completedAt,
                'created_at' => $completedAt->copy()->subMinutes(35),
                'updated_at' => $completedAt,
                'is_dummy' => true,
            ]);

            $completed->push($material);
        }

        $inProgressOffsets = [3 => 3, 9 => 1, 13 => 0];
        $inProgress = collect();

        foreach ($inProgressOffsets as $index => $daysAgo) {
            $material = $materials[$index % $materials->count()];

            if ($completed->contains('id', $material->id) || $inProgress->contains('id', $material->id)) {
                continue;
            }

            $lastViewedAt = $daysAgo === 0
                ? $now->copy()->subHours(5)
                : $today->copy()->subDays($daysAgo)->setTime(20, 15);

            MaterialProgress::query()->create([
                'user_id' => $user->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $material->id,
                'status' => MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => [65, 40, 25][$inProgress->count() % 3],
                'time_spent_seconds' => 180 + ($inProgress->count() * 90),
                'last_viewed_at' => $lastViewedAt,
                'completed_at' => null,
                'created_at' => $lastViewedAt->copy()->subMinutes(20),
                'updated_at' => $lastViewedAt,
                'is_dummy' => true,
            ]);

            $inProgress->push($material);
        }

        foreach ([0, 2, 10] as $index) {
            $material = $materials[$index % $materials->count()];
            $createdAt = $today->copy()->subDays(6 + $index % 4)->setTime(21, 0);

            $exists = MaterialFavorite::query()
                ->where('user_id', $user->id)
                ->where('material_type', LibraryProgressService::TYPE)
                ->where('material_id', $material->id)
                ->where('is_dummy', true)
                ->exists();

            if ($exists) {
                continue;
            }

            MaterialFavorite::query()->create([
                'user_id' => $user->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $material->id,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'is_dummy' => true,
            ]);
        }

        // Rangkuman materi dan riwayat tanya AI Tutor pada materi yang dipelajari.
        foreach ($completed->take(2) as $offset => $material) {
            $at = ($material->completed_at ?? $today->copy()->subDays(3))->copy()->addHour();

            MaterialSummary::query()->create([
                'user_id' => $user->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $material->id,
                'content' => 'Rangkuman singkat '.$material->title.': '.($material->summaryText() ?: $material->description),
                'created_at' => $at,
                'updated_at' => $at,
                'is_dummy' => true,
            ]);

            MaterialTutorMessage::query()->create([
                'user_id' => $user->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $material->id,
                'role' => 'user',
                'content' => 'Bagaimana cara memahami inti materi '.$material->title.' dengan cepat?',
                'created_at' => $at->copy()->addMinutes(10),
                'updated_at' => $at->copy()->addMinutes(10),
                'is_dummy' => true,
            ]);

            MaterialTutorMessage::query()->create([
                'user_id' => $user->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $material->id,
                'role' => 'assistant',
                'content' => 'Mulai dari ringkasan materi, pelajari istilah penting dan contoh soalnya, lalu kerjakan latihan bab agar pemahamanmu teruji.',
                'created_at' => $at->copy()->addMinutes(11),
                'updated_at' => $at->copy()->addMinutes(11),
                'is_dummy' => true,
            ]);
        }

        // Latihan bab untuk bab yang materinya sudah dipelajari.
        $attempts = [];
        $usedChapters = [];
        $ratios = [0.8, 0.8, 0.9, 0.7, 0.8];

        foreach ($completed as $index => $material) {
            $chapter = $material->chapter;

            if ($chapter === null || in_array($chapter->id, $usedChapters, true)) {
                continue;
            }

            $questions = LibraryQuestion::query()
                ->where('library_chapter_id', $chapter->id)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->values();

            if ($questions->isEmpty()) {
                continue;
            }

            $built = $this->buildLibraryAttempt($questions, $ratios[$index % count($ratios)]);
            $startedAt = ($material->completed_at ?? $today->copy()->subDays(3))->copy()->addDay()->setTime(16, 20);
            $duration = 240 + ($index * 55);
            $completedAt = $startedAt->copy()->addSeconds($duration);

            LibraryAttempt::query()->create([
                'user_id' => $user->id,
                'library_chapter_id' => $chapter->id,
                'status' => LibraryAttempt::STATUS_COMPLETED,
                'question_count' => $questions->count(),
                'correct_count' => $built['correct_count'],
                'score' => $built['score'],
                'question_ids' => $questions->pluck('id')->all(),
                'responses' => $built['responses'],
                'details' => $built['details'],
                'started_at' => $startedAt,
                'completed_at' => $completedAt,
                'duration_seconds' => $duration,
                'created_at' => $completedAt,
                'updated_at' => $completedAt,
                'is_dummy' => true,
            ]);

            $usedChapters[] = $chapter->id;
            $attempts[] = ['chapter' => $chapter, 'score' => $built['score'], 'at' => $completedAt];

            if (count($attempts) >= 5) {
                break;
            }
        }

        // Satu latihan yang masih berjalan pada bab dari materi yang sedang dipelajari.
        $activeMaterial = $inProgress->first();

        if ($activeMaterial !== null && $activeMaterial->chapter !== null) {
            $questions = LibraryQuestion::query()
                ->where('library_chapter_id', $activeMaterial->chapter->id)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->values();

            if ($questions->isNotEmpty() && ! in_array($activeMaterial->chapter->id, $usedChapters, true)) {
                $startedAt = $now->copy()->subMinutes(25);

                LibraryAttempt::query()->create([
                    'user_id' => $user->id,
                    'library_chapter_id' => $activeMaterial->chapter->id,
                    'status' => LibraryAttempt::STATUS_IN_PROGRESS,
                    'question_count' => $questions->count(),
                    'correct_count' => 0,
                    'score' => 0,
                    'question_ids' => $questions->pluck('id')->all(),
                    'responses' => null,
                    'details' => null,
                    'started_at' => $startedAt,
                    'completed_at' => null,
                    'duration_seconds' => null,
                    'created_at' => $startedAt,
                    'updated_at' => $startedAt,
                    'is_dummy' => true,
                ]);
            }
        }

        return [
            'completed_materials' => $completed,
            'library_attempts' => $attempts,
        ];
    }

    /**
     * @param  Collection<int, LibraryQuestion>  $questions
     * @return array{correct_count: int, score: int, responses: array<string, string>, details: list<array<string, mixed>>}
     */
    private function buildLibraryAttempt(Collection $questions, float $ratio): array
    {
        $total = $questions->count();
        $correctTarget = max(1, (int) round($total * $ratio));
        $details = [];
        $responses = [];
        $correct = 0;

        foreach ($questions as $index => $question) {
            $isCorrect = $index < $correctTarget;
            $options = $question->optionsList();

            if ($question->type === LibraryQuestion::TYPE_MULTIPLE_CHOICE) {
                $correctIndex = $question->correctIndex() ?? 0;
                $chosen = $isCorrect ? $correctIndex : (($correctIndex + 1) % max(1, count($options)));
                $given = chr(65 + $chosen);
            } elseif ($question->type === LibraryQuestion::TYPE_TRUE_FALSE) {
                $given = $isCorrect
                    ? (string) $question->correct_answer
                    : ((string) $question->correct_answer === 'Benar' ? 'Salah' : 'Benar');
            } elseif ($question->type === LibraryQuestion::TYPE_SHORT_ANSWER) {
                $alternatives = $question->shortAnswerOptions();
                $given = $isCorrect ? ($alternatives[0] ?? 'jawaban benar') : 'jawaban kurang tepat';
            } else {
                $given = $isCorrect
                    ? 'Jawaban sudah sesuai konsep materi dan dijelaskan dengan lengkap.'
                    : 'Jawaban belum lengkap.';
            }

            if ($isCorrect) {
                $correct++;
            }

            $responses[(string) $question->id] = $given;
            $details[] = [
                'question_id' => $question->id,
                'type' => $question->type,
                'question' => $question->question,
                'options' => $options,
                'given' => $given,
                'correct_answer' => $question->correct_answer,
                'explanation' => $question->explanation,
                'is_correct' => $isCorrect,
                'is_open' => $question->isOpenAnswer(),
            ];
        }

        return [
            'correct_count' => $correct,
            'score' => $total > 0 ? (int) round($correct / $total * 100) : 0,
            'responses' => $responses,
            'details' => $details,
        ];
    }

    /**
     * Materi AI, rangkuman AI, dan percakapan AI Assistant milik pengguna.
     *
     * @return array<string, mixed>
     */
    private function createAiContent(User $user, CarbonInterface $now): array
    {
        $createdMaterials = collect();

        foreach (MyMichiDummyCatalog::studyMaterials() as $definition) {
            $category = MaterialCategory::query()->where('name', $definition['category'])->first();
            $createdAt = $now->copy()->subDays($definition['days_ago'])->setTime(20, 0);

            $material = StudyMaterial::query()->create([
                'user_id' => $user->id,
                'material_category_id' => $category?->id,
                'title' => $definition['title'],
                'topic' => $definition['topic'],
                'description' => $definition['description'],
                'grade_level' => $definition['grade_level'],
                'class_level' => $definition['class_level'],
                'depth' => $definition['depth'],
                'content' => $definition['content'],
                'status' => 'siap',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'is_dummy' => true,
            ]);

            $createdMaterials->push($material);
        }

        if ($createdMaterials->isNotEmpty()) {
            $first = $createdMaterials[0];
            $completedAt = $now->copy()->subDays(6)->setTime(19, 45);

            MaterialProgress::query()->create([
                'user_id' => $user->id,
                'material_type' => 'ai',
                'material_id' => $first->id,
                'status' => MaterialProgress::STATUS_COMPLETED,
                'progress' => 100,
                'time_spent_seconds' => 620,
                'last_viewed_at' => $completedAt,
                'completed_at' => $completedAt,
                'created_at' => $completedAt->copy()->subMinutes(30),
                'updated_at' => $completedAt,
                'is_dummy' => true,
            ]);

            MaterialFavorite::query()->create([
                'user_id' => $user->id,
                'material_type' => 'ai',
                'material_id' => $first->id,
                'created_at' => $completedAt,
                'updated_at' => $completedAt,
                'is_dummy' => true,
            ]);
        }

        if ($createdMaterials->count() > 1) {
            $second = $createdMaterials[1];
            $lastViewedAt = $now->copy()->subDay()->setTime(20, 10);

            MaterialProgress::query()->create([
                'user_id' => $user->id,
                'material_type' => 'ai',
                'material_id' => $second->id,
                'status' => MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => 45,
                'time_spent_seconds' => 240,
                'last_viewed_at' => $lastViewedAt,
                'completed_at' => null,
                'created_at' => $lastViewedAt->copy()->subMinutes(15),
                'updated_at' => $lastViewedAt,
                'is_dummy' => true,
            ]);
        }

        $summaries = [];

        foreach (MyMichiDummyCatalog::aiSummaries() as $definition) {
            $createdAt = $now->copy()->subDays($definition['days_ago'])->setTime(20, 30);

            $summaries[] = AiSummary::query()->create([
                'user_id' => $user->id,
                'title' => $definition['title'],
                'subject' => $definition['subject'],
                'summary_length' => $definition['length'],
                'source_type' => AiSummary::SOURCE_TEXT,
                'source_text' => $definition['source_text'],
                'source_file_name' => null,
                'source_file_size' => null,
                'summary' => $definition['summary'],
                'key_points' => $definition['key_points'],
                'concepts' => $definition['concepts'],
                'terms' => $definition['terms'],
                'conclusion' => $definition['conclusion'],
                'model' => config('services.gemini.model'),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'is_dummy' => true,
            ]);
        }

        foreach (MyMichiDummyCatalog::conversations() as $definition) {
            $startedAt = $now->copy()->subDays($definition['days_ago'])->setTime($definition['hour'], 15);
            $conversation = Conversation::query()->create([
                'user_id' => $user->id,
                'title' => $definition['title'],
                'escalated_at' => null,
                'escalation_reason' => null,
                'created_at' => $startedAt,
                'updated_at' => $startedAt,
                'is_dummy' => true,
            ]);

            $messageAt = $startedAt->copy();

            foreach ($definition['messages'] as $message) {
                Message::query()->create([
                    'conversation_id' => $conversation->id,
                    'role' => $message['role'],
                    'content' => $message['content'],
                    'created_at' => $messageAt,
                    'updated_at' => $messageAt,
                    'is_dummy' => true,
                ]);
                $messageAt = $messageAt->copy()->addMinutes($message['role'] === 'assistant' ? 1 : 2);
            }

            $conversation->forceFill(['updated_at' => $messageAt])->saveQuietly();
        }

        return [
            'ai_summaries' => $summaries,
            'ai_materials' => $createdMaterials,
        ];
    }

    /**
     * Riwayat Latihan Soal beserta jawaban yang dinilai dari bank soal asli.
     *
     * @return array<string, mixed>
     */
    private function createQuizAttempts(User $user, CarbonInterface $now, CarbonInterface $today): array
    {
        $quizzes = Quiz::query()
            ->where('is_active', true)
            ->with(['questions' => fn ($query) => $query->where('type', Question::TYPE_MULTIPLE_CHOICE)->with('options')])
            ->get()
            ->filter(fn (Quiz $quiz): bool => $quiz->questions->filter(
                fn (Question $question): bool => $question->options->count() >= 2
            )->count() >= 5)
            ->values();

        $attempts = [];
        $dayOffsets = [13, 9, 5, 1];
        $correctTargets = [4, 3, 4, 3];

        foreach ($quizzes->take(4)->values() as $index => $quiz) {
            $questions = $quiz->questions
                ->filter(fn (Question $question): bool => $question->options->count() >= 2)
                ->take(5)
                ->values();

            if ($questions->isEmpty()) {
                continue;
            }

            $total = $questions->count();
            $target = min($total, $correctTargets[$index % count($correctTargets)]);
            $startedAt = $today->copy()->subDays($dayOffsets[$index % count($dayOffsets)])->setTime(15, 30);
            $duration = 240 + ($index * 45);
            $completedAt = $startedAt->copy()->addSeconds($duration);

            $correct = 0;
            $wrong = 0;
            $unanswered = 0;
            $selectedOptions = [];

            foreach ($questions as $position => $question) {
                $isCorrect = $position < $target;
                $option = $isCorrect
                    ? $question->options->firstWhere('is_correct', true)
                    : $question->options->firstWhere('is_correct', false);

                if ($option === null) {
                    $unanswered++;
                    $selectedOptions[] = null;

                    continue;
                }

                if ($isCorrect) {
                    $correct++;
                } else {
                    $wrong++;
                }

                $selectedOptions[] = $option;
            }

            $attempt = QuizAttempt::query()->create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'status' => QuizAttempt::STATUS_COMPLETED,
                'question_count' => $total,
                'correct_count' => $correct,
                'wrong_count' => $wrong,
                'unanswered_count' => $unanswered,
                'score' => (int) round($correct / $total * 100),
                'duration_seconds' => $duration,
                'time_limit_seconds' => null,
                'started_at' => $startedAt,
                'completed_at' => $completedAt,
                'created_at' => $startedAt,
                'updated_at' => $completedAt,
                'is_dummy' => true,
            ]);

            foreach ($questions as $position => $question) {
                $option = $selectedOptions[$position] ?? null;

                QuizAnswer::query()->create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'question_option_id' => $option?->id,
                    'position' => $position,
                    'marked_for_review' => false,
                    'is_correct' => $option === null ? null : (bool) $option->is_correct,
                    'created_at' => $completedAt,
                    'updated_at' => $completedAt,
                    'is_dummy' => true,
                ]);
            }

            $attempts[] = [
                'attempt' => $attempt,
                'quiz' => $quiz,
                'score' => (int) $attempt->score,
                'at' => $completedAt,
            ];
        }

        return ['quiz_attempts' => $attempts];
    }

    /**
     * Notifikasi dalam aplikasi yang sesuai dengan aktivitas yang dibuat.
     *
     * @param  array<string, mixed>  $references
     */
    private function createNotifications(User $user, CarbonInterface $now, CarbonInterface $today, array $references): void
    {
        $completedMaterials = collect($references['completed_materials'] ?? [])->values();
        $libraryAttempts = collect($references['library_attempts'] ?? [])->values();
        $quizAttempts = collect($references['quiz_attempts'] ?? [])->values();
        $summaries = collect($references['ai_summaries'] ?? [])->values();

        $items = [];

        $items[] = [
            'type' => UserNotification::TYPE_INFO,
            'title' => 'Selamat datang di EduMindAI',
            'message' => 'Akun MyMichi siap dipakai. Mulai belajar dari materi yang tersedia dan pantau progres belajarmu.',
            'url' => route('library.index', [], false),
            'created_at' => $today->copy()->subDays(20)->setTime(9, 0),
            'read_at' => $today->copy()->subDays(20)->setTime(9, 5),
        ];

        $items[] = [
            'type' => UserNotification::TYPE_SCHEDULE,
            'title' => 'Jadwal belajar hari ini',
            'message' => 'Ada 2 jadwal belajar hari ini: Matematika pukul 16.00 dan IPA pukul 19.00. Semangat!',
            'url' => route('study-planner', ['tab' => 'jadwal'], false),
            'created_at' => $today->copy()->setTime(8, 0),
            'read_at' => null,
        ];

        if ($completedMaterials->isNotEmpty()) {
            $material = $completedMaterials->first();
            $at = ($material->completed_at ?? $today->copy()->subDays(2))->copy()->addMinutes(5);

            $items[] = [
                'type' => UserNotification::TYPE_MATERIAL,
                'title' => 'Materi selesai dipelajari',
                'message' => 'Kamu menyelesaikan materi "'.$material->title.'". Progres belajarmu sudah tersimpan.',
                'url' => route('library.material', $material, false),
                'created_at' => $at,
                'read_at' => $at->copy()->addMinutes(3),
            ];
        }

        if ($libraryAttempts->isNotEmpty()) {
            $best = collect($libraryAttempts)->sortByDesc('score')->first();
            $at = $best['at']->copy()->addMinutes(5);

            $items[] = [
                'type' => UserNotification::TYPE_QUIZ,
                'title' => 'Latihan bab selesai',
                'message' => 'Skor kamu '.$best['score'].' untuk bab "'.$best['chapter']->title.'". Pelajari pembahasannya agar makin kuat.',
                'url' => route('library.history', [], false),
                'created_at' => $at,
                'read_at' => null,
            ];
        }

        if ($quizAttempts->isNotEmpty()) {
            $last = $quizAttempts->last();
            $at = $last['at']->copy()->addMinutes(5);

            $items[] = [
                'type' => UserNotification::TYPE_QUIZ,
                'title' => 'Latihan soal selesai',
                'message' => 'Skor kamu '.$last['score'].' pada latihan "'.$last['quiz']->title.'".',
                'url' => route('quiz.attempt.result', $last['attempt'], false),
                'created_at' => $at,
                'read_at' => null,
            ];
        }

        if ($summaries->isNotEmpty()) {
            $summary = $summaries[count($summaries) - 1];
            $at = $summary->created_at->copy()->addMinutes(5);

            $items[] = [
                'type' => UserNotification::TYPE_INFO,
                'title' => 'Rangkuman AI tersimpan',
                'message' => 'Rangkuman "'.$summary->title.'" sudah selesai dan tersimpan di menu Rangkuman.',
                'url' => route('summaries.show', $summary, false),
                'created_at' => $at,
                'read_at' => $at->copy()->addMinutes(2),
            ];
        }

        $items[] = [
            'type' => UserNotification::TYPE_REMINDER,
            'title' => 'Target belajar pekan ini',
            'message' => 'Cek progres target belajarmu di Study Planner. Selesaikan tugas yang masih menunggu, ya.',
            'url' => route('study-planner', ['tab' => 'target'], false),
            'created_at' => $today->copy()->subDay()->setTime(18, 0),
            'read_at' => $today->copy()->subDay()->setTime(18, 10),
        ];

        foreach ($items as $item) {
            UserNotification::query()->create([
                'user_id' => $user->id,
                'type' => $item['type'],
                'title' => $item['title'],
                'message' => $item['message'],
                'url' => $item['url'],
                'read_at' => $item['read_at'],
                'created_at' => $item['created_at'],
                'updated_at' => $item['read_at'] ?? $item['created_at'],
                'is_dummy' => true,
            ]);
        }
    }
}
