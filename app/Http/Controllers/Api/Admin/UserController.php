<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::query()
            ->when($request->role, fn($q) => $q->where('role', $request->role))
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->with(['professor', 'student'])
            ->paginate(20);

        return response()->json(UserResource::collection($users)->response()->getData(true));
    }

    public function show(User $user): JsonResponse
    {
        return response()->json(new UserResource($user->load(['professor', 'student'])));
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'is_active' => 'sometimes|boolean',
            'role'      => 'sometimes|in:student,professor,admin',
        ]);

        $user->update($request->only(['is_active', 'role']));

        return response()->json(new UserResource($user));
    }

    public function destroy(User $user): JsonResponse
    {
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé.']);
    }
}
