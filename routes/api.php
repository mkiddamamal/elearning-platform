<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Shared\CourseController;
use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\Professor;
use App\Http\Controllers\Api\Student;
use App\Http\Controllers\Api\Professor\ProfessorProfileController; // ✅ import manquant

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
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me',      [AuthController::class, 'me']);
        });
    });

    // ── Public ────────────────────────────────────────────────
    Route::get('courses',          [CourseController::class, 'index']);
    Route::get('courses/{course}', [CourseController::class, 'show']);
    Route::get('categories',       [Admin\CategoryController::class, 'index']);
    Route::get('certificates/verify/{number}', [Student\CertificateController::class, 'show']);

    // ── Authenticated ─────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // ── Admin ─────────────────────────────────────────────
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::apiResource('users',      Admin\UserController::class);
            Route::apiResource('categories', Admin\CategoryController::class);
            Route::get('courses', [App\Http\Controllers\Api\Admin\CourseValidationController::class, 'index']);
            Route::patch('courses/{course}/validate',        [Admin\CourseValidationController::class, 'validate']);
            Route::get('live-sessions', [Admin\LiveSessionValidationController::class, 'index']);
            Route::patch('live-sessions/{session}/validate', [Admin\LiveSessionValidationController::class, 'validate']);
            Route::get('dashboard', [Admin\DashboardController::class, 'index']);
            Route::get('revenues',  [Admin\RevenueController::class, 'index']);

            // ✅ Vérification professeurs
            Route::get('professors/pending',         [ProfessorProfileController::class, 'pendingProfessors']);
            Route::post('professors/{id}/approve',   [ProfessorProfileController::class, 'approve']);
            Route::post('professors/{id}/reject',    [ProfessorProfileController::class, 'reject']);
        });

        // ── Professor ─────────────────────────────────────────
        Route::middleware('role:professor')->prefix('professor')->group(function () {
            Route::apiResource('courses',         Professor\CourseController::class);
            Route::apiResource('courses.lessons', Professor\LessonController::class);
            Route::apiResource('courses.quizzes', Professor\QuizController::class);
            Route::apiResource('live-sessions',   Professor\LiveSessionController::class);
            Route::get('statistics',  [Professor\StatisticsController::class, 'index']);
            Route::get('revenues',    [Professor\RevenueController::class, 'index']);

            // ✅ Compléter profil pour vérification
            Route::post('complete-profile', [ProfessorProfileController::class, 'completeProfile']);
        });

        // ── Student ───────────────────────────────────────────
        Route::middleware('role:student')->prefix('student')->group(function () {
            Route::get('enrollments', [Student\EnrollmentController::class, 'index']);
            Route::post('courses/{course}/enroll',      [Student\EnrollmentController::class, 'store']);
            Route::post('lessons/{lesson}/progress',    [Student\LessonProgressController::class, 'update']);
            Route::post('quizzes/{quiz}/attempt',       [Student\QuizAttemptController::class, 'store']);
            Route::post('courses/{course}/download',    [Student\DownloadController::class, 'store']);
            Route::get('download/{token}',              [Student\DownloadController::class, 'access']);
            Route::get('live-sessions', [Student\BookingController::class, 'index']); // Changez LiveSessionController par BookingController
Route::post('live-sessions/{session}/book', [Student\BookingController::class, 'store']);
            Route::get('progress',                      [Student\ProgressController::class, 'index']);
            Route::post('subscribe',                    [\App\Http\Controllers\Api\Shared\SubscriptionController::class, 'store']);
            Route::get('certificates',                  [Student\CertificateController::class, 'index']);
        });

        // ── Payment callback ──────────────────────────────────
        Route::post('payments/callback', [\App\Http\Controllers\Api\Shared\PaymentController::class, 'callback']);
    });
});