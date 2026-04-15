<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{

     // App\Http\Controllers\Api\Student\EnrollmentController.php

public function index(Request $request)
{
    $student = $request->user()->student;

    $enrollments = Enrollment::where('student_id', $student->id)
        ->with(['course.professor.user']) // Indispensable pour le "whenLoaded"
        ->latest()
        ->get();

    return EnrollmentResource::collection($enrollments);
}

    public function store(Request $request, Course $course): JsonResponse
    {
        $student = $request->user()->student;

        if (!$course->isApproved()) {
            return response()->json(['message' => 'Ce cours n\'est pas disponible.'], 403);
        }

        if (!$student->hasActiveSubscription()) {
            return response()->json([
                'message' => 'Abonnement actif requis pour s\'inscrire.',
                'code'    => 'SUBSCRIPTION_REQUIRED',
            ], 403);
        }

        $existing = Enrollment::where('student_id', $student->id)
            ->where('course_id', $course->id)->first();

        if ($existing) {
            return response()->json(['message' => 'Déjà inscrit à ce cours.'], 409);
        }

        $enrollment = Enrollment::create([
            'student_id'          => $student->id,
            'course_id'           => $course->id,
            'enrolled_at'         => now(),
            'completion_percent'  => 0,
        ]);

        return response()->json(new EnrollmentResource($enrollment), 201);
    }
}
