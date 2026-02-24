<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\SectionController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\InstructorQuizController;
use App\Http\Middleware\RoleMiddleware;

Route::prefix('instructor')
    ->name('instructor.')
    ->middleware(['auth', RoleMiddleware::class . ':instructor'])
    ->group(function () {

        Route::get('/dashboard', [InstructorDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/courses', [InstructorCourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/create', [InstructorCourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [InstructorCourseController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{course}/edit', [InstructorCourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [InstructorCourseController::class, 'update'])
            ->name('courses.update');

        Route::delete('/courses/{course}', [InstructorCourseController::class, 'destroy'])
            ->name('courses.destroy');

        Route::get('/courses/{course}/contents', [InstructorCourseController::class, 'contents'])
            ->name('courses.contents');

        Route::get('/courses/{course}/students', [InstructorCourseController::class, 'students'])
            ->name('courses.students');

        // Sections
        Route::post('/courses/{course}/sections', [SectionController::class, 'store'])
            ->name('sections.store');

        Route::put('/courses/{course}/sections/{section}', [SectionController::class, 'update'])
            ->name('sections.update');

        Route::delete('/courses/{course}/sections/{section}', [SectionController::class, 'destroy'])
            ->name('sections.destroy');

        // Lessons
        Route::post('/courses/{course}/sections/{section}/lessons', [LessonController::class, 'store'])
            ->name('lessons.store');

        Route::put('/courses/{course}/sections/{section}/lessons/{lesson}', [LessonController::class, 'update'])
            ->name('lessons.update');

        Route::delete('/courses/{course}/sections/{section}/lessons/{lesson}', [LessonController::class, 'destroy'])
            ->name('lessons.destroy');

        /*
        |--------------------------------------------------------------------------
        | QUIZ (INSTRUCTOR) — PER SECTION
        |--------------------------------------------------------------------------
        */
        Route::prefix('courses/{course}/sections/{section}')
            ->group(function () {

                Route::get('/quizzes', [InstructorQuizController::class, 'index'])
                    ->name('quizzes.index');

                Route::get('/quizzes/create', [InstructorQuizController::class, 'create'])
                    ->name('quizzes.create');

                Route::post('/quizzes', [InstructorQuizController::class, 'store'])
                    ->name('quizzes.store');

                Route::get('/quizzes/{quiz}/edit', [InstructorQuizController::class, 'edit'])
                    ->name('quizzes.edit');

                Route::put('/quizzes/{quiz}', [InstructorQuizController::class, 'update'])
                    ->name('quizzes.update');

                Route::delete('/quizzes/{quiz}', [InstructorQuizController::class, 'destroy'])
                    ->name('quizzes.destroy');

                // QUIZ QUESTIONS
                Route::get('/quizzes/{quiz}/questions', [InstructorQuizController::class, 'questions'])
                    ->name('quizzes.questions');

                Route::get('/quizzes/{quiz}/questions/create', [InstructorQuizController::class, 'questionCreate'])
                    ->name('quizzes.questions.create');

                Route::post('/quizzes/{quiz}/questions', [InstructorQuizController::class, 'questionStore'])
                    ->name('quizzes.questions.store');
            });
    });
