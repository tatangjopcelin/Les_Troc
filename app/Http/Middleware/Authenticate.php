<?php
// app/Http/Middleware/Authenticate.php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        // Si la requête attend du JSON, on ne redirige pas
        return $request->expectsJson() ? null : abort(401, 'Non authentifié');
    }
}
