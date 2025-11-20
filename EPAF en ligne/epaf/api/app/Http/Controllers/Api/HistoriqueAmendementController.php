<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HistoriqueAmendementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoriqueAmendementController extends Controller
{
    /**
     * Obtenir l'historique complet d'un amendement
     */
    public function parAmendement($noAmendement)
    {
        try {
            $historique = HistoriqueAmendementService::obtenirHistoriqueComplet($noAmendement);
            
            return response()->json([
                'success' => true,
                'data' => $historique
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir l'historique d'une police
     */
    public function parPolice($noPolice)
    {
        try {
            $historique = HistoriqueAmendementService::obtenirHistoriquePolice($noPolice);
            
            return response()->json([
                'success' => true,
                'data' => $historique
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir le résumé des modifications d'un amendement
     */
    public function resumeModifications($noAmendement)
    {
        try {
            $resume = HistoriqueAmendementService::obtenirResumeModifications($noAmendement);
            
            return response()->json([
                'success' => true,
                'data' => $resume
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du résumé: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir l'historique par type de modification
     */
    public function parType(Request $request)
    {
        try {
            $type = $request->get('type');
            $noAmendement = $request->get('amendement');
            
            if (!$type) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le type de modification est requis'
                ], 400);
            }

            $historique = \App\Models\HistoriqueAmendement::where('type_modification', $type);
            
            if ($noAmendement) {
                $historique->where('NoAmendement', $noAmendement);
            }
            
            $resultat = $historique->with('user:id,name')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $resultat
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir l'historique par champ modifié
     */
    public function parChamp(Request $request)
    {
        try {
            $champ = $request->get('champ');
            $noAmendement = $request->get('amendement');
            
            if (!$champ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le champ modifié est requis'
                ], 400);
            }

            $historique = \App\Models\HistoriqueAmendement::where('champ_modifie', $champ);
            
            if ($noAmendement) {
                $historique->where('NoAmendement', $noAmendement);
            }
            
            $resultat = $historique->with('user:id,name')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $resultat
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique: ' . $e->getMessage()
            ], 500);
        }
    }
}
