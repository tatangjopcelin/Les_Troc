<?php

namespace App\Http\Controllers;

use App\Models\Exchange;
use Illuminate\Http\Request;

class ExchangeController extends Controller
{
    // GET /api/exchanges
    public function index()
    {
        $userId = auth()->id();

        $exchanges = Exchange::with(['user1', 'user2', 'messages', 'points'])
            ->where('user1_id', $userId)
            ->orWhere('user2_id', $userId)
            ->get();

        return response()->json($exchanges, 200);
    }

    // POST /api/exchanges
    public function store(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'user2_id' => 'required|exists:users,id',
            'status' => 'nullable|in:en attente,accepté,terminé',
        ]);

        if ($userId == $validated['user2_id']) {
            return response()->json(['message' => 'Vous ne pouvez pas créer un échange avec vous-même'], 422);
        }

        // Vérifier si un échange existe déjà (dans un sens ou dans l'autre)
        $existing = Exchange::where(function ($query) use ($userId, $validated) {
            $query->where('user1_id', $userId)
                ->where('user2_id', $validated['user2_id']);
        })->orWhere(function ($query) use ($userId, $validated) {
            $query->where('user1_id', $validated['user2_id'])
                ->where('user2_id', $userId);
        })->first();

        if ($existing) {
            return response()->json(['message' => 'Un échange entre ces utilisateurs existe déjà.'], 409);
        }

        $exchange = Exchange::create([
            'user1_id' => $userId,
            'user2_id' => $validated['user2_id'],
            'status' => $validated['status'] ?? 'en attente',
        ]);

        return response()->json($exchange, 201);
    }

    // GET /api/exchanges/{id}
    public function show($id)
    {
        $exchange = Exchange::with(['user1', 'user2', 'messages', 'points'])->find($id);

        if (!$exchange) {
            return response()->json(['message' => 'Exchange not found'], 404);
        }

        $userId = auth()->id();

        if ($exchange->user1_id !== $userId && $exchange->user2_id !== $userId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($exchange);
    }

    // PUT /api/exchanges/{id}
    public function update(Request $request, $id)
    {
        $exchange = Exchange::find($id);

        if (!$exchange) {
            return response()->json(['message' => 'Exchange not found'], 404);
        }

        $userId = auth()->id();

        if ($exchange->user1_id !== $userId && $exchange->user2_id !== $userId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'in:en attente,accepté,terminé',
        ]);

        $exchange->update($validated);

        return response()->json($exchange);
    }


//     public function update(Request $request, $id)
// {
//     $exchange = Exchange::find($id);

//     if (!$exchange) {
//         return response()->json(['message' => 'Exchange not found'], 404);
//     }

//     $userId = auth()->id();

//     // 🔒 Vérifie que l'utilisateur est impliqué dans l'échange
//     if ($exchange->user1_id !== $userId && $exchange->user2_id !== $userId) {
//         return response()->json(['message' => 'Unauthorized'], 403);
//     }

//     $validated = $request->validate([
//         'status' => 'in:en attente,accepté,terminé',
//     ]);

//     // 🚫 Si l'utilisateur est le demandeur (user1) ET veut accepter lui-même
//     if ($validated['status'] === 'accepté' && $userId === $exchange->user1_id) {
//         return response()->json(['message' => 'Seul le destinataire peut accepter la demande.'], 403);
//     }

//     $exchange->update($validated);

//     return response()->json($exchange);
// }




    // DELETE /api/exchanges/{id}
    public function destroy($id)
    {
        $exchange = Exchange::find($id);

        if (!$exchange) {
            return response()->json(['message' => 'Exchange not found'], 404);
        }

        $userId = auth()->id();

        if ($exchange->user1_id !== $userId && $exchange->user2_id !== $userId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $exchange->delete();

        return response()->json(['message' => 'Exchange deleted successfully']);
    }
}
