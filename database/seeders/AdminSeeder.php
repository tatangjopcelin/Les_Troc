<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ⚠ Vérifie que la colonne "role" existe bien
        if (!Schema::hasColumn('users', 'role')) {
            echo "⛔ La colonne 'role' n'existe pas encore dans la table 'users'. Vérifie les migrations.\n";
            return;
        }

        // Vérifie si un admin existe déjà
        if (!User::where('role', 'admin')->exists()) {
            User::create([
                'name' => 'Administrateur Principal',
                'email' => 'admin@troccompetences.local',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);

            echo "✅ Admin principal créé.\n";
        } else {
            echo "ℹ️ Un admin existe déjà.\n";
        }
    }
}
