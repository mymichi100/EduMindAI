<?php

use App\Http\Controllers\AppVersionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudyAnalyticsController;
use App\Http\Controllers\StudyGoalController;
use App\Http\Controllers\StudyPlannerController;
use App\Http\Controllers\StudyScheduleController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\StudyTaskController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::get('/avatars/{user}', [ProfilePhotoController::class, 'show'])->name('profile.avatar.show');

// Cek versi terbaru untuk aplikasi Android (APK). Publik, tanpa login.
Route::get('/app/version', AppVersionController::class)->name('app.version');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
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

    Route::get('/study-analytics', [StudyAnalyticsController::class, 'index'])->name('study-analytics');
    Route::view('/profile', 'profile')->name('profile');
    Route::post('/profile/avatar', [ProfilePhotoController::class, 'update'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfilePhotoController::class, 'destroy'])->name('profile.avatar.destroy');
    Route::view('/settings', 'settings')->name('settings');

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
