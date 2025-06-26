<?php



namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function create(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $group = Group::create([
            'name' => $request->name,
            'creator_id' => auth()->id()
        ]);
        $group->users()->attach(auth()->id()); // le créateur est aussi membre
        return response()->json($group);
    }

    public function inviteUser(Request $request, Group $group)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        if ($group->creator_id !== auth()->id()) {
            return response()->json(['error' => 'Seul le créateur peut inviter.'], 403);
        }

        $group->users()->syncWithoutDetaching([$request->user_id]);
        return response()->json(['message' => 'Utilisateur ajouté.']);
    }

    public function removeUser(Request $request, Group $group)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        if ($group->creator_id !== auth()->id()) {
            return response()->json(['error' => 'Seul le créateur peut retirer un membre.'], 403);
        }

        $group->users()->detach($request->user_id);
        return response()->json(['message' => 'Utilisateur retiré.']);
    }

    public function sendMessage(Request $request, Group $group)
    {
        $request->validate([
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
        ]);

        if (!$group->users->contains(auth()->id())) {
            return response()->json(['error' => 'Vous n’êtes pas membre de ce groupe.'], 403);
        }

        $path = $request->hasFile('attachment') 
            ? $request->file('attachment')->store('attachments', 'public')
            : null;

        $message = GroupMessage::create([
            'group_id' => $group->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
            'attachment' => $path,
        ]);

        return response()->json($message);
    }

    public function listMessages(Group $group)
    {
        if (!$group->users->contains(auth()->id())) {
            return response()->json(['error' => 'Accès interdit.'], 403);
        }

        return response()->json($group->messages()->with('user')->latest()->get());
    }
}
