<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Http\Resources\LiveSessionResource;
use App\Models\LiveSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveSessionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $sessions = $request->user()->professor
            ->liveSessions()
            ->withCount('bookings')
            ->paginate(15);

        return response()->json(LiveSessionResource::collection($sessions)->response()->getData(true));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'session_date'     => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15',
            'zoom_link'        => 'nullable|url',
            'max_participants' => 'required|integer|min:1',
        ]);

        $session = $request->user()->professor->liveSessions()->create([
            ...$request->only(['title','description','price','session_date','duration_minutes','zoom_link','max_participants']),
            'status' => 'pending',
        ]);

        return response()->json(new LiveSessionResource($session), 201);
    }

    public function update(Request $request, LiveSession $session): JsonResponse
    {
        $this->authorizeSession($request, $session);

        $request->validate([
            'title'            => 'sometimes|string|max:255',
            'price'            => 'sometimes|numeric|min:0',
            'session_date'     => 'sometimes|date|after:now',
            'duration_minutes' => 'sometimes|integer|min:15',
            'zoom_link'        => 'nullable|url',
            'max_participants' => 'sometimes|integer|min:1',
        ]);

        $session->update($request->only([
            'title','description','price','session_date','duration_minutes','zoom_link','max_participants'
        ]));

        return response()->json(new LiveSessionResource($session));
    }

    public function destroy(Request $request, LiveSession $session): JsonResponse
    {
        $this->authorizeSession($request, $session);
        $session->delete();
        return response()->json(['message' => 'Séance supprimée.']);
    }

    private function authorizeSession(Request $request, LiveSession $session): void
    {
        if ($session->professor_id !== $request->user()->professor->id) {
            abort(403, 'Accès refusé.');
        }
    }
}
