<?php

namespace App\Http\Controllers;

use App\Models\Point;
use Illuminate\Http\Request;

class PointController extends Controller
{
    // GET /api/points
    public function index()
    {
        return response()->json(Point::with(['user', 'exchange'])->get());
    }

    // POST /api/points
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'exchange_id' => 'nullable|exists:exchanges,id',
            'value' => 'required|integer',
            'reason' => 'nullable|string',
        ]);

        $point = Point::create($validated);

        return response()->json($point, 201);
    }

    // GET /api/points/{id}
    public function show($id)
    {
        $point = Point::with(['user', 'exchange'])->find($id);

        if (!$point) {
            return response()->json(['message' => 'Point not found'], 404);
        }

        return response()->json($point);
    }

    // PUT /api/points/{id}
    public function update(Request $request, $id)
    {
        $point = Point::find($id);

        if (!$point) {
            return response()->json(['message' => 'Point not found'], 404);
        }

        $validated = $request->validate([
            'value' => 'required|integer',
            'reason' => 'nullable|string',
        ]);

        $point->update($validated);

        return response()->json($point);
    }

    // DELETE /api/points/{id}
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
