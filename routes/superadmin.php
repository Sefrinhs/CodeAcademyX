<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\UserController as SuperAdminUserController;
use App\Http\Controllers\SuperAdmin\InstructorRequestController;
use App\Http\Controllers\SuperAdmin\CourseReviewController;
use App\Http\Controllers\SuperAdmin\EnrollmentController as SuperAdminEnrollmentController;
use App\Http\Controllers\SuperAdmin\TransactionController as SuperAdminTransactionController;
use App\Http\Controllers\SuperAdmin\ReportsController as SuperAdminReportsController;
use App\Http\Controllers\SuperAdmin\SettingsController as SuperAdminSettingsController;
use App\Http\Middleware\RoleMiddleware;

Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['auth', RoleMiddleware::class . ':superadmin'])
    ->group(function () {

        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Users
        Route::get('/users', [SuperAdminUserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [SuperAdminUserController::class, 'store'])
            ->name('users.store');

        Route::put('/users/{user}', [SuperAdminUserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [SuperAdminUserController::class, 'destroy'])
            ->name('users.destroy');

        Route::post('/users/{user}/toggle', [SuperAdminUserController::class, 'toggleActive'])
            ->name('users.toggle');

        Route::post('/users/{user}/reset-password', [SuperAdminUserController::class, 'resetPassword'])
            ->name('users.reset');

        // Instructor Request
        Route::get('/instructor-requests', [InstructorRequestController::class, 'index'])
            ->name('instructor_requests.index');

        Route::get('/instructor-requests/{application}', [InstructorRequestController::class, 'show'])
            ->name('instructor_requests.show');

        Route::post('/instructor-requests/{application}/approve',
            [InstructorRequestController::class, 'approve'])
            ->name('instructor_requests.approve');

        Route::post('/instructor-requests/{application}/reject',
            [InstructorRequestController::class, 'reject'])
            ->name('instructor_requests.reject');

        // Course Review
        Route::get('/courses', [CourseReviewController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/{course}', [CourseReviewController::class, 'show'])
            ->name('courses.show');

        Route::patch('/courses/{course}/approve', [CourseReviewController::class, 'approve'])
            ->name('courses.approve');

        Route::patch('/courses/{course}/reject', [CourseReviewController::class, 'reject'])
            ->name('courses.reject');

        Route::get('/courses/{course}/edit', [CourseReviewController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [CourseReviewController::class, 'update'])
            ->name('courses.update');

        Route::delete('/courses/{course}', [CourseReviewController::class, 'destroy'])
            ->name('courses.destroy');

        // Transactions
        Route::get('/transactions', [SuperAdminTransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/export', [SuperAdminTransactionController::class, 'exportCsv'])
            ->name('transactions.export');

        // Student Progress / Enrollments
        Route::get('/enrollments', [SuperAdminEnrollmentController::class, 'index'])
            ->name('enrollments.index');

        // Reports
        Route::get('/reports', [SuperAdminReportsController::class, 'index'])
            ->name('reports.index');

        // Settings
        Route::get('/settings', [SuperAdminSettingsController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SuperAdminSettingsController::class, 'update'])
            ->name('settings.update');
    });
