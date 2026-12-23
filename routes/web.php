<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScheduleDayController;
use App\Http\Controllers\ScheduleSettingsController;
use App\Http\Controllers\SetupWizardController;
use App\Http\Controllers\ShiftController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (or login)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Public Project Documentation / Feature Overview
Route::get('/docs/{section?}', fn (?string $section = 'dashboard') => view('docs.overview', [
    'section' => in_array($section, ['dashboard', 'shifts', 'break-rules', 'excel-grid', 'analytics'], true) ? $section : 'dashboard',
]))->name('docs.overview');

// Notes Interactive Pages (Loaded inside iframe) — login required
Route::get('/notes/page/{page}', [NoteController::class, 'showPage'])->middleware('auth')->name('notes.page');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Per-user client state (owner = session user only)
    Route::get('/api/timer/state', [\App\Http\Controllers\ActivityLogController::class, 'timerState'])->name('api.timer.state');
    Route::post('/api/timer/start', [\App\Http\Controllers\ActivityLogController::class, 'timerStart'])->name('api.timer.start');
    Route::post('/api/timer/stop', [\App\Http\Controllers\ActivityLogController::class, 'timerStop'])->name('api.timer.stop');
    Route::get('/api/activities', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('api.activities.index');
    Route::post('/api/activities', [\App\Http\Controllers\ActivityLogController::class, 'store'])->name('api.activities.store');
    Route::get('/api/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('api.notifications.index');
    Route::post('/api/notifications', [\App\Http\Controllers\NotificationController::class, 'store'])->name('api.notifications.store');
    Route::patch('/api/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('api.notifications.readAll');
    Route::patch('/api/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('api.notifications.read');
    Route::delete('/api/notifications/{notification}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('api.notifications.destroy');
    Route::delete('/api/notifications', [\App\Http\Controllers\NotificationController::class, 'clearAll'])->name('api.notifications.clear');
    Route::get('/api/me/profile', [SetupWizardController::class, 'meProfile'])->name('api.me.profile');
    Route::put('/api/me/income', [SetupWizardController::class, 'updateIncome'])->name('api.me.income');
    Route::get('/api/user-data', [\App\Http\Controllers\UserDataController::class, 'index'])->name('api.user-data.index');
    Route::get('/api/user-data/{key}', [\App\Http\Controllers\UserDataController::class, 'show'])->name('api.user-data.show');
    Route::put('/api/user-data/{key}', [\App\Http\Controllers\UserDataController::class, 'update'])->name('api.user-data.update');

    // First-Time Setup Wizard
    Route::get('/setup', [SetupWizardController::class, 'index'])->name('setup.wizard');
    Route::post('/setup', [SetupWizardController::class, 'store'])->name('setup.store');

    // User Profile & Settings
    Route::get('/profile', fn () => redirect()->route('settings.schedule'))->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Core SaaS Application Features (Requires completed setup)
    Route::middleware('setup.completed')->group(function () {
        // Main Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Schedules Management
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/schedules/{schedule}', [ScheduleController::class, 'show'])->name('schedules.show');
        Route::post('/schedules/{schedule}/set-active', [ScheduleController::class, 'setActive'])->name('schedules.setActive');
        Route::get('/schedules/{schedule}/export/excel', [ScheduleController::class, 'exportExcel'])->name('schedules.export.excel');
        Route::get('/schedules/{schedule}/export/csv', [ScheduleController::class, 'exportCsv'])->name('schedules.export.csv');
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

        // Excel-Style Schedule Grid AJAX Actions
        Route::put('/schedule-days/{day}', [ScheduleDayController::class, 'update'])->name('schedule-days.update');
        Route::delete('/schedule-days/{day}', [ScheduleDayController::class, 'destroy'])->name('schedule-days.destroy');
        Route::post('/schedule-days', [ScheduleDayController::class, 'store'])->name('schedule-days.store');
        Route::post('/schedule-days/{day}/copy-previous', [ScheduleDayController::class, 'copyPreviousDay'])->name('schedule-days.copy-previous');
        Route::post('/schedule-days/bulk-update', [ScheduleDayController::class, 'bulkUpdate'])->name('schedule-days.bulk-update');

        // Custom Shifts Management
        Route::patch('/shifts/{shift}/toggle', [ShiftController::class, 'toggle'])->name('shifts.toggle');
        Route::resource('shifts', ShiftController::class);

        // Notes Management
        Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
        Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
        Route::patch('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
        Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
        Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');

        // Settings Management
        Route::get('/settings', [ScheduleSettingsController::class, 'index'])->name('settings.index');
        Route::get('/settings/schedule', [ScheduleSettingsController::class, 'index'])->name('settings.schedule');
        Route::put('/settings/schedule', [ScheduleSettingsController::class, 'update'])->name('settings.schedule.update');
        Route::post('/settings/account', [ScheduleSettingsController::class, 'updateAccount'])->name('settings.account.update');

        // Calendar View
        Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

        // Analytics & Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        // Shift Attendance API (Server-side Source of Truth)
        Route::get('/api/attendance/status', [\App\Http\Controllers\AttendanceApiController::class, 'status'])->name('api.attendance.status');
        Route::post('/api/attendance/check-in', [\App\Http\Controllers\AttendanceApiController::class, 'checkIn'])->name('api.attendance.check-in');
        Route::post('/api/attendance/office-verify', [\App\Http\Controllers\AttendanceApiController::class, 'officeVerify'])->name('api.attendance.office-verify');
        Route::post('/api/attendance/update', [\App\Http\Controllers\AttendanceApiController::class, 'update'])->name('api.attendance.update');
    });
});

// Interactive Phone View Preview (390x844)
Route::get('/phone', fn () => view('phone-preview'))->name('phone.preview');
