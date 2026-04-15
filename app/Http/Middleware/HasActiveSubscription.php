<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HasActiveSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Non authentifié.'], 401);
        }

        // Admin et professeurs sont exemptés
        if (in_array($user->role, ['admin', 'professor'])) {
            return $next($request);
        }

        // Vérifier abonnement actif
        $hasSubscription = \App\Models\UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();

        if (!$hasSubscription) {
            return response()->json([
                'message'  => 'Abonnement requis.',
                'redirect' => '/subscribe',
            ], 403);
        }

        return $next($request);
    }
}