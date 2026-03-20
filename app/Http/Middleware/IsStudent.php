<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsStudent
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isStudent()) {
            return response()->json(['message' => 'Accès refusé — Étudiant requis.'], 403);
        }
        return $next($request);
    }
}
