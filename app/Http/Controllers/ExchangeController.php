<?php

namespace App\Http\Controllers;

use App\Models\Exchange;
use Illuminate\Http\Request;

class ExchangeController extends Controller
{
    // GET /api/exchanges
    public function index()
    {
        return response()->json(Exchange::with(['user1', 'user2', 'messages', 'points'])->get(), 200);
    }

    // POST /api/exchanges
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user1_id' => 'required|exists:users,id',
            'user2_id' => 'required|exists:users,id',
            'status' => 'in:pending,accepted,finished',
        ]);

        $exchange = Exchange::create($validated);

        return response()->json($exchange, 201);
    }

    // GET /api/exchanges/{id}
    public function show($id)
    {
        $exchange = Exchange::with(['user1', 'user2', 'messages', 'points'])->find($id);

        if (!$exchange) {
            return response()->json(['message' => 'Exchange not found'], 404);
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

        $validated = $request->validate([
            'status' => 'in:pending,accepted,finished',
        ]);

        $exchange->update($validated);

        return response()->json($exchange);
    }

    // DELETE /api/exchanges/{id}
    public function destroy($id)
    {
        $exchange = Exchange::find($id);

        if (!$exchange) {
            return response()->json(['message' => 'Exchange not found'], 404);
        }

        $exchange->delete();

        return response()->json(['message' => 'Exchange deleted successfully']);
    }
}
