<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookLoanController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ProfileController;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile & Password Change
    Route::get('/my-profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/my-profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/my-profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Dynamic CRUD Resources
    Route::resource('books', BookController::class);
    Route::resource('students', StudentController::class);
    Route::resource('loans', BookLoanController::class);
    Route::resource('subscriptions', SubscriptionController::class);
});
