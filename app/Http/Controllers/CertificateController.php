<?php
// app/Http/Controllers/Api/Student/CertificateController.php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    // Mes certificats
    public function index(Request $request): JsonResponse
    {
        $student = $request->user()->student;

        $certificates = Certificate::where('student_id', $student->id)
            ->with(['course:id,title,description', 'course.professor.user:id,name'])
            ->orderByDesc('issued_at')
            ->get();

        return response()->json($certificates);
    }

    // Détail d'un certificat (vérification publique)
    public function show(string $number): JsonResponse
    {
        $certificate = Certificate::where('certificate_number', $number)
            ->with([
                'student.user:id,name',
                'course:id,title,description',
                'course.professor.user:id,name',
            ])
            ->firstOrFail();

        return response()->json([
            'certificate_number' => $certificate->certificate_number,
            'issued_at'          => $certificate->issued_at,
            'student_name'       => $certificate->student->user->name,
            'course_title'       => $certificate->course->title,
            'professor_name'     => $certificate->course->professor->user->name ?? 'EduLearn',
        ]);
    }
}