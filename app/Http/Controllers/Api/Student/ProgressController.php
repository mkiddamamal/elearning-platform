<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $student = $request->user()->student;

        $enrollments = Enrollment::where('student_id', $student->id)
            ->with(['course:id,title,cover_image'])
            ->get();

        $quizAttempts = QuizAttempt::where('student_id', $student->id)
            ->with('quiz:id,title,course_id')
            ->orderByDesc('attempted_at')
            ->get();

        $lessonProgress = LessonProgress::where('student_id', $student->id)
            ->where('is_completed', true)
            ->count();

        return response()->json([
            'enrollments'      => $enrollments,
            'completed_lessons'=> $lessonProgress,
            'quiz_attempts'    => $quizAttempts,
            'avg_score'        => $quizAttempts->avg('score'),
        ]);
    }
}
