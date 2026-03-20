<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HasActiveSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $student = $request->user()?->student;

        if (!$student || !$student->hasActiveSubscription()) {
            return response()->json([
                'message' => 'Abonnement actif requis.',
                'code'    => 'SUBSCRIPTION_REQUIRED',
            ], 403);
        }

        return $next($request);
    }
}
