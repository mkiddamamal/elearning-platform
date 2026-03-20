<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Download;
use App\Models\Payment;
use App\Services\DownloadService;
use App\Services\RevenueShareService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function __construct(
        private DownloadService $downloadService,
        private RevenueShareService $revenueShareService,
    ) {}

    public function store(Request $request, Course $course): JsonResponse
    {
        if (!$course->is_downloadable) {
            return response()->json(['message' => 'Ce cours n\'est pas téléchargeable.'], 403);
        }

        $student = $request->user()->student;

        // Vérifier si déjà acheté
        $existing = Download::where('student_id', $student->id)
            ->where('course_id', $course->id)->first();

        if ($existing && !$existing->isExpired()) {
            return response()->json([
                'message' => 'Déjà acheté.',
                'token'   => $existing->secure_token,
            ]);
        }

        // Créer le paiement (à intégrer avec votre gateway)
        $payment = Payment::create([
            'student_id'      => $student->id,
            'amount'          => $course->download_price,
            'type'            => 'course_purchase',
            'status'          => 'success', // après callback du gateway
            'transaction_ref' => Str::uuid(),
            'course_id'       => $course->id,
            'date'            => now(),
        ]);

        $download = $this->downloadService->createForPayment($payment);
        $this->revenueShareService->handle($payment);

        return response()->json([
            'message' => 'Paiement effectué. Votre lien de téléchargement:',
            'token'   => $download->secure_token,
            'expires' => $download->expires_at,
        ], 201);
    }

    public function access(Request $request, string $token): JsonResponse
    {
        $download = Download::where('secure_token', $token)
            ->where('student_id', $request->user()->student->id)
            ->firstOrFail();

        if ($download->isExpired()) {
            return response()->json(['message' => 'Lien expiré.'], 410);
        }

        if ($download->max_downloads <= 0) {
            return response()->json(['message' => 'Limite de téléchargements atteinte.'], 403);
        }

        $download->decrement('max_downloads');
        $download->update(['downloaded_at' => now()]);

        // Retourner l'URL du fichier
        return response()->json([
            'download_url'    => asset('storage/downloads/' . $download->course_id . '.zip'),
            'remaining'       => $download->max_downloads,
        ]);
    }
}
