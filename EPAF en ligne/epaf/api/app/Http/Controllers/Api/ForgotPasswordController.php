<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function __invoke(Request $request)
{
    $data = $request->validate([
        'email' => 'required|email|exists:users',
    ]);

    // Vérifiez si l'e-mail existe dans la table users
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Retourner une réponse JSON indiquant que l'e-mail n'a pas été trouvé
            return response()->json(['message' => 'Email not found'], 404);
        }

        // Générer le token de réinitialisation pour l'utilisateur
        $token = Password::getRepository()->create($user);
        
        // Utiliser la méthode createOrUpdate de la classe DB pour insérer ou mettre à jour l'enregistrement
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        $frontendUrl = env('FRONTEND_URL');
        $resetUrl = $frontendUrl . '/reset-password/' . $token;

    Mail::to($request->email)->send(new ResetPasswordMail($resetUrl));

    return response(['message' => trans('passwords.sent')], 200);
}

}