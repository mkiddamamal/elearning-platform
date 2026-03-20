<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsProfessor
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isProfessor()) {
            return response()->json(['message' => 'Accès refusé — Professeur requis.'], 403);
        }
        return $next($request);
    }
}
