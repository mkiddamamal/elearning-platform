<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Non authentifié.'], 401);
        }

        $check = match($role) {
            'admin'     => $user->isAdmin(),
            'professor' => $user->isProfessor(),
            'student'   => $user->isStudent(),
            default     => false,
        };

        if (!$check) {
            return response()->json(['message' => "Accès refusé — {$role} requis."], 403);
        }

        return $next($request);
    }
}