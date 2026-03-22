<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $professor = $request->user()->professor;

        if (!$professor) {
            return response()->json(['message' => 'Profil professeur introuvable.'], 404);
        }

        $courses = Course::where('professor_id', $professor->id)
            ->withCount('enrollments')
            ->get();

        $courseIds = $courses->pluck('id');

        $totalStudents = Enrollment::whereIn('course_id', $courseIds)
            ->distinct('student_id')
            ->count('student_id');

        $enrollmentStats = $courses->map(function ($c) {
            return [
                'course_id'         => $c->id,
                'course_title'      => $c->title,
                'total_enrollments' => $c->enrollments_count,
            ];
        });

        return response()->json([
            'total_courses'    => $courses->count(),
            'total_students'   => $totalStudents,
            'pending_courses'  => $courses->where('status', 'pending')->count(),
            'approved_courses' => $courses->where('status', 'approved')->count(),
            'enrollment_stats' => $enrollmentStats,
            'quiz_stats'       => [],
        ]);
    }
}