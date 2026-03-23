<?php
// app/Services/CertificateService.php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use Illuminate\Support\Str;

class CertificateService
{
    public function checkAndGenerate(Student $student, Course $course): ?Certificate
    {
        // Déjà un certificat ?
        $existing = Certificate::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) return $existing;

        // Vérifier toutes les leçons complétées
        $totalLessons = $course->lessons()->count();
        $completedLessons = LessonProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))
            ->where('is_completed', true)
            ->count();

        $allLessonsDone = $totalLessons > 0 && $completedLessons >= $totalLessons;

        // Vérifier quiz réussi
        $quiz = $course->quizzes()->first();
        $quizPassed = true; // si pas de quiz, on considère réussi

        if ($quiz) {
            $quizPassed = QuizAttempt::where('student_id', $student->id)
                ->where('quiz_id', $quiz->id)
                ->where('is_passed', true)
                ->exists();
        }

        // Générer le certificat si les deux conditions sont remplies
        if ($allLessonsDone && $quizPassed) {
            return Certificate::create([
                'student_id'         => $student->id,
                'course_id'          => $course->id,
                'certificate_number' => 'CERT-' . strtoupper(Str::random(10)),
                'issued_at'          => now(),
            ]);
        }

        return null;
    }
}