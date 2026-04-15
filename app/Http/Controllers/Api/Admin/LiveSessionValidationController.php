<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveSession;
use Illuminate\Http\Request;

class LiveSessionValidationController extends Controller
{
    public function index()
    {
        // On récupère les sessions avec les relations pour éviter les erreurs "Inconnu"
        $sessions = LiveSession::with('professor.user')->latest()->get();
        return response()->json(['data' => $sessions]);
    }

    public function validate(Request $request, $id)
    {
        // Validation pour éviter l'erreur 422
        $request->validate([
            'status' => 'required|string|in:approved,rejected'
        ]);

        $session = LiveSession::findOrFail($id);
        
        // On met à jour le statut et le booléen de validation
        $session->update([
            'status' => $request->status,
            'is_validated' => $request->status === 'approved'
        ]);

        return response()->json(['message' => 'Session mise à jour avec succès']);
    }
}