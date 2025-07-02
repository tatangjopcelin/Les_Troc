<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CvController extends Controller
{
    // Afficher tous les CVs de l'utilisateur connecté
    public function index()
    {
        $cvs = Auth::user()->cvs()->with(['experiences', 'formations', 'skills', 'centresInteret'])->get();
        return response()->json($cvs);
    }

    // Afficher un seul CV par ID
    public function show($id)
    {
        $cv = Cv::with(['experiences', 'formations', 'skills', 'centresInteret'])
                ->where('user_id', Auth::id())
                ->findOrFail($id);

        return response()->json($cv);
    }

    // Créer un nouveau CV avec ses relations
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'profil' => 'nullable|string',
            'langues' => 'nullable|string',
            'permis_conduire' => 'nullable|string',
            'experiences' => 'array',
            'formations' => 'array',
            'skills' => 'array',
            'centre_interets' => 'array',
        ]);

        $cv = Cv::create([
            'user_id' => Auth::id(),
            'titre' => $request->titre,
            'profil' => $request->profil,
            'langues' => $request->langues,
            'permis_conduire' => $request->permis_conduire,
        ]);

        // Créer les relations
        $cv->experiences()->createMany($request->experiences ?? []);
        $cv->formations()->createMany($request->formations ?? []);
        $cv->skills()->createMany($request->skills ?? []);
        $cv->centresInteret()->createMany($request->centre_interets ?? []);

        return response()->json($cv->load(['experiences', 'formations', 'skills', 'centresInteret']), 201);
    }

    // Modifier un CV
    public function update(Request $request, $id)
    {
        $cv = Cv::where('user_id', Auth::id())->findOrFail($id);

        $cv->update($request->only(['titre', 'profil', 'langues', 'permis_conduire']));

        // Optionnel : si tu veux mettre à jour les relations, supprime et recrée
        $cv->experiences()->delete();
        $cv->formations()->delete();
        $cv->skills()->delete();
        $cv->centresInteret()->delete();

        $cv->experiences()->createMany($request->experiences ?? []);
        $cv->formations()->createMany($request->formations ?? []);
        $cv->skills()->createMany($request->skills ?? []);
        $cv->centresInteret()->createMany($request->centres_interet ?? []);

        return response()->json($cv->load(['experiences', 'formations', 'skills', 'centresInteret']));
    }

    // Supprimer un CV
    public function destroy($id)
    {
        $cv = Cv::where('user_id', Auth::id())->findOrFail($id);
        $cv->delete();

        return response()->json(['message' => 'CV supprimé avec succès.']);
    }
}
