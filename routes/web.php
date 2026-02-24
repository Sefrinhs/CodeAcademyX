<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| FRONT (Student Controllers)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseRatingController;

/*
|--------------------------------------------------------------------------
| PARTNERSHIP
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\PartnershipRequestController;

/*
|--------------------------------------------------------------------------
| SUPERADMIN
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| PAYMENTS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Instructor\InstructorApplyController;

/*
|--------------------------------------------------------------------------
| MIDDLEWARE
|--------------------------------------------------------------------------
*/
use App\Http\Middleware\RoleMiddleware;


/*
|--------------------------------------------------------------------------
| LANDING → LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));


/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('auth.google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('auth.google.callback');


/*
|--------------------------------------------------------------------------
| PUBLIC — INSTRUCTOR APPLY FORM
|--------------------------------------------------------------------------
*/
Route::get('/instructor/apply', [InstructorApplyController::class, 'create'])
    ->name('instructor.apply');

Route::post('/instructor/apply', [InstructorApplyController::class, 'store'])
    ->name('instructor.apply.store');


/*
|--------------------------------------------------------------------------
| AUTH AREA (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | STUDENT DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/student/dashboard', [DashboardController::class, 'index'])
        ->name('student.dashboard');

    /*
    |--------------------------------------------------------------------------
    | AUTO REDIRECT DASHBOARD BY ROLE
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $u = Auth::user();

        return match ($u->role) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'instructor' => redirect()->route('instructor.dashboard'),
            default      => redirect()->route('student.dashboard'),
        };
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | STUDENT FEATURES
    |--------------------------------------------------------------------------
    */

    // Marketplace
    Route::get('/marketplace', [CourseController::class, 'index'])
        ->name('marketplace');

    // Course browsing
    Route::resource('courses', CourseController::class)
        ->only(['index', 'show']);

    // Learning page
    Route::get('/courses/{course}/learn', [CourseController::class, 'learn'])
        ->name('courses.learn');

    Route::post('/courses/{course}/rate', [CourseRatingController::class, 'store'])
        ->name('courses.rate');

    // My Courses
    Route::get('/my-courses', [EnrollmentController::class, 'index'])
        ->name('enroll.index');

    // Progress
    Route::get('/progress', [ProgressController::class, 'index'])
        ->name('progress.index');
    
    Route::post('/courses/{course}/lessons/{lesson}/complete', [ProgressController::class, 'markComplete'])
        ->name('progress.complete');


    /*
    |--------------------------------------------------------------------------
    | FORUM / MESSAGES
    |--------------------------------------------------------------------------
    */
    Route::get('/messages', [ForumController::class, 'index'])
        ->name('messages.index');

    Route::get('/messages/create', [ForumController::class, 'create'])
        ->name('messages.create');

    Route::post('/messages', [ForumController::class, 'store'])
        ->name('messages.store');

    Route::get('/messages/{thread}', [ForumController::class, 'show'])
        ->name('messages.show');

    Route::post('/messages/{thread}/reply', [ForumController::class, 'reply'])
        ->name('messages.reply');


    /*
    |--------------------------------------------------------------------------
    | CERTIFICATES
    |--------------------------------------------------------------------------
    */
    Route::get('/certificates', [CertificateController::class, 'index'])
        ->name('certificates.index');

    Route::get('/certificates/{course}', [CertificateController::class, 'show'])
        ->name('certificates.show');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | PAYMENTS — MIDTRANS
    |--------------------------------------------------------------------------
    */
    Route::prefix('payments')->name('payments.')->group(function () {

        Route::get('/{course}/checkout', [PaymentController::class, 'checkout'])
            ->name('checkout');

        Route::post('/finish', [PaymentController::class, 'finish'])
            ->name('finish');
    });

    /*
    |--------------------------------------------------------------------------
    | QUIZ (STUDENT)
    |--------------------------------------------------------------------------
    */
    Route::prefix('courses/{course}/quizzes/{quiz}')->name('quizzes.')->group(function () {
        Route::get('/take', [\App\Http\Controllers\StudentQuizController::class, 'take'])
            ->name('take');
        Route::post('/submit', [\App\Http\Controllers\StudentQuizController::class, 'submit'])
            ->name('submit');
        Route::get('/result/{attempt}', [\App\Http\Controllers\StudentQuizController::class, 'result'])
            ->name('result');
    });
});

/*
|--------------------------------------------------------------------------
| MIDTRANS NOTIFICATION (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('payments.notification');

/*
|--------------------------------------------------------------------------
| AUTH AREA (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    require __DIR__ . '/superadmin.php';
    require __DIR__ . '/instructor.php';



    /*
    |--------------------------------------------------------------------------
    | PARTNERSHIP REQUESTS
    |--------------------------------------------------------------------------
    */
    Route::resource('partnerships', PartnershipRequestController::class)
        ->parameters(['partnerships' => 'partnership']);

    Route::get('/partnerships/{partnership}/download',
        [PartnershipRequestController::class, 'download'])
        ->name('partnerships.download');
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
