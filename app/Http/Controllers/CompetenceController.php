<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    // Lister toutes les compétences
    public function index()
{
    return response()->json(
        Competence::with('creator:id,name') 
                   ->get()
    );
}

    // Créer une nouvelle compétence
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:competences,name',
        ]);

        $competence = Competence::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
        ]);

        return response()->json($competence, 201);
    }

    // Afficher une compétence spécifique
    public function show($id)
    {
        $competence = Competence::find($id);

        if (!$competence) {
            return response()->json(['message' => 'Compétence non trouvée'], 404);
        }

        return response()->json($competence);
    }

    // Mettre à jour une compétence
    public function update(Request $request, $id)
    {
        $competence = Competence::find($id);

        if (!$competence) {
            return response()->json(['message' => 'Compétence non trouvée'], 404);
        }

        $request->validate([
            'name' => 'required|unique:competences,name,' . $id,
        ]);

        $competence->update([
            'name' => $request->name,
        ]);

        return response()->json($competence);
    }

    // Supprimer une compétence
    public function destroy($id)
    {
        $competence = Competence::find($id);

        if (!$competence) {
            return response()->json(['message' => 'Compétence non trouvée'], 404);
        }

        $competence->delete();

        return response()->json(['message' => 'Compétence supprimée avec succès']);
    }
}
