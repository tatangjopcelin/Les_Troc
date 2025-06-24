<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // GET /api/messages
    public function index()
    {
        return response()->json(Message::with(['exchange', 'user'])->get(), 200);
    }

    // POST /api/messages
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exchange_id' => 'required|exists:exchanges,id',
            'user_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        $message = Message::create($validated);

        return response()->json($message, 201);
    }

    // GET /api/messages/{id}
    public function show($id)
    {
        $message = Message::with(['exchange', 'user'])->find($id);

        if (!$message) {
            return response()->json(['message' => 'Message not found'], 404);
        }

        return response()->json($message);
    }

    // PUT /api/messages/{id}
    public function update(Request $request, $id)
    {
        $message = Message::find($id);

        if (!$message) {
            return response()->json(['message' => 'Message not found'], 404);
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $message->update($validated);

        return response()->json($message);
    }

    // DELETE /api/messages/{id}
    public function destroy($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return response()->json(['message' => 'Message not found'], 404);
        }

        $message->delete();

        return response()->json(['message' => 'Message deleted successfully']);
    }
}
