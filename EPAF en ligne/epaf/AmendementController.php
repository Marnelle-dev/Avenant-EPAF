<?php

namespace App\Http\Controllers;

use App\Models\Amendement;
use App\Models\Contrat;
use App\Models\Statut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AmendementController extends Controller
{
    /**
     * Afficher la liste des amendements
     */
    public function index(Request $request)
    {
        $query = Amendement::with(['user', 'statut', 'contrat', 'assure'])
            ->orderBy('created_at', 'desc');

        // Filtre par recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('NoPolice', 'like', "%{$search}%")
                  ->orWhere('NoAmendement', 'like', "%{$search}%")
                  ->orWhere('motif', 'like', "%{$search}%")
                  ->orWhereHas('statut', function($q) use ($search) {
                      $q->where('nomstatut', 'like', "%{$search}%");
                  })
                  ->orWhereHas('assure', function($q) use ($search) {
                      $q->where('Nom', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par utilisateur (si non admin)
        if (!Auth::user()->hasRole('admin')) {
            $query->where('user_id', Auth::id());
        }

        $amendements = $query->paginate(10);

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
     * Afficher un amendement spécifique
     */
    public function show($id)
    {
        $amendement = Amendement::with(['user', 'statut', 'contrat', 'assure', 'garantie', 'partenaire'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $amendement
        ]);
    }

    /**
     * Créer un nouvel amendement
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'NoPolice' => 'required|string|exists:contrats,NoPolice',
            'motif' => 'required|string|max:1000',
            'NIU' => 'required|string',
            'partenaire' => 'required|in:2,4,5',
            'Designation' => 'required|string',
            'Nature' => 'required|string',
            'Conditionnement' => 'required|string',
            'ValeurDevise' => 'required|numeric|min:0',
            'Unite' => 'required|string',
            'poids' => 'required|numeric|min:0',
            'Marque' => 'required|string',
            'DescriptionConditionnement' => 'required|string',
            'garantie_id' => 'required|exists:garanties,id',
            'DateDebut' => 'required|date',
            'DateFin' => 'required|date|after:DateDebut',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Récupérer le contrat pour vérifier qu'il existe
            $contrat = Contrat::where('NoPolice', $request->NoPolice)->first();
            if (!$contrat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contrat non trouvé'
                ], 404);
            }

            // Générer le numéro d'amendement unique
            $noAmendement = $this->generateUniqueNoAmendement($request->NoPolice);
            
            // Créer l'amendement
            $amendement = Amendement::create([
                'NoPolice' => $request->NoPolice,
                'NoAmendement' => $noAmendement,
                'user_id' => Auth::id(),
                'statut_id' => 18, // Statut "soumis"
                'motif' => $request->motif,
                'NIU' => $request->NIU,
                'partenaire' => $request->partenaire,
                'partenaire_id' => $request->partenaire_id,
                'intermediaire' => $request->intermediaire,
                'Paysdepart' => $request->Paysdepart,
                'LieuSejour' => $request->LieuSejour,
                'DureeSejour' => $request->DureeSejour,
                'NomTransporteur' => $request->NomTransporteur,
                'NomNavire' => $request->NomNavire,
                'TypeNavire' => $request->TypeNavire,
                'TypeTransport' => $request->TypeTransport,
                'LieuChargement' => $request->LieuChargement,
                'LieuDechargement' => $request->LieuDechargement,
                'module_id' => $request->module_id,
                'Designation' => $request->Designation,
                'Nature' => $request->Nature,
                'Specifictes' => $request->Specifictes,
                'Conditionnement' => $request->Conditionnement,
                'DescriptionConditionnement' => $request->DescriptionConditionnement,
                'ValeurDevise' => $request->ValeurDevise,
                'Unite' => $request->Unite,
                'poids' => $request->poids,
                'NumeroBL' => $request->NumeroBL,
                'Marque' => $request->Marque,
                'garantie_id' => $request->garantie_id,
                'DateDebut' => $request->DateDebut,
                'DateFin' => $request->DateFin,
                'Duree' => $request->Duree,
                'username' => $request->username,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => $request->password,
                'AssureNom' => $request->AssureNom,
                'AssureRaisonSocial' => $request->AssureRaisonSocial,
                'AssureRCCM' => $request->AssureRCCM,
                'AssureNIU' => $request->AssureNIU,
                'AssureActivite' => $request->AssureActivite,
                'AssureAdresse' => $request->AssureAdresse,
                'AssureBP' => $request->AssureBP,
                'AssurePays' => $request->AssurePays,
                'departement_id' => $request->departement_id,
                'AssureVille' => $request->AssureVille,
                'type_assure_id' => $request->type_assure_id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Amendement créé avec succès',
                'data' => $amendement
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de l\'amendement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valider un amendement (pour les partenaires)
     */
    public function valider(Request $request, $id)
    {
        $amendement = Amendement::findOrFail($id);
        
        // Vérifier que l'utilisateur est un partenaire
        if (!Auth::user()->hasRole(['admin', 'partenaire'])) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $amendement->update([
                'statut_id' => 19, // Statut "validé"
                'assureur_id' => Auth::id(),
                'pdf_path' => $request->pdf_path ?? null, // Chemin du PDF généré
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Amendement validé avec succès',
                'data' => $amendement
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rejeter un amendement (pour les partenaires)
     */
    public function rejeter(Request $request, $id)
    {
        $amendement = Amendement::findOrFail($id);
        
        // Vérifier que l'utilisateur est un partenaire
        if (!Auth::user()->hasRole(['admin', 'partenaire'])) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'rejet_raison' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $amendement->update([
                'statut_id' => 20, // Statut "rejeté"
                'assureur_id' => Auth::id(),
                'rejet_raison' => $request->rejet_raison,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Amendement rejeté',
                'data' => $amendement
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un amendement (pour l'utilisateur)
     */
    public function update(Request $request, $id)
    {
        $amendement = Amendement::findOrFail($id);
        
        // Vérifier que l'utilisateur est le propriétaire de l'amendement
        if ($amendement->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        // Vérifier que l'amendement est rejeté (seuls les amendements rejetés peuvent être modifiés)
        if ($amendement->statut_id !== 20) {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les amendements rejetés peuvent être modifiés'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'motif' => 'required|string|max:1000',
            'Designation' => 'required|string',
            'Nature' => 'required|string',
            'Conditionnement' => 'required|string',
            'ValeurDevise' => 'required|numeric|min:0',
            'Unite' => 'required|string',
            'poids' => 'required|numeric|min:0',
            'Marque' => 'required|string',
            'DescriptionConditionnement' => 'required|string',
            'garantie_id' => 'required|exists:garanties,id',
            'DateDebut' => 'required|date',
            'DateFin' => 'required|date|after:DateDebut',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $amendement->update([
                'motif' => $request->motif,
                'Designation' => $request->Designation,
                'Nature' => $request->Nature,
                'Specifictes' => $request->Specifictes,
                'Conditionnement' => $request->Conditionnement,
                'DescriptionConditionnement' => $request->DescriptionConditionnement,
                'ValeurDevise' => $request->ValeurDevise,
                'Unite' => $request->Unite,
                'poids' => $request->poids,
                'NumeroBL' => $request->NumeroBL,
                'Marque' => $request->Marque,
                'garantie_id' => $request->garantie_id,
                'DateDebut' => $request->DateDebut,
                'DateFin' => $request->DateFin,
                'Duree' => $request->Duree,
                'statut_id' => 18, // Remettre en statut "soumis"
                'rejet_raison' => null, // Effacer la raison du rejet
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Amendement mis à jour avec succès',
                'data' => $amendement
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un amendement
     */
    public function destroy($id)
    {
        $amendement = Amendement::findOrFail($id);
        
        // Vérifier que l'utilisateur est le propriétaire ou admin
        if ($amendement->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $amendement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Amendement supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer un numéro d'amendement unique
     */
    private function generateUniqueNoAmendement($noPolice)
    {
        $baseNo = $noPolice . '-AM';
        $noAmendement = $baseNo;
        $counter = 1;
        
        // Vérifier si le numéro existe déjà
        while (Amendement::where('NoAmendement', $noAmendement)->exists()) {
            $noAmendement = $baseNo . '-' . $counter;
            $counter++;
        }
        
        return $noAmendement;
    }

    /**
     * Rechercher un contrat par numéro de police
     */
    public function rechercherContrat($noPolice)
    {
        try {
            $contrat = Contrat::with([
                'assure',
                'partenaire',
                'garantie',
                'voyages',
                'marchandises'
            ])->where('NoPolice', $noPolice)->first();

            if (!$contrat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contrat non trouvé'
                ], 404);
            }

            // Log pour déboguer
            \Log::info('Contrat trouvé:', [
                'NoPolice' => $contrat->NoPolice,
                'NomAssure' => $contrat->NomAssure,
                'assure' => $contrat->assure,
                'partenaire' => $contrat->partenaire,
                'garantie' => $contrat->garantie,
                'voyages_count' => $contrat->voyages ? $contrat->voyages->count() : 0,
                'marchandises_count' => $contrat->marchandises ? $contrat->marchandises->count() : 0
            ]);

            return response()->json([
                'success' => true,
                'contract' => $contrat
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur recherche contrat:', [
                'noPolice' => $noPolice,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche du contrat',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 