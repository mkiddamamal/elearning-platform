<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonProgressController extends Controller
{
    public function update(Request $request, Lesson $lesson): JsonResponse
    {
        $request->validate([
            'watch_time_sec' => 'required|integer|min:0',
            'is_completed'   => 'required|boolean',
        ]);

        $student = $request->user()->student;

        $progress = LessonProgress::updateOrCreate(
            ['student_id' => $student->id, 'lesson_id' => $lesson->id],
            [
                'course_id'      => $lesson->course_id,
                'watch_time_sec' => $request->watch_time_sec,
                'is_completed'   => $request->is_completed,
                'completed_at'   => $request->is_completed ? now() : null,
            ]
        );

        // Recalculer le % de complétion dans Enrollment
        $this->updateEnrollmentProgress($student->id, $lesson->course_id);

        return response()->json($progress);
    }

    private function updateEnrollmentProgress(int $studentId, int $courseId): void
    {
        $totalLessons = \App\Models\Lesson::where('course_id', $courseId)->count();
        if ($totalLessons === 0) return;

        $completedLessons = LessonProgress::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->where('is_completed', true)
            ->count();

        $percent = round(($completedLessons / $totalLessons) * 100, 2);

        Enrollment::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->update([
                'completion_percent' => $percent,
                'last_accessed_at'   => now(),
            ]);
    }
}
