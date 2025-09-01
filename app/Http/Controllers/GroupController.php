<?php



 namespace App\Http\Controllers;
 use App\Models\Group;
use App\Models\GroupMessage;
use App\Notifications\NewMessageNotification;




use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{


    public function index()
    {
        $user = auth()->user();
    
        // Récupère seulement les groupes où il est membre (relation users)
        $groups = Group::with('users')
            ->whereHas('users', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get();
    
        return response()->json($groups);
    }
    

        public function show(Group $group)
    {
        // Charger les membres du groupe (relation 'users')
        $group->load('users');

        // Retourner les données du groupe avec les membres en JSON
        return response()->json($group);
    }

    public function create(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $group = Group::create([
            'name' => $request->name,
            'user_id' => auth()->id()
        ]);
        $group->users()->attach(auth()->id()); // le créateur est aussi membre
        return response()->json($group);
    }

    public function inviteUser(Request $request, Group $group)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        if ($group->user_id !== auth()->id()) {
            return response()->json(['error' => 'Seul le créateur peut inviter.'], 403);
        }

        $group->users()->syncWithoutDetaching([$request->user_id]);
        return response()->json(['message' => 'Utilisateur ajouté.']);
    }

    // public function removeUser(Request $request, Group $group)
    // {
    //     $request->validate(['user_id' => 'required|exists:users,id']);
    //     if ($group->user_id !== auth()->id()) {
    //         return response()->json(['error' => 'Seul le créateur peut retirer un membre.'], 403);
    //     }

    //     $group->users()->detach($request->user_id);
    //     return response()->json(['message' => 'Utilisateur retiré.']);
    // }

    public function removeUser(Request $request, Group $group)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
    
        $authId = auth()->id();
    
        // Cas 1 : Le créateur se retire → supprimer le groupe
        if ($request->user_id == $group->user_id && $authId == $group->user_id) {
            $group->messages()->delete();
            $group->users()->detach();
            $group->delete();
            return response()->json(['message' => 'Le créateur a quitté. Le groupe a été supprimé.']);
        }
    
        // Cas 2 : Le créateur retire un autre membre
        if ($authId == $group->user_id && $request->user_id != $group->user_id) {
            $group->users()->detach($request->user_id);
            return response()->json(['message' => 'Utilisateur retiré par le créateur.']);
        }
    
        // Cas 3 : Un membre quitte lui-même
        if ($authId == $request->user_id) {
            $group->users()->detach($authId);
            return response()->json(['message' => 'Vous avez quitté le groupe.']);
        }
    
        // Cas interdit : un membre tente de retirer quelqu’un d’autre
        return response()->json(['error' => 'Action non autorisée.'], 403);
    }
    



    // public function sendMessage(Request $request, Group $group)
    // {
    //     $request->validate([
    //         'message' => 'nullable|string',
    //         'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
    //     ]);

    //     if (!$group->users->contains(auth()->id())) {
    //         return response()->json(['error' => 'Vous n’êtes pas membre de ce groupe.'], 403);
    //     }

    //     $path = $request->hasFile('attachment') 
    //         ? $request->file('attachment')->store('attachments', 'public')
    //         : null;

    //     $message = GroupMessage::create([
    //         'group_id' => $group->id,
    //         'user_id' => auth()->id(),
    //         'message' => $request->message,
    //         'attachment' => $path,
    //     ]);

    //     return response()->json($message);
    // }
    
   

public function sendMessage(Request $request, Group $group)
{
    $request->validate([
        'message' => 'nullable|string',
        'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
    ]);

    // Vérifie si l'utilisateur est membre du groupe
    if (!$group->users->contains(auth()->id())) {
        return response()->json(['error' => 'Vous n’êtes pas membre de ce groupe.'], 403);
    }

    // Gère la pièce jointe s'il y en a une
    $path = $request->hasFile('attachment') 
        ? $request->file('attachment')->store('attachments', 'public')
        : null;

    // Crée le message dans la base de données
    $message = GroupMessage::create([
        'group_id' => $group->id,
        'user_id' => auth()->id(),
        'message' => $request->message,
        'attachment' => $path,
    ]);

    // 🔔 Envoie la notification à tous les membres du groupe sauf l'expéditeur
    foreach ($group->users as $member) {
        if ($member->id !== auth()->id()) {
            $member->notify(new NewMessageNotification(auth()->user(), $request->message, true, $group->name));
        }
    }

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
