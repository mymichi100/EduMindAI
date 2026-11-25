<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\StudyAnalyticsController;
use App\Http\Controllers\StudyPlannerController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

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
    Route::get('/study-analytics', [StudyAnalyticsController::class, 'index'])->name('study-analytics');
    Route::view('/profile', 'profile')->name('profile');
    Route::post('/profile/avatar', [ProfilePhotoController::class, 'update'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfilePhotoController::class, 'destroy'])->name('profile.avatar.destroy');
    Route::view('/settings', 'settings')->name('settings');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
