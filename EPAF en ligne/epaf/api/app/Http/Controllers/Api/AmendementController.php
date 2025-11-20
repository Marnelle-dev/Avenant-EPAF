<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contrat;
use App\Models\Amendement;
use App\Models\Statut;
use App\Models\PrimeAmendement;
use App\Services\HistoriqueAmendementService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AmendementController extends Controller
{
    /**
     * Afficher la liste des amendements
     */
    public function index(Request $request)
    {
        $perPage = 10;
        $search = $request->get('search', '');
        $user = Auth::user();

        try {
            // Construire la requête de base avec jointures explicites
            $query = Amendement::query()
                ->leftJoin('statuts', 'amendements.statut_id', '=', 'statuts.id')
                ->leftJoin('users', 'amendements.user_id', '=', 'users.id')
                ->leftJoin('partenaires', 'amendements.partenaire_id', '=', 'partenaires.id')
                ->select(
                    'amendements.id',
                    'amendements.NoPolice',
                    'amendements.NoAmendement',
                    'amendements.motif',
                    'amendements.statut_id',
                    'amendements.created_at',
                    'statuts.nomstatut',
                    'users.name as user_name',
                    'partenaires.NomPartenaire'
                );

            // Logique de droits d'accès selon team_id ET statut
            if ($user->team_id == 1 || $user->team_id == 3 || $user->team_id == 6) {
                // GUOT, Direction des Assurances, APSA : VOIENT SEULEMENT LES AMENDEMENTS SOUMIS (19) ou TERMINÉS (20, 21)
                // MAIS UNIQUEMENT SI ILS N'ONT PAS DE partenaire_id (purs administrateurs)
                if (!$user->partenaire_id) {
                    // Administrateurs GUOT : voient tous les amendements soumis/terminés
                    $query->whereIn('amendements.statut_id', [19, 20, 21]);
                } else {
                    // Utilisateurs GUOT avec partenaire_id : se comportent comme des partenaires
                    // Doivent voir uniquement les amendements des contrats de LEUR partenaire
                    $query->whereIn('amendements.statut_id', [19, 20, 21])
                          ->whereExists(function($subquery) use ($user) {
                              $subquery->select(DB::raw(1))
                                       ->from('contrats')
                                       ->whereColumn('contrats.NoPolice', 'amendements.NoPolice')
                                       ->where('contrats.partenaire_id', $user->partenaire_id);
                          });
                }
                
            } elseif (in_array($user->team_id, [2, 4, 5, 7])) {
                // Assurance, Agent Général, Courtier, Transitaire : VOIENT SEULEMENT LES AMENDEMENTS SOUMIS/TERMINÉS 
                // des CONTRATS de LEUR PARTENAIRE (pas l'amendement.partenaire_id, mais contrat.partenaire_id)
                if ($user->partenaire_id) {
                    $query->whereIn('amendements.statut_id', [19, 20, 21])
                          ->whereExists(function($subquery) use ($user) {
                              $subquery->select(DB::raw(1))
                                       ->from('contrats')
                                       ->whereColumn('contrats.NoPolice', 'amendements.NoPolice')
                                       ->where('contrats.partenaire_id', $user->partenaire_id);
                          });
                }
                
            } elseif ($user->team_id == 8) {
                // Assurés : VOIENT LEURS PROPRES AMENDEMENTS + CEUX DE LEUR ORGANISATION (même assure_id)
                $query->where(function($q) use ($user) {
                    $q->where('amendements.user_id', $user->id); // Leurs amendements
                    
                    // OU amendements de la même organisation (via EXISTS au lieu de IN)
                    if ($user->assure_id) {
                        $q->orWhereExists(function($subquery) use ($user) {
                            $subquery->select(DB::raw(1))
                                     ->from('contrats')
                                     ->whereColumn('contrats.NoPolice', 'amendements.NoPolice')
                                     ->where('contrats.assure_id', $user->assure_id);
                        });
                    }
                });
                
            } else {
                // AUTRES UTILISATEURS : N'ONT ACCÈS À AUCUN AMENDEMENT
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $perPage,
                    'total' => 0
                ]);
            }

            // Recherche
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('amendements.NoPolice', 'like', "%$search%")
                      ->orWhere('amendements.NoAmendement', 'like', "%$search%")
                      ->orWhere('amendements.motif', 'like', "%$search%");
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
            
        } catch (\Exception $e) {
            Log::error("Erreur dans AmendementController::index: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des amendements.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher le détail d'un amendement avec vérification des droits
     */
    public function show($id)
    {
        $amendement = Amendement::with([
            'garantie:id,NomGarantie',
            'partenaire:id,NomPartenaire,CodePartenaire,LogoPath,AdressePartenaire,Telephone,Email',
            'statut:id,nomstatut',
            'user:id,name',
            'primeAmendement'
        ])->findOrFail($id);
        
        $user = Auth::user();
        
        // VÉRIFICATION DE SÉCURITÉ : L'utilisateur peut-il voir cet amendement selon le statut ?
        $peutVoir = false;
        
        // RÈGLE 1: STATUT ÉLABORÉ (18) - Visible uniquement par le créateur et son organisation
        if ($amendement->statut_id == 18) {
            if ($amendement->user_id == $user->id) {
                // Créateur de l'amendement
                $peutVoir = true;
            } else {
                // Vérifier si l'utilisateur appartient à la même organisation
                $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
                if ($contrat && $contrat->assure_id && $user->assure_id && $contrat->assure_id == $user->assure_id) {
                    $peutVoir = true;
                }
            }
        }
        // RÈGLE 2: STATUT SOUMIS (19) - Visible par créateur, organisation, partenaire du CONTRAT, GUOT
        elseif ($amendement->statut_id == 19) {
            if ($amendement->user_id == $user->id) {
                // Créateur
                $peutVoir = true;
            } elseif (in_array($user->team_id, [1, 3, 6]) && !$user->partenaire_id) {
                // GUOT pur (sans partenaire_id) - voient tous les soumis
                $peutVoir = true;
            } else {
                // Vérifier si l'utilisateur appartient à la même organisation OU au partenaire du contrat
                $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
                if ($contrat) {
                    // Même organisation
                    if ($contrat->assure_id && $user->assure_id && $contrat->assure_id == $user->assure_id) {
                        $peutVoir = true;
                    }
                    // Partenaire du CONTRAT (pas de l'amendement)
                    elseif ($contrat->partenaire_id && $user->partenaire_id && $contrat->partenaire_id == $user->partenaire_id) {
                        $peutVoir = true;
                    }
                }
            }
        }
        // RÈGLE 3: STATUT VALIDÉ (20) ou REJETÉ (21) - Visible par tous les concernés
        elseif (in_array($amendement->statut_id, [20, 21])) {
            if ($amendement->user_id == $user->id) {
                // Créateur
                $peutVoir = true;
            } elseif (in_array($user->team_id, [1, 3, 6]) && !$user->partenaire_id) {
                // GUOT pur
                $peutVoir = true;
            } else {
                // Vérifier si l'utilisateur appartient à la même organisation OU au partenaire du contrat
                $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
                if ($contrat) {
                    // Même organisation
                    if ($contrat->assure_id && $user->assure_id && $contrat->assure_id == $user->assure_id) {
                        $peutVoir = true;
                    }
                    // Partenaire du CONTRAT
                    elseif ($contrat->partenaire_id && $user->partenaire_id && $contrat->partenaire_id == $user->partenaire_id) {
                        $peutVoir = true;
                    }
                }
            }
        }
        
        if (!$peutVoir) {
            Log::warning("Tentative d'accès non autorisé à l'amendement {$id} (statut: {$amendement->statut_id}) par l'utilisateur {$user->id} (team_id: {$user->team_id})");
            return response()->json([
                'success' => false,
                'error' => 'Vous n\'avez pas le droit de voir cet amendement selon son statut actuel.'
            ], 403);
        }
        
        // Récupérer le contrat original avec TOUTES les relations pour la comparaison AVANT/APRÈS et le PDF
        $contrat = Contrat::with([
            'garantie:id,NomGarantie',
            'partenaire:id,NomPartenaire,CodePartenaire,LogoPath,AdressePartenaire,Telephone,Email',
            'marchandises', // Charger les marchandises pour la comparaison
            'assure',
            'statut',
            'voyages', // Pour les infos de transport dans le PDF
            'primeContrats' // Pour les infos de prime dans le PDF
        ])->where('NoPolice', $amendement->NoPolice)->first();
        
        // Ajouter le contrat à la réponse
        $amendement->contrat = $contrat;
        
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
        \Log::info('Création d\'amendement - Données reçues:', $request->all());
        
        $user = Auth::user();
        
        // Vérifier les droits : seuls les utilisateurs team_id >= 8 peuvent créer des amendements
        if ($user->team_id < 8) {
            return response()->json(['error' => 'Seuls les utilisateurs des équipes 8 et plus peuvent créer des amendements.'], 403);
        }
        
        $request->validate([
            'NoPolice' => 'required|string',
            'motif' => 'required|string',
            'NIU' => 'required|string',
            'partenaire_id' => 'required|exists:partenaires,id',
            'Designation' => 'required|string',
            'Nature' => 'required|string',
            'Conditionnement' => 'required|string',
            'NumeroBL' => 'nullable|string',
            'ValeurDevise' => 'required|numeric',
            'Unite' => 'required|string',
            'poids' => 'required|numeric',
            'Marque' => 'required|string',
            'DescriptionConditionnement' => 'required|string',
            'garantie_id' => 'required|exists:garanties,id',
            'DateDebut' => 'required|date',
            'DateFin' => 'required|date|after:DateDebut',
        ]);

        // Vérifier que la police existe et est validée
        $contrat = Contrat::where('NoPolice', $request->NoPolice)->first();
        if (!$contrat) {
            return response()->json(['error' => 'Police non trouvée.'], 404);
        }

        if (!in_array((int)$contrat->statut_id, [10, 25, 26])) {
            return response()->json(['error' => 'La police ne peut pas être amendée dans son statut actuel.'], 422);
        }

        // VÉRIFICATION DE SÉCURITÉ SIMPLIFIÉE
        $peutCreerAmendement = $this->verifierDroitsAccesContrat($user, $contrat);
        
        if (!$peutCreerAmendement) {
            return response()->json([
                'error' => 'Vous n\'avez pas le droit de créer un amendement sur ce contrat.'
            ], 403);
        }

        // Vérifier qu'il n'y a pas déjà un amendement en cours pour cette police
        $amendementExistant = Amendement::where('NoPolice', $request->NoPolice)
            ->whereIn('statut_id', [18, 19, 20]) // soumis, validé, rejeté
            ->exists();
            
        if ($amendementExistant) {
            return response()->json(['error' => 'Un amendement existe déjà pour cette police.'], 422);
        }

        // Charger les relations nécessaires pour constituer un snapshot "avant"
        $contrat->loadMissing(['garantie', 'partenaire', 'marchandises']);

        // Générer le numéro d'amendement dès la création
        $numeroAmendement = $this->genererNoAmendement($request->NoPolice);
        
        // Créer l'amendement
        $amendement = Amendement::create([
            'NoAmendement' => $numeroAmendement, // Généré dès la création
            'NoPolice' => $request->NoPolice,
            'motif' => $request->motif,
            'NIU' => $request->NIU,
            'partenaire_id' => $request->partenaire_id,
            'Designation' => $request->Designation,
            'Nature' => $request->Nature,
            'Conditionnement' => $request->Conditionnement,
            'DescriptionConditionnement' => $request->DescriptionConditionnement,
            'ValeurDevise' => $request->ValeurDevise,
            'Unite' => $request->Unite,
            'poids' => $request->poids,
            'NumeroBL' => $request->has('NumeroBL')
                ? $request->NumeroBL
                : ($contrat->marchandises[0]->NumeroBL ?? null),
            'Marque' => $request->Marque,
            'garantie_id' => $request->garantie_id,
            'DateDebut' => $request->DateDebut,
            'DateFin' => $request->DateFin,
            'statut_id' => 18, // ÉLABORÉ (en cours de création/modification)
            'user_id' => $user->id,
        ]);

        // Mettre à jour les snapshots avant/après pour les comparaisons
        $amendement->load(['garantie', 'partenaire']);
        $amendement->data_avant = $this->construireSnapshotContrat($contrat);
        $amendement->data_apres = $this->construireSnapshotAmendement($amendement);
        $amendement->save();

        // Passer le contrat en statut "En cours d'amendement"
        $this->mettreAJourStatutContrat($contrat->NoPolice, 24);

        // Charger les relations nécessaires pour l'historique
        $amendement->load(['garantie', 'partenaire']);

        // Enregistrer l'historique de création
        HistoriqueAmendementService::enregistrerCreation($amendement);

        return response()->json([
            'success' => true,
            'message' => 'Amendement créé avec succès.',
            'amendement' => $amendement
        ], 201);
    }

    /**
     * Mettre à jour un amendement
     */
    public function update(Request $request, $id)
    {
        $amendement = Amendement::findOrFail($id);
        $user = Auth::user();

        // Vérifier les droits : Rédacteurs (team_id >= 8) peuvent modifier leurs amendements
        if ($user->team_id < 8) {
            return response()->json(['error' => 'Seuls les utilisateurs des équipes 8 et plus peuvent modifier des amendements.'], 403);
        }

        // Seuls les amendements ÉLABORÉS (18) ou REJETÉS (21) peuvent être modifiés
        if (!in_array($amendement->statut_id, [18, 21])) {
            return response()->json(['error' => 'Seuls les amendements en état ÉLABORÉ ou REJETÉ peuvent être modifiés.'], 422);
        }
        
        // Si l'amendement était rejeté, le repasser en ÉLABORÉ pour permettre une nouvelle soumission
        $wasRejected = false;
        if ($amendement->statut_id == 21) {
            $wasRejected = true;
            $amendement->statut_id = 18; // ÉLABORÉ
            $amendement->rejet_raison = null; // Effacer la raison du rejet précédent
            $amendement->save();
        }

        // VÉRIFICATION DE SÉCURITÉ SIMPLIFIÉE
        $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
        if (!$contrat) {
            return response()->json(['error' => 'Contrat original non trouvé.'], 404);
        }

        $peutModifierAmendement = $this->verifierDroitsAccesContrat($user, $contrat);
        
        if (!$peutModifierAmendement) {
            return response()->json([
                'error' => 'Vous n\'avez pas le droit de modifier cet amendement.'
            ], 403);
        }

        $request->validate([
            'motif' => 'required|string',
            'Designation' => 'required|string',
            'Nature' => 'required|string',
            'Conditionnement' => 'required|string',
            'NumeroBL' => 'nullable|string',
            'ValeurDevise' => 'required|numeric',
            'Unite' => 'required|string',
            'poids' => 'required|numeric',
            'Marque' => 'required|string',
            'DescriptionConditionnement' => 'required|string',
            'garantie_id' => 'required|exists:garanties,id',
            'DateDebut' => 'required|date',
            'DateFin' => 'required|date|after:DateDebut',
        ]);

        // Sauvegarder les anciennes valeurs pour l'historique
        $anciennesValeurs = $amendement->toArray();
        $anciennesValeurs['garantie_nom'] = $amendement->garantie->NomGarantie ?? null;
        
        $payload = $request->all();

        if (!array_key_exists('NumeroBL', $payload)) {
            $payload['NumeroBL'] = $amendement->NumeroBL ?? ($contrat->marchandises()->first()->NumeroBL ?? null);
        }

        $amendement->update($payload);

        // Recalculer le snapshot "après" avec les nouvelles valeurs
        $amendement->load(['garantie', 'partenaire']);
        $amendement->data_apres = $this->construireSnapshotAmendement($amendement);
        $amendement->save();
        
        $this->mettreAJourStatutContrat($amendement->NoPolice, 24);

        // Enregistrer l'historique des modifications (comparaison avec le contrat original)
        HistoriqueAmendementService::enregistrerModification($amendement, []);

        return response()->json([
            'success' => true,
            'message' => 'Amendement mis à jour avec succès.',
            'amendement' => $amendement
        ]);
    }

    /**
     * Supprimer un amendement
     */
    public function destroy($id)
    {
        $amendement = Amendement::findOrFail($id);
        $user = Auth::user();

        // Vérifier les droits : Rédacteurs (team_id 8) peuvent supprimer leurs amendements
        if ($user->team_id != 8) {
            return response()->json(['error' => 'Seuls les utilisateurs de l\'équipe 8 peuvent supprimer des amendements.'], 403);
        }

        // Seuls les amendements ÉLABORÉS peuvent être supprimés
        if ($amendement->statut_id != 18) {
            return response()->json(['error' => 'Cet amendement ne peut plus être supprimé.'], 422);
        }

        // VÉRIFICATION DE SÉCURITÉ SIMPLIFIÉE
        $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
        if (!$contrat) {
            return response()->json(['error' => 'Contrat original non trouvé.'], 404);
        }

        $peutSupprimerAmendement = $this->verifierDroitsAccesContrat($user, $contrat);
        
        if (!$peutSupprimerAmendement) {
            return response()->json([
                'error' => 'Vous n\'avez pas le droit de supprimer cet amendement.'
            ], 403);
        }

        $this->mettreAJourStatutContrat($amendement->NoPolice, 10);

        $amendement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Amendement supprimé avec succès.'
        ]);
    }

    /**
     * Soumettre un amendement pour validation (passer de ÉLABORÉ à SOUMIS)
     */
    public function soumettre($id)
    {
        $user = Auth::user();
        $amendement = Amendement::findOrFail($id);

        // Vérifier les droits : Rédacteurs (team_id 8) peuvent soumettre leurs amendements
        if ($user->team_id != 8) {
            return response()->json(['error' => 'Seuls les utilisateurs de l\'équipe 8 peuvent soumettre des amendements.'], 403);
        }

        // Vérifier que l'amendement est en état ÉLABORÉ
        if ($amendement->statut_id != 18) {
            return response()->json(['error' => 'Cet amendement ne peut plus être soumis.'], 422);
        }

        // VÉRIFICATION DE SÉCURITÉ SIMPLIFIÉE
        $contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();
        if (!$contrat) {
            return response()->json(['error' => 'Contrat original non trouvé.'], 404);
        }

        $peutSoumettreAmendement = $this->verifierDroitsAccesContrat($user, $contrat);
        
        if (!$peutSoumettreAmendement) {
            return response()->json([
                'error' => 'Vous n\'avez pas le droit de soumettre cet amendement.'
            ], 403);
        }

        try {
            // Passer l'amendement de ÉLABORÉ (18) à SOUMIS (19)
            $amendement->update([
                'statut_id' => 19 // SOUMIS (en attente de validation)
            ]);

            Log::info("Amendement {$amendement->NoAmendement} soumis par l'utilisateur {$user->id}");

            return response()->json([
                'success' => true,
                'message' => 'Amendement soumis avec succès pour validation.',
                'amendement' => $amendement->fresh()
            ]);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la soumission de l'amendement {$id}: " . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la soumission de l\'amendement.'], 500);
        }
    }


    /**
     * Rechercher un contrat par numéro de police avec vérification des droits
     */
    public function contratsDisponibles(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié.'
            ], 401);
        }

        $search = $request->input('search');
        $limit = (int) $request->input('limit', 25);
        $limit = max(5, min(50, $limit));

        $query = Contrat::query()
            ->select([
                'id',
                'NoPolice',
                'assure_id',
                'partenaire_id',
                'user_id',
                'ValeurAssurance',
                'statut_id',
                'DateFin'
            ])
            ->where('statut_id', 10);

        if ($search) {
            $query->where('NoPolice', 'LIKE', $search . '%');
        }

        if (in_array($user->team_id, [1, 3, 6]) && !$user->partenaire_id) {
            // Accès total pour GUOT / Direction Assurances / APSA sans partenaire lié
        } elseif ($user->team_id == 7) {
            // Transitaires : accès total également
        } else {
            if ($user->assure_id) {
                $query->where('assure_id', $user->assure_id);
            }

            if ($user->partenaire_id) {
                $query->where('partenaire_id', $user->partenaire_id);
            }

            if (!$user->assure_id && !$user->partenaire_id) {
                $query->where('user_id', $user->id);
            }
        }

        $query->whereNotExists(function ($subQuery) {
            $subQuery->select(DB::raw(1))
                ->from('amendements')
                ->whereIn('amendements.statut_id', [18, 19])
                ->whereColumn('amendements.NoPolice', 'contrats.NoPolice');
        });

        $contrats = $query->orderBy('NoPolice')
            ->limit($limit)
            ->get()
            ->map(function ($contrat) {
                $dateFin = null;

                if (!empty($contrat->DateFin)) {
                    try {
                        $dateFin = Carbon::parse($contrat->DateFin)->toDateString();
                    } catch (\Exception $e) {
                        $dateFin = null;
                    }
                }

                return [
                    'id' => $contrat->id,
                    'NoPolice' => $contrat->NoPolice,
                    'ValeurAssurance' => (float) $contrat->ValeurAssurance,
                    'assure_id' => $contrat->assure_id,
                    'partenaire_id' => $contrat->partenaire_id,
                    'DateFin' => $dateFin,
                ];
            });

        return response()->json([
            'success' => true,
            'contrats' => $contrats,
        ]);
    }

    public function rechercherContrat($noPolice)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est connecté
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié.'
            ], 401);
        }

        // Rechercher le contrat VALIDÉ uniquement (statut_id = 10)
        $contrat = Contrat::with([
            'assure',
            'partenaire', 
            'garantie',
            'voyages',
            'marchandises',
            'primeContrats',
            'contratDocuments',
            'statut'
        ])
        ->where('NoPolice', $noPolice)
        ->where('statut_id', 10) // Uniquement les contrats validés
        ->first();

        if (!$contrat) {
            return response()->json([
                'success' => false,
                'message' => 'Police non trouvée ou non validée. Seuls les contrats validés peuvent être amendés.'
            ], 404);
        }

        // VÉRIFICATION DE SÉCURITÉ : L'utilisateur peut-il accéder à ce contrat ?
        $peutAcceder = false;
        
        // 1. GUOT, Direction Assurances, APSA (Team 1, 3, 6) : accès complet
        if (in_array($user->team_id, [1, 3, 6])) {
            $peutAcceder = true;
        }
        // 2. Transitaire (Team 7) : accès complet
        elseif ($user->team_id == 7) {
            $peutAcceder = true;
        }
        // 3. Créateur du contrat : accès direct
        elseif (!empty($contrat->user_id) && (int)$contrat->user_id === (int)$user->id) {
            $peutAcceder = true;
        }
        // 4. Même assure_id : accès partagé
        elseif ($contrat->assure_id && $user->assure_id && (int)$contrat->assure_id === (int)$user->assure_id) {
            $peutAcceder = true;
        }
        
        if (!$peutAcceder) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'avez pas le droit d\'accéder à ce contrat. Vous pouvez uniquement amender vos propres contrats ou ceux de votre entreprise.'
            ], 403);
        }

        // Vérifier qu'il n'y a pas déjà un amendement en cours pour cette police
        $amendementEnCours = \App\Models\Amendement::where('NoPolice', $noPolice)
            ->whereIn('statut_id', [18, 19]) // ÉLABORÉ ou SOUMIS
            ->exists();
            
        if ($amendementEnCours) {
            return response()->json([
                'success' => false,
                'message' => 'Un amendement est déjà en cours pour cette police. Veuillez d\'abord finaliser l\'amendement existant.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'contrat' => $contrat
        ]);
    }

    /**
     * Générer un numéro d'amendement unique
     */
    private function genererNoAmendement($noPolice)
    {
        // Format simple : NoPolice-AV (sans incrément car les numéros de contrats sont déjà uniques)
        return $noPolice . '-AV';
    }

    /**
     * Valider un amendement (passer de SOUMIS à VALIDÉ)
     */
    public function valider($id)
    {
        $user = Auth::user();
        $amendement = Amendement::findOrFail($id);

        // Vérifier les droits : Seuls les validateurs (team_id 1-7) peuvent valider
        if ($user->team_id < 1 || $user->team_id > 7) {
            return response()->json(['error' => 'Seuls les validateurs peuvent valider des amendements.'], 403);
        }

        // Vérifier que l'amendement est en état SOUMIS
        if ($amendement->statut_id != 19) {
            return response()->json(['error' => 'Seuls les amendements soumis peuvent être validés.'], 422);
        }

        try {
            // Générer le numéro d'amendement s'il n'existe pas encore (cas des anciens amendements)
            if (!$amendement->NoAmendement) {
                $numeroAmendement = $amendement->NoPolice . '-AV';
                $amendement->NoAmendement = $numeroAmendement;
            }

            $amendement->load(['garantie', 'partenaire']);

            // Si l'ancien snapshot n'existe pas (anciens amendements), le générer depuis le contrat
            if (empty($amendement->data_avant)) {
                $contrat = Contrat::with(['garantie', 'partenaire', 'marchandises'])
                    ->where('NoPolice', $amendement->NoPolice)
                    ->first();

                if ($contrat) {
                    $amendement->data_avant = $this->construireSnapshotContrat($contrat);
                }
            }

            // Mettre à jour le snapshot "après" avec les données actuelles
            $amendement->data_apres = $this->construireSnapshotAmendement($amendement);

            // Passer l'amendement de SOUMIS (19) à VALIDÉ (20)
            $amendement->statut_id = 20; // VALIDÉ
            $amendement->save();

            if ($this->valeurAssuranceModifiee($amendement) || $this->garantieModifiee($amendement)) {
                $this->enregistrerPrimeAmendement($amendement);
            }

            $statutContrat = $this->determinerStatutContratApresValidation($amendement);
            $this->mettreAJourStatutContrat($amendement->NoPolice, $statutContrat);

            Log::info("Amendement {$amendement->NoAmendement} validé par l'utilisateur {$user->id}");

            return response()->json([
                'success' => true,
                'message' => 'Amendement validé avec succès.',
                'amendement' => $amendement->fresh(['garantie', 'partenaire', 'primeAmendement'])
            ]);

        } catch (\Exception $e) {
            Log::error("Erreur lors de la validation de l'amendement {$id}: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            return response()->json([
                'error' => 'Erreur lors de la validation.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rejeter un amendement (passer de SOUMIS à REJETÉ)
     */
    public function rejeter(Request $request, $id)
    {
        $user = Auth::user();
        $amendement = Amendement::findOrFail($id);

        // Vérifier les droits : Seuls les validateurs (team_id 1-7) peuvent rejeter
        if ($user->team_id < 1 || $user->team_id > 7) {
            return response()->json(['error' => 'Seuls les validateurs peuvent rejeter des amendements.'], 403);
        }

        // Vérifier que l'amendement est en état SOUMIS
        if ($amendement->statut_id != 19) {
            return response()->json(['error' => 'Seuls les amendements soumis peuvent être rejetés.'], 422);
        }

        // Vérifier que la raison du rejet est fournie
        $request->validate([
            'raison' => 'required|string|min:10'
        ]);

        try {
            // Passer l'amendement de SOUMIS (19) à REJETÉ (21)
            $amendement->update([
                'statut_id' => 21, // REJETÉ
                'rejet_raison' => $request->raison
            ]);

            $this->mettreAJourStatutContrat($amendement->NoPolice, 10);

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
     * Proroger un contrat (étendre la date de fin)
     */
    public function proroger(Request $request)
    {
        $user = Auth::user();
        
        // Vérifier les droits : seuls les utilisateurs team_id >= 8 peuvent créer des prorogations
        if ($user->team_id < 8) {
            return response()->json(['error' => 'Seuls les assurés peuvent créer des demandes de prorogation.'], 403);
        }
        
        $request->validate([
            'NoPolice' => 'required|string',
            'NouvelleDateFin' => 'required|date|after:today',
            'motif' => 'required|string|min:10'
        ]);
        
        // Vérifier que la police existe et est validée
        $contrat = Contrat::where('NoPolice', $request->NoPolice)->first();
        if (!$contrat) {
            return response()->json(['error' => 'Police non trouvée.'], 404);
        }
        
        if (!in_array((int)$contrat->statut_id, [10, 25, 26])) {
            return response()->json(['error' => 'Seuls les contrats valides peuvent être prorogés à partir de leur état actuel.'], 422);
        }
        
        // VÉRIFIER QUE LA DATE FIN N'EST PAS ENCORE EXPIRÉE (doit être >= aujourd'hui)
        $dateFin = new \DateTime($contrat->DateFin);
        $aujourdhui = new \DateTime();
        $aujourdhui->setTime(0, 0, 0); // Réinitialiser l'heure pour comparer uniquement les dates
        $dateFin->setTime(0, 0, 0);
        
        if ($dateFin < $aujourdhui) {
            return response()->json([
                'error' => 'La date de fin du contrat est déjà expirée. Il n\'est plus possible de proroger ce contrat.',
                'DateFin' => $contrat->DateFin,
                'DateActuelle' => $aujourdhui->format('Y-m-d')
            ], 422);
        }
        
        // VÉRIFICATION DE SÉCURITÉ
        $peutProroger = $this->verifierDroitsAccesContrat($user, $contrat);
        
        if (!$peutProroger) {
            return response()->json([
                'error' => 'Vous n\'avez pas le droit de proroger ce contrat.'
            ], 403);
        }
        
        // Vérifier qu'il n'y a pas déjà un amendement en cours pour cette police
        $amendementEnCours = Amendement::where('NoPolice', $request->NoPolice)
            ->whereIn('statut_id', [18, 19])
            ->exists();
        
        if ($amendementEnCours) {
            return response()->json([
                'error' => 'Un amendement est déjà en cours pour cette police. Veuillez le finaliser avant d\'en créer un nouveau.'
            ], 422);
        }
        
        try {
            $contrat->loadMissing(['garantie', 'partenaire', 'marchandises']);

            // Générer le numéro d'amendement
            $numeroAmendement = $this->genererNoAmendement($request->NoPolice);
            
            // Créer l'amendement de type PROROGATION
            $amendement = Amendement::create([
                'NoPolice' => $request->NoPolice,
                'NoAmendement' => $numeroAmendement,
                'user_id' => $user->id,
                'statut_id' => 18, // ÉLABORÉ
                'motif' => 'PROROGATION - ' . $request->motif,
                'NIU' => $contrat->NIUAssure,
                'partenaire_id' => $contrat->partenaire_id,
                'garantie_id' => $contrat->garantie_id,
                'DateDebut' => $contrat->DateDebut,
                'DateFin' => $request->NouvelleDateFin, // NOUVELLE DATE FIN
                'NomAssure' => $contrat->NomAssure,
                
                // Copier les données de la marchandise (inchangées)
                'Designation' => $contrat->marchandises[0]->Designation ?? null,
                'Nature' => $contrat->marchandises[0]->Nature ?? null,
                'Conditionnement' => $contrat->marchandises[0]->Conditionnement ?? null,
                'DescriptionConditionnement' => $contrat->marchandises[0]->DescriptionConditionnement ?? null,
                'ValeurDevise' => $contrat->ValeurAssurance,
                'Unite' => 'XAF',
                'poids' => $contrat->marchandises[0]->poids ?? null,
                'Marque' => $contrat->marchandises[0]->Marque ?? null,
                'NumeroBL' => $contrat->marchandises[0]->NumeroBL ?? null,
            ]);
            
            Log::info("Prorogation créée: {$numeroAmendement} par l'utilisateur {$user->id}");

            $this->mettreAJourStatutContrat($contrat->NoPolice, 24);

            $amendement->load(['garantie', 'partenaire']);
            $amendement->data_avant = $this->construireSnapshotContrat($contrat);
            $amendement->data_apres = $this->construireSnapshotAmendement($amendement);
            $amendement->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Demande de prorogation créée avec succès.',
                'amendement' => $amendement->fresh(['garantie', 'partenaire'])
            ], 201);
            
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de la prorogation: " . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la création de la prorogation.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer une demande d'annulation de contrat
     */
    public function annuler(Request $request)
    {
        $user = Auth::user();
        
        // Vérifier les droits : seuls les assurés (team_id >= 8) peuvent créer des demandes d'annulation
        if ($user->team_id < 8) {
            return response()->json(['error' => 'Seuls les assurés peuvent créer des demandes d\'annulation.'], 403);
        }
        
        $request->validate([
            'NoPolice' => 'required|string',
            'motif' => 'required|string|min:10'
        ]);
        
        // Vérifier que la police existe et est validée
        $contrat = Contrat::where('NoPolice', $request->NoPolice)->first();
        if (!$contrat) {
            return response()->json(['error' => 'Police non trouvée.'], 404);
        }
        
        if (!in_array((int)$contrat->statut_id, [10, 25, 26])) {
            return response()->json(['error' => 'Seuls les contrats valides peuvent être annulés à partir de leur état actuel.'], 422);
        }
        
        // VÉRIFICATION DE SÉCURITÉ
        $peutAnnuler = $this->verifierDroitsAccesContrat($user, $contrat);
        
        if (!$peutAnnuler) {
            return response()->json([
                'error' => 'Vous n\'avez pas le droit de créer une demande d\'annulation pour ce contrat.'
            ], 403);
        }
        
        // Vérifier qu'il n'y a pas déjà un amendement en cours pour cette police
        $amendementEnCours = Amendement::where('NoPolice', $request->NoPolice)
            ->whereIn('statut_id', [18, 19])
            ->exists();
        
        if ($amendementEnCours) {
            return response()->json([
                'error' => 'Un amendement est déjà en cours pour cette police. Veuillez le finaliser avant d\'en créer un nouveau.'
            ], 422);
        }
        
        try {
            $contrat->loadMissing(['garantie', 'partenaire', 'marchandises']);

            // Générer le numéro d'amendement dès la création
            $numeroAmendement = $this->genererNoAmendement($request->NoPolice);
            
            // Créer l'amendement d'annulation (statut ÉLABORÉ, sera soumis puis validé)
            $amendement = Amendement::create([
                'NoPolice' => $request->NoPolice,
                'NoAmendement' => $numeroAmendement, // Généré dès la création
                'user_id' => $user->id,
                'statut_id' => 18, // ÉLABORÉ (comme les autres amendements)
                'motif' => 'ANNULATION - ' . $request->motif,
                'NIU' => $contrat->NIUAssure,
                'partenaire_id' => $contrat->partenaire_id,
                'garantie_id' => $contrat->garantie_id,
                'DateDebut' => $contrat->DateDebut,
                'DateFin' => $contrat->DateFin,
                'NomAssure' => $contrat->NomAssure,
                
                // Copier les données du contrat (pour historique)
                'Designation' => $contrat->marchandises[0]->Designation ?? null,
                'Nature' => $contrat->marchandises[0]->Nature ?? null,
                'Conditionnement' => $contrat->marchandises[0]->Conditionnement ?? null,
                'DescriptionConditionnement' => $contrat->marchandises[0]->DescriptionConditionnement ?? null,
                'ValeurDevise' => $contrat->ValeurAssurance,
                'Unite' => 'XAF',
                'poids' => $contrat->marchandises[0]->poids ?? null,
                'Marque' => $contrat->marchandises[0]->Marque ?? null,
                'NumeroBL' => $contrat->marchandises[0]->NumeroBL ?? null,
            ]);
            
            Log::info("Demande d'annulation créée pour le contrat {$contrat->NoPolice} par l'utilisateur {$user->id}");

            $this->mettreAJourStatutContrat($contrat->NoPolice, 24);

            $amendement->load(['garantie', 'partenaire']);
            $amendement->data_avant = $this->construireSnapshotContrat($contrat);
            $amendement->data_apres = $this->construireSnapshotAmendement($amendement);
            $amendement->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Demande d\'annulation créée avec succès. Elle doit maintenant être soumise pour validation.',
                'amendement' => $amendement->fresh(['garantie', 'partenaire'])
            ], 201);
            
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de la demande d'annulation: " . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la création de la demande d\'annulation.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger l'avis d'amendement (PDF)
     */
    public function telechargerAvis($id)
    {
        $user = Auth::user();
        $amendement = Amendement::with(['contrat.assure', 'contrat.partenaire', 'garantie'])->findOrFail($id);

        // Vérifier que l'utilisateur est bien celui qui a créé l'amendement
        if ($amendement->user_id != $user->id) {
            return response()->json(['error' => 'Vous ne pouvez télécharger que vos propres amendements.'], 403);
        }

        // Vérifier que l'amendement est validé
        if ($amendement->statut_id != 20) {
            return response()->json(['error' => 'Seuls les amendements validés peuvent être téléchargés.'], 422);
        }

        try {
            // Générer le HTML de l'avis d'amendement
            $html = $this->genererAvisPDF($amendement);
            
            // Retourner le HTML en tant que fichier téléchargeable
            return response($html)
                ->header('Content-Type', 'text/html; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="avis-amendement-' . $amendement->NoAmendement . '.html"');

        } catch (\Exception $e) {
            Log::error("Erreur lors de la génération de l'avis pour l'amendement {$id}: " . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la génération de l\'avis.'], 500);
        }
    }

    /**
     * Générer le PDF de l'avis d'amendement
     */
    private function genererAvisPDF($amendement)
    {
        // Template PDF inspiré de la structure des certificats d'assurance existants
        $html = '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="utf-8">
            <title>AVIS D\'AMENDEMENT - ' . $amendement->NoAmendement . '</title>
            <style>
                body { 
                    font-family: "Arial", sans-serif; 
                    margin: 0; 
                    padding: 20px; 
                    background-color: #ffffff;
                    color: #000000;
                    font-size: 12px;
                }
                .container {
                    max-width: 800px;
                    margin: 0 auto;
                    background: white;
                    border: 2px solid #000000;
                }
                .header { 
                    text-align: center; 
                    border-bottom: 2px solid #000000; 
                    padding: 20px;
                    background: #f0f0f0;
                }
                .header h1 { 
                    color: #000000; 
                    margin: 0 0 10px 0;
                    font-size: 24px;
                    font-weight: bold;
                    text-transform: uppercase;
                }
                .header h2 { 
                    color: #000000; 
                    margin: 0;
                    font-size: 16px;
                    font-weight: bold;
                }
                .section { 
                    margin: 0; 
                    padding: 15px;
                    border-bottom: 1px solid #cccccc;
                }
                .section:last-child {
                    border-bottom: none;
                }
                .section h3 { 
                    color: #000000; 
                    border-bottom: 1px solid #000000; 
                    padding-bottom: 5px; 
                    margin: 0 0 15px 0;
                    font-size: 14px;
                    font-weight: bold;
                    text-transform: uppercase;
                }
                .info-row { 
                    display: table-row; 
                    margin-bottom: 8px; 
                }
                .label { 
                    display: table-cell;
                    font-weight: bold; 
                    width: 200px; 
                    color: #000000;
                    vertical-align: top;
                    padding-right: 15px;
                }
                .value { 
                    display: table-cell;
                    color: #000000;
                    font-weight: normal;
                    vertical-align: top;
                }
                .footer { 
                    margin-top: 30px; 
                    text-align: center; 
                    font-size: 10px; 
                    color: #000000;
                    border-top: 1px solid #000000;
                    padding-top: 15px;
                    background: #f0f0f0;
                }
                .status-badge {
                    background: #000000;
                    color: white;
                    padding: 3px 8px;
                    font-size: 10px;
                    font-weight: bold;
                    text-transform: uppercase;
                }
                .watermark {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%) rotate(-45deg);
                    font-size: 60px;
                    color: rgba(0,0,0,0.1);
                    z-index: -1;
                    pointer-events: none;
                }
                .table-container {
                    display: table;
                    width: 100%;
                }
                .table-row {
                    display: table-row;
                }
                .table-cell {
                    display: table-cell;
                    padding: 5px 0;
                }
                @media print {
                    body { background: white; }
                    .container { border: 2px solid #000000; }
                }
            </style>
        </head>
        <body>
            <div class="watermark">EPAF</div>
            <div class="container">
                <div class="header">
                    <h1>AVIS D\'AMENDEMENT</h1>
                    <h2>Par le GUOT</h2>
                    <p style="margin: 10px 0 0 0; font-size: 14px; font-weight: bold;">
                        Document officiel de validation d\'amendement
                    </p>
                </div>
                
                <div class="section">
                    <h3>📋 INFORMATIONS DE L\'AMENDEMENT</h3>
                    <div class="table-container">
                        <div class="table-row">
                            <div class="table-cell label">Numéro amendé :</div>
                            <div class="table-cell value" style="font-size: 16px; color: #000080;"><strong>' . $this->genererNumeroAmende($amendement) . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Numéro d\'amendement :</div>
                            <div class="table-cell value"><strong>' . $amendement->NoAmendement . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Police originale :</div>
                            <div class="table-cell value"><strong>' . $amendement->NoPolice . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Date de création :</div>
                            <div class="table-cell value">' . date('d/m/Y', strtotime($amendement->created_at)) . '</div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Date de validation :</div>
                            <div class="table-cell value">' . date('d/m/Y à H:i') . '</div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Statut :</div>
                            <div class="table-cell value"><span class="status-badge">VALIDÉ</span></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Motif de l\'amendement :</div>
                            <div class="table-cell value">' . ($amendement->motif ?? 'Non spécifié') . '</div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h3>👤 INFORMATIONS DE L\'ASSURÉ</h3>
                    <div class="table-container">
                        <div class="table-row">
                            <div class="table-cell label">NIU :</div>
                            <div class="table-cell value"><strong>' . ($amendement->NIU ?? 'Non spécifié') . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Nom de l\'assuré :</div>
                            <div class="table-cell value"><strong>' . ($amendement->NomAssure ?? ($amendement->contrat->assure->Nom ?? 'Non spécifié')) . '</strong></div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h3>📦 DÉTAILS DE LA MARCHANDISE</h3>
                    <div class="table-container">
                        <div class="table-row">
                            <div class="table-cell label">Désignation :</div>
                            <div class="table-cell value"><strong>' . ($amendement->Designation ?? 'Non spécifiée') . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Nature :</div>
                            <div class="table-cell value">' . ($amendement->Nature ?? 'Non spécifiée') . '</div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Conditionnement :</div>
                            <div class="table-cell value">' . ($amendement->Conditionnement ?? 'Non spécifié') . '</div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Description conditionnement :</div>
                            <div class="table-cell value">' . ($amendement->DescriptionConditionnement ?? 'Non spécifiée') . '</div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Marque :</div>
                            <div class="table-cell value">' . ($amendement->Marque ?? 'Non spécifiée') . '</div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Poids :</div>
                            <div class="table-cell value"><strong>' . number_format($amendement->poids ?? 0, 2, ',', ' ') . ' kg</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Valeur assurée :</div>
                            <div class="table-cell value" style="font-size: 14px; color: #006400;"><strong>' . number_format($amendement->ValeurDevise ?? 0, 0, ',', ' ') . ' ' . ($amendement->Unite ?? 'XAF') . '</strong></div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h3>🛡️ INFORMATIONS DE LA GARANTIE</h3>
                    <div class="table-container">
                        <div class="table-row">
                            <div class="table-cell label">Type de garantie :</div>
                            <div class="table-cell value"><strong>' . ($amendement->garantie->NomGarantie ?? 'Non spécifiée') . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Période de couverture :</div>
                            <div class="table-cell value">Du <strong>' . ($amendement->DateDebut ? date('d/m/Y', strtotime($amendement->DateDebut)) : 'Non spécifiée') . '</strong> au <strong>' . ($amendement->DateFin ? date('d/m/Y', strtotime($amendement->DateFin)) : 'Non spécifiée') . '</strong></div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h3>🏢 COMPAGNIE D\'ASSURANCE</h3>
                    <div class="table-container">
                        <div class="table-row">
                            <div class="table-cell label">Nom de la compagnie :</div>
                            <div class="table-cell value"><strong>' . ($amendement->partenaire->NomPartenaire ?? 'Non spécifiée') . '</strong></div>
                        </div>
                        <div class="table-row">
                            <div class="table-cell label">Code partenaire :</div>
                            <div class="table-cell value">' . ($amendement->partenaire->CodePartenaire ?? 'Non spécifié') . '</div>
                        </div>
                    </div>
                </div>
                
                <div class="footer">
                    <p><strong>Cet avis d\'amendement a été généré automatiquement le ' . date('d/m/Y à H:i') . '</strong></p>
                    <p><strong>Par le GUOT</strong></p>
                    <p style="margin-top: 10px; font-size: 9px;">
                        L\'authenticité de ce document est garantie par la plateforme électronique E-PAFGUOT.<br>
                        Document officiel - Tous droits réservés © ' . date('Y') . '
                    </p>
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }

    /**
     * Générer le numéro amendé au format Police_Avenant
     * Exemple : NSC100148240723_AV
     */
    private function genererNumeroAmende($amendement)
    {
        // Format simple : NoPolice_AV (sans incrément car les numéros de contrats sont déjà uniques)
        return $amendement->NoPolice . '_AV';
    }

    /**
     * Recalculer la prime du contrat suite à un amendement validé
     */
    /**
     * Méthode helper pour vérifier les droits d'accès à un contrat
     */
    private function construireSnapshotContrat(?Contrat $contrat): array
    {
        if (!$contrat) {
            return [];
        }

        $contrat->loadMissing(['garantie', 'partenaire', 'marchandises']);

        $marchandise = $contrat->marchandises->first();

        return [
            'motif' => $contrat->motif ?? 'Modification des données du contrat',
            'contrat' => [
                'partenaire_id' => $contrat->partenaire_id,
                'partenaire_nom' => optional($contrat->partenaire)->NomPartenaire,
                'garantie_id' => $contrat->garantie_id,
                'garantie_nom' => optional($contrat->garantie)->NomGarantie,
                'DateDebut' => $this->formatDateValue($contrat->DateDebut),
                'DateFin' => $this->formatDateValue($contrat->DateFin),
                'ValeurAssurance' => $contrat->ValeurAssurance,
                'Unite' => $contrat->Unite ?? $contrat->Devise ?? 'XAF',
            ],
            'marchandise' => [
                'Designation' => $marchandise->Designation ?? null,
                'Nature' => $marchandise->Nature ?? null,
                'Conditionnement' => $marchandise->Conditionnement ?? null,
                'DescriptionConditionnement' => $marchandise->DescriptionConditionnement ?? null,
                'Marque' => $marchandise->Marque ?? null,
                'NumeroBL' => $marchandise->NumeroBL ?? null,
                'poids' => $marchandise->poids ?? null,
            ],
        ];
    }

    private function construireSnapshotAmendement(Amendement $amendement): array
    {
        $amendement->loadMissing(['garantie', 'partenaire']);

        return [
            'motif' => $amendement->motif,
            'contrat' => [
                'partenaire_id' => $amendement->partenaire_id,
                'partenaire_nom' => optional($amendement->partenaire)->NomPartenaire,
                'garantie_id' => $amendement->garantie_id,
                'garantie_nom' => optional($amendement->garantie)->NomGarantie,
                'DateDebut' => $this->formatDateValue($amendement->DateDebut),
                'DateFin' => $this->formatDateValue($amendement->DateFin),
                'ValeurAssurance' => $amendement->ValeurDevise,
                'Unite' => $amendement->Unite ?? 'XAF',
            ],
            'marchandise' => [
                'Designation' => $amendement->Designation,
                'Nature' => $amendement->Nature,
                'Conditionnement' => $amendement->Conditionnement,
                'DescriptionConditionnement' => $amendement->DescriptionConditionnement,
                'Marque' => $amendement->Marque,
                'NumeroBL' => $amendement->NumeroBL,
                'poids' => $amendement->poids,
            ],
        ];
    }

    private function formatDateValue($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if ($value instanceof \Carbon\Carbon) {
            return $value->format('Y-m-d');
        }

        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return (string) $value;
        }
    }

    private function determinerStatutContratApresValidation(Amendement $amendement): int
    {
        $motif = strtoupper($amendement->motif ?? '');

        if (str_contains($motif, 'ANNULATION')) {
            return 23; // Annulé
        }

        if (str_contains($motif, 'PROROGATION')) {
            return 26; // Prorogé
        }

        return 25; // Amendé
    }

    private function mettreAJourStatutContrat(?string $noPolice, int $statutId): void
    {
        if (!$noPolice) {
            return;
        }

        $contrat = Contrat::where('NoPolice', $noPolice)->first();

        if (!$contrat) {
            Log::warning("Impossible de modifier le statut du contrat {$noPolice} (contrat introuvable)");
            return;
        }

        if ((int)$contrat->statut_id === $statutId) {
            return;
        }

        $contrat->statut_id = $statutId;
        $contrat->save();
    }

    private function valeurAssuranceModifiee(Amendement $amendement): bool
    {
        $avant = $amendement->data_avant['contrat']['ValeurAssurance'] ?? null;
        $apres = $amendement->data_apres['contrat']['ValeurAssurance'] ?? null;

        if ($avant === null || $apres === null) {
            return false;
        }

        return abs((float) $avant - (float) $apres) > 0.0001;
    }

    private function garantieModifiee(Amendement $amendement): bool
    {
        $avant = $amendement->data_avant['contrat']['garantie_id'] ?? null;
        $apres = $amendement->data_apres['contrat']['garantie_id'] ?? null;

        return (int) $avant !== (int) $apres;
    }

    private function enregistrerPrimeAmendement(Amendement $amendement): void
    {
        if ($amendement->ValeurDevise === null || !$amendement->garantie_id) {
            return;
        }

        $garantie = DB::table('garanties')
            ->where('id', $amendement->garantie_id)
            ->first();

        if (!$garantie) {
            Log::warning("Garantie {$amendement->garantie_id} introuvable pour recalcul de prime (amendement {$amendement->id})");
            return;
        }

        $montant = (float) $amendement->ValeurDevise;
        $taux = (float) ($garantie->Taux ?? 0);
        $accessoires = (float) ($garantie->Accessoires ?? 0);

        if ($montant <= 0 || $taux <= 0) {
            Log::warning("Montant ou taux invalide pour le recalcul de prime (amendement {$amendement->id})");
            return;
        }

        $prime = $montant * $taux;

        if (abs($taux - 0.002) < 0.000001 && $prime < 10000) {
            $prime = 10000;
        } elseif (abs($taux - 0.0035) < 0.000001 && $prime < 17500) {
            $prime = 17500;
        }

        $taxe = ($accessoires + $prime) * 0.15;
        $total = $prime + $taxe + $accessoires;

        PrimeAmendement::where('amendement_id', $amendement->id)->delete();

        PrimeAmendement::create([
            'amendement_id' => $amendement->id,
            'Montant' => $montant,
            'Taux' => $taux,
            'PrimeNette' => $prime,
            'Accessoires' => $accessoires,
            'Taxe' => $taxe,
            'PrimeTotale' => $total,
        ]);
    }

    private function verifierDroitsAccesContrat($user, $contrat)
    {
        // 1. Transitaire (Team 7) : accès complet
        if ($user->team_id == 7) {
            Log::info("✅ Accès Transitaire - Utilisateur {$user->id} accède au contrat {$contrat->NoPolice}");
            return true;
        }
        
        // 2. Créateur du contrat : accès direct
        if (!empty($contrat->user_id) && (int)$contrat->user_id === (int)$user->id) {
            Log::info("✅ Accès Créateur - Utilisateur {$user->id} accède à son contrat {$contrat->NoPolice}");
            return true;
        }
        
        // 3. Même assure_id : accès partagé
        if (!empty($contrat->assure_id) && !empty($user->assure_id) && (int)$contrat->assure_id === (int)$user->assure_id) {
            Log::info("✅ Accès Même Assure - Utilisateur {$user->id} accède au contrat {$contrat->NoPolice}");
            return true;
        }
        
        // 4. Accès refusé
        Log::warning("❌ Accès refusé pour l'utilisateur {$user->id} au contrat {$contrat->NoPolice}");
        return false;
    }
} 