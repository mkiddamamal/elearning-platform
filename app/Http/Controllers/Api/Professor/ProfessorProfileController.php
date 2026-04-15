<?php
// app/Http/Controllers/Api/Professor/ProfessorProfileController.php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ProfessorProfileController extends Controller
{
    // ✅ Soumettre le profil pour vérification
    public function completeProfile(Request $request): JsonResponse
    {
        $request->validate([
    'bio'           => 'required|string|max:1000',
    'speciality'    => 'required|string|max:100',
    'cv'            => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',      // ✅ images aussi
    'diploma'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
    'certificate'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    'linkedin_url'  => 'nullable|url|max:255',
]);

        $professor = $request->user()->professor;

        // ✅ Upload des fichiers
        $data = [
            'bio'                 => $request->bio,
            'speciality'          => $request->speciality,
            'linkedin_url'        => $request->linkedin_url,
            'verification_status' => 'pending',
        ];

        if ($request->hasFile('cv')) {
            $data['cv_path'] = $request->file('cv')
                ->store("professors/{$professor->id}/cv", 'public');
        }

        if ($request->hasFile('diploma')) {
            $data['diploma_path'] = $request->file('diploma')
                ->store("professors/{$professor->id}/diploma", 'public');
        }

        if ($request->hasFile('certificate')) {
            $data['certificate_path'] = $request->file('certificate')
                ->store("professors/{$professor->id}/certificate", 'public');
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')
                ->store("professors/{$professor->id}/photo", 'public');
        }

        $professor->update($data);

        return response()->json([
            'message' => 'Profil soumis avec succès. En attente de validation.',
            'professor' => $professor->fresh(),
        ]);
    }

    // ✅ Admin — liste des professeurs en attente
    public function pendingProfessors(): JsonResponse
    {
        $professors = \App\Models\Professor::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->get();

        return response()->json($professors);
    }

    // ✅ Admin — approuver un professeur
    public function approve(int $id): JsonResponse
    {
        $professor = \App\Models\Professor::findOrFail($id);
        $professor->update([
            'verification_status' => 'approved',
            'is_verified'         => true,
        ]);

        // Activer le compte user
        $professor->user->update(['is_active' => true]);

        return response()->json(['message' => 'Professeur approuvé avec succès.']);
    }

    // ✅ Admin — rejeter un professeur
    public function reject(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $professor = \App\Models\Professor::findOrFail($id);
        $professor->update([
            'verification_status' => 'rejected',
            'is_verified'         => false,
            'rejection_reason'    => $request->reason,
        ]);

        return response()->json(['message' => 'Professeur rejeté.']);
    }
}