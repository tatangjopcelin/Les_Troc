<?php

namespace App\Http\Controllers;

use App\Models\Housing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HousingController extends Controller
{
    // ✅ Liste de tous les logements
    public function index()
    {
        $housings = Housing::with('images', 'user')->get();
        return response()->json($housings);
    }

    // ✅ Voir un logement précis
    public function show($id)
    {
        $housing = Housing::with('images', 'user')->findOrFail($id);
        return response()->json($housing);
    }

    // ✅ Créer un logement avec images
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string|max:10',
            'rooms' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'images.*' => 'image|mimes:jpeg,webp,png,jpg,gif|max:2048',
        ]);

        $housing = Housing::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'rooms' => $request->rooms,
            'price' => $request->price,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('housings', 'public');
                $housing->images()->create(['path' => $path]);
            }
        }

        return response()->json([
            'message' => 'Logement créé avec succès',
            'housing' => $housing->load('images', 'user')
        ], 201);
    }

    // ✅ Mettre à jour un logement
    public function update(Request $request, $id)
    {
        $housing = Housing::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $housing->update($request->only([
            'title', 'description', 'address', 'city', 'postal_code', 'rooms', 'price'
        ]));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('housings', 'public');
                $housing->images()->create(['path' => $path]);
            }
        }

        return response()->json([
            'message' => 'Logement mis à jour avec succès',
            'housing' => $housing->load('images', 'user')
        ]);
    }

    // ✅ Supprimer un logement
    public function destroy($id)
    {
        $housing = Housing::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $housing->delete();

        return response()->json(['message' => 'Logement supprimé avec succès']);
    }

    // ✅ Liste des logements de l’utilisateur connecté
    public function myHousings()
    {
        $housings = Auth::user()->housings()->with('images')->get();
        return response()->json($housings);
    }
}
