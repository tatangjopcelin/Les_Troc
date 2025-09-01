<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Retourner tous les utilisateurs avec leurs compétences classées par type
    public function allUsersWithCompetences()
    {
        $users = User::with(['competences' => function ($query) {
            $query->select('competences.id', 'name'); // Adapter si besoin
        },
        'availabilities' => function ($query) {
            $query->select('id', 'user_id', 'date', 'start_time', 'end_time');
        }
        
        ])->get();

        // Organiser les compétences par type pour chaque utilisateur
        $formattedUsers = $users->map(function ($user) {
            $competences = $user->competences->groupBy(function ($item) {
                return $item->pivot->type; // 'proposee' ou 'recherchee'
            });

            return [
                'id' => $user->id,
                'name' => $user->name,
                'proposees' => $competences['proposee'] ?? [],
                'recherchees' => $competences['recherchee'] ?? [],
                'availabilities' => $user->availabilities ?? [],
            ];
        });

        return response()->json($formattedUsers);
    }

    
    // Supprimer un utilisateur (accessible uniquement aux admins)
    public function destroy($id)
    {
        $currentUser = Auth::user();

        // Vérifier que l'utilisateur courant est admin
        if ($currentUser->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        // Empêcher un admin de se supprimer lui-même
        if ($currentUser->id == $id) {
            return response()->json(['message' => 'Vous ne pouvez pas vous supprimer vous-même.'], 422);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé.'], 404);
        }

        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
    }
}
 