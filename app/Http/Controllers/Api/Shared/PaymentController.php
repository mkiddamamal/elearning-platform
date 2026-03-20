<?php

namespace App\Http\Controllers\Api\Shared;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\RevenueShareService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private RevenueShareService $revenueShareService) {}

    /**
     * Callback webhook depuis le gateway de paiement (Stripe/CMI/etc.)
     */
    public function callback(Request $request): JsonResponse
    {
        // Adapter selon votre gateway
        $ref    = $request->input('transaction_ref');
        $status = $request->input('status'); // success | failed

        $payment = Payment::where('transaction_ref', $ref)->firstOrFail();

        $payment->update(['status' => $status]);

        if ($payment->isSuccessful()) {
            $this->revenueShareService->handle($payment);
        }

        return response()->json(['received' => true]);
    }
}
