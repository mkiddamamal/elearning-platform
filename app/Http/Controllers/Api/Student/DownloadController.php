<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson; // Modifier ici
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

    // Remplacer Course par Lesson dans l'injection de dépendance
    public function store(Request $request, Lesson $lesson): JsonResponse
    {
        // Vérifier si la leçon est téléchargeable (assurez-vous que ce champ existe dans la table lessons)
        if (!$lesson->is_downloadable) {
            return response()->json(['message' => 'Cette leçon n\'est pas téléchargeable.'], 403);
        }

        $student = $request->user()->student;

        // Vérifier si déjà acheté (remplacer course_id par lesson_id)
        $existing = Download::where('student_id', $student->id)
            ->where('lesson_id', $lesson->id) 
            ->first();

        if ($existing && !$existing->isExpired()) {
            return response()->json([
                'message' => 'Déjà acheté.',
                'token'   => $existing->secure_token,
            ]);
        }

        // Créer le paiement
        $payment = Payment::create([
            'student_id'      => $student->id,
            'amount'          => $lesson->download_price, // Prix spécifique à la leçon
            'type'            => 'lesson_purchase',      // Type mis à jour
            'status'          => 'success',
            'transaction_ref' => Str::uuid(),
            'lesson_id'       => $lesson->id,            // Remplacer course_id par lesson_id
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

        // Retourner l'URL du fichier basée sur lesson_id
        return response()->json([
            'download_url'    => asset('storage/lessons/' . $download->lesson_id . '.zip'),
            'remaining'       => $download->max_downloads,
        ]);
    }
}