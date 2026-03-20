<?php

namespace App\Http\Controllers\Api\Shared;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $courses = Course::where('status', 'approved')
            ->with(['professor.user:id,name,avatar', 'category:id,name'])
            ->withCount('enrollments')
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->search,      fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->free,        fn($q) => $q->where('price', 0))
            ->paginate(16);

        return response()->json(CourseResource::collection($courses)->response()->getData(true));
    }

    public function show(Course $course): JsonResponse
    {
        if (!$course->isApproved()) abort(404);

        return response()->json(new CourseResource(
            $course->load([
                'professor.user:id,name,avatar',
                'category:id,name',
                'lessons:id,course_id,title,type,duration_minutes,order_index,is_free_preview',
                'quizzes:id,course_id,title',
            ])
        ));
    }
}
