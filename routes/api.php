<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Shared\CourseController;
use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\Professor;
use App\Http\Controllers\Api\Student;

/*
|--------------------------------------------------------------------------
| API Routes — Plateforme E-Learning
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ── Auth (public) ─────────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('login',    [AuthController::class, 'login']);
        Route::post('register', [AuthController::class, 'register']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout',  [AuthController::class, 'logout']);
            Route::get('me',       [AuthController::class, 'me']);
        });
    });

    // ── Public ────────────────────────────────────────────────
    Route::get('courses',          [CourseController::class, 'index']);
    Route::get('courses/{course}', [CourseController::class, 'show']);
    Route::get('categories',       [\App\Http\Controllers\Api\Admin\CategoryController::class, 'index']);
    Route::get('certificates/verify/{number}', [\App\Http\Controllers\Api\Student\CertificateController::class, 'show']);

    // ── Authenticated ─────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // ── Admin ─────────────────────────────────────────────
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::apiResource('users',       Admin\UserController::class);
            Route::apiResource('categories',  Admin\CategoryController::class);
            Route::patch('courses/{course}/validate',     [Admin\CourseValidationController::class, 'validate']);
            Route::patch('live-sessions/{session}/validate', [Admin\LiveSessionValidationController::class, 'validate']);
            Route::get('dashboard',  [Admin\DashboardController::class, 'index']);
            Route::get('revenues',   [Admin\RevenueController::class, 'index']);
        });

        // ── Professor ─────────────────────────────────────────
        Route::middleware('role:professor')->prefix('professor')->group(function () {
            Route::apiResource('courses',       Professor\CourseController::class);
            Route::apiResource('courses.lessons', Professor\LessonController::class);
            Route::apiResource('courses.quizzes', Professor\QuizController::class);
            Route::apiResource('live-sessions',   Professor\LiveSessionController::class);
            Route::get('statistics', [Professor\StatisticsController::class, 'index']);
            Route::get('revenues',   [Professor\RevenueController::class, 'index']);
        });

        // ── Student ───────────────────────────────────────────
        Route::middleware('role:student')->prefix('student')->group(function () {
            Route::post('courses/{course}/enroll',         [Student\EnrollmentController::class, 'store']);
            Route::post('lessons/{lesson}/progress',       [Student\LessonProgressController::class, 'update']);
            Route::post('quizzes/{quiz}/attempt',          [Student\QuizAttemptController::class, 'store']);
            Route::post('courses/{course}/download',       [Student\DownloadController::class, 'store']);
            Route::get('download/{token}',                 [Student\DownloadController::class, 'access']);
            Route::post('live-sessions/{session}/book',    [Student\BookingController::class, 'store']);
            Route::get('progress',                         [Student\ProgressController::class, 'index']);
            Route::post('subscribe',                       [\App\Http\Controllers\Api\Shared\SubscriptionController::class, 'store']);
            Route::get('certificates', [\App\Http\Controllers\Api\Student\CertificateController::class, 'index']);

        });

        // ── Payment callback ──────────────────────────────────
        Route::post('payments/callback', [\App\Http\Controllers\Api\Shared\PaymentController::class, 'callback']);
    });
});
