<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course): JsonResponse
    {
        return response()->json(LessonResource::collection($course->lessons));
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'type'             => 'required|in:video,pdf,text',
            'content_url'      => 'nullable|string',
            'order_index'      => 'required|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_free_preview'  => 'boolean',
        ]);

        $lesson = $course->lessons()->create($request->only([
            'title','type','content_url','order_index','duration_minutes','is_free_preview'
        ]));

        return response()->json(new LessonResource($lesson), 201);
    }

    public function update(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        $request->validate([
            'title'            => 'sometimes|string|max:255',
            'type'             => 'sometimes|in:video,pdf,text',
            'content_url'      => 'nullable|string',
            'order_index'      => 'sometimes|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_free_preview'  => 'boolean',
        ]);

        $lesson->update($request->only([
            'title','type','content_url','order_index','duration_minutes','is_free_preview'
        ]));

        return response()->json(new LessonResource($lesson));
    }

    public function destroy(Course $course, Lesson $lesson): JsonResponse
    {
        $lesson->delete();
        return response()->json(['message' => 'Leçon supprimée.']);
    }
}
