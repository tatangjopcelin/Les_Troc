<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Notifications\NewMessageNotification;
use App\Models\User;
use App\Models\Exchange;

class MessageController extends Controller
{
    // GET /api/messages
    public function index()
    {
        $userId = auth()->id();

        $messages = Message::whereHas('exchange', function ($query) use ($userId) {
            $query->where('user1_id', $userId)
                  ->orWhere('user2_id', $userId);
        })->with(['exchange', 'user'])->get();

        return response()->json($messages);
    }

    // POST /api/messages
    public function store(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'exchange_id' => 'required|exists:exchanges,id',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $exchange = \App\Models\Exchange::find($validated['exchange_id']);

        if (! $exchange || ($exchange->user1_id !== $userId && $exchange->user2_id !== $userId)) {
            return response()->json(['message' => 'Unauthorized to post in this exchange'], 403);
        }

        $validated['user_id'] = $userId;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('messages_files', 'public');
            $validated['file_path'] = $path;
        }

        $message = Message::create($validated);
        
        // Émission de l'événement MessageSent
        event(new \App\Events\MessageSent($message));

        // Envoi de la notification au destinataire
    $receiverId = $exchange->user1_id === $userId ? $exchange->user2_id : $exchange->user1_id;
    $receiver = User::find($receiverId);

    if ($receiver) {
        $receiver->notify(new NewMessageNotification(auth()->user(), $validated['content'], false));
    }

        return response()->json($message, 201);
    }

    // GET /api/messages/{id}
    public function show($id)
    {
        $userId = auth()->id();
        $message = Message::with(['exchange', 'user'])->find($id);

        if (!$message) {
            return response()->json(['message' => 'Message not found'], 404);
        }

        if (
            $message->user_id !== $userId &&
            ($message->exchange->user1_id !== $userId && $message->exchange->user2_id !== $userId)
        ) {
            return response()->json(['message' => 'Unauthorized'], 403);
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

        if ($message->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file')) {
            if ($message->file_path) {
                Storage::disk('public')->delete($message->file_path);
            }

            $path = $request->file('file')->store('messages_files', 'public');
            $validated['file_path'] = $path;
        }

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

        if ($message->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($message->file_path) {
            Storage::disk('public')->delete($message->file_path);
        }

        $message->delete();

        return response()->json(['message' => 'Message deleted successfully']);
    }
}
