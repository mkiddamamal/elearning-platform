<?php
// app/Http/Controllers/Api/Student/LessonProgressController.php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonProgressController extends Controller
{
    public function update(Request $request, Lesson $lesson): JsonResponse
    {
        $request->validate([
            'is_completed'  => 'required|boolean',
            'watch_percent' => 'nullable|integer|min:0|max:100',
        ]);

        $student = $request->user()->student;

        $progress = LessonProgress::updateOrCreate(
            ['student_id' => $student->id, 'lesson_id' => $lesson->id],
            [
                'is_completed'  => $request->is_completed,
                'watch_percent' => $request->watch_percent ?? 0,
            ]
        );

        $certificate = null;

        // Vérifier si certificat à générer
        if ($request->is_completed) {
            $course = $lesson->course;
            $certificate = app(CertificateService::class)
                ->checkAndGenerate($student, $course);
        }

        return response()->json([
            'progress'    => $progress,
            'certificate' => $certificate ? [
                'message'            => '🎉 Félicitations ! Certificat généré !',
                'certificate_number' => $certificate->certificate_number,
                'issued_at'          => $certificate->issued_at,
            ] : null,
        ]);
    }
}