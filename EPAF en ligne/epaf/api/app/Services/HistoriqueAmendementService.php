<?php

namespace App\Services;

use App\Models\HistoriqueAmendement;
use App\Models\Amendement;
use App\Models\Contrat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HistoriqueAmendementService
{
    /**
     * Enregistrer la création d'un amendement
     */
    public static function enregistrerCreation(Amendement $amendement)
    {
        try {
            // Récupérer le contrat original avec ses relations et sa première marchandise
            $contrat = Contrat::with(['garantie', 'partenaire', 'marchandises'])
                ->where('NoPolice', $amendement->NoPolice)
                ->first();
            
            if (!$contrat) {
                Log::warning("Contrat non trouvé pour la police: {$amendement->NoPolice}");
                return;
            }

            // Récupérer la première marchandise du contrat (ou null si aucune)
            $marchandise = $contrat->marchandises->first();

            $champsAMonitorer = [
                'Designation', 'Nature', 'Specifictes', 'Conditionnement', 'DescriptionConditionnement',
                'ValeurDevise', 'Unite', 'poids', 'Marque', 'NumeroBL', 'garantie_id',
                'DateDebut', 'DateFin'
            ];

            foreach ($champsAMonitorer as $champ) {
                // Valeur AVANT = valeur du contrat original ou de sa marchandise
                $valeurAvant = null;
                if (in_array($champ, ['Designation', 'Nature', 'Specifictes', 'Conditionnement', 'DescriptionConditionnement', 'ValeurDevise', 'Unite', 'poids', 'NumeroBL', 'Marque'])) {
                    // Ces champs sont dans la table marchandises
                    $valeurAvant = $marchandise ? $marchandise->$champ : null;
                } else {
                    // Ces champs sont dans la table contrats
                    $valeurAvant = $contrat->$champ ?? null;
                }

                // Valeur APRÈS = valeur de l'amendement créé
                $valeurApres = $amendement->$champ ?? null;

                // Si c'est la garantie, récupérer le nom
                if ($champ === 'garantie_id') {
                    $valeurAvant = $contrat->garantie->NomGarantie ?? null;
                    $valeurApres = $amendement->garantie->NomGarantie ?? null;
                }

                // Enregistrer seulement si il y a une différence avec le contrat original
                if ($valeurAvant !== $valeurApres) {
                    HistoriqueAmendement::enregistrerModification([
                        'NoPolice' => $amendement->NoPolice,
                        'NoAmendement' => $amendement->NoAmendement,
                        'champ_modifie' => $champ,
                        'valeur_avant' => $valeurAvant,
                        'valeur_apres' => $valeurApres,
                        'type_modification' => 'creation',
                        'user_id' => Auth::id(),
                        'commentaire' => "Création de l'amendement - {$champ} modifié par rapport au contrat original"
                    ]);
                }
            }

            Log::info("Historique de création enregistré pour l'amendement: {$amendement->NoAmendement}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'enregistrement de l'historique de création: " . $e->getMessage());
        }
    }

    /**
     * Enregistrer la modification d'un amendement
     */
    public static function enregistrerModification(Amendement $amendement, array $anciennesValeurs)
    {
        try {
            // Récupérer le contrat original avec ses relations et sa première marchandise
            $contrat = Contrat::with(['garantie', 'partenaire', 'marchandises'])
                ->where('NoPolice', $amendement->NoPolice)
                ->first();
            
            if (!$contrat) {
                Log::warning("Contrat non trouvé pour la police: {$amendement->NoPolice}");
                return;
            }

            // Récupérer la première marchandise du contrat (ou null si aucune)
            $marchandise = $contrat->marchandises->first();

            $champsAMonitorer = [
                'Designation', 'Nature', 'Specifictes', 'Conditionnement', 'DescriptionConditionnement',
                'ValeurDevise', 'Unite', 'poids', 'Marque', 'NumeroBL', 'garantie_id',
                'DateDebut', 'DateFin'
            ];

            foreach ($champsAMonitorer as $champ) {
                // Valeur AVANT = valeur du contrat original ou de sa marchandise
                $valeurAvant = null;
                if (in_array($champ, ['Designation', 'Nature', 'Specifictes', 'Conditionnement', 'DescriptionConditionnement', 'ValeurDevise', 'Unite', 'poids', 'NumeroBL', 'Marque'])) {
                    // Ces champs sont dans la table marchandises
                    $valeurAvant = $marchandise ? $marchandise->$champ : null;
                } else {
                    // Ces champs sont dans la table contrats
                    $valeurAvant = $contrat->$champ ?? null;
                }

                // Valeur APRÈS = valeur actuelle de l'amendement
                $valeurApres = $amendement->$champ ?? null;

                // Si c'est la garantie, récupérer le nom
                if ($champ === 'garantie_id') {
                    $valeurAvant = $contrat->garantie->NomGarantie ?? null;
                    $valeurApres = $amendement->garantie->NomGarantie ?? null;
                }

                // Enregistrer seulement si il y a une différence avec le contrat original
                if ($valeurAvant !== $valeurApres) {
                    HistoriqueAmendement::enregistrerModification([
                        'NoPolice' => $amendement->NoPolice,
                        'NoAmendement' => $amendement->NoAmendement,
                        'champ_modifie' => $champ,
                        'valeur_avant' => $valeurAvant,
                        'valeur_apres' => $valeurApres,
                        'type_modification' => 'modification',
                        'user_id' => Auth::id(),
                        'commentaire' => "Modification de l'amendement - {$champ} changé par rapport au contrat original"
                    ]);
                }
            }

            Log::info("Historique de modification enregistré pour l'amendement: {$amendement->NoAmendement}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'enregistrement de l'historique de modification: " . $e->getMessage());
        }
    }

    /**
     * Enregistrer la soumission d'un amendement
     */
    public static function enregistrerSoumission(Amendement $amendement)
    {
        try {
            HistoriqueAmendement::enregistrerModification([
                'NoPolice' => $amendement->NoPolice,
                'NoAmendement' => $amendement->NoAmendement,
                'champ_modifie' => 'statut',
                'valeur_avant' => 'ÉLABORÉ',
                'valeur_apres' => 'SOUMIS',
                'type_modification' => 'soumission',
                'user_id' => Auth::id(),
                'commentaire' => "Amendement soumis pour validation"
            ]);

            Log::info("Historique de soumission enregistré pour l'amendement: {$amendement->NoAmendement}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'enregistrement de l'historique de soumission: " . $e->getMessage());
        }
    }

    /**
     * Enregistrer la validation d'un amendement
     */
    public static function enregistrerValidation(Amendement $amendement)
    {
        try {
            HistoriqueAmendement::enregistrerModification([
                'NoPolice' => $amendement->NoPolice,
                'NoAmendement' => $amendement->NoAmendement,
                'champ_modifie' => 'statut',
                'valeur_avant' => 'SOUMIS',
                'valeur_apres' => 'VALIDÉ',
                'type_modification' => 'validation',
                'user_id' => Auth::id(),
                'commentaire' => "Amendement validé par " . Auth::user()->name
            ]);

            Log::info("Historique de validation enregistré pour l'amendement: {$amendement->NoAmendement}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'enregistrement de l'historique de validation: " . $e->getMessage());
        }
    }

    /**
     * Enregistrer le rejet d'un amendement
     */
    public static function enregistrerRejet(Amendement $amendement, string $raison)
    {
        try {
            HistoriqueAmendement::enregistrerModification([
                'NoPolice' => $amendement->NoPolice,
                'NoAmendement' => $amendement->NoAmendement,
                'champ_modifie' => 'statut',
                'valeur_avant' => 'SOUMIS',
                'valeur_apres' => 'REJETÉ',
                'type_modification' => 'rejet',
                'user_id' => Auth::id(),
                'commentaire' => "Amendement rejeté - Raison: {$raison}"
            ]);

            Log::info("Historique de rejet enregistré pour l'amendement: {$amendement->NoAmendement}");
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'enregistrement de l'historique de rejet: " . $e->getMessage());
        }
    }

    /**
     * Obtenir l'historique complet d'un amendement
     */
    public static function obtenirHistoriqueComplet(string $noAmendement)
    {
        return HistoriqueAmendement::obtenirHistoriqueAmendement($noAmendement);
    }

    /**
     * Obtenir l'historique d'une police
     */
    public static function obtenirHistoriquePolice(string $noPolice)
    {
        return HistoriqueAmendement::obtenirHistoriquePolice($noPolice);
    }

    /**
     * Obtenir le résumé des modifications d'un amendement
     */
    public static function obtenirResumeModifications(string $noAmendement)
    {
        return HistoriqueAmendement::where('NoAmendement', $noAmendement)
            ->where('type_modification', '!=', 'creation')
            ->select('champ_modifie', 'valeur_avant', 'valeur_apres', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('champ_modifie');
    }
}
