<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Badge;
use Carbon\Carbon;

class BadgeController extends Controller
{
        public function index($userId)
    {
        $user = User::with(['points', 'exchanges1', 'exchanges2'])->find($userId);

        if (!$user) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        $badgeDescriptions = Badge::pluck('description', 'name')->toArray();

        $points = $user->points;

        $exchanges = $user->exchanges(); // fusion des échanges user1 et user2

        $earnedBadges = [];

        if ($points->where('value', '>=', 4)->count() >= 10) {
            $earnedBadges[] = 'Fiable';
        }

        if ($points->pluck('exchange_id')->unique()->count() >= 20) {
            $earnedBadges[] = 'Expert';
        }

        $recentExchangesCount = $exchanges->filter(function ($exchange) {
            return $exchange->created_at >= Carbon::now()->subDays(30);
        })->count();

        if ($recentExchangesCount >= 10) {
            $earnedBadges[] = 'Actif';
        }

        if ($user->created_at >= Carbon::now()->subDays(7)) {
            $earnedBadges[] = 'Nouveau';
        }

        if ($points->sum('value') >= 100) {
            $earnedBadges[] = 'Leader';
        }

        $response = [];

        foreach ($earnedBadges as $badgeName) {
            $response[] = [
                'name' => $badgeName,
                'description' => $badgeDescriptions[$badgeName] ?? '',
            ];
        }

        return response()->json([
            'user_id' => $user->id,
            'badges' => $response,
        ]);
    }

}
