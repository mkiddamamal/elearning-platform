<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseValidationController extends Controller
{
    public function index(): JsonResponse
    {
        $courses = Course::where('status', 'pending')
            ->with(['professor.user', 'category'])
            ->paginate(20);

        return response()->json($courses);
    }

    public function validate(Request $request, Course $course): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'reason' => 'nullable|string',
        ]);

        $course->update(['status' => $request->status]);

        // TODO: notifier le professeur par email
        // event(new CourseStatusChanged($course, $request->reason));

        return response()->json([
            'message' => "Cours {$request->status} avec succès.",
            'course'  => $course,
        ]);
    }
}
