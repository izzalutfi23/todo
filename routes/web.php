<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Web\ResetPasswordController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TargetController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\NoteController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Middleware\AdminWebMiddleware;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return redirect('admin/login');
});

// Menyajikan media publik (foto profil) dari storage privat (Backblaze B2).
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Root /admin - redirect based on auth
    Route::get('/', function () {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.login');
    })->name('index');

    // Guest admin routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('authenticate');
    });

    // Protected admin routes
    Route::middleware(AdminWebMiddleware::class)->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/deleted', [UserController::class, 'deleted'])->name('deleted');
            Route::get('/{id}', [UserController::class, 'show'])->name('show');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/restore', [UserController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force', [UserController::class, 'forceDelete'])->name('forceDelete');
        });

        // Targets
        Route::get('/targets', [TargetController::class, 'index'])->name('targets');
        Route::delete('/targets/{id}', [TargetController::class, 'destroy'])->name('targets.destroy');

        // Tasks
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
        Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');

        // Notes
        Route::get('/notes', [NoteController::class, 'index'])->name('notes');
        Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->name('notes.destroy');

        // Statistics
        Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');

        // Activity Log
        Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
        Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    });
});

Route::prefix('artisan')->group(function () {
    Route::get('/storage-link', function () {
        Artisan::call('storage:link');
        return 'Storage link berhasil dibuat:<br>' . nl2br(Artisan::output());
    });

    Route::get('/clear-cache', function () {
        Artisan::call('optimize:clear');
        return 'Semua cache berhasil dibersihkan:<br>' . nl2br(Artisan::output());
    });

    Route::get('/migrate', function () {
        Artisan::call('migrate', ['--force' => true]);
        return 'Migrasi database selesai:<br>' . nl2br(Artisan::output());
    });

    Route::get('/passport-install', function () {
        Artisan::call('passport:install', ['--force' => true]);
        return 'Passport install selesai:<br>' . nl2br(Artisan::output());
    });
});
