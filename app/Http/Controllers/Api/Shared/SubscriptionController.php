<?php

namespace App\Http\Controllers\Api\Shared;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(SubscriptionPlan::all());
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $student = $request->user()->student;
        $plan    = SubscriptionPlan::findOrFail($request->plan_id);

        // Annuler l'abonnement actif si existant
        UserSubscription::where('student_id', $student->id)
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        // Créer paiement
        $payment = Payment::create([
            'student_id'      => $student->id,
            'amount'          => $plan->price,
            'type'            => 'subscription',
            'status'          => 'success',
            'transaction_ref' => Str::uuid(),
            'date'            => now(),
        ]);

        // Créer abonnement
        $subscription = UserSubscription::create([
            'student_id'    => $student->id,
            'plan_id'       => $plan->id,
            'start_date'    => now(),
            'end_date'      => now()->addDays($plan->duration_days),
            'status'        => 'active',
        ]);

        $payment->update(['subscription_id' => $subscription->id]);

        return response()->json([
            'message'      => "Abonnement {$plan->name} activé.",
            'subscription' => $subscription,
            'expires'      => $subscription->end_date,
        ], 201);
    }
}
