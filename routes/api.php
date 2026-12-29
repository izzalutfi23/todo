<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VerificationController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\TargetController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Internal\BackupController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

Route::middleware('auth:api')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::prefix('profile')->group(function () {
        Route::get('/', [AuthController::class, 'profile']);
        Route::put('/update', [ProfileController::class, 'updateProfile']);
        Route::post('/photo', [ProfileController::class, 'updatePhoto']);
        Route::put('/password', [ProfileController::class, 'updatePassword']);
    });

    Route::prefix('targets')->group(function () {
        Route::get('/', [TargetController::class, 'index']);
        Route::get('/options', [TargetController::class, 'options']);
        Route::get('/archived', [TargetController::class, 'archived']);
        Route::post('/', [TargetController::class, 'store']);
        Route::get('/{id}', [TargetController::class, 'show']);
        Route::put('/{id}', [TargetController::class, 'update']);
        Route::patch('/{id}/status', [TargetController::class, 'updateStatus']);
        Route::patch('/{id}/archive', [TargetController::class, 'archive']);
        Route::patch('/{id}/unarchive', [TargetController::class, 'unarchive']);
        Route::delete('/{id}', [TargetController::class, 'destroy']);
    });

    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::get('/archived', [TaskController::class, 'archived']);
        Route::post('/', [TaskController::class, 'store']);
        Route::get('/{id}', [TaskController::class, 'show']);
        Route::put('/{id}', [TaskController::class, 'update']);
        Route::patch('/{id}/status', [TaskController::class, 'updateStatus']);
        Route::patch('/{id}/archive', [TaskController::class, 'archive']);
        Route::patch('/{id}/unarchive', [TaskController::class, 'unarchive']);
        Route::delete('/{id}', [TaskController::class, 'destroy']);
    });

    Route::prefix('notes')->group(function () {
        Route::get('/', [NoteController::class, 'index']);
        Route::post('/', [NoteController::class, 'store']);
        Route::get('/archived', [NoteController::class, 'archived']);
        Route::get('/{id}', [NoteController::class, 'show']);
        Route::put('/{id}', [NoteController::class, 'update']);
        Route::patch('/{id}/pin', [NoteController::class, 'togglePin']);
        Route::patch('/{id}/archive', [NoteController::class, 'archive']);
        Route::patch('/{id}/unarchive', [NoteController::class, 'unarchive']);
        Route::delete('/{id}', [NoteController::class, 'destroy']);
    });

    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

// Internal: dipanggil cron (GitHub Actions) dengan header X-Backup-Token.
Route::post('/internal/backup/run', [BackupController::class, 'run']);