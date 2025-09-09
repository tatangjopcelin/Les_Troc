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
        // Validation uniquement des champs du CV, pas de user_id
        $request->validate([
            'titre' => 'required|string',
            'profil' => 'nullable|string',
            'langues' => 'nullable|string',
            'permis_conduire' => 'nullable|string',
        ]);
    
        // Créer le CV pour l'utilisateur connecté
        $cv = Auth::user()->cvs()->create($request->only(['titre','profil','langues','permis_conduire']));
    
        // Expériences
        if ($request->has('experiences')) {
            foreach ($request->experiences as $exp) {
                if (!empty($exp['poste']) && !empty($exp['entreprise'])) {
                    $cv->experiences()->create($exp);
                }
            }
        }
    
        // Formations
        if ($request->has('formations')) {
            foreach ($request->formations as $f) {
                if (!empty($f['diplome']) && !empty($f['etablissement'])) {
                    $cv->formations()->create($f);
                }
            }
        }
    
        // Skills
        if ($request->has('skills')) {
            foreach ($request->skills as $s) {
                if (!empty($s['nom'])) {
                    $cv->skills()->create($s);
                }
            }
        }
    
        // Centres d'intérêt
        if ($request->has('centresInteret')) {
            foreach ($request->centresInteret as $ci) {
                if (!empty($ci['nom'])) {
                    $cv->centresInteret()->create(['nom' => $ci['nom']]);
                }
            }
        }
    
        return response()->json($cv->load(['experiences','formations','skills','centresInteret']), 201);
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
