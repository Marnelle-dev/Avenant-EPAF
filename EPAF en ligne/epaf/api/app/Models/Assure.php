<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Assure extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'Code',
        'Nom',
        'RaisonSociale',
        'NoRC',
        'NIU',
        'CIN',
        'AssureActivite',
        'Adresse',
        'BP',
        'Ville',
        'Mobile',
        'Telephone',
        'Pays',
        'Mail',
        'Profession',
        'Prenom',
        'Forme',
        'NoChargeur',
        'NoCommercant',
        'Activite',
        'type_assure_id',
        'departement_id',
        'statut_id',
    ];

    protected $searchableFields = ['*'];

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function enregistrements()
    {
        return $this->hasMany(Enregistrement::class);
    }

    public function typeAssure()
    {
        return $this->belongsTo(TypeAssure::class);
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}
