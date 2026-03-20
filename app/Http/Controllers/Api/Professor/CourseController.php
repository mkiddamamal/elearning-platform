<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    private function professor(Request $request)
    {
        return $request->user()->professor;
    }

    public function index(Request $request): JsonResponse
    {
        $courses = $this->professor($request)
            ->courses()
            ->withCount('enrollments')
            ->with('category')
            ->paginate(15);

        return response()->json(CourseResource::collection($courses)->response()->getData(true));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'category_id'    => 'required|exists:categories,id',
            'price'          => 'required|numeric|min:0',
            'is_downloadable'=> 'boolean',
            'download_price' => 'nullable|numeric|min:0',
            'cover_image'    => 'nullable|string',
        ]);

        $course = $this->professor($request)->courses()->create([
            ...$request->only(['title','description','category_id','price','is_downloadable','download_price','cover_image']),
            'status' => 'pending',
        ]);

        return response()->json(new CourseResource($course), 201);
    }

    public function show(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourse($request, $course);
        return response()->json(new CourseResource($course->load(['lessons', 'quizzes', 'category'])));
    }

    public function update(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourse($request, $course);

        $request->validate([
            'title'          => 'sometimes|string|max:255',
            'description'    => 'nullable|string',
            'category_id'    => 'sometimes|exists:categories,id',
            'price'          => 'sometimes|numeric|min:0',
            'is_downloadable'=> 'boolean',
            'download_price' => 'nullable|numeric|min:0',
            'cover_image'    => 'nullable|string',
        ]);

        $course->update($request->only([
            'title','description','category_id','price',
            'is_downloadable','download_price','cover_image'
        ]));

        return response()->json(new CourseResource($course));
    }

    public function destroy(Request $request, Course $course): JsonResponse
    {
        $this->authorizeCourse($request, $course);
        $course->delete();
        return response()->json(['message' => 'Cours supprimé.']);
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        if ($course->professor_id !== $this->professor($request)->id) {
            abort(403, 'Accès refusé.');
        }
    }
}
