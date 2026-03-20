<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveSessionValidationController extends Controller
{
    public function index(): JsonResponse
    {
        $sessions = LiveSession::where('status', 'pending')
            ->with(['professor.user'])
            ->paginate(20);

        return response()->json($sessions);
    }

    public function validate(Request $request, LiveSession $session): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:approved,cancelled',
        ]);

        $session->update(['status' => $request->status]);

        return response()->json([
            'message' => "Séance {$request->status} avec succès.",
            'session' => $session,
        ]);
    }
}
