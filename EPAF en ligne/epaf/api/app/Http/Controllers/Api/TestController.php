<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Garantie;
use App\Models\Partenaire;
use App\Models\Contrat;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Test simple pour vérifier l'accès aux garanties
     */
    public function testGaranties()
    {
        try {
            $garanties = Garantie::where('Actif', 1)->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Garanties récupérées avec succès',
                'count' => $garanties->count(),
                'garanties' => $garanties->map(function($garantie) {
                    return [
                        'id' => $garantie->id,
                        'nomGarantie' => $garantie->NomGarantie,
                        'taux' => $garantie->Taux,
                        'actif' => $garantie->Actif
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des garanties',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test simple pour vérifier l'accès aux partenaires
     */
    public function testPartenaires()
    {
        try {
            $partenaires = Partenaire::where('statut_id', 1)->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Partenaires récupérés avec succès',
                'count' => $partenaires->count(),
                'partenaires' => $partenaires->map(function($partenaire) {
                    return [
                        'id' => $partenaire->id,
                        'nomPartenaire' => $partenaire->NomPartenaire,
                        'codePartenaire' => $partenaire->CodePartenaire,
                        'statut_id' => $partenaire->statut_id
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des partenaires',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test pour vérifier la structure d'un contrat avec relations
     */
    public function testContratRelations($noPolice)
    {
        try {
            $contrat = Contrat::with([
                'assure',
                'partenaire', 
                'garantie',
                'marchandises'
            ])
            ->where('NoPolice', $noPolice)
            ->first();

            if (!$contrat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contrat non trouvé'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Contrat avec relations récupéré',
                'contrat' => [
                    'id' => $contrat->id,
                    'NoPolice' => $contrat->NoPolice,
                    'NomAssure' => $contrat->NomAssure,
                    'NIUAssure' => $contrat->NIUAssure,
                    'DateDebut' => $contrat->DateDebut,
                    'DateFin' => $contrat->DateFin,
                    'ValeurAssurance' => $contrat->ValeurAssurance,
                    'partenaire_id' => $contrat->partenaire_id,
                    'garantie_id' => $contrat->garantie_id,
                    'assure_id' => $contrat->assure_id,
                    'relations' => [
                        'partenaire' => $contrat->partenaire ? [
                            'id' => $contrat->partenaire->id,
                            'nomPartenaire' => $contrat->partenaire->NomPartenaire
                        ] : null,
                        'garantie' => $contrat->garantie ? [
                            'id' => $contrat->garantie->id,
                            'nomGarantie' => $contrat->garantie->NomGarantie
                        ] : null,
                        'assure' => $contrat->assure ? [
                            'id' => $contrat->assure->id,
                            'nomAssure' => $contrat->assure->NomAssure
                        ] : null,
                        'marchandises' => $contrat->marchandises ? $contrat->marchandises->map(function($m) {
                            return [
                                'id' => $m->id,
                                'Designation' => $m->Designation,
                                'Nature' => $m->Nature,
                                'Conditionnement' => $m->Conditionnement,
                                'ValeurDevise' => $m->ValeurDevise,
                                'Unite' => $m->Unite,
                                'poids' => $m->poids,
                                'Marque' => $m->Marque
                            ];
                        }) : []
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du contrat',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test de santé générale de l'API
     */
    public function health()
    {
        return response()->json([
            'success' => true,
            'message' => 'API fonctionnelle',
            'timestamp' => now(),
            'version' => '1.0.0'
        ]);
    }
} 