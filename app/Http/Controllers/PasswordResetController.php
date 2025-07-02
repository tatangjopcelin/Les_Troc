<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class PasswordResetController extends Controller
{
    // Étape 1 : Générer un token de réinitialisation sans envoyer d’email
    public function createResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['error' => 'Aucun utilisateur trouvé avec cet email'], 404);
        }

        $token = Password::createToken($user);

        return response()->json([
            'reset_link' => url('/reset-password?token=' . $token . '&email=' . urlencode($user->email)),
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    // Étape 2 : Réinitialiser le mot de passe via API
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Mot de passe réinitialisé avec succès.'])
            : response()->json(['error' => 'Échec de la réinitialisation : ' . __($status)], 400);
    }
}
