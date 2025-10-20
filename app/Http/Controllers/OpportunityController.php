<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpportunityController extends Controller
{
    // Liste toutes les opportunités
    public function index()
    {
        return Opportunity::with('user')->latest()->get();
    }

    public function myOpportunities()
    {
        return Opportunity::where('user_id', Auth::id())
            ->latest()
            ->get(['id','title','description','location','start_date','end_date','type','external_link','contact_info','user_id']);
    }


    // Créer une opportunité
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'required|in:mini-stage,job-shadowing,job,Alternance,CDI,CDD,Intérim',
            'external_link' => 'nullable|string',
            'contact_info' => 'nullable|string|max:255',
        ]);

        $opportunity = Opportunity::create([
            'user_id' => Auth::id(),
            ...$validated
        ]);

        return response()->json($opportunity->load('user'), 201);
    }

    // Afficher une opportunité
    public function show(Opportunity $opportunity)
{
    return response()->json($opportunity->load('user'));
}


    // Modifier une opportunité (seul l’auteur)
    public function update(Request $request, Opportunity $opportunity)
{
    if ($opportunity->user_id !== Auth::id()) {
        return response()->json(['error' => 'Non autorisé'], 403);
    }

    $validated = $request->validate([
        'title' => 'sometimes|string|max:255',
        'description' => 'sometimes|string',
        'location' => 'nullable|string|max:255',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'type' => 'sometimes|in:mini-stage,job-shadowing,job,Alternance,CDI,CDD,Intérim',
        'external_link' => 'nullable|string',
        'contact_info' => 'nullable|string|max:255',
    ]);

    $opportunity->update($validated);

    return $opportunity->load('user');
}

    // Supprimer une opportunité
    public function destroy(Opportunity $opportunity)
    {
        if ($opportunity->user_id !== Auth::id()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $opportunity->delete();
        return response()->json(['message' => 'Opportunité supprimée']);
    }
}
