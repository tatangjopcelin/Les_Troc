<?php

namespace App\Http\Controllers;

use App\Models\Point;
use Illuminate\Http\Request;

class PointController extends Controller
{
    public function index()
    {
        // Affiche tous les points avec les relations
        return response()->json(Point::with(['user', 'exchange'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id', // utilisateur qui reçoit les points
            'exchange_id' => 'required|exists:exchanges,id',
            'value' => 'required|integer|min:1|max:5',
            'reason' => 'nullable|string',
        ]);

        $currentUserId = auth()->id();

        // Vérifie que l'utilisateur noté n'est pas lui-même
        if ($validated['user_id'] === $currentUserId) {
            return response()->json(['message' => 'Vous ne pouvez pas vous attribuer des points'], 403);
        }

        // Vérifie que l'échange concerne bien l'utilisateur connecté
        $exchange = \App\Models\Exchange::find($validated['exchange_id']);

        if (!$exchange || !in_array($currentUserId, [$exchange->user1_id, $exchange->user2_id])) {
            return response()->json(['message' => 'Cet échange ne vous concerne pas'], 403);
        }

        // Vérifie que l'utilisateur noté faisait bien partie de l’échange
        if (!in_array($validated['user_id'], [$exchange->user1_id, $exchange->user2_id])) {
            return response()->json(['message' => 'Le destinataire des points ne fait pas partie de cet échange'], 422);
        }

        // On crée le point sans enregistrer l’auteur
        $point = Point::create($validated);

        return response()->json($point, 201);
    }

    public function show($id)
    {
        $point = Point::with(['user', 'exchange'])->find($id);

        if (!$point) {
            return response()->json(['message' => 'Point not found'], 404);
        }

        return response()->json($point);
    }

    public function update(Request $request, $id)
    {
        $point = Point::find($id);

        if (!$point) {
            return response()->json(['message' => 'Point not found'], 404);
        }

        $validated = $request->validate([
            'value' => 'required|integer|min:1|max:5',
            'reason' => 'nullable|string',
        ]);

        $point->update($validated);

        return response()->json($point);
    }

    public function destroy($id)
    {
        $point = Point::find($id);

        if (!$point) {
            return response()->json(['message' => 'Point not found'], 404);
        }

        $point->delete();

        return response()->json(['message' => 'Point deleted successfully']);
    }
}
