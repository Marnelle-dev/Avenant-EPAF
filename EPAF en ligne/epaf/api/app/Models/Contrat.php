<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contrat extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'NoPolice',
        'NumeroCert',
        'Duree',
        'NomAssure',
        'NIUAssure',
        'DateDebut',
        'DateFin',
        'TypeContrat',
        'DateSouscription',
        'DateSignature',
        'assure_id',
        'user_id',
        'ValeurAssurance',
        'statut_id',
        'partenaire_id',
        'garantie_id',
        'assure_id',
        'AutresGaranties',
        'intermediaire',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'DateDebut' => 'date',
        'DateFin' => 'date',
        'DateSouscription' => 'date',
        'DateSignature' => 'date',
    ];

    public function getValeurAssuranceEnLettresAttribute()
    {
    $formatter = new \NumberFormatter('fr_FR', \NumberFormatter::SPELLOUT);
    return $formatter->format($this->attributes['ValeurAssurance']);
    }

    public function contratDocuments()
    {
        return $this->hasMany(ContratDocument::class);
    }

    public function primeContrats()
    {
        return $this->hasMany(PrimeContrat::class);
    }

    public function garantie()
    {
        return $this->belongsTo(Garantie::class);
    }

    public function facturations()
    {
        return $this->hasMany(Facturation::class);
    }

    public function contratValidations()
    {
        return $this->hasMany(ContratValidation::class);
    }

    public function marchandises()
    {
        return $this->hasMany(Marchandise::class);
    }

    public function assure()
    {
        return $this->belongsTo(Assure::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }

    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }

    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function commentaire()
    {
        return $this->hasMany(Commentaire::class);
    }
}
