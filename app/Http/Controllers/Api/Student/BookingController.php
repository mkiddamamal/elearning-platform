<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\LiveSession;
use App\Models\Payment;
use App\Services\RevenueShareService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function __construct(private RevenueShareService $revenueShareService) {}

    public function index(Request $request): JsonResponse
{
    // Récupérer l'étudiant connecté
    $student = $request->user()->student;

    // Récupérer les sessions approuvées
    $sessions = LiveSession::where('status', 'approved')
        ->with('professor.user') // Charge le prof et son nom
        ->withCount('bookings') // Pour savoir si c'est plein
        ->get();

    // Ajouter l'information si l'étudiant a déjà réservé
    $sessions->map(function ($session) use ($student) {
        $session->is_booked = Booking::where('student_id', $student->id)
            ->where('live_session_id', $session->id)
            ->exists();
        return $session;
    });

    return response()->json($sessions);
}

    public function store(Request $request, LiveSession $session): JsonResponse
    {
        $student = $request->user()->student;

        if ($session->status->value !== 'approved') {
            return response()->json(['message' => 'Cette séance n\'est pas disponible.'], 403);
        }

        if ($session->isFull()) {
            return response()->json(['message' => 'Séance complète.'], 409);
        }

        $existing = Booking::where('student_id', $student->id)
            ->where('live_session_id', $session->id)->first();

        if ($existing) {
            return response()->json(['message' => 'Déjà réservé.'], 409);
        }

        // Paiement
        $payment = Payment::create([
            'student_id'      => $student->id,
            'amount'          => $session->price,
            'type'            => 'live_booking',
            'status'          => 'success',
            'transaction_ref' => Str::uuid(),
            'date'            => now(),
        ]);

        $booking = Booking::create([
            'student_id'      => $student->id,
            'live_session_id' => $session->id,
            'payment_id'      => $payment->id,
            'status'          => 'confirmed',
            'booked_at'       => now(),
        ]);

        $this->revenueShareService->handle($payment);

        return response()->json([
            'booking'   => new BookingResource($booking),
            'zoom_link' => $session->zoom_link,
            'session'   => $session->only(['title','session_date','duration_minutes']),
        ], 201);
    }
}
