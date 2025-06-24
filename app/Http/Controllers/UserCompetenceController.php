<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserCompetenceController extends Controller
{
    // Lister les compétences de l’utilisateur connecté
    public function index()
    {
        $user = Auth::user();

        return response()->json([
            'proposees' => $user->competences()->wherePivot('type', 'proposee')->get(),
            'recherchees' => $user->competences()->wherePivot('type', 'recherchee')->get(),
        ]);
    }

    // Ajouter une compétence (proposée ou recherchée)
    public function store(Request $request)
    {
        $request->validate([
            'competence_id' => 'required|exists:competences,id',
            'type' => 'required|in:proposee,recherchee',
        ]);

        $user = Auth::user();

        $user->competences()->attach($request->competence_id, [
            'type' => $request->type,
        ]);

        return response()->json(['message' => 'Compétence ajoutée']);
    }

    // Supprimer une compétence
    public function destroy(Request $request)
    {
        $request->validate([
            'competence_id' => 'required|exists:competences,id',
        ]);

        $user = Auth::user();
        $user->competences()->detach($request->competence_id);

        return response()->json(['message' => 'Compétence supprimée']);
    }

    // Mettre à jour le type d'une compétence associée à l'utilisateur
   public function update(Request $request)
  { 
        $request->validate([
            'competence_id' => 'required|exists:competences,id',
            'type' => 'required|in:proposee,recherchee',
        ]);

        $user = Auth::user();

        if (!$user->competences()->where('competence_id', $request->competence_id)->exists()) {
            return response()->json(['message' => 'Cette compétence n’est pas associée à l’utilisateur.'], 404);
        }

        $user->competences()->updateExistingPivot($request->competence_id, [
            'type' => $request->type,
        ]);

        return response()->json(['message' => 'Type de compétence mis à jour.']);
   }


}
