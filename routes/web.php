<?php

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
    Route::get('/time-logs/report', [TimeLogController::class, 'report'])->name('time-logs.report');

    // Team Management
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::get('/team/{user}', [TeamController::class, 'show'])->name('team.show');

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
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
