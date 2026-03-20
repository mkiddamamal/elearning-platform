<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Course $course): JsonResponse
    {
        return response()->json($course->quizzes()->with('questions.answers')->get());
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'pass_score'  => 'required|integer|min:0|max:100',
            'questions'   => 'required|array|min:1',
            'questions.*.text'        => 'required|string',
            'questions.*.type'        => 'required|in:qcm,vrai_faux',
            'questions.*.points'      => 'required|integer|min:1',
            'questions.*.order_index' => 'required|integer|min:0',
            'questions.*.answers'     => 'required|array|min:2',
            'questions.*.answers.*.text'       => 'required|string',
            'questions.*.answers.*.is_correct' => 'required|boolean',
        ]);

        $quiz = $course->quizzes()->create($request->only(['title','description','pass_score']));

        foreach ($request->questions as $i => $qData) {
            $question = $quiz->questions()->create([
                'text'        => $qData['text'],
                'type'        => $qData['type'],
                'points'      => $qData['points'],
                'order_index' => $qData['order_index'] ?? $i,
            ]);
            foreach ($qData['answers'] as $j => $aData) {
                $question->answers()->create([
                    'text'        => $aData['text'],
                    'is_correct'  => $aData['is_correct'],
                    'order_index' => $j,
                ]);
            }
        }

        return response()->json($quiz->load('questions.answers'), 201);
    }

    public function destroy(Course $course, Quiz $quiz): JsonResponse
    {
        $quiz->delete();
        return response()->json(['message' => 'Quiz supprimé.']);
    }
}
