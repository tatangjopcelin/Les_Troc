<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{

    public function attachCompetence(Request $request, $availabilityId)
    {
        $availability = Availability::findOrFail($availabilityId);
    
        if ($availability->user_id !== auth()->id()) {
            return response()->json(['error' => 'Action non autorisée'], 403);
        }
    
        $request->validate([
            'competence_id' => 'required|exists:competences,id',
        ]);
    
        $availability->competences()->syncWithoutDetaching([$request->competence_id]);
    
        return response()->json(['message' => 'Compétence attachée à la disponibilité avec succès']);
    }
    

// ✅ Liste uniquement les disponibilités de l'utilisateur connecté
public function index()
{
    $availabilities = Availability::with('user:id,name')
        ->where('user_id', auth()->id())
        ->get();

    return response()->json($availabilities->map(function ($a) {
        return [
            'id' => $a->id,
            'user_name' => $a->user->name,
            'date' => $a->date,
            'start_time' => $a->start_time,
            'end_time' => $a->end_time,
        ];
    }));
}


    // ✅ Créer une disponibilité pour l'utilisateur connecté
   public function store(Request $request)
{
    // Vérifier si l'utilisateur a déjà une dispo
    $existing = Availability::where('user_id', auth()->id())->first();
    if ($existing) {
        return response()->json([
            'error' => 'Vous avez déjà créé une disponibilité.'
        ], 403); // ou 422 selon ton choix
    }

    $validated = $request->validate([
        'date' => 'required|date',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
    ]);

    $validated['user_id'] = auth()->id(); // Force le user_id = connecté

    $availability = Availability::create($validated);

    return response()->json($availability, 201);
}


    // ✅ Supprimer une dispo uniquement si elle appartient au user connecté
    public function destroy($id)
    {
        $availability = Availability::findOrFail($id);

        if ($availability->user_id !== auth()->id()) {
            return response()->json(['error' => 'Action non autorisée'], 403);
        }

        $availability->delete();

        return response()->json(['message' => 'Disponibilité supprimée.']);
    }

    // ✅ Modifier une dispo uniquement si elle appartient au user connecté
    public function update(Request $request, $id)
    {
        $availability = Availability::findOrFail($id);

        if ($availability->user_id !== auth()->id()) {
            return response()->json(['error' => 'Action non autorisée'], 403);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $availability->update($validated);

        return response()->json([
            'message' => 'Disponibilité mise à jour avec succès',
            'availability' => $availability,
        ]);
    }
}
