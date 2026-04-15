<?php

namespace App\Services;

use App\Models\Download;
use App\Models\Payment;
use Illuminate\Support\Str;

class DownloadService
{
    public function createForPayment(Payment $payment): Download
    {
        return Download::create([
            'student_id'    => $payment->student_id,
            // Remplacer course_id par lesson_id provenant du paiement
            'lesson_id'     => $payment->lesson_id, 
            'payment_id'    => $payment->id,
            'secure_token'  => Str::uuid(),
            'max_downloads' => config('elearning.download.max_attempts', 3),
            'expires_at'    => now()->addHours((int) config('elearning.download.expire_hours', 48)),
        ]);
    }

    public function isAccessible(Download $download): bool
    {
        return !$download->isExpired() && $download->max_downloads > 0;
    }
}