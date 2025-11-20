<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Amendement extends Model
{
    use HasFactory;

    protected $fillable = [
        'NoPolice',              // Numéro de police du contrat à amender
        'NoAmendement',          // Numéro unique de l'amendement (ex: AMC100001190723-AM)
        'user_id',               // Demandeur (importateur/transitaire)
        'assureur_id',           // Assureur qui valide/rejette
        'statut_id',             // Statut de l'amendement (18 = soumis, 19 = validé, 20 = rejeté)
        'motif',                 // Motif d'amendement
        'pdf_path',              // Chemin du PDF généré
        'rejet_raison',          // Raison du rejet (optionnel)
        
        // Champs du formulaire CreatePrime
        'NIU',                   // NIU de l'assuré
        'partenaire',            // Type de partenaire (2, 4, 5)
        'partenaire_id',         // ID du partenaire sélectionné
        'intermediaire',         // ID de l'intermédiaire
        
        // Informations de transport
        'Paysdepart',
        'LieuSejour',
        'DureeSejour',
        'NomTransporteur',
        'NomNavire',
        'TypeNavire',
        'TypeTransport',
        'LieuChargement',
        'LieuDechargement',
        'module_id',             // Type de module (1, 2, 3, 4)
        
        // Informations de marchandise
        'Designation',
        'Nature',
        'Specifictes',
        'Conditionnement',
        'DescriptionConditionnement',
        'ValeurDevise',
        'Unite',                 // Devise
        'poids',
        'NumeroBL',
        'Marque',
        
        // Informations de garantie et dates
        'garantie_id',
        'DateDebut',
        'DateFin',
        'Duree',
        
        // Informations de l'utilisateur
        'username',
        'email',
        'mobile',
        'password',
        
        // Informations de l'assuré (remplies automatiquement)
        'AssureNom',
        'AssureRaisonSocial',
        'AssureRCCM',
        'AssureNIU',
        'AssureActivite',
        'AssureAdresse',
        'AssureBP',
        'AssurePays',
        'departement_id',
        'AssureVille',
        'type_assure_id',
        'data_avant',
        'data_apres',
    ];

    protected $casts = [
        'DateDebut' => 'date',
        'DateFin' => 'date',
        'ValeurDevise' => 'decimal:2',
        'poids' => 'decimal:2',
        'data_avant' => 'array',
        'data_apres' => 'array',
    ];

    // Relations
    public function contrat()
    {
        return $this->belongsTo(Contrat::class, 'NoPolice', 'NoPolice');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assureur()
    {
        return $this->belongsTo(User::class, 'assureur_id');
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }

    public function assure()
    {
        return $this->belongsTo(Assure::class, 'NIU', 'NIU');
    }

    public function garantie()
    {
        return $this->belongsTo(Garantie::class);
    }

    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_id');
    }

    public function primeAmendement()
    {
        return $this->hasOne(PrimeAmendement::class);
    }

    // Scopes pour faciliter les requêtes
    public function scopeSoumis($query)
    {
        return $query->where('statut_id', 18);
    }

    public function scopeValide($query)
    {
        return $query->where('statut_id', 19);
    }

    public function scopeRejete($query)
    {
        return $query->where('statut_id', 20);
    }

    public function scopeParPolice($query, $noPolice)
    {
        return $query->where('NoPolice', $noPolice);
    }

    public function scopeParNoAmendement($query, $noAmendement)
    {
        return $query->where('NoAmendement', $noAmendement);
    }
} 