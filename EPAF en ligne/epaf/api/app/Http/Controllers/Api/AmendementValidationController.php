<?php

namespace App\Http\Controllers\Api;

use App\Models\Amendement;
use App\Models\Commentaire;
use App\Models\Contrat;
use App\Models\Statut;
use App\Models\Validation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AmendementValidationController extends Controller
{
    /**
     * Afficher la liste des amendements à valider
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = 10;
        $search = $request->get('search', '');

        // Construire la requête de base
        $query = Amendement::join('statuts', 'amendements.statut_id', '=', 'statuts.id')
            ->join('users', 'amendements.user_id', '=', 'users.id')
            ->leftJoin('partenaires', 'amendements.partenaire_id', '=', 'partenaires.id')
            ->leftJoin('contrats', 'amendements.NoPolice', '=', 'contrats.NoPolice')
            ->select(
                'amendements.*',
                'statuts.nomstatut',
                'users.name as user_name',
                'partenaires.NomPartenaire',
                'contrats.NomAssure'
            )
            ->where('amendements.statut_id', 19); // Seulement les amendements SOUMIS (en attente de validation)

        // Logique de droits d'accès selon team_id
        if ($user->team_id == 1) {
            // GUOT : VOIT TOUS LES AMENDEMENTS SOUMIS
            // Aucun filtre supplémentaire
            
        } elseif ($user->team_id == 2) {
            // ASSURANCE : VOIT SEULEMENT LES AMENDEMENTS DE SON PARTENAIRE
            $query->where('amendements.partenaire_id', $user->partenaire_id);
            
        } elseif ($user->team_id == 3) {
            // DIRECTION DES ASSURANCES : VOIT TOUS LES AMENDEMENTS SOUMIS
            // Aucun filtre supplémentaire
            
        } elseif ($user->team_id == 4) {
            // AGENT GÉNÉRAL : VOIT SEULEMENT LES AMENDEMENTS DE SON PARTENAIRE
            $query->where('amendements.partenaire_id', $user->partenaire_id);
            
        } elseif ($user->team_id == 5) {
            // COURTIER : VOIT SEULEMENT LES AMENDEMENTS DE SON PARTENAIRE
            $query->where('amendements.partenaire_id', $user->partenaire_id);
            
        } elseif ($user->team_id == 6) {
            // APSA : VOIT TOUS LES AMENDEMENTS SOUMIS
            // Aucun filtre supplémentaire
            
        } elseif ($user->team_id == 7) {
            // TRANSITAIRE : VOIT SEULEMENT LES AMENDEMENTS DE SON PARTENAIRE
            $query->where('amendements.partenaire_id', $user->partenaire_id);
            
        } elseif ($user->partenaire_id == 1) {
            // PARTENAIRE 1 : VOIT TOUS LES AMENDEMENTS SOUMIS
            // Aucun filtre supplémentaire
            
        } else {
            // AUTRES UTILISATEURS : N'ONT ACCÈS À AUCUN AMENDEMENT
            $query->whereRaw('1 = 0'); // Condition impossible
        }

        // Recherche
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('amendements.NoPolice', 'like', "%$search%")
                  ->orWhere('amendements.NoAmendement', 'like', "%$search%")
                  ->orWhere('amendements.motif', 'like', "%$search%")
                  ->orWhere('partenaires.NomPartenaire', 'like', "%$search%")
                  ->orWhere('contrats.NomAssure', 'like', "%$search%");
            });
        }

        $amendements = $query->orderBy('amendements.created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $amendements->items(),
            'current_page' => $amendements->currentPage(),
            'last_page' => $amendements->lastPage(),
            'per_page' => $amendements->perPage(),
            'total' => $amendements->total()
        ]);
    }

    /**
     * Valider un amendement
     */
    public function valider(Request $request, $id)
    {
        $user = Auth::user();
        
        // Vérifier le mot de passe de l'utilisateur
        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json(['error' => 'Mot de passe incorrect. Veuillez réessayer.'], 401);
        }

        $amendement = Amendement::findOrFail($id);
        
        // Vérifier les droits de validation
        if (!$this->peutValider($user, $amendement)) {
            return response()->json(['error' => 'Vous n\'avez pas les droits pour valider cet amendement.'], 403);
        }

        // Vérifier que l'amendement est SOUMIS
        if ($amendement->statut_id != 19) {
            return response()->json(['error' => 'Cet amendement ne peut plus être validé.'], 422);
        }

        $request->validate([
            'statut' => 'required|in:20,21', // 20 = VALIDÉ, 21 = REJETÉ
            'commentaire' => 'required|string|min:10',
            'password' => 'required|string'
        ]);

        try {
            // Si c'est une validation (statut = 20)
            if ($request->statut == 20) {
                // Mettre à jour le statut de l'amendement
                $amendement->update([
                    'statut_id' => 20, // VALIDÉ
                    'assureur_id' => $user->id,
                    'rejet_raison' => null
                ]);

                // Créer un commentaire de validation
                $this->creerCommentaire($amendement->id, $request->commentaire, $user->id, 'validation');

                // Appliquer l'amendement validé au contrat
                $this->appliquerAmendementAuContrat($amendement);

                // Créer une entrée de validation (comme dans ValidationController)
                $this->creerValidationAmendement($amendement->id, $user->id);

                Log::info("Amendement {$amendement->NoAmendement} validé par l'utilisateur {$user->id}");

                return response()->json([
                    'success' => true,
                    'message' => 'Amendement validé avec succès.',
                    'amendement' => $amendement->fresh()
                ]);

            } else {
                // Si c'est un rejet (statut = 21)
                $amendement->update([
                    'statut_id' => 21, // REJETÉ
                    'assureur_id' => $user->id,
                    'rejet_raison' => $request->commentaire
                ]);

                // Créer un commentaire de rejet
                $this->creerCommentaire($amendement->id, $request->commentaire, $user->id, 'rejet');

                Log::info("Amendement {$amendement->NoAmendement} rejeté par l'utilisateur {$user->id}");

                return response()->json([
                    'success' => true,
                    'message' => 'Amendement rejeté avec succès.',
                    'amendement' => $amendement->fresh()
                ]);
            }

        } catch (\Exception $e) {
            Log::error("Erreur lors de la validation de l'amendement {$id}: " . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la validation.'], 500);
        }
    }

    /**
     * Rejeter un amendement (méthode spécifique)
     */
    public function rejeter(Request $request, $id)
    {
        $user = Auth::user();
        
        // Vérifier le mot de passe de l'utilisateur
        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json(['error' => 'Mot de passe incorrect. Veuillez réessayer.'], 401);
        }

        $request->validate([
            'rejet_raison' => 'required|string|min:10|max:500',
            'password' => 'required|string'
        ]);

        $amendement = Amendement::findOrFail($id);
        
        // Vérifier les droits de rejet
        if (!$this->peutValider($user, $amendement)) {
            return response()->json(['error' => 'Vous n\'avez pas les droits pour rejeter cet amendement.'], 403);
        }

        // Vérifier que l'amendement est SOUMIS
        if ($amendement->statut_id != 19) {
            return response()->json(['error' => 'Cet amendement ne peut plus être rejeté.'], 422);
        }

        try {
            // Mettre à jour le statut de l'amendement
            $amendement->update([
                'statut_id' => 20, // rejeté
                'assureur_id' => $user->id,
                'rejet_raison' => $request->rejet_raison
            ]);

            // Créer un commentaire de rejet
            $this->creerCommentaire($amendement->id, $request->rejet_raison, $user->id, 'rejet');

            // Créer une entrée de validation (rejet)
            $this->creerValidationAmendement($amendement->id, $user->id, 'rejeté');

            Log::info("Amendement {$amendement->NoAmendement} rejeté par l'utilisateur {$user->id}");

            return response()->json([
                'success' => true,
                'message' => 'Amendement rejeté avec succès.',
                'amendement' => $amendement->fresh()
            ]);

        } catch (\Exception $e) {
            Log::error("Erreur lors du rejet de l'amendement {$id}: " . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du rejet.'], 500);
        }
    }

    /**
     * Vérifier si l'utilisateur peut valider l'amendement
     */
    private function peutValider($user, $amendement)
    {
        // GUOT et Direction des Assurances peuvent tout valider
        if (in_array($user->team_id, [1, 3, 6])) {
            return true;
        }

        // Partenaire 1 peut tout valider
        if ($user->partenaire_id == 1) {
            return true;
        }

        // Les autres partenaires ne peuvent valider que leurs amendements
        if (in_array($user->team_id, [2, 4, 5, 7])) {
            return $amendement->partenaire_id == $user->partenaire_id;
        }

        return false;
    }

    /**
     * Appliquer l'amendement validé au contrat
     */
    private function appliquerAmendementAuContrat($amendement)
    {
        try {
            $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
            
            if (!$contrat) {
                Log::warning("Contrat non trouvé pour la police {$amendement->NoPolice}");
                return;
            }

            // Mettre à jour le contrat avec les nouvelles valeurs
            $contrat->update([
                'ValeurAssurance' => $amendement->ValeurDevise,
                'garantie_id' => $amendement->garantie_id,
                'partenaire_id' => $amendement->partenaire_id,
                'DateDebut' => $amendement->DateDebut,
                'DateFin' => $amendement->DateFin
            ]);

            // Mettre à jour la marchandise si elle existe
            if ($contrat->marchandises && $contrat->marchandises->count() > 0) {
                $marchandise = $contrat->marchandises->first();
                $marchandise->update([
                    'Designation' => $amendement->Designation,
                    'Nature' => $amendement->Nature,
                    'Conditionnement' => $amendement->Conditionnement,
                    'DescriptionConditionnement' => $amendement->DescriptionConditionnement,
                    'ValeurDevise' => $amendement->ValeurDevise,
                    'Unite' => $amendement->Unite,
                    'poids' => $amendement->poids,
                    'Marque' => $amendement->Marque
                ]);
            }

            Log::info("Contrat {$contrat->NoPolice} mis à jour avec l'amendement {$amendement->NoAmendement}");

        } catch (\Exception $e) {
            Log::error("Erreur lors de la mise à jour du contrat: " . $e->getMessage());
        }
    }

    /**
     * Créer un commentaire pour l'amendement
     */
    private function creerCommentaire($amendementId, $commentaire, $userId, $type)
    {
        try {
            Commentaire::create([
                'user_id' => $userId,
                'commentaire' => $commentaire,
                'type' => $type . '_amendement',
                'reference_id' => $amendementId,
                'reference_type' => 'amendement'
            ]);
        } catch (\Exception $e) {
            Log::warning("Impossible de créer le commentaire pour l'amendement {$amendementId}: " . $e->getMessage());
        }
    }

    /**
     * Créer une entrée de validation (comme dans ValidationController)
     */
    private function creerValidationAmendement($amendementId, $userId, $statut = 'validé')
    {
        try {
            // Créer une entrée dans la table de validation des amendements
            // Si vous avez une table amendement_validations, utilisez-la ici
            // Sinon, on peut utiliser la table validations existante
            Validation::create([
                'user_id' => $userId,
                'type' => 'amendement',
                'reference_id' => $amendementId,
                'statut' => $statut,
                'created_at' => now()
            ]);
        } catch (\Exception $e) {
            Log::warning("Impossible de créer la validation pour l'amendement {$amendementId}: " . $e->getMessage());
        }
    }

    /**
     * Afficher un amendement spécifique pour validation
     */
    public function show($id)
    {
        $user = Auth::user();
        $amendement = Amendement::with(['statut', 'user', 'partenaire', 'garantie'])
            ->findOrFail($id);

        // Vérifier les droits d'accès
        if (!$this->peutValider($user, $amendement)) {
            return response()->json(['error' => 'Accès non autorisé.'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $amendement
        ]);
    }
} 