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
        $cvs = Auth::user()
            ->cvs()
            ->with(['user', 'experiences', 'formations', 'skills', 'centresInteret'])
            ->get();

        return response()->json($cvs);
    }

    // Afficher un seul CV par ID
    public function show($id)
    {
        $cv = Cv::with(['experiences', 'formations', 'skills', 'centresInteret', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json($cv);
    }

    // Créer un nouveau CV avec ses relations
    public function store(Request $request)
    {
       
        // Validation
        $request->validate([
            'titre' => 'required|string',
            'profil' => 'nullable|string',
            'langues' => 'nullable|string',
            'permis_conduire' => 'nullable|string',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string',
            'date_naissance' => 'nullable|date',
            'etat_civil' => 'nullable|string',
        ]);

        // Créer le CV pour l'utilisateur connecté
        $cv = Auth::user()->cvs()->create(
            $request->only([
                'titre', 'profil', 'langues', 'permis_conduire',
                'adresse', 'telephone', 'date_naissance', 'etat_civil'
            ])
        );
        $cv->load('user');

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

        // Compétences
        if ($request->has('skills')) {
            foreach ($request->skills as $s) {
                if (!empty($s['nom'])) {
                    $cv->skills()->create($s);
                }
            }
        }

        // Centres d’intérêt
        if ($request->has('centresInteret')) {
            foreach ($request->centresInteret as $ci) {
                if (!empty($ci['nom'])) {
                    $cv->centresInteret()->create($ci);
                }
            }
        }

        return response()->json(
            $cv->load(['experiences', 'formations', 'skills', 'centresInteret', 'user']),
            201
        );
    }

    // Modifier un CV
public function update(Request $request, $id)
{
    // Récupérer le CV de l'utilisateur connecté
    $cv = Cv::where('user_id', Auth::id())->findOrFail($id);

    // Validation des champs principaux
    $validated = $request->validate([
        'titre' => 'required|string',
        'profil' => 'nullable|string',
        'langues' => 'nullable|string',
        'permis_conduire' => 'nullable|string',
        'adresse' => 'nullable|string',
        'telephone' => 'nullable|string',
        'date_naissance' => 'nullable|date',
        'etat_civil' => 'nullable|string',

        'experiences' => 'nullable|array',
        'experiences.*.id' => 'nullable|integer|exists:experiences,id',
        'experiences.*.poste' => 'required|string',
        'experiences.*.entreprise' => 'required|string',
        'experiences.*.lieu' => 'nullable|string',
        'experiences.*.debut' => 'required|date',
        'experiences.*.fin' => 'nullable|date',
        'experiences.*.description' => 'nullable|string',

        'formations' => 'nullable|array',
        'formations.*.id' => 'nullable|integer|exists:formations,id',
        'formations.*.diplome' => 'required|string',
        'formations.*.etablissement' => 'required|string',
        'formations.*.lieu' => 'nullable|string',
        'formations.*.debut' => 'nullable|date',
        'formations.*.fin' => 'nullable|date',
        'formations.*.description' => 'nullable|string',

        'skills' => 'nullable|array',
        'skills.*.id' => 'nullable|integer|exists:skills,id',
        'skills.*.nom' => 'required|string',
        'skills.*.niveau' => 'nullable|string',

        'centresInteret' => 'nullable|array',
        'centresInteret.*.id' => 'nullable|integer|exists:centre_interets,id',
        'centresInteret.*.nom' => 'nullable|string',
    ]);

    // Mettre à jour les champs principaux
    $cv->update($validated);

    // Mettre à jour les relations avec "upsert" pour garder les id si existants
    if (isset($validated['experiences'])) {
        $cv->experiences()->delete(); // simple pour éviter complexité, on peut améliorer avec upsert
        $cv->experiences()->createMany($validated['experiences']);
    }

    if (isset($validated['formations'])) {
        $cv->formations()->delete();
        $cv->formations()->createMany($validated['formations']);
    }

    if (isset($validated['skills'])) {
        $cv->skills()->delete();
        $cv->skills()->createMany($validated['skills']);
    }

    if (isset($validated['centresInteret'])) {
        $cv->centresInteret()->delete();
        $cv->centresInteret()->createMany($validated['centresInteret']);
    }

    return response()->json([
        'message' => 'CV mis à jour avec succès',
        'cv' => $cv->load(['experiences', 'formations', 'skills', 'centresInteret', 'user'])
    ]);
}


    // Supprimer un CV
    // public function destroy($id)
    // {
    //     $cv = Cv::where('user_id', Auth::id())->findOrFail($id);
    //     $cv->delete();

    //     return response()->json(['message' => 'CV supprimé avec succès.']);
    // }


    public function destroy($id)
{
    $cv = Cv::where('user_id', Auth::id())->findOrFail($id);

    // Supprimer les relations associées
    $cv->experiences()->delete();
    $cv->formations()->delete();
    $cv->skills()->delete();
    $cv->centresInteret()->delete();

    // Supprimer le CV
    $cv->delete();

    return response()->json(['message' => 'CV supprimé avec succès.']);
}

}
