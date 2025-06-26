<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;

class Handler
{
    public function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Connexion expirée ou utilisateur introuvable. Veuillez vous reconnecter.'
            ], 401); // 401 = Unauthorized
        }

        // Pour les requêtes web classiques, si jamais tu en as
        return redirect()->guest(route('login'));
    }
}
