<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function promoteToAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->role = 'admin';
        $user->save();

        return response()->json(['message' => 'Utilisateur promu administrateur.']);
    }

    public function demoteFromAdmin($id)
   {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();

        // Ne jamais rétrograder l'admin principal
        if ($user->email === 'admin@troccompetences.local') {
            return response()->json(['message' => 'Impossible de rétrograder l’administrateur principal.'], 403);
        }

        // Un admin normal ne peut pas rétrograder un autre admin
        if ($user->role === 'admin' && $currentUser->email !== 'admin@troccompetences.local') {
            return response()->json(['message' => 'Seul l’administrateur principal peut rétrograder un autre admin.'], 403);
        }

        $user->role = 'user';
        $user->save();

        return response()->json(['message' => 'L\'utilisateur a été rétrogradé.']);
   }



    public function listUsers()
   {
    $users = User::all();
    return response()->json($users);
   }

public function deleteUser($id)
{
    $user = User::findOrFail($id);
    $currentUser = auth()->user();

    // Protection de l'admin principal
    if ($user->email === 'admin@troccompetences.local') {
        return response()->json(['message' => 'Impossible de supprimer l’administrateur principal.'], 403);
    }

    // Un admin normal ne peut pas supprimer un autre admin
    if ($user->role === 'admin' && $currentUser->email !== 'admin@troccompetences.local') {
        return response()->json(['message' => 'Seul l’administrateur principal peut supprimer un autre admin.'], 403);
    }

    $user->delete();

    return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
}



}
