<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        // Si c'est une requête JSON (API), renvoyer un message JSON 401
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Non authentifié'], 401);
        }

        // Sinon, on renvoie aussi une réponse JSON (pas de redirection vers login)
        return response()->json(['message' => 'Non authentifié (requête non JSON)'], 401);
    }

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
