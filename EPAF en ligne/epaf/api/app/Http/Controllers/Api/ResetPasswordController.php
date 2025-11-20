<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Rules\Password;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordFacade;
use App\Models\PasswordReset; // Assurez-vous d'importer le modèle PasswordReset avec l'espace de noms complet

class ResetPasswordController extends Controller
{
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $passwordReset = DB::table('password_resets')
            ->where('token', $request->token)
            ->where('created_at', '>', now()->subHours(2))
            ->first();

        if (!$passwordReset) {
            return response()->json(['message' => 'Invalid reset token'], 422);
        }

        // Récupérer l'utilisateur associé à l'adresse e-mail
        $user = User::where('email', $passwordReset->email)->first();

        // Réinitialiser le mot de passe pour l'utilisateur
        $user->password = Hash::make($request->password);
        $user->save();

        // Supprimer l'entrée de la table password_resets
        DB::table('password_resets')
            ->where('email', $passwordReset->email)
            ->delete();

        return response()->json(['message' => 'Password reset successful'], 200);
    }
}