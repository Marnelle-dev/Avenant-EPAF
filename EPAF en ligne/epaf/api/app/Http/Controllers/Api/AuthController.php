<?php
namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Assure;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Models\ConnexionStat;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {

        $login = $request->input('email');
        $user = User::where('email', $login)->orWhere('username', $login)->first();

        if (!$user) {
            return response()->json(['error' => 'Invalid login credentials'], 422);
        }
        if (
            Auth::once(['email' => $user->email, 'password' => $request->password]) ||
            Auth::once(['username' => $user->username, 'password' => $request->password])
        ) {

        // Vérifiez si l'utilisateur et son organisation sont actifs
        if ($user->team_id == 8 || $user->team_id == 3) {
            $assure = Assure::join('users', 'users.assure_id', '=', 'assures.id')
                ->where('users.statut_id', 1)
                ->where('assures.statut_id', 1)
                ->where('users.id', $user->id)
                ->first();
        } elseif($user->team_id == 1 || $user->team_id == 2 || $user->team_id == 4 || $user->team_id == 5){
            $assure = Partenaire::join('users', 'users.partenaire_id', '=', 'partenaires.id')
                ->where('users.statut_id', 1)
                ->where('partenaires.statut_id', 1) 
                ->where('users.id', $user->id)
                ->first();
        }

        if (isset($assure)) {
            $success['token'] = $user->createToken('auth-token')->plainTextToken;
            $success['name'] = $user->name;
            $success['email'] = $user->email;

            $response = [
                'success' => true,
                'data' => $success,
                'message' => 'Utilisateur authentifié avec succès'
            ];
            
            $this->updateConnectionStatistics();

            return response()->json($response, 200);
        } else {
            Auth::logout();
            $response = [
                'success' => false,
                'message' => 'Votre compte ou votre organisation est désactivé. Veuillez contacter l\'administrateur du système.'
            ];

            return response()->json($response, 401);
        }
        } else {
            $response = [
                'success' => false,
                'message' => 'Identifiants de connexion invalides'
            ];

            return response()->json($response, 401);
        }

    }

    protected function updateConnectionStatistics()
    {
        $date = now()->toDateString();

        $statistique = ConnexionStat::where('date', $date)->first();

        if ($statistique) {
            // Mettre à jour le nombre d'utilisateurs connectés
            $statistique->connex += 1;
        } else {
            // Créer une nouvelle statistique pour la date actuelle
            $statistique = new ConnexionStat([
                'date' => $date,
                'connex' => 1,
            ]);
        }

        $statistique->save();
    }
}
