<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskTimecardController;
use App\Http\Controllers\TaskAttachmentController;
use App\Http\Controllers\TimeLogController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\UserTimePerformanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::resource('projects', ProjectController::class);

    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::get('/kanban', [TaskController::class, 'kanban'])->name('tasks.kanban');
    Route::post('/tasks/{task}/comments', [TaskController::class, 'addComment'])->name('tasks.comments.store');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update-status');
    Route::patch('/tasks/{task}/progress', [TaskController::class, 'updateProgress'])->name('tasks.update-progress');
    
    // Task Timecards
    Route::post('/tasks/{task}/timecards', [TaskTimecardController::class, 'store'])->name('tasks.timecards.store');
    Route::put('/tasks/{task}/timecards/{timeLog}', [TaskTimecardController::class, 'update'])->name('tasks.timecards.update');
    Route::delete('/tasks/{task}/timecards/{timeLog}', [TaskTimecardController::class, 'destroy'])->name('tasks.timecards.destroy');
    
    // Task Attachments
    Route::post('/tasks/{task}/attachments', [TaskAttachmentController::class, 'store'])->name('tasks.attachments.store');
    Route::get('/attachments/{attachment}/download', [TaskAttachmentController::class, 'download'])->name('attachments.download');
    Route::delete('/tasks/{task}/attachments/{attachment}', [TaskAttachmentController::class, 'destroy'])->name('tasks.attachments.destroy');

    // Time Tracking
    Route::get('/time-tracker', [TimeLogController::class, 'index'])->name('time-logs.index');
    Route::post('/time-logs/start/{task}', [TimeLogController::class, 'start'])->name('time-logs.start');
    Route::post('/time-logs/stop/{timeLog}', [TimeLogController::class, 'stop'])->name('time-logs.stop');
    Route::put('/time-logs/{timeLog}', [TimeLogController::class, 'update'])->name('time-logs.update');
    Route::delete('/time-logs/{timeLog}', [TimeLogController::class, 'destroy'])->name('time-logs.destroy');
    Route::get('/time-logs/report', [TimeLogController::class, 'report'])->name('time-logs.report');

    // Holidays Management
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::get('/holidays/{holiday}', [HolidayController::class, 'show'])->name('holidays.show');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // User Time Performance
    Route::get('/user-performance', [UserTimePerformanceController::class, 'index'])->name('user-performance.index');
    Route::get('/user-performance/export', [UserTimePerformanceController::class, 'export'])->name('user-performance.export');

    // Team Management
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::get('/team/{user}', [TeamController::class, 'show'])->name('team.show');
    Route::middleware('can:manageTeam,App\Models\User')->group(function () {
        Route::post('/team', [TeamController::class, 'store'])->name('team.store');
        Route::put('/team/{user}', [TeamController::class, 'update'])->name('team.update');
        Route::delete('/team/{user}', [TeamController::class, 'destroy'])->name('team.destroy');
    });

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/project/{project}', [ReportController::class, 'project'])->name('reports.project');
    Route::get('/reports/user/{user}', [ReportController::class, 'user'])->name('reports.user');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Settings
    Route::middleware('can:manageTeam,App\Models\User')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        
        Route::middleware('can:managePermissions,App\Models\User')->group(function () {
            Route::get('/permissions', [AdminController::class, 'permissions'])->name('permissions');
            Route::post('/permissions/assign', [AdminController::class, 'assignPermission'])->name('permissions.assign');
            Route::post('/permissions/revoke', [AdminController::class, 'revokePermission'])->name('permissions.revoke');
            Route::get('/audit-log', [AdminController::class, 'auditLog'])->name('audit');
        });
    });
});

require __DIR__.'/auth.php';
