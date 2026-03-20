<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $professor = $request->user()->professor;
        $courseIds = $professor->courses()->pluck('id');

        $enrollmentStats = Enrollment::whereIn('course_id', $courseIds)
            ->selectRaw('course_id, COUNT(*) as total, AVG(completion_percent) as avg_completion')
            ->groupBy('course_id')
            ->with('course:id,title')
            ->get();

        $quizStats = QuizAttempt::whereHas('quiz', fn($q) => $q->whereIn('course_id', $courseIds))
            ->selectRaw('quiz_id, COUNT(*) as attempts, AVG(score) as avg_score, SUM(is_passed) as passed')
            ->groupBy('quiz_id')
            ->with('quiz:id,title,course_id')
            ->get();

        return response()->json([
            'total_students'  => Enrollment::whereIn('course_id', $courseIds)->distinct('student_id')->count(),
            'total_courses'   => $professor->courses()->count(),
            'enrollment_stats'=> $enrollmentStats,
            'quiz_stats'      => $quizStats,
        ]);
    }
}
