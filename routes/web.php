<?php

use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\AiAssistantSettingsController as AdminAiAssistantSettingsController;
use App\Http\Controllers\Admin\AiConversationController as AdminAiConversationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KnowledgeBaseController as AdminKnowledgeBaseController;
use App\Http\Controllers\Admin\LibraryChapterController as AdminLibraryChapterController;
use App\Http\Controllers\Admin\LibraryMaterialController as AdminLibraryMaterialController;
use App\Http\Controllers\Admin\LibraryQuestionController as AdminLibraryQuestionController;
use App\Http\Controllers\Admin\LearningMaterialController as AdminLearningMaterialController;
use App\Http\Controllers\Admin\LibrarySubjectController as AdminLibrarySubjectController;
use App\Http\Controllers\Admin\MaterialCategoryController as AdminMaterialCategoryController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\SecurityController as AdminSecurityController;
use App\Http\Controllers\Admin\SystemSettingController as AdminSystemSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WhatsAppController as AdminWhatsAppController;
use App\Http\Controllers\Admin\WhatsAppInboxApiController;
use App\Http\Controllers\Admin\WhatsAppSettingsController;
use App\Http\Controllers\Admin\WhatsAppStatsController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AiSummaryController;
use App\Http\Controllers\AppVersionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController as StudentDashboardController;
use App\Http\Controllers\GuestAssistantController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LibraryActionController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LibraryQuizController;
use App\Http\Controllers\LibraryTutorController;
use App\Http\Controllers\MaterialActionController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudyAnalyticsController;
use App\Http\Controllers\StudyGoalController;
use App\Http\Controllers\StudyPlannerController;
use App\Http\Controllers\StudyScheduleController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\StudyTaskController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

// Chatbot publik untuk halaman Login/Register. Tanpa login, tanpa penyimpanan DB.
Route::post('/guest-assistant/messages', [GuestAssistantController::class, 'send'])
    ->middleware('throttle:guest-assistant')
    ->name('guest-assistant.send');

Route::get('/avatars/{user}', [ProfilePhotoController::class, 'show'])->name('profile.avatar.show');

// Cek versi terbaru untuk aplikasi Android (APK). Publik, tanpa login.
Route::get('/app/version', AppVersionController::class)->name('app.version');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:6,1');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');

    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifikasi/{notification}', [NotificationController::class, 'open'])->whereNumber('notification')->name('notifications.open');
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'read'])->whereNumber('notification')->name('notifications.read');

    Route::get('/study-planner', [StudyPlannerController::class, 'index'])->name('study-planner');

    Route::prefix('study-planner')->name('study-planner.')->group(function () {
        Route::get('/schedules/create', [StudyScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/schedules', [StudyScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/schedules/{schedule}/edit', [StudyScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/schedules/{schedule}', [StudyScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [StudyScheduleController::class, 'destroy'])->name('schedules.destroy');

        Route::get('/tasks/create', [StudyTaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [StudyTaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}/edit', [StudyTaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/tasks/{task}', [StudyTaskController::class, 'update'])->name('tasks.update');
        Route::patch('/tasks/{task}/status', [StudyTaskController::class, 'updateStatus'])->name('tasks.status');
        Route::delete('/tasks/{task}', [StudyTaskController::class, 'destroy'])->name('tasks.destroy');

        Route::get('/goals/create', [StudyGoalController::class, 'create'])->name('goals.create');
        Route::post('/goals', [StudyGoalController::class, 'store'])->name('goals.store');
        Route::get('/goals/{goal}/edit', [StudyGoalController::class, 'edit'])->name('goals.edit');
        Route::put('/goals/{goal}', [StudyGoalController::class, 'update'])->name('goals.update');
        Route::delete('/goals/{goal}', [StudyGoalController::class, 'destroy'])->name('goals.destroy');

        Route::get('/sessions/create', [StudySessionController::class, 'create'])->name('sessions.create');
        Route::post('/sessions', [StudySessionController::class, 'store'])->name('sessions.store');
        Route::delete('/sessions/{session}', [StudySessionController::class, 'destroy'])->name('sessions.destroy');
    });

    // Materi Belajar AI — katalog materi, generator AI, dan AI Tutor.
    Route::prefix('materi-belajar')->name('materials.')->group(function () {
        Route::get('/', [MaterialController::class, 'index'])->name('index');
        Route::get('/buat', [MaterialController::class, 'create'])->name('create');
        Route::post('/buat', [MaterialController::class, 'store'])
            ->middleware(['throttle:ai-generate', 'email.verified'])
            ->name('store');

        Route::get('/{type}/{material}', [MaterialController::class, 'show'])
            ->whereIn('type', ['materi', 'ai'])
            ->name('show');

        Route::post('/{type}/{material}/favorit', [MaterialActionController::class, 'toggleFavorite'])
            ->whereIn('type', ['materi', 'ai'])
            ->name('favorite');
        Route::post('/{type}/{material}/progres', [MaterialActionController::class, 'updateProgress'])
            ->whereIn('type', ['materi', 'ai'])
            ->name('progress');
        Route::post('/{type}/{material}/ringkasan', [MaterialActionController::class, 'summarize'])
            ->whereIn('type', ['materi', 'ai'])
            ->middleware(['throttle:ai-generate', 'email.verified'])
            ->name('summary');
        Route::post('/{type}/{material}/tanya', [MaterialActionController::class, 'ask'])
            ->whereIn('type', ['materi', 'ai'])
            ->middleware(['throttle:ai-assist', 'email.verified'])
            ->name('ask');
        Route::post('/{type}/{material}/kuis', [MaterialActionController::class, 'quiz'])
            ->whereIn('type', ['materi', 'ai'])
            ->middleware(['throttle:ai-generate', 'email.verified'])
            ->name('quiz');
        Route::post('/{type}/{material}/planner', [MaterialActionController::class, 'addToPlanner'])
            ->whereIn('type', ['materi', 'ai'])
            ->name('planner');
    });

    // Perpustakaan Materi Pembelajaran — konten permanen, latihan bab, progres, AI Tutor.
    Route::prefix('perpustakaan')->name('library.')->group(function () {
        Route::get('/', [LibraryController::class, 'index'])->name('index');
        Route::get('/riwayat', [LibraryQuizController::class, 'history'])->name('history');
        Route::get('/mapel/{subject:slug}', [LibraryController::class, 'showSubject'])->name('subject');
        Route::get('/materi/{material}', [LibraryController::class, 'showMaterial'])->name('material');

        Route::post('/materi/{material}/progres', [LibraryActionController::class, 'updateProgress'])->name('material.progress');
        Route::post('/materi/{material}/favorit', [LibraryActionController::class, 'toggleFavorite'])->name('material.favorite');
        Route::post('/materi/{material}/waktu', [LibraryActionController::class, 'addTime'])->name('material.time');
        Route::post('/materi/{material}/tutor', [LibraryTutorController::class, 'ask'])
            ->middleware(['throttle:ai-assist', 'email.verified'])
            ->name('material.tutor');

        Route::get('/bab/{chapter}/latihan', [LibraryQuizController::class, 'start'])->name('practice.start');
        Route::get('/latihan/{attempt}', [LibraryQuizController::class, 'show'])->name('practice.show');
        Route::post('/latihan/{attempt}', [LibraryQuizController::class, 'submit'])->name('practice.submit');
        Route::get('/latihan/{attempt}/hasil', [LibraryQuizController::class, 'result'])->name('practice.result');
    });

    // AI Assistant — halaman chat, riwayat percakapan, dan jawaban Gemini.
    Route::prefix('ai-assistant')->name('ai-assistant.')->group(function () {
        Route::get('/', [AiAssistantController::class, 'index'])->name('index');
        Route::get('/conversations/{conversation}', [AiAssistantController::class, 'show'])->name('conversations.show');
        Route::delete('/conversations/{conversation}', [AiAssistantController::class, 'destroy'])->name('conversations.destroy');
        Route::post('/conversations/{conversation}/regenerate', [AiAssistantController::class, 'regenerate'])
            ->middleware(['throttle:15,1', 'email.verified'])
            ->name('conversations.regenerate');
        Route::post('/messages', [AiAssistantController::class, 'send'])
            ->middleware(['throttle:20,1', 'email.verified'])
            ->name('messages.send');
        Route::post('/messages/stream', [AiAssistantController::class, 'streamSend'])
            ->middleware(['throttle:20,1', 'email.verified'])
            ->name('messages.stream');
    });

    Route::get('/study-analytics', [StudyAnalyticsController::class, 'index'])->name('study-analytics');

    // Rangkuman AI — hanya rangkuman milik pengguna yang sedang login.
    Route::prefix('rangkuman')->name('summaries.')->group(function () {
        Route::get('/', [AiSummaryController::class, 'index'])->name('index');
        Route::post('/', [AiSummaryController::class, 'store'])
            ->middleware(['throttle:ai-generate', 'email.verified'])
            ->name('store');
        Route::get('/{summary}', [AiSummaryController::class, 'show'])->name('show');
        Route::delete('/{summary}', [AiSummaryController::class, 'destroy'])->name('destroy');
        Route::get('/{summary}/unduh', [AiSummaryController::class, 'download'])->name('download');
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfilePhotoController::class, 'update'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfilePhotoController::class, 'destroy'])->name('profile.avatar.destroy');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/password', [PasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('settings.password');
    Route::post('/settings/language', [LanguageController::class, 'update'])->name('settings.language');

    // Verifikasi email akun.
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Latihan Soal (Practice Quiz)
    Route::prefix('quiz')->name('quiz.')->group(function () {
        Route::get('/', [QuizController::class, 'index'])->name('index');
        Route::get('/start', [QuizController::class, 'create'])->name('create');
        Route::post('/start', [QuizController::class, 'store'])->name('store');
        Route::get('/history', [QuizController::class, 'history'])->name('history');

        Route::get('/attempts/{attempt}', [QuizAttemptController::class, 'show'])->name('attempt');
        Route::post('/attempts/{attempt}/submit', [QuizAttemptController::class, 'submit'])->name('attempt.submit');
        Route::get('/attempts/{attempt}/result', [QuizAttemptController::class, 'result'])->name('attempt.result');
        Route::get('/attempts/{attempt}/review', [QuizAttemptController::class, 'review'])->name('attempt.review');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// Admin Panel — hanya untuk akun berrole admin yang aktif.
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/pengguna/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/pengguna/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/pengguna/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');
    Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/materi', [AdminMaterialController::class, 'index'])->name('materials.index');
    Route::get('/materi/create', [AdminMaterialController::class, 'create'])->name('materials.create');
    Route::post('/materi', [AdminMaterialController::class, 'store'])->name('materials.store');
    Route::get('/materi/{material}', [AdminMaterialController::class, 'show'])->name('materials.show');
    Route::get('/materi/{material}/edit', [AdminMaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/materi/{material}', [AdminMaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materi/{material}', [AdminMaterialController::class, 'destroy'])->name('materials.destroy');

    // Materi Belajar terpadu — sumber data sama dengan halaman siswa, dengan bantuan AI opsional.
    Route::prefix('materi-belajar')->name('learning.')->group(function () {
        Route::get('/', [AdminLearningMaterialController::class, 'index'])->name('index');
        Route::get('/create', [AdminLearningMaterialController::class, 'create'])->name('create');
        Route::post('/', [AdminLearningMaterialController::class, 'store'])->name('store');
        Route::post('/bantuan-ai', [AdminLearningMaterialController::class, 'aiDraft'])
            ->middleware('throttle:ai-generate')
            ->name('ai');
        Route::get('/{material}/edit', [AdminLearningMaterialController::class, 'edit'])->name('edit');
        Route::put('/{material}', [AdminLearningMaterialController::class, 'update'])->name('update');
        Route::delete('/{material}', [AdminLearningMaterialController::class, 'destroy'])->name('destroy');
    });

    Route::get('/kategori', [AdminMaterialCategoryController::class, 'index'])->name('categories.index');
    Route::get('/kategori/create', [AdminMaterialCategoryController::class, 'create'])->name('categories.create');
    Route::post('/kategori', [AdminMaterialCategoryController::class, 'store'])->name('categories.store');
    Route::get('/kategori/{category}/edit', [AdminMaterialCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/kategori/{category}', [AdminMaterialCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminMaterialCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pengaturan', [AdminSystemSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSystemSettingController::class, 'update'])->name('settings.update');

    Route::get('/kuis', [AdminQuizController::class, 'index'])->name('quizzes.index');
    Route::get('/kuis/create', [AdminQuizController::class, 'create'])->name('quizzes.create');
    Route::post('/kuis', [AdminQuizController::class, 'store'])->name('quizzes.store');
    Route::get('/kuis/{quiz}', [AdminQuizController::class, 'show'])->name('quizzes.show');
    Route::get('/kuis/{quiz}/edit', [AdminQuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('/kuis/{quiz}', [AdminQuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/kuis/{quiz}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');

    Route::get('/kuis/{quiz}/soal/create', [AdminQuestionController::class, 'create'])->name('questions.create');
    Route::post('/kuis/{quiz}/soal', [AdminQuestionController::class, 'store'])->name('questions.store');
    Route::get('/kuis/{quiz}/soal/{question}/edit', [AdminQuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/kuis/{quiz}/soal/{question}', [AdminQuestionController::class, 'update'])->name('questions.update');
    Route::delete('/kuis/{quiz}/soal/{question}', [AdminQuestionController::class, 'destroy'])->name('questions.destroy');

    Route::get('/keamanan', [AdminSecurityController::class, 'index'])->name('security.index');
    Route::delete('/keamanan/pengguna/{user}/sesi', [AdminSecurityController::class, 'destroySessions'])->name('security.sessions.destroy');

    // WhatsApp AI Customer Service — dashboard CS, inbox, panel chat, pengaturan.
    Route::prefix('whatsapp')->name('whatsapp.')->group(function () {
        Route::get('/', [AdminWhatsAppController::class, 'dashboard'])->name('dashboard');
        Route::get('/inbox', [AdminWhatsAppController::class, 'inbox'])->name('inbox');
        Route::get('/inbox/{conversation}', [AdminWhatsAppController::class, 'conversation'])->name('conversation');
        Route::get('/pengaturan', [AdminWhatsAppController::class, 'settings'])->name('settings');
    });

    // AI Assistant — Knowledge Base, pengaturan, dan riwayat percakapan.
    Route::prefix('ai-assistant')->name('ai-assistant.')->group(function () {
        Route::get('/pengetahuan', [AdminKnowledgeBaseController::class, 'index'])->name('knowledge.index');
        Route::get('/pengetahuan/create', [AdminKnowledgeBaseController::class, 'create'])->name('knowledge.create');
        Route::post('/pengetahuan', [AdminKnowledgeBaseController::class, 'store'])->name('knowledge.store');
        Route::get('/pengetahuan/{entry}/edit', [AdminKnowledgeBaseController::class, 'edit'])->name('knowledge.edit');
        Route::put('/pengetahuan/{entry}', [AdminKnowledgeBaseController::class, 'update'])->name('knowledge.update');
        Route::delete('/pengetahuan/{entry}', [AdminKnowledgeBaseController::class, 'destroy'])->name('knowledge.destroy');

        Route::get('/pengaturan', [AdminAiAssistantSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [AdminAiAssistantSettingsController::class, 'update'])->name('settings.update');

        Route::get('/percakapan', [AdminAiConversationController::class, 'index'])->name('conversations.index');
        Route::get('/percakapan/{conversation}', [AdminAiConversationController::class, 'show'])->name('conversations.show');
    });

    // Perpustakaan Materi — pengelolaan konten khusus Super Admin aktif.
    Route::middleware('super_admin')->prefix('perpustakaan')->name('library.')->group(function () {
        Route::get('/', [AdminLibrarySubjectController::class, 'index'])->name('subjects.index');
        Route::get('/mapel/create', [AdminLibrarySubjectController::class, 'create'])->name('subjects.create');
        Route::post('/mapel', [AdminLibrarySubjectController::class, 'store'])->name('subjects.store');
        Route::get('/mapel/{subject}/edit', [AdminLibrarySubjectController::class, 'edit'])->name('subjects.edit');
        Route::put('/mapel/{subject}', [AdminLibrarySubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/mapel/{subject}', [AdminLibrarySubjectController::class, 'destroy'])->name('subjects.destroy');
        Route::patch('/mapel/{subject}/publikasi', [AdminLibrarySubjectController::class, 'publish'])->name('subjects.publish');

        Route::get('/mapel/{subject}/bab', [AdminLibraryChapterController::class, 'index'])->name('chapters.index');
        Route::get('/mapel/{subject}/bab/create', [AdminLibraryChapterController::class, 'create'])->name('chapters.create');
        Route::post('/mapel/{subject}/bab', [AdminLibraryChapterController::class, 'store'])->name('chapters.store');
        Route::get('/bab/{chapter}', [AdminLibraryChapterController::class, 'show'])->name('chapters.show');
        Route::get('/bab/{chapter}/edit', [AdminLibraryChapterController::class, 'edit'])->name('chapters.edit');
        Route::put('/bab/{chapter}', [AdminLibraryChapterController::class, 'update'])->name('chapters.update');
        Route::delete('/bab/{chapter}', [AdminLibraryChapterController::class, 'destroy'])->name('chapters.destroy');
        Route::patch('/bab/{chapter}/publikasi', [AdminLibraryChapterController::class, 'publish'])->name('chapters.publish');

        Route::get('/bab/{chapter}/materi/create', [AdminLibraryMaterialController::class, 'create'])->name('materials.create');
        Route::post('/bab/{chapter}/materi', [AdminLibraryMaterialController::class, 'store'])->name('materials.store');
        Route::get('/materi/{material}/edit', [AdminLibraryMaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/materi/{material}', [AdminLibraryMaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materi/{material}', [AdminLibraryMaterialController::class, 'destroy'])->name('materials.destroy');
        Route::patch('/materi/{material}/publikasi', [AdminLibraryMaterialController::class, 'publish'])->name('materials.publish');

        Route::get('/bab/{chapter}/soal/create', [AdminLibraryQuestionController::class, 'create'])->name('questions.create');
        Route::post('/bab/{chapter}/soal', [AdminLibraryQuestionController::class, 'store'])->name('questions.store');
        Route::get('/soal/{question}/edit', [AdminLibraryQuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/soal/{question}', [AdminLibraryQuestionController::class, 'update'])->name('questions.update');
        Route::delete('/soal/{question}', [AdminLibraryQuestionController::class, 'destroy'])->name('questions.destroy');
    });

    Route::get('/akun', [AdminAccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun/password', [AdminAccountController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('account.password');

    // WhatsApp CS — API JSON untuk inbox admin (dipakai frontend Agent 2).
    // Otorisasi admin sudah dijamin middleware grup ini (auth + active + admin).
    Route::prefix('whatsapp/api')->name('whatsapp.api.')->middleware('throttle:whatsapp-admin')->group(function () {
        Route::get('/stats', WhatsAppStatsController::class)->name('stats');
        Route::get('/settings', WhatsAppSettingsController::class)->name('settings');

        Route::get('/conversations', [WhatsAppInboxApiController::class, 'index'])->name('conversations.index');
        Route::get('/conversations/{conversation}', [WhatsAppInboxApiController::class, 'show'])->name('conversations.show');
        Route::get('/conversations/{conversation}/messages', [WhatsAppInboxApiController::class, 'messages'])->name('conversations.messages');
        Route::post('/conversations/{conversation}/messages', [WhatsAppInboxApiController::class, 'reply'])
            ->middleware('throttle:whatsapp-reply')
            ->name('conversations.reply');
        Route::patch('/conversations/{conversation}/mode', [WhatsAppInboxApiController::class, 'updateMode'])->name('conversations.mode');
        Route::patch('/conversations/{conversation}/status', [WhatsAppInboxApiController::class, 'updateStatus'])->name('conversations.status');
    });
});
