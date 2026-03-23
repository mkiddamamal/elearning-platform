<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizAttemptController extends Controller
{
    public function store(Request $request, Quiz $quiz): JsonResponse
    {
        $request->validate([
            'answers'   => 'required|array',
            'answers.*' => 'required|integer|exists:answers,id',
        ]);

        $student = $request->user()->student;
        $questions = $quiz->questions()->with('answers')->get();

        $totalPoints = $questions->sum('points');
        $earnedPoints = 0;
        $answersLog = [];

        foreach ($questions as $question) {
            $correctIds = $question->answers->where('is_correct', true)->pluck('id')->toArray();
            $givenIds   = array_intersect($request->answers, $question->answers->pluck('id')->toArray());

            $isCorrect = empty(array_diff($correctIds, $givenIds)) && empty(array_diff($givenIds, $correctIds));

            if ($isCorrect) $earnedPoints += $question->points;

            $answersLog[] = [
                'question_id'  => $question->id,
                'given_answers'=> $givenIds,
                'is_correct'   => $isCorrect,
            ];
        }

        $score    = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
        $isPassed = $score >= $quiz->pass_score;

        $attempt = QuizAttempt::create([
            'student_id'   => $student->id,
            'quiz_id'      => $quiz->id,
            'score'        => $score,
            'total_points' => $totalPoints,
            'is_passed'    => $isPassed,
            'answers_json' => $answersLog,
            'attempted_at' => now(),
        ]);

        return response()->json([
            'score'      => $score,
            'is_passed'  => $isPassed,
            'pass_score' => $quiz->pass_score,
            'attempt'    => $attempt,
        ], 201);

        // Après la création de l'attempt
$certificate = null;
if ($isPassed) {
    $course = $quiz->course;
    if ($course) {
        $certificate = app(\App\Services\CertificateService::class)
            ->checkAndGenerate($student, $course);
    }
}

return response()->json([
    'score'       => $score,
    'is_passed'   => $isPassed,
    'pass_score'  => $quiz->pass_score,
    'attempt'     => $attempt,
    'certificate' => $certificate ? [
        'message'            => '🎉 Félicitations ! Certificat généré !',
        'certificate_number' => $certificate->certificate_number,
        'issued_at'          => $certificate->issued_at,
    ] : null,
], 201);
    }
}
