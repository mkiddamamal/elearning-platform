<?php

namespace App\Services;

use App\Enums\PaymentType;
use App\Models\Payment;
use App\Models\RevenueShare;

class RevenueShareService
{
    public function handle(Payment $payment): ?RevenueShare
    {
        // L'abonnement ne génère pas de RevenueShare vers un professeur
        if ($payment->type === PaymentType::Subscription) {
            return null;
        }

        $professorId = match ($payment->type) {
            PaymentType::CoursePurchase => $payment->course?->professor_id,
            PaymentType::LiveBooking    => $payment->booking?->liveSession?->professor_id,
            default => null,
        };

        if (!$professorId) return null;

        return RevenueShare::calculate($payment, $professorId);
    }
}
