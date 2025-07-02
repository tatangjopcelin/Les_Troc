<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Badge;


class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Badge::query()->delete();

        Badge::insert([
            ['name' => 'Fiable', 'description' => '10 retours avec note ≥ 4'],
            ['name' => 'Expert', 'description' => 'A aidé 20 utilisateurs différents'],
            ['name' => 'Actif', 'description' => '10 échanges en 30 jours'],
            ['name' => 'Nouveau', 'description' => 'Inscrit depuis moins de 7 jours'],
            ['name' => 'Leader', 'description' => '100 points cumulés'],
        ]);
    }
}
