<?php

use App\Models\User;
use App\Models\Badge;
use App\Models\Point;
use Illuminate\Console\Command;

class AssignBadges extends Command
{
    protected $signature = 'badges:assign';
    protected $description = 'Attribuer les badges aux utilisateurs selon les points';

    public function handle()
    {
        $badges = Badge::pluck('id', 'name'); // [Nom => ID]
        $users = User::all();

        foreach ($users as $user) {
            $points = Point::where('user_id', $user->id)->get();

            // Fiable : 10 notes positives
            if ($points->where('value', '>=', 4)->count() >= 10) {
                $user->badges()->syncWithoutDetaching([$badges['Fiable']]);
            }

            // Expert : 20 utilisateurs différents
            if ($points->pluck('exchange_id')->unique()->count() >= 20) {
                $user->badges()->syncWithoutDetaching([$badges['Expert']]);
            }

            // Actif : 10 échanges récents
            if ($points->where('created_at', '>=', now()->subDays(30))->count() >= 10) {
                $user->badges()->syncWithoutDetaching([$badges['Actif']]);
            }

            // Nouveau : compte récent
            if ($user->created_at >= now()->subDays(7)) {
                $user->badges()->syncWithoutDetaching([$badges['Nouveau']]);
            }

            // Leader : 100 points cumulés
            if ($points->sum('value') >= 100) {
                $user->badges()->syncWithoutDetaching([$badges['Leader']]);
            }
        }

        $this->info('🎖️  Attribution des badges terminée.');
    }
}
