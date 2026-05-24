<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;

Route::get('/', function () { return view('welcome'); });

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Password Reset Flow
    Route::get('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showRequestForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'sendOtp'])->name('password.email');
    Route::get('/verify-otp', [\App\Http\Controllers\ForgotPasswordController::class, 'showVerifyForm'])->name('password.verify');
    Route::post('/verify-otp', [\App\Http\Controllers\ForgotPasswordController::class, 'verifyOtp'])->name('password.verify.post');
    Route::get('/reset-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Clubs & Events
    Route::get('/clubs', [ClubController::class, 'index'])->name('clubs.index');
    Route::post('/clubs', [ClubController::class, 'store'])->name('clubs.store');
    Route::post('/clubs/{id}/join', [ClubController::class, 'join'])->name('clubs.join');
    Route::get('/events/{club_id?}', [EventController::class, 'index'])->name('events.index');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');

    // Social Interactions Feed
    Route::get('/feed', [FeedController::class, 'index'])->name('feed.index');
    Route::post('/feed/post', [FeedController::class, 'storePost'])->name('feed.post.store');
    Route::post('/feed/comment', [FeedController::class, 'storeComment'])->name('feed.comment.store');
    Route::post('/feed/post/{id}/like', [FeedController::class, 'like'])->name('feed.post.like');

    // PHASE 5: Messaging Flow Route Paths
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/fetch', [MessageController::class, 'fetch'])->name('messages.fetch');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

    // PHASE 6: Alerts & Notification Center
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');

    // PHASE 7: Advanced Governance    // Administrative Backend System Dashboard
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/requests/{id}/approve', [AdminController::class, 'approveRequest'])->name('admin.approve');
    Route::post('/admin/requests/{id}/reject', [AdminController::class, 'rejectRequest'])->name('admin.reject');
    Route::post('/admin/club/settings', [AdminController::class, 'updateClubSettings'])->name('admin.club.settings');
});