<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AiKnowledgeCategory;
use App\Models\AiKnowledgeEntry;
use App\Models\AiKnowledgeSearch;
use App\Models\AiSummary;
use App\Models\Conversation;
use App\Models\LearningMaterial;
use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibraryQuestion;
use App\Models\LibrarySubject;
use App\Models\LoginAttempt;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\MaterialSummary;
use App\Models\MaterialTutorMessage;
use App\Models\Message;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\QuizSubject;
use App\Models\QuizTopic;
use App\Models\StudyGoal;
use App\Models\StudyProgress;
use App\Models\StudySchedule;
use App\Models\StudySession;
use App\Models\StudySubject;
use App\Models\StudyTask;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\WhatsappContact;
use App\Models\WhatsappConversation;
use App\Models\WhatsappMessage;
use App\Support\DummyDataCatalog;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Pembuat dan pembersih data dummy pengujian Admin Panel EduMindAI.
 *
 * Semua baris diberi penanda is_dummy = true. Data asli (is_dummy = false)
 * tidak pernah diubah atau dihapus. Seeder bersifat idempoten: data dummy
 * lama dibersihkan lalu dibuat ulang secara deterministik tanpa duplikasi.
 */
class DummyDataService
{
    public const EMAIL_DOMAIN = 'dummy.edumindai.test';

    /**
     * Tabel dengan kolom is_dummy, diurutkan dari anak ke induk agar aman
     * dibersihkan tanpa melanggar foreign key.
     *
     * @return list<string>
     */
    private function markedTables(): array
    {
        return [
            'user_notifications',
            'whatsapp_messages',
            'whatsapp_conversations',
            'whatsapp_contacts',
            'messages',
            'conversations',
            'ai_summaries',
            'ai_knowledge_searches',
            'ai_knowledge_entries',
            'ai_knowledge_categories',
            'material_tutor_messages',
            'material_summaries',
            'material_favorites',
            'material_progress',
            'library_attempts',
            'library_questions',
            'library_materials',
            'library_chapters',
            'library_subjects',
            'study_materials',
            'study_tasks',
            'study_goals',
            'study_schedules',
            'study_sessions',
            'study_progress',
            'study_subjects',
            'question_options',
            'quiz_answers',
            'quiz_attempts',
            'questions',
            'quizzes',
            'quiz_topics',
            'quiz_subjects',
            'learning_materials',
            'login_attempts',
            'activity_logs',
            'users',
        ];
    }

    /**
     * @return array<string, int>
     */
    public function seed(): array
    {
        $this->ensureAllowed();

        return Model::unguarded(fn (): array => DB::transaction(function (): array {
            $this->assertNoRealDataConflict();
            $this->deleteDummyRows();

            return $this->createDummyData();
        }));
    }

    /**
     * @return array<string, int> jumlah baris dummy yang dihapus per tabel
     */
    public function clear(): array
    {
        $this->ensureAllowed();

        return DB::transaction(fn (): array => $this->deleteDummyRows());
    }

    private function ensureAllowed(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Data dummy tidak boleh dibuat atau dihapus di lingkungan production.');
        }
    }

    private function assertNoRealDataConflict(): void
    {
        $conflict = User::query()
            ->where('is_dummy', false)
            ->where('email', 'like', '%@'.self::EMAIL_DOMAIN)
            ->exists();

        if ($conflict) {
            throw new RuntimeException(
                'Domain email '.self::EMAIL_DOMAIN.' sudah dipakai data non-dummy. '
                .'Gunakan domain dummy lain atau bersihkan data tersebut lebih dulu.'
            );
        }
    }

    /**
     * Bila admin menambahkan data asli ke dalam kategori/bab/bank soal dummy,
     * wadah tersebut diadopsi menjadi data asli (is_dummy = false) agar
     * pembersihan dummy tidak menghapus data asli lewat cascade foreign key.
     */
    private function adoptDummyContainersUsedByRealData(): void
    {
        if (DB::getSchemaBuilder()->hasTable('library_chapters') && DB::getSchemaBuilder()->hasTable('library_materials')) {
            $dummyChapterIds = DB::table('library_chapters')->where('is_dummy', true)->pluck('id')->all();

            if ($dummyChapterIds !== []) {
                $protectedChapterIds = DB::table('library_materials')
                    ->where('is_dummy', false)
                    ->whereIn('library_chapter_id', $dummyChapterIds)
                    ->distinct()
                    ->pluck('library_chapter_id')
                    ->all();

                if ($protectedChapterIds !== []) {
                    DB::table('library_chapters')->whereIn('id', $protectedChapterIds)->update(['is_dummy' => false]);
                }
            }

            $dummySubjectIds = DB::table('library_subjects')->where('is_dummy', true)->pluck('id')->all();

            if ($dummySubjectIds !== []) {
                $protectedSubjectIds = DB::table('library_chapters')
                    ->where('is_dummy', false)
                    ->whereIn('library_subject_id', $dummySubjectIds)
                    ->distinct()
                    ->pluck('library_subject_id')
                    ->all();

                if ($protectedSubjectIds !== []) {
                    DB::table('library_subjects')->whereIn('id', $protectedSubjectIds)->update(['is_dummy' => false]);
                }
            }
        }

        if (DB::getSchemaBuilder()->hasTable('quiz_subjects') && DB::getSchemaBuilder()->hasTable('questions')) {
            $dummyQuizIds = DB::table('quizzes')->where('is_dummy', true)->pluck('id')->all();

            if ($dummyQuizIds !== []) {
                $protectedQuizIds = DB::table('questions')
                    ->where('is_dummy', false)
                    ->whereIn('quiz_id', $dummyQuizIds)
                    ->distinct()
                    ->pluck('quiz_id')
                    ->all();

                if ($protectedQuizIds !== []) {
                    DB::table('quizzes')->whereIn('id', $protectedQuizIds)->update(['is_dummy' => false]);
                }
            }

            $dummyTopicIds = DB::table('quiz_topics')->where('is_dummy', true)->pluck('id')->all();

            if ($dummyTopicIds !== []) {
                $protectedTopicIds = DB::table('quizzes')
                    ->where('is_dummy', false)
                    ->whereIn('quiz_topic_id', $dummyTopicIds)
                    ->distinct()
                    ->pluck('quiz_topic_id')
                    ->all();

                if ($protectedTopicIds !== []) {
                    DB::table('quiz_topics')->whereIn('id', $protectedTopicIds)->update(['is_dummy' => false]);
                }
            }

            $dummySubjectIds = DB::table('quiz_subjects')->where('is_dummy', true)->pluck('id')->all();

            if ($dummySubjectIds !== []) {
                $protectedSubjectIds = DB::table('quiz_topics')
                    ->where('is_dummy', false)
                    ->whereIn('quiz_subject_id', $dummySubjectIds)
                    ->distinct()
                    ->pluck('quiz_subject_id')
                    ->all();

                if ($protectedSubjectIds !== []) {
                    DB::table('quiz_subjects')->whereIn('id', $protectedSubjectIds)->update(['is_dummy' => false]);
                }
            }
        }
    }

    /**
     * @return array<string, int>
     */
    private function deleteDummyRows(): array
    {
        $deleted = [];

        $this->adoptDummyContainersUsedByRealData();

        foreach ($this->markedTables() as $tableName) {
            if (! DB::getSchemaBuilder()->hasTable($tableName) || ! DB::getSchemaBuilder()->hasColumn($tableName, 'is_dummy')) {
                continue;
            }

            $count = DB::table($tableName)->where('is_dummy', true)->count();

            if ($count > 0) {
                DB::table($tableName)->where('is_dummy', true)->delete();
            }

            $deleted[$tableName] = $count;
        }

        return $deleted;
    }

    /**
     * @return array<string, int>
     */
    private function createDummyData(): array
    {
        $now = now();
        $counts = [];

        $admins = $this->createAdminUsers($now);
        /** @var User $admin */
        $admin = $admins['admin'];
        /** @var User $superAdmin */
        $superAdmin = $admins['super_admin'];

        $students = $this->createStudentUsers($now);
        $counts['admin_dummy'] = 3;
        $counts['siswa_dummy'] = $students->count();

        $libraryCounts = [];
        $library = $this->createLibraryContent($now, $libraryCounts);
        $counts += $libraryCounts;

        $counts += $this->createMaterialEngagement($now, $students, $library['published_materials']);
        $counts += $this->createLibraryAttempts($now, $students, $library['chapters'], $library['questions']);
        $counts += $this->createStudyPlannerData($now, $students);
        $counts += $this->createQuizAttempts($now, $students, $admin);
        $counts += $this->createLegacyLearningMaterials($now, $admin, $library['catalog']);
        $counts += $this->createAiContent($now, $students, $superAdmin, $library['published_materials'], $library['catalog']);
        $counts += $this->createWhatsappData($now, $students, $admin);
        $counts += $this->createSecurityAndActivityLogs($now, $students, $admin, $superAdmin);
        $counts += $this->createNotifications($now, $students, $admin, $superAdmin, $library['published_materials']);

        $totalRows = 0;
        foreach ($this->markedTables() as $tableName) {
            if (DB::getSchemaBuilder()->hasTable($tableName) && DB::getSchemaBuilder()->hasColumn($tableName, 'is_dummy')) {
                $totalRows += DB::table($tableName)->where('is_dummy', true)->count();
            }
        }

        $counts['total_baris_dummy'] = $totalRows;

        return $counts;
    }

    /**
     * @return array{admin: User, super_admin: User}
     */
    private function createAdminUsers(CarbonInterface $now): array
    {
        $admin = User::query()->create([
            'name' => 'Admin Dummy Satu',
            'email' => 'dummy.admin1@'.self::EMAIL_DOMAIN,
            'password' => Hash::make(Str::password(40)),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => $now->copy()->subDays(90),
            'last_login_at' => $now->copy()->subHours(2),
            'created_at' => $now->copy()->subDays(90),
            'updated_at' => $now->copy()->subHours(2),
            'is_dummy' => true,
        ]);

        User::query()->create([
            'name' => 'Admin Dummy Dua',
            'email' => 'dummy.admin2@'.self::EMAIL_DOMAIN,
            'password' => Hash::make(Str::password(40)),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_INACTIVE,
            'email_verified_at' => $now->copy()->subDays(70),
            'last_login_at' => $now->copy()->subDays(20),
            'created_at' => $now->copy()->subDays(70),
            'updated_at' => $now->copy()->subDays(20),
            'is_dummy' => true,
        ]);

        $superAdmin = User::query()->create([
            'name' => 'Super Admin Dummy',
            'email' => 'dummy.superadmin@'.self::EMAIL_DOMAIN,
            'password' => Hash::make(Str::password(40)),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => $now->copy()->subDays(60),
            'last_login_at' => $now->copy()->subHour(),
            'created_at' => $now->copy()->subDays(60),
            'updated_at' => $now->copy()->subHour(),
            'is_dummy' => true,
        ]);

        return ['admin' => $admin, 'super_admin' => $superAdmin];
    }

    /**
     * Notifikasi dalam aplikasi (lonceng navbar) untuk data dummy.
     *
     * @return array<string, int>
     */
    private function createNotifications(
        CarbonInterface $now,
        EloquentCollection $students,
        User $admin,
        User $superAdmin,
        Collection $publishedMaterials,
    ): array {
        $materials = collect($publishedMaterials)->values();
        $count = 0;

        foreach ($students as $index => $student) {
            $material = $materials->isNotEmpty() ? $materials[$index % $materials->count()] : null;
            $materialTitle = $material !== null ? Str::limit($material->title, 70) : 'Matematika Dasar';
            $materialUrl = $material !== null ? route('library.material', $material, false) : route('library.index', [], false);

            UserNotification::query()->create([
                'user_id' => $student->id,
                'type' => UserNotification::TYPE_INFO,
                'title' => 'Selamat datang di EduMindAI',
                'message' => 'Akun kamu siap dipakai. Mulai belajar dari materi yang tersedia dan pantau progres belajarmu.',
                'url' => route('library.index', [], false),
                'read_at' => $now->copy()->subDays(9),
                'is_dummy' => true,
                'created_at' => $now->copy()->subDays(10),
                'updated_at' => $now->copy()->subDays(9),
            ]);
            $count++;

            UserNotification::query()->create([
                'user_id' => $student->id,
                'type' => UserNotification::TYPE_MATERIAL,
                'title' => 'Materi belajar tersedia',
                'message' => 'Materi "'.$materialTitle.'" sudah dapat dipelajari. Lanjutkan belajar dari halaman Materi Belajar.',
                'url' => $materialUrl,
                'read_at' => $index % 2 === 0 ? null : $now->copy()->subDays(2),
                'is_dummy' => true,
                'created_at' => $now->copy()->subDays(3),
                'updated_at' => $index % 2 === 0 ? $now->copy()->subDays(3) : $now->copy()->subDays(2),
            ]);
            $count++;

            $score = 60 + (($index * 7) % 40);

            UserNotification::query()->create([
                'user_id' => $student->id,
                'type' => UserNotification::TYPE_QUIZ,
                'title' => 'Latihan bab selesai',
                'message' => 'Skor kamu '.$score.' untuk latihan bab terakhir. Pelajari pembahasan agar pemahamanmu makin kuat.',
                'url' => route('library.history', [], false),
                'read_at' => null,
                'is_dummy' => true,
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subDay(),
            ]);
            $count++;
        }

        $draftCount = LibraryMaterial::query()->where('is_dummy', true)->where('is_published', false)->count();

        foreach ([$admin, $superAdmin] as $adminIndex => $adminUser) {
            UserNotification::query()->create([
                'user_id' => $adminUser->id,
                'type' => UserNotification::TYPE_MATERIAL,
                'title' => 'Materi draf perlu ditinjau',
                'message' => 'Ada '.$draftCount.' materi berstatus draf. Periksa dan terbitkan bila sudah siap.',
                'url' => route('admin.learning.index', [], false),
                'read_at' => null,
                'is_dummy' => true,
                'created_at' => $now->copy()->subHours(2 + $adminIndex),
                'updated_at' => $now->copy()->subHours(2 + $adminIndex),
            ]);
            $count++;

            UserNotification::query()->create([
                'user_id' => $adminUser->id,
                'type' => UserNotification::TYPE_INFO,
                'title' => 'Ringkasan aktivitas pengguna',
                'message' => 'Ada percobaan login gagal yang perlu diperiksa di halaman Keamanan.',
                'url' => route('admin.security.index', [], false),
                'read_at' => $now->copy()->subDay(),
                'is_dummy' => true,
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDay(),
            ]);
            $count++;
        }

        return ['notifikasi' => $count];
    }

    /**
     * @return EloquentCollection<int, User>
     */
    private function createStudentUsers(CarbonInterface $now): EloquentCollection
    {
        $daysAgoList = [1, 2, 3, 5, 6, 8, 10, 12, 15, 20, 25, 30, 38, 45, 52, 60, 70, 80, 90, 98, 104, 112, 120, 128, 140];
        $students = new EloquentCollection();

        foreach (DummyDataCatalog::studentNames() as $index => $name) {
            $createdAt = $now->copy()->subDays($daysAgoList[$index])->setTime(8 + ($index % 8), ($index * 7) % 60);
            $inactive = $index % 5 === 4;
            $status = $inactive ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
            $lastLogin = null;

            if (! $inactive) {
                $lastLogin = $index < 4
                    ? $now->copy()->subMinutes(15 + $index * 35)
                    : $now->copy()->subDays($index % 5)->subHours($index % 12);
            }

            $students->push(User::query()->create([
                'name' => $name,
                'email' => sprintf('dummy.siswa%02d@%s', $index + 1, self::EMAIL_DOMAIN),
                'password' => Hash::make(Str::password(40)),
                'role' => User::ROLE_USER,
                'status' => $status,
                'email_verified_at' => $createdAt,
                'last_login_at' => $lastLogin,
                'created_at' => $createdAt,
                'updated_at' => $lastLogin ?? $createdAt,
                'is_dummy' => true,
            ]));
        }

        return $students;
    }

    /**
     * @param  array<string, int>  $counts
     * @return array{published_materials: Collection<int, LibraryMaterial>, chapters: array<string, LibraryChapter>, questions: array<string, Collection<int, LibraryQuestion>>, catalog: array<string, mixed>}
     */
    private function createLibraryContent(CarbonInterface $now, array &$counts): array
    {
        $createdSubjects = 0;
        $createdChapters = 0;
        $createdMaterials = 0;
        $publishedCount = 0;
        $draftCount = 0;
        $createdQuestions = 0;
        $publishedMaterials = collect();
        $chapters = [];
        $questions = [];
        $catalog = [];

        foreach (DummyDataCatalog::categories() as $categoryIndex => $category) {
            $subject = LibrarySubject::query()->where('slug', $category['slug'])->first();

            if ($subject === null) {
                $subject = LibrarySubject::query()->create([
                    'name' => $category['name'],
                    'slug' => $category['slug'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'color' => $category['color'],
                    'sort_order' => 100 + $categoryIndex,
                    'is_published' => true,
                    'source_key' => 'dummy-subject-'.$category['slug'],
                    'content_version' => 1,
                    'synced_at' => $now,
                    'is_customized' => true,
                    'created_at' => $now->copy()->subDays(55 - $categoryIndex),
                    'updated_at' => $now->copy()->subDays(2),
                    'is_dummy' => true,
                ]);
                $createdSubjects++;
            }

            $chapterSlug = 'dummy-'.$category['slug'];
            $chapterSlugSuffix = 2;

            while (LibraryChapter::query()->where('slug', $chapterSlug)->exists()) {
                $chapterSlug = 'dummy-'.$category['slug'].'-'.$chapterSlugSuffix++;
            }

            $chapterSourceKey = 'dummy-chapter-'.$category['slug'];
            $chapterSourceSuffix = 2;

            while (LibraryChapter::query()->where('source_key', $chapterSourceKey)->exists()) {
                $chapterSourceKey = 'dummy-chapter-'.$category['slug'].'-'.$chapterSourceSuffix++;
            }

            $chapterCreatedAt = $now->copy()->subDays(50 - $categoryIndex)->setTime(9, 30);
            $chapter = LibraryChapter::query()->create([
                'library_subject_id' => $subject->id,
                'title' => $category['chapter'],
                'slug' => $chapterSlug,
                'description' => 'Bab pengujian: '.$category['description'],
                'sort_order' => 90 + $categoryIndex,
                'is_published' => true,
                'source_key' => $chapterSourceKey,
                'content_version' => 1,
                'synced_at' => $now,
                'is_customized' => true,
                'created_at' => $chapterCreatedAt,
                'updated_at' => $now->copy()->subDays(1),
                'is_dummy' => true,
            ]);
            $createdChapters++;

            foreach ($category['items'] as $materialIndex => $item) {
                $materialCreatedAt = $now->copy()->subDays(46 - ($categoryIndex * 2) - $materialIndex)->setTime(10, 15);
                $materialUpdatedAt = $now->copy()->subDays(max(0, 12 - $materialIndex * 2))->setTime(14, 30);

                if ($materialUpdatedAt->lt($materialCreatedAt)) {
                    $materialUpdatedAt = $materialCreatedAt->copy()->addDay();
                }

                $material = LibraryMaterial::query()->create([
                    'library_chapter_id' => $chapter->id,
                    'title' => $item['title'],
                    'slug' => 'dummy-'.Str::slug($item['title']),
                    'description' => $item['description'],
                    'content' => $this->materialContent($category, $item),
                    'sort_order' => $materialIndex + 1,
                    'is_published' => (bool) $item['published'],
                    'source_key' => 'dummy-material-'.$category['slug'].'-'.($materialIndex + 1),
                    'content_version' => 1,
                    'synced_at' => $materialUpdatedAt,
                    'is_customized' => true,
                    'created_at' => $materialCreatedAt,
                    'updated_at' => $materialUpdatedAt,
                    'is_dummy' => true,
                ]);
                $createdMaterials++;
                $catalog[$material->id] = [
                    'category' => $category['name'],
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'summary' => $item['concept'],
                ];

                if ($item['published']) {
                    $publishedCount++;
                    $publishedMaterials->push($material);
                } else {
                    $draftCount++;
                }
            }

            $chapterQuestions = collect();

            foreach ($category['questions'] as $questionIndex => $questionData) {
                $chapterQuestions->push(LibraryQuestion::query()->create([
                    'library_chapter_id' => $chapter->id,
                    'type' => $questionData['type'],
                    'question' => $questionData['question'],
                    'options' => $questionData['options'] ?? null,
                    'correct_answer' => $questionData['answer'],
                    'explanation' => $questionData['explanation'],
                    'sort_order' => $questionIndex + 1,
                    'created_at' => $chapterCreatedAt,
                    'updated_at' => $chapterCreatedAt,
                    'is_dummy' => true,
                ]));
                $createdQuestions++;
            }

            $chapters[$category['slug']] = $chapter;
            $questions[$category['slug']] = $chapterQuestions->values();
        }

        $counts['kategori_materi_dummy'] = $createdSubjects;
        $counts['bab_materi_dummy'] = $createdChapters;
        $counts['materi_belajar_total'] = $createdMaterials;
        $counts['materi_belajar_terbit'] = $publishedCount;
        $counts['materi_belajar_draf'] = $draftCount;
        $counts['soal_latihan_materi'] = $createdQuestions;

        return [
            'published_materials' => $publishedMaterials->values(),
            'chapters' => $chapters,
            'questions' => $questions,
            'catalog' => $catalog,
        ];
    }

    /**
     * @param  array<string, mixed>  $category
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function materialContent(array $category, array $item): array
    {
        return [
            'objectives' => [
                'Menjelaskan konsep dasar '.$item['title'].'.',
                'Menerapkan pemahaman '.$item['title'].' untuk menyelesaikan masalah sederhana.',
            ],
            'competencies' => [
                'Mengidentifikasi bagian penting dari '.$item['title'].'.',
                'Menggunakan konsep '.$item['title'].' secara tepat dalam konteks baru.',
            ],
            'introduction' => $item['description'],
            'theory' => [
                ['heading' => $item['title'], 'body' => $item['concept']],
                [
                    'heading' => 'Penerapan dan Cara Belajar',
                    'body' => 'Pelajari '.$item['title'].' secara bertahap: baca konsep, perhatikan contoh, lalu kerjakan latihan mandiri. '
                        .'Kaitkan materi ini dengan pengalaman sehari-hari agar pemahaman menjadi lebih kuat. '
                        .$category['application'],
                ],
            ],
            'key_terms' => [
                ['term' => $item['title'], 'definition' => $item['description']],
                ['term' => $category['term'], 'definition' => $category['term_definition']],
            ],
            'applications' => [
                $category['application'],
                'Menggunakan konsep '.$item['title'].' untuk menyelesaikan tugas atau masalah sehari-hari.',
            ],
            'examples' => [
                ['question' => $item['example_q'], 'answer' => $item['example_a']],
            ],
            'common_mistakes' => [
                'Hanya menghafal istilah tanpa mencoba contoh soal.',
                'Terburu-buru menyimpulkan jawaban tanpa memeriksa kembali langkahnya.',
            ],
            'summary' => $item['description'].' '.$item['concept'],
            'references' => [
                'Buku teks '.$category['name'].' Kurikulum Merdeka',
                'Modul belajar mandiri EduMindAI',
            ],
        ];
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @param  Collection<int, LibraryMaterial>  $publishedMaterials
     * @return array<string, int>
     */
    private function createMaterialEngagement(CarbonInterface $now, EloquentCollection $students, Collection $publishedMaterials): array
    {
        $progressCount = 0;
        $favoriteCount = 0;
        $summaryCount = 0;
        $tutorCount = 0;
        $total = $publishedMaterials->count();

        foreach ($students as $studentIndex => $student) {
            $base = $studentIndex * 3;

            for ($k = 0; $k < 3; $k++) {
                $material = $publishedMaterials[($base + $k) % $total];
                $completedAt = $now->copy()->subDays(($studentIndex + $k * 3) % 20)->subHours($k + 1);

                MaterialProgress::query()->create([
                    'user_id' => $student->id,
                    'material_type' => LibraryProgressService::TYPE,
                    'material_id' => $material->id,
                    'status' => MaterialProgress::STATUS_COMPLETED,
                    'progress' => 100,
                    'time_spent_seconds' => 420 + (($studentIndex * 53 + $k * 71) % 900),
                    'last_viewed_at' => $completedAt,
                    'completed_at' => $completedAt,
                    'created_at' => $completedAt,
                    'updated_at' => $completedAt,
                    'is_dummy' => true,
                ]);
                $progressCount++;
            }

            $inProgressMaterial = $publishedMaterials[($base + 5) % $total];
            $lastViewedAt = $now->copy()->subHours(($studentIndex % 10) + 1);

            MaterialProgress::query()->create([
                'user_id' => $student->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $inProgressMaterial->id,
                'status' => MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => 20 + (($studentIndex * 7) % 60),
                'time_spent_seconds' => 120 + (($studentIndex * 31) % 300),
                'last_viewed_at' => $lastViewedAt,
                'completed_at' => null,
                'created_at' => $lastViewedAt,
                'updated_at' => $lastViewedAt,
                'is_dummy' => true,
            ]);
            $progressCount++;

            $favoriteMaterial = $publishedMaterials[($base + 2) % $total];
            MaterialFavorite::query()->create([
                'user_id' => $student->id,
                'material_type' => LibraryProgressService::TYPE,
                'material_id' => $favoriteMaterial->id,
                'created_at' => $now->copy()->subDays(($studentIndex % 12) + 1),
                'updated_at' => $now->copy()->subDays(($studentIndex % 12) + 1),
                'is_dummy' => true,
            ]);
            $favoriteCount++;

            if ($studentIndex % 3 === 0) {
                $summaryMaterial = $publishedMaterials[($base + 1) % $total];
                $summaryAt = $now->copy()->subDays(($studentIndex % 9) + 1)->setTime(20, 15);

                MaterialSummary::query()->create([
                    'user_id' => $student->id,
                    'material_type' => LibraryProgressService::TYPE,
                    'material_id' => $summaryMaterial->id,
                    'content' => 'Rangkuman singkat '.$summaryMaterial->title.': '.$summaryMaterial->summaryText(),
                    'created_at' => $summaryAt,
                    'updated_at' => $summaryAt,
                    'is_dummy' => true,
                ]);
                $summaryCount++;
            }

            if ($studentIndex % 4 === 0) {
                $tutorMaterial = $publishedMaterials[($base + 3) % $total];
                $askedAt = $now->copy()->subDays(($studentIndex % 8) + 1)->setTime(19, 40);

                MaterialTutorMessage::query()->create([
                    'user_id' => $student->id,
                    'material_type' => LibraryProgressService::TYPE,
                    'material_id' => $tutorMaterial->id,
                    'role' => 'user',
                    'content' => 'Bagaimana cara memahami inti materi '.$tutorMaterial->title.' dengan cepat?',
                    'created_at' => $askedAt,
                    'updated_at' => $askedAt,
                    'is_dummy' => true,
                ]);
                MaterialTutorMessage::query()->create([
                    'user_id' => $student->id,
                    'material_type' => LibraryProgressService::TYPE,
                    'material_id' => $tutorMaterial->id,
                    'role' => 'assistant',
                    'content' => 'Mulai dari ringkasan materi, lalu pelajari istilah penting dan contoh soalnya. Setelah itu kerjakan latihan bab agar pemahamanmu teruji.',
                    'created_at' => $askedAt->copy()->addSeconds(12),
                    'updated_at' => $askedAt->copy()->addSeconds(12),
                    'is_dummy' => true,
                ]);
                $tutorCount += 2;
            }
        }

        return [
            'progres_materi' => $progressCount,
            'favorit_materi' => $favoriteCount,
            'rangkuman_materi' => $summaryCount,
            'pesan_tutor_materi' => $tutorCount,
        ];
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @param  array<string, LibraryChapter>  $chapters
     * @param  array<string, Collection<int, LibraryQuestion>>  $questions
     * @return array<string, int>
     */
    private function createLibraryAttempts(CarbonInterface $now, EloquentCollection $students, array $chapters, array $questions): array
    {
        $attemptCount = 0;
        $chapterSlugs = array_keys($chapters);

        foreach ($students as $studentIndex => $student) {
            if ($studentIndex >= 15) {
                continue;
            }

            $perStudent = 1 + ($studentIndex % 2);

            for ($attemptIndex = 0; $attemptIndex < $perStudent; $attemptIndex++) {
                $slug = $chapterSlugs[($studentIndex + $attemptIndex) % count($chapterSlugs)];
                $chapter = $chapters[$slug];
                $chapterQuestions = $questions[$slug]->values();
                $total = $chapterQuestions->count();

                if ($total === 0) {
                    continue;
                }

                $correctCount = min($total, ($studentIndex + $attemptIndex) % 4);
                $startedAt = $now->copy()
                    ->subDays(($studentIndex * 2 + $attemptIndex * 4) % 28)
                    ->setTime(16 + ($attemptIndex % 4), 10 + ($studentIndex % 40));
                $duration = 180 + (($studentIndex * 37 + $attemptIndex * 53) % 420);
                $completedAt = $startedAt->copy()->addSeconds($duration);
                $built = $this->buildLibraryAttemptData($chapterQuestions, $correctCount);

                LibraryAttempt::query()->create([
                    'user_id' => $student->id,
                    'library_chapter_id' => $chapter->id,
                    'status' => LibraryAttempt::STATUS_COMPLETED,
                    'question_count' => $total,
                    'correct_count' => $built['correct_count'],
                    'score' => $built['score'],
                    'question_ids' => $chapterQuestions->pluck('id')->all(),
                    'responses' => $built['responses'],
                    'details' => $built['details'],
                    'started_at' => $startedAt,
                    'completed_at' => $completedAt,
                    'duration_seconds' => $duration,
                    'created_at' => $completedAt,
                    'updated_at' => $completedAt,
                    'is_dummy' => true,
                ]);
                $attemptCount++;
            }
        }

        foreach (array_slice($students->all(), 0, 2) as $index => $student) {
            $slug = $chapterSlugs[$index % count($chapterSlugs)];
            $chapterQuestions = $questions[$slug]->values();
            $startedAt = $now->copy()->subMinutes(15 + $index * 10);

            LibraryAttempt::query()->create([
                'user_id' => $student->id,
                'library_chapter_id' => $chapters[$slug]->id,
                'status' => LibraryAttempt::STATUS_IN_PROGRESS,
                'question_count' => $chapterQuestions->count(),
                'correct_count' => 0,
                'score' => 0,
                'question_ids' => $chapterQuestions->pluck('id')->all(),
                'responses' => null,
                'details' => null,
                'started_at' => $startedAt,
                'completed_at' => null,
                'duration_seconds' => null,
                'created_at' => $startedAt,
                'updated_at' => $startedAt,
                'is_dummy' => true,
            ]);
            $attemptCount++;
        }

        return ['latihan_materi' => $attemptCount];
    }

    /**
     * @param  Collection<int, LibraryQuestion>  $questions
     * @return array{correct_count: int, score: int, responses: array<string, string>, details: list<array<string, mixed>>}
     */
    private function buildLibraryAttemptData(Collection $questions, int $correctCount): array
    {
        $details = [];
        $responses = [];
        $correct = 0;

        foreach ($questions->values() as $index => $question) {
            $isCorrect = $index < $correctCount;
            $options = $question->optionsList();
            $given = '';

            if ($question->type === LibraryQuestion::TYPE_MULTIPLE_CHOICE) {
                $correctIndex = $question->correctIndex() ?? 0;
                $chosen = $isCorrect
                    ? $correctIndex
                    : (($correctIndex + 1) % max(1, count($options)));
                $given = chr(65 + $chosen);
            } elseif ($question->type === LibraryQuestion::TYPE_TRUE_FALSE) {
                $given = $isCorrect
                    ? (string) $question->correct_answer
                    : ((string) $question->correct_answer === 'Benar' ? 'Salah' : 'Benar');
            } else {
                $alternatives = $question->shortAnswerOptions();
                $given = $isCorrect ? ($alternatives[0] ?? 'jawaban benar') : 'jawaban kurang tepat';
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

        $total = $questions->count();

        return [
            'correct_count' => $correct,
            'score' => $total > 0 ? (int) round($correct / $total * 100) : 0,
            'responses' => $responses,
            'details' => $details,
        ];
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @return array<string, int>
     */
    private function createStudyPlannerData(CarbonInterface $now, EloquentCollection $students): array
    {
        $counts = [
            'mata_pelajaran_siswa' => 0,
            'sesi_belajar' => 0,
            'progres_harian' => 0,
            'jadwal_belajar' => 0,
            'tugas_belajar' => 0,
            'target_belajar' => 0,
        ];
        $subjectNames = ['Matematika', 'Bahasa Indonesia', 'IPA'];
        $subjectColors = ['brand', 'sky', 'emerald'];

        foreach ($students as $studentIndex => $student) {
            $subjects = [];

            foreach ($subjectNames as $subjectIndex => $subjectName) {
                $subjects[] = StudySubject::query()->create([
                    'user_id' => $student->id,
                    'name' => $subjectName,
                    'color' => $subjectColors[$subjectIndex],
                    'created_at' => $student->created_at,
                    'updated_at' => $now,
                    'is_dummy' => true,
                ]);
                $counts['mata_pelajaran_siswa']++;
            }

            for ($k = 0; $k < 3; $k++) {
                $daysAgo = ($studentIndex + $k * 2) % 7;
                $date = $now->copy()->subDays($daysAgo);
                $startedAt = $date->copy()->setTime(15 + $k * 2, 15 + (($studentIndex * 7) % 40));
                $minutes = 30 + (($studentIndex * 11 + $k * 13) % 41);
                $subject = $subjects[$k];

                StudySession::query()->create([
                    'user_id' => $student->id,
                    'study_subject_id' => $subject->id,
                    'type' => StudySession::TYPE_FOCUS,
                    'duration_minutes' => $minutes,
                    'started_at' => $startedAt,
                    'ended_at' => $startedAt->copy()->addMinutes($minutes),
                    'notes' => 'Sesi latihan '.$subject->name.' untuk pengujian.',
                    'created_at' => $startedAt,
                    'updated_at' => $startedAt,
                    'is_dummy' => true,
                ]);
                $counts['sesi_belajar']++;
            }

            for ($k = 0; $k < 3; $k++) {
                $date = $now->copy()->subDays($k * 2);
                StudyProgress::query()->create([
                    'user_id' => $student->id,
                    'study_subject_id' => $subjects[$k]->id,
                    'recorded_on' => $date->toDateString(),
                    'minutes_studied' => 40 + (($studentIndex * 17 + $k * 9) % 70),
                    'tasks_completed' => 1 + (($studentIndex + $k) % 2),
                    'sessions_completed' => 1,
                    'created_at' => $date->copy()->setTime(21, 0),
                    'updated_at' => $date->copy()->setTime(21, 0),
                    'is_dummy' => true,
                ]);
                $counts['progres_harian']++;
            }

            $scheduleDefs = [
                [$now->copy()->addDays($studentIndex % 3), '16:00:00', '17:30:00', 'Belajar '.$subjects[0]->name, $subjects[0]->id],
                [$now->copy()->addDays(1 + ($studentIndex % 4)), '19:00:00', '20:00:00', 'Latihan soal '.$subjects[1]->name, $subjects[1]->id],
            ];

            foreach ($scheduleDefs as [$date, $startTime, $endTime, $title, $subjectId]) {
                StudySchedule::query()->create([
                    'user_id' => $student->id,
                    'study_subject_id' => $subjectId,
                    'title' => $title,
                    'description' => 'Jadwal belajar dummy untuk pengujian.',
                    'study_date' => $date->toDateString(),
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'created_at' => $now->copy()->subDays(2),
                    'updated_at' => $now->copy()->subDays(2),
                    'is_dummy' => true,
                ]);
                $counts['jadwal_belajar']++;
            }

            $taskDefs = [
                ['Selesaikan latihan '.$subjects[0]->name, StudyTask::STATUS_DONE, StudyTask::PRIORITY_HIGH],
                ['Baca ulang materi '.$subjects[1]->name, StudyTask::STATUS_IN_PROGRESS, StudyTask::PRIORITY_MEDIUM],
                ['Kerjakan kuis '.$subjects[2]->name, StudyTask::STATUS_TODO, StudyTask::PRIORITY_LOW],
            ];

            foreach ($taskDefs as $taskIndex => [$title, $status, $priority]) {
                $completedAt = $status === StudyTask::STATUS_DONE
                    ? $now->copy()->subDays($studentIndex % 5)->setTime(17, 0)
                    : null;

                StudyTask::query()->create([
                    'user_id' => $student->id,
                    'study_subject_id' => $subjects[$taskIndex]->id,
                    'title' => $title,
                    'description' => 'Tugas dummy untuk pengujian fitur planner.',
                    'assigned_date' => $now->copy()->subDays(2)->toDateString(),
                    'due_date' => $now->copy()->addDays(2 + $taskIndex)->toDateString(),
                    'priority' => $priority,
                    'status' => $status,
                    'completed_at' => $completedAt,
                    'created_at' => $now->copy()->subDays(3),
                    'updated_at' => $completedAt ?? $now->copy()->subDay(),
                    'is_dummy' => true,
                ]);
                $counts['tugas_belajar']++;
            }

            $goalDefs = [
                ['Target belajar mingguan', StudyGoal::TYPE_DURATION, StudyGoal::PERIOD_WEEKLY, 180, 120 + (($studentIndex * 5) % 70), 'menit'],
                ['Selesaikan tugas mingguan', StudyGoal::TYPE_TASK, StudyGoal::PERIOD_WEEKLY, 3, $studentIndex % 2 === 0 ? 3 : 2, 'tugas'],
            ];

            foreach ($goalDefs as [$title, $type, $period, $target, $current, $unit]) {
                StudyGoal::query()->create([
                    'user_id' => $student->id,
                    'study_subject_id' => $subjects[0]->id,
                    'title' => $title,
                    'description' => 'Target belajar dummy untuk pengujian.',
                    'type' => $type,
                    'period' => $period,
                    'target_value' => $target,
                    'current_value' => $current,
                    'unit' => $unit,
                    'start_date' => $now->copy()->subDays(7)->toDateString(),
                    'end_date' => $now->copy()->addDays(7)->toDateString(),
                    'created_at' => $now->copy()->subDays(7),
                    'updated_at' => $now,
                    'is_dummy' => true,
                ]);
                $counts['target_belajar']++;
            }
        }

        return $counts;
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @return array<string, int>
     */
    private function createQuizAttempts(CarbonInterface $now, EloquentCollection $students, User $admin): array
    {
        $quizzes = $this->resolveQuizBanks($now);
        $attemptCount = 0;
        $answerCount = 0;

        foreach ($students as $studentIndex => $student) {
            $perStudent = 1 + ($studentIndex % 2);

            for ($attemptIndex = 0; $attemptIndex < $perStudent; $attemptIndex++) {
                $quiz = $quizzes[($studentIndex + $attemptIndex) % $quizzes->count()];
                $questions = $quiz->questions->take(5)->values();
                $total = $questions->count();

                if ($total === 0) {
                    continue;
                }

                $correctTarget = ($studentIndex + $attemptIndex * 2) % ($total + 1);
                $startedAt = $now->copy()
                    ->subDays(($studentIndex * 2 + $attemptIndex * 3) % 14)
                    ->setTime(14 + ($attemptIndex % 5), 5 + ($studentIndex % 50));
                $duration = 90 + (($studentIndex * 47 + $attemptIndex * 29) % 300);
                $completedAt = $startedAt->copy()->addSeconds($duration);

                $attempt = QuizAttempt::query()->create([
                    'user_id' => $student->id,
                    'quiz_id' => $quiz->id,
                    'status' => QuizAttempt::STATUS_COMPLETED,
                    'question_count' => $total,
                    'correct_count' => $correctTarget,
                    'wrong_count' => $total - $correctTarget,
                    'unanswered_count' => 0,
                    'score' => (int) round($correctTarget / $total * 100),
                    'duration_seconds' => $duration,
                    'time_limit_seconds' => null,
                    'started_at' => $startedAt,
                    'completed_at' => $completedAt,
                    'created_at' => $startedAt,
                    'updated_at' => $completedAt,
                    'is_dummy' => true,
                ]);
                $attemptCount++;

                foreach ($questions as $position => $question) {
                    $isCorrect = $position < $correctTarget;
                    $selected = $isCorrect
                        ? $question->options->firstWhere('is_correct', true)
                        : $question->options->firstWhere('is_correct', false);
                    $selected ??= $question->options->first();

                    QuizAnswer::query()->create([
                        'quiz_attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                        'question_option_id' => $selected?->id,
                        'position' => $position,
                        'marked_for_review' => false,
                        'is_correct' => $isCorrect,
                        'created_at' => $completedAt,
                        'updated_at' => $completedAt,
                        'is_dummy' => true,
                    ]);
                    $answerCount++;
                }
            }
        }

        return [
            'percobaan_kuis' => $attemptCount,
            'jawaban_kuis' => $answerCount,
        ];
    }

    /**
     * @return EloquentCollection<int, Quiz>
     */
    private function resolveQuizBanks(CarbonInterface $now): EloquentCollection
    {
        $quizzes = Quiz::query()
            ->where('is_active', true)
            ->with(['questions.options'])
            ->get()
            ->filter(fn (Quiz $quiz): bool => $quiz->questions->isNotEmpty()
                && $quiz->questions->every(fn (Question $question): bool => $question->options->isNotEmpty()))
            ->values();

        if ($quizzes->isNotEmpty()) {
            return new EloquentCollection($quizzes->all());
        }

        $subject = QuizSubject::query()->create([
            'name' => 'Latihan Dasar',
            'slug' => 'dummy-latihan-dasar',
            'description' => 'Bank latihan dummy untuk pengujian.',
            'icon' => 'list-checks',
            'color' => 'brand',
            'sort_order' => 99,
            'is_active' => true,
            'created_at' => $now->copy()->subDays(30),
            'updated_at' => $now->copy()->subDays(30),
            'is_dummy' => true,
        ]);

        $topic = QuizTopic::query()->create([
            'quiz_subject_id' => $subject->id,
            'name' => 'Numerasi Dasar',
            'description' => 'Topik latihan dummy.',
            'sort_order' => 0,
            'created_at' => $now->copy()->subDays(30),
            'updated_at' => $now->copy()->subDays(30),
            'is_dummy' => true,
        ]);

        $quiz = Quiz::query()->create([
            'quiz_subject_id' => $subject->id,
            'quiz_topic_id' => $topic->id,
            'title' => 'Latihan Numerasi Dasar — Mudah',
            'difficulty' => Quiz::DIFFICULTY_EASY,
            'description' => 'Bank soal dummy untuk pengujian Latihan Soal.',
            'seconds_per_question' => 60,
            'is_active' => true,
            'created_at' => $now->copy()->subDays(30),
            'updated_at' => $now->copy()->subDays(30),
            'is_dummy' => true,
        ]);

        $definitions = [
            ['Hasil dari 12 + 8 adalah ...', ['18', '20', '22', '24'], 1, '12 + 8 = 20.'],
            ['Nilai x pada 2x = 10 adalah ...', ['4', '5', '6', '8'], 1, 'x = 10 / 2 = 5.'],
            ['Hasil dari 7 x 6 adalah ...', ['36', '40', '42', '48'], 2, '7 x 6 = 42.'],
            ['Bentuk desimal dari 1/2 adalah ...', ['0,2', '0,5', '0,8', '1,5'], 1, '1/2 = 0,5.'],
            ['Hasil dari 15 - 9 adalah ...', ['4', '5', '6', '7'], 2, '15 - 9 = 6.'],
        ];

        foreach ($definitions as $position => [$body, $options, $correctIndex, $explanation]) {
            $question = Question::query()->create([
                'quiz_id' => $quiz->id,
                'type' => Question::TYPE_MULTIPLE_CHOICE,
                'body' => $body,
                'explanation' => $explanation,
                'position' => $position,
                'created_at' => $now->copy()->subDays(30),
                'updated_at' => $now->copy()->subDays(30),
                'is_dummy' => true,
            ]);

            foreach ($options as $optionIndex => $optionBody) {
                QuestionOption::query()->create([
                    'question_id' => $question->id,
                    'label' => chr(65 + $optionIndex),
                    'body' => $optionBody,
                    'is_correct' => $optionIndex === $correctIndex,
                    'position' => $optionIndex,
                    'created_at' => $now->copy()->subDays(30),
                    'updated_at' => $now->copy()->subDays(30),
                    'is_dummy' => true,
                ]);
            }
        }

        return new EloquentCollection([$quiz->fresh(['questions.options'])]);
    }

    /**
     * @param  array<int, array{category: string, title: string, description: string, summary: string}>  $catalog
     * @return array<string, int>
     */
    private function createLegacyLearningMaterials(CarbonInterface $now, User $admin, array $catalog): array
    {
        $subject = QuizSubject::query()->orderBy('sort_order')->first();

        if ($subject === null) {
            $subject = QuizSubject::query()->create([
                'name' => 'Umum',
                'slug' => 'dummy-umum',
                'description' => 'Mata pelajaran umum dummy.',
                'icon' => 'book-open',
                'color' => 'brand',
                'sort_order' => 98,
                'is_active' => true,
                'created_at' => $now->copy()->subDays(40),
                'updated_at' => $now->copy()->subDays(40),
                'is_dummy' => true,
            ]);
        }

        $created = 0;
        $index = 0;

        foreach (DummyDataCatalog::categories() as $category) {
            $item = $category['items'][0];
            $status = $index % 3 === 2 ? LearningMaterial::STATUS_DRAFT : LearningMaterial::STATUS_PUBLISHED;
            $createdAt = $now->copy()->subDays(42 - $index * 2)->setTime(11, 0);
            $updatedAt = $now->copy()->subDays(max(0, 8 - ($index % 5)))->setTime(15, 20);

            LearningMaterial::query()->create([
                'quiz_subject_id' => $subject->id,
                'created_by' => $admin->id,
                'title' => 'Panduan '.$item['title'],
                'slug' => 'dummy-panduan-'.Str::slug($item['title']),
                'description' => $item['description'],
                'category' => $category['name'],
                'grade_level' => ['smp', 'sma', 'mahasiswa', 'umum'][$index % 4],
                'content' => $item['concept']."\n\n".$item['example_q']."\n".$item['example_a'],
                'document_path' => null,
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
                'is_dummy' => true,
            ]);

            $created++;
            $index++;
        }

        return [
            'materi_lama_total' => $created,
            'materi_lama_terbit' => 8,
            'materi_lama_draf' => 4,
        ];
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @param  Collection<int, LibraryMaterial>  $publishedMaterials
     * @param  array<int, array{category: string, title: string, description: string, summary: string}>  $catalog
     * @return array<string, int>
     */
    private function createAiContent(
        CarbonInterface $now,
        EloquentCollection $students,
        User $superAdmin,
        Collection $publishedMaterials,
        array $catalog,
    ): array {
        $summaryCount = 0;
        $conversationCount = 0;
        $messageCount = 0;
        $knowledgeCount = 0;
        $knowledgeSearchCount = 0;

        for ($i = 0; $i < 8; $i++) {
            $student = $students[$i];
            $material = $publishedMaterials[$i % $publishedMaterials->count()];
            $meta = $catalog[$material->id] ?? ['category' => 'Umum', 'title' => $material->title, 'description' => $material->description, 'summary' => ''];
            $createdAt = $now->copy()->subDays(18 - $i * 2)->setTime(19 + ($i % 3), 10);
            $updatedAt = $createdAt->copy()->addMinutes(4);

            AiSummary::query()->create([
                'user_id' => $student->id,
                'title' => 'Rangkuman '.$material->title,
                'subject' => $meta['category'],
                'summary_length' => [AiSummary::LENGTH_SHORT, AiSummary::LENGTH_MEDIUM, AiSummary::LENGTH_FULL][$i % 3],
                'source_type' => AiSummary::SOURCE_TEXT,
                'source_text' => 'Catatan belajar tentang '.$material->title.'. '.$meta['description'],
                'source_file_name' => null,
                'source_file_size' => null,
                'summary' => $meta['description'].' '.$meta['summary'],
                'key_points' => [
                    'Pahami konsep dasar '.$material->title.'.',
                    'Perhatikan contoh soal dan langkah penyelesaiannya.',
                    'Kerjakan latihan mandiri untuk menguji pemahaman.',
                ],
                'concepts' => [
                    ['title' => $material->title, 'explanation' => $meta['description']],
                ],
                'terms' => [
                    ['term' => 'Konsep utama', 'definition' => $meta['description']],
                ],
                'conclusion' => 'Materi '.$material->title.' penting untuk membangun pemahaman yang lebih kuat pada kategori '.$meta['category'].'.',
                'model' => 'gemini-2.0-flash',
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
                'is_dummy' => true,
            ]);
            $summaryCount++;
        }

        $conversationDefs = [
            ['Cara memahami persamaan linear', [
                ['user', 'Bagaimana cara memahami persamaan linear dengan cepat?'],
                ['assistant', 'Mulai dari konsep keseimbangan ruas, lalu latih soal bertahap dari yang sederhana.'],
            ], false],
            ['Ide pokok dalam paragraf', [
                ['user', 'Apa bedanya ide pokok dan kalimat utama?'],
                ['assistant', 'Ide pokok adalah gagasannya, sedangkan kalimat utama adalah kalimat yang memuat gagasan tersebut.'],
            ], false],
            ['Kendala akun dan materi', [
                ['user', 'Saya tidak bisa membuka materi tertentu, apa yang harus dilakukan?'],
                ['assistant', 'Pastikan akun aktif dan materi sudah dipublikasikan. Jika masih terkendala, percakapan ini diteruskan ke admin.'],
            ], true],
            ['Tips belajar bahasa Inggris', [
                ['user', 'Bagaimana cara konsisten belajar bahasa Inggris setiap hari?'],
                ['assistant', 'Cukup 15 menit sehari untuk kosakata dan satu latihan membaca agar kebiasaan terbentuk.'],
            ], false],
            ['Persiapan latihan soal', [
                ['user', 'Apakah sebaiknya membaca materi dulu sebelum mengerjakan latihan?'],
                ['assistant', 'Ya, baca ringkasan dan contoh soal terlebih dahulu agar latihan lebih efektif.'],
            ], false],
            ['Penggunaan AI secara bijak', [
                ['user', 'Bolehkah memakai AI untuk membantu mengerjakan tugas?'],
                ['assistant', 'Boleh sebagai alat bantu belajar, tetapi periksa ulang jawabannya dan tulis dengan pemahamanmu sendiri.'],
            ], false],
        ];

        foreach ($conversationDefs as $index => [$title, $messages, $escalated]) {
            $createdAt = $now->copy()->subDays(12 - $index)->setTime(18 + ($index % 4), 5);
            $lastAt = $createdAt->copy()->addMinutes(count($messages) * 3);
            $conversation = Conversation::query()->create([
                'user_id' => $students[$index]->id,
                'title' => $title,
                'escalated_at' => $escalated ? $lastAt : null,
                'escalation_reason' => $escalated ? 'Pengguna meminta bantuan admin.' : null,
                'created_at' => $createdAt,
                'updated_at' => $lastAt,
                'is_dummy' => true,
            ]);
            $conversationCount++;

            foreach ($messages as $messageIndex => [$role, $content]) {
                $sentAt = $createdAt->copy()->addMinutes($messageIndex * 3);
                Message::query()->create([
                    'conversation_id' => $conversation->id,
                    'role' => $role,
                    'content' => $content,
                    'created_at' => $sentAt,
                    'updated_at' => $sentAt,
                    'is_dummy' => true,
                ]);
                $messageCount++;
            }
        }

        $knowledgeCategories = [
            ['name' => 'Panduan Belajar', 'slug' => 'dummy-panduan-belajar', 'description' => 'Panduan umum penggunaan fitur belajar.', 'sort_order' => 1],
            ['name' => 'Fitur EduMindAI', 'slug' => 'dummy-fitur-edumindai', 'description' => 'Penjelasan fitur utama aplikasi.', 'sort_order' => 2],
            ['name' => 'Keamanan Akun', 'slug' => 'dummy-keamanan-akun', 'description' => 'Tips menjaga keamanan akun siswa.', 'sort_order' => 3],
        ];
        $createdCategories = [];

        foreach ($knowledgeCategories as $index => $categoryData) {
            $createdCategories[] = AiKnowledgeCategory::query()->create([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'description' => $categoryData['description'],
                'sort_order' => $categoryData['sort_order'],
                'is_active' => true,
                'created_at' => $now->copy()->subDays(25),
                'updated_at' => $now->copy()->subDays(5),
                'is_dummy' => true,
            ]);
        }

        $entryDefs = [
            ['Membuat Jadwal Belajar di Study Planner', 'study planner, jadwal, belajar, tugas, target', 'Buka menu Study Planner untuk menambah jadwal, tugas, dan target belajar. Semua data tersimpan di akun siswa.', 0, true, 10],
            ['Membaca Materi Belajar', 'materi belajar, perpustakaan, kategori, pelajari', 'Menu Materi Belajar menampilkan seluruh materi yang sudah dipublikasikan. Gunakan pencarian dan filter kategori untuk menemukan materi.', 0, true, 9],
            ['Mengerjakan Latihan Soal', 'latihan soal, kuis, nilai, riwayat', 'Pilih kategori dan tingkat kesulitan pada menu Latihan Soal. Hasil dan pembahasan tersimpan di riwayat akun.', 1, true, 8],
            ['Menggunakan AI Tutor pada Materi', 'ai tutor, tanya, materi, ringkasan', 'AI Tutor tersedia di halaman materi untuk membantu memahami bagian tertentu. Jawaban AI tetap perlu diperiksa ulang.', 1, true, 7],
            ['Menjaga Keamanan Akun', 'kata sandi, password, keamanan, akun, otp', 'Gunakan kata sandi yang kuat dan jangan bagikan kode verifikasi kepada siapa pun. Segera ganti kata sandi bila mencurigai akses tidak dikenal.', 2, true, 6],
            ['Kebijakan Konten Lama', 'arsip, konten lama, nonaktif', 'Entri contoh yang sudah tidak dipakai untuk menguji filter status pengetahuan AI.', 1, false, 1],
        ];
        $entries = [];

        foreach ($entryDefs as $index => [$title, $keywords, $content, $catIndex, $active, $priority]) {
            $entries[] = AiKnowledgeEntry::query()->create([
                'category_id' => $createdCategories[$catIndex]->id,
                'title' => $title,
                'slug' => 'dummy-pengetahuan-'.Str::slug($title),
                'keywords' => $keywords,
                'content' => $content,
                'source' => 'Dokumentasi internal dummy',
                'priority' => $priority,
                'is_active' => $active,
                'created_by' => $superAdmin->id,
                'updated_by' => $superAdmin->id,
                'created_at' => $now->copy()->subDays(24 - $index * 2),
                'updated_at' => $now->copy()->subDays(4 - ($index % 3)),
                'is_dummy' => true,
            ]);
            $knowledgeCount++;
        }

        $searchQueries = [
            'cara membuat jadwal belajar',
            'cara membaca materi belajar',
            'mengatur target harian',
            'melihat riwayat nilai',
            'cara mengganti kata sandi',
            'materi persamaan linear',
            'cara bertanya ke ai tutor',
            'fitur latihan soal',
            'cara menyimpan ringkasan',
            'kendala login akun',
        ];

        foreach ($searchQueries as $index => $query) {
            $createdAt = $now->copy()->subDays($index * 2 + 1)->setTime(10 + ($index % 6), 25);

            AiKnowledgeSearch::query()->create([
                'channel' => $index % 2 === 0 ? 'web' : 'whatsapp',
                'query' => $query,
                'matched_entry_ids' => [$entries[$index % count($entries)]->id],
                'top_score' => 60 + (($index * 4) % 35),
                'answered' => $index % 4 !== 0,
                'escalated' => $index % 4 === 0,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'is_dummy' => true,
            ]);
            $knowledgeSearchCount++;
        }

        return [
            'rangkuman_ai' => $summaryCount,
            'percakapan_ai' => $conversationCount,
            'pesan_ai' => $messageCount,
            'pengetahuan_ai' => $knowledgeCount,
            'pencarian_ai' => $knowledgeSearchCount,
        ];
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @return array<string, int>
     */
    private function createWhatsappData(CarbonInterface $now, EloquentCollection $students, User $admin): array
    {
        $contactDefs = [
            ['wa_id' => '6281200000001', 'profile_name' => 'Siswa Dummy Satu', 'user_index' => 0],
            ['wa_id' => '6281200000002', 'profile_name' => 'Siswa Dummy Dua', 'user_index' => 1],
            ['wa_id' => '6281200000003', 'profile_name' => 'Orang Tua Dummy', 'user_index' => null],
            ['wa_id' => '6281200000004', 'profile_name' => 'Pengguna Dummy Empat', 'user_index' => 2],
        ];
        $contacts = [];

        foreach ($contactDefs as $index => $def) {
            $contacts[] = WhatsappContact::query()->create([
                'wa_id' => $def['wa_id'],
                'bsuid' => null,
                'profile_name' => $def['profile_name'],
                'user_id' => $def['user_index'] !== null ? $students[$def['user_index']]->id : null,
                'last_inbound_at' => $now->copy()->subMinutes(15 + $index * 35),
                'opted_in_at' => $now->copy()->subDays(7),
                'blocked_at' => null,
                'created_at' => $now->copy()->subDays(7),
                'updated_at' => $now->copy()->subMinutes(15 + $index * 35),
                'is_dummy' => true,
            ]);
        }

        $conversationDefs = [
            [
                'contact' => $contacts[0],
                'status' => WhatsappConversation::STATUS_WAITING,
                'assigned_admin_id' => null,
                'handoff_at' => $now->copy()->subHours(2),
                'handoff_reason' => 'Butuh bantuan admin untuk materi.',
                'last_message_at' => $now->copy()->subMinutes(20),
                'last_message_preview' => 'Bagaimana cara membuka materi yang belum muncul?',
                'auto_replied_at' => $now->copy()->subHours(2)->addMinute(),
                'unread_for_admin' => 2,
                'messages' => [
                    ['in', 'contact', 'Halo, saya ingin bertanya tentang materi belajar.', $now->copy()->subHours(3)],
                    ['out', 'bot', 'Halo! Silakan tulis pertanyaanmu, tim kami akan membantu.', $now->copy()->subHours(3)->addMinute()],
                    ['in', 'contact', 'Bagaimana cara membuka materi yang belum muncul?', $now->copy()->subMinutes(20)],
                ],
            ],
            [
                'contact' => $contacts[1],
                'status' => WhatsappConversation::STATUS_HANDLED,
                'assigned_admin_id' => $admin->id,
                'handoff_at' => $now->copy()->subDay(),
                'handoff_reason' => 'Pertanyaan seputar akun siswa.',
                'last_message_at' => $now->copy()->subMinutes(30),
                'last_message_preview' => 'Baik, terima kasih atas bantuannya.',
                'auto_replied_at' => $now->copy()->subDay()->addMinute(),
                'unread_for_admin' => 0,
                'messages' => [
                    ['in', 'contact', 'Akun saya tidak bisa login, apa yang harus saya lakukan?', $now->copy()->subHours(4)],
                    ['out', 'admin', 'Silakan coba atur ulang kata sandi melalui menu lupa kata sandi.', $now->copy()->subMinutes(30)],
                ],
            ],
            [
                'contact' => $contacts[2],
                'status' => WhatsappConversation::STATUS_CLOSED,
                'assigned_admin_id' => $admin->id,
                'handoff_at' => $now->copy()->subDays(3),
                'handoff_reason' => 'Pertanyaan jadwal belajar.',
                'last_message_at' => $now->copy()->subDays(2),
                'last_message_preview' => 'Baik, semuanya sudah jelas. Terima kasih.',
                'auto_replied_at' => null,
                'unread_for_admin' => 0,
                'messages' => [
                    ['in', 'contact', 'Bagaimana cara mengatur jadwal belajar mingguan?', $now->copy()->subDays(3)->subMinutes(10)],
                    ['out', 'admin', 'Buka menu Study Planner lalu tambahkan jadwal pada tab jadwal.', $now->copy()->subDays(3)],
                    ['in', 'contact', 'Baik, semuanya sudah jelas. Terima kasih.', $now->copy()->subDays(2)],
                ],
            ],
            [
                'contact' => $contacts[3],
                'status' => WhatsappConversation::STATUS_WAITING,
                'assigned_admin_id' => null,
                'handoff_at' => $now->copy()->subMinutes(45),
                'handoff_reason' => 'Kendala login akun.',
                'last_message_at' => $now->copy()->subMinutes(10),
                'last_message_preview' => 'Saya lupa kata sandi akun saya.',
                'auto_replied_at' => null,
                'unread_for_admin' => 1,
                'messages' => [
                    ['in', 'contact', 'Saya lupa kata sandi akun saya.', $now->copy()->subMinutes(10)],
                ],
            ],
        ];

        $conversationCount = 0;
        $messageCount = 0;
        $wamidCounter = 1;

        foreach ($conversationDefs as $def) {
            $conversation = WhatsappConversation::query()->create([
                'contact_id' => $def['contact']->id,
                'status' => $def['status'],
                'assigned_admin_id' => $def['assigned_admin_id'],
                'handoff_at' => $def['handoff_at'],
                'handoff_reason' => $def['handoff_reason'],
                'last_message_at' => $def['last_message_at'],
                'window_expires_at' => $now->copy()->addHours(20),
                'last_message_preview' => $def['last_message_preview'],
                'auto_replied_at' => $def['auto_replied_at'],
                'unread_for_admin' => $def['unread_for_admin'],
                'created_at' => $def['handoff_at'] ?? $now->copy()->subDays(3),
                'updated_at' => $def['last_message_at'],
                'is_dummy' => true,
            ]);
            $conversationCount++;

            foreach ($def['messages'] as [$direction, $senderType, $body, $timestamp]) {
                $isInbound = $direction === WhatsappMessage::DIRECTION_IN;

                WhatsappMessage::query()->create([
                    'conversation_id' => $conversation->id,
                    'wamid' => 'dummy-wamid-'.$wamidCounter++,
                    'direction' => $direction,
                    'sender_type' => $senderType,
                    'admin_id' => $senderType === WhatsappMessage::SENDER_ADMIN ? $admin->id : null,
                    'type' => 'text',
                    'body' => $body,
                    'payload' => null,
                    'status' => $isInbound
                        ? WhatsappMessage::STATUS_RECEIVED
                        : ($senderType === WhatsappMessage::SENDER_ADMIN ? WhatsappMessage::STATUS_READ : WhatsappMessage::STATUS_DELIVERED),
                    'error_code' => null,
                    'ai_tokens' => $senderType === WhatsappMessage::SENDER_BOT ? 64 : null,
                    'sent_at' => $isInbound ? null : $timestamp,
                    'delivered_at' => $isInbound ? null : $timestamp->copy()->addSeconds(3),
                    'read_at' => $senderType === WhatsappMessage::SENDER_ADMIN ? $timestamp->copy()->addSeconds(8) : null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                    'is_dummy' => true,
                ]);
                $messageCount++;
            }
        }

        return [
            'kontak_whatsapp' => count($contacts),
            'percakapan_whatsapp' => $conversationCount,
            'pesan_whatsapp' => $messageCount,
        ];
    }

    /**
     * @param  EloquentCollection<int, User>  $students
     * @return array<string, int>
     */
    private function createSecurityAndActivityLogs(
        CarbonInterface $now,
        EloquentCollection $students,
        User $admin,
        User $superAdmin,
    ): array {
        $failedAttempts = 0;
        $successfulAttempts = 0;

        for ($i = 0; $i < 6; $i++) {
            LoginAttempt::query()->create([
                'user_id' => $students[0]->id,
                'email' => $students[0]->email,
                'ip_address' => '203.0.113.45',
                'user_agent' => 'DummyTestAgent/1.0',
                'successful' => false,
                'created_at' => $now->copy()->subMinutes(15 + $i * 35),
                'is_dummy' => true,
            ]);
            $failedAttempts++;
        }

        for ($i = 0; $i < 2; $i++) {
            LoginAttempt::query()->create([
                'user_id' => null,
                'email' => 'tidak.terdaftar@'.self::EMAIL_DOMAIN,
                'ip_address' => '198.51.100.23',
                'user_agent' => 'DummyTestAgent/1.0',
                'successful' => false,
                'created_at' => $now->copy()->subHours(3 + $i * 2),
                'is_dummy' => true,
            ]);
            $failedAttempts++;
        }

        $successLogins = [
            [$admin, $now->copy()->subHours(2)],
            [$superAdmin, $now->copy()->subHour()],
            [$students[0], $now->copy()->subMinutes(30)],
            [$students[1], $now->copy()->subHours(4)],
            [$students[2], $now->copy()->subDay()],
            [$students[3], $now->copy()->subDays(2)],
        ];

        foreach ($successLogins as [$user, $loggedAt]) {
            LoginAttempt::query()->create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => '192.0.2.'.$user->id,
                'user_agent' => 'DummyTestAgent/1.0',
                'successful' => true,
                'created_at' => $loggedAt,
                'is_dummy' => true,
            ]);
            $successfulAttempts++;
        }

        $logDefs = [
            ['material.created', 'Menambah materi "Persamaan Linear Satu Variabel" (data dummy)', $admin, LibraryMaterial::class, null, $now->copy()->subHours(4)],
            ['material.updated', 'Memperbarui materi "Peluang Sederhana" (data dummy)', $admin, LibraryMaterial::class, null, $now->copy()->subHours(3)],
            ['quiz.created', 'Menambah bank soal "Latihan Numerasi Dasar" (data dummy)', $admin, Quiz::class, null, $now->copy()->subHours(6)],
            ['user.created', 'Menambah pengguna '.$students[0]->email.' (data dummy)', $admin, User::class, $students[0]->id, $now->copy()->subDays(1)->setTime(9, 15)],
            ['user.status', 'Mengubah status '.$students[4]->email.' menjadi nonaktif (data dummy)', $admin, User::class, $students[4]->id, $now->copy()->subDays(2)->setTime(13, 20)],
            ['ai.knowledge.created', 'Menambah pengetahuan AI "Membuat Jadwal Belajar di Study Planner" (data dummy)', $superAdmin, AiKnowledgeEntry::class, null, $now->copy()->subDays(3)->setTime(10, 5)],
            ['ai.settings.updated', 'Memperbarui pengaturan AI Assistant (data dummy)', $superAdmin, null, null, $now->copy()->subDays(4)->setTime(11, 0)],
            ['whatsapp.replied', 'Membalas percakapan WhatsApp 6281200000002 (data dummy)', $admin, WhatsappConversation::class, null, $now->copy()->subHours(8)],
            ['password.changed', 'Mengganti password akun dummy', $admin, null, null, $now->copy()->subDays(5)->setTime(8, 30)],
            ['login', 'Login ke Admin Panel (data dummy)', $admin, null, null, $now->copy()->subHours(2)],
            ['login', 'Login ke Admin Panel (data dummy)', $superAdmin, null, null, $now->copy()->subHour()],
            ['login', 'Login siswa '.$students[0]->email.' (data dummy)', $students[0], null, null, $now->copy()->subMinutes(30)],
            ['user.updated', 'Memperbarui profil pengguna dummy', $admin, User::class, $students[1]->id, $now->copy()->subDays(2)->setTime(16, 45)],
            ['question.created', 'Menambah soal latihan (data dummy)', $admin, LibraryQuestion::class, null, $now->copy()->subDays(3)->setTime(14, 10)],
        ];

        $logCount = 0;

        foreach ($logDefs as [$action, $description, $user, $subjectType, $subjectId, $createdAt]) {
            ActivityLog::query()->create([
                'user_id' => $user->id,
                'action' => $action,
                'description' => $description,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'ip_address' => '192.0.2.10',
                'created_at' => $createdAt,
                'is_dummy' => true,
            ]);
            $logCount++;
        }

        return [
            'percobaan_login_gagal' => $failedAttempts,
            'percobaan_login_berhasil' => $successfulAttempts,
            'log_aktivitas' => $logCount,
        ];
    }
}
