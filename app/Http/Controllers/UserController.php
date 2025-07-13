<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Retourner tous les utilisateurs avec leurs compétences classées par type
    public function allUsersWithCompetences()
    {
        $users = User::with(['competences' => function ($query) {
            $query->select('competences.id', 'name'); // Adapter si besoin
        }])->get();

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
            ];
        });

        return response()->json($formattedUsers);
    }
}
