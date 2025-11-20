<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Partenaire extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'CodePartenaire',
        'NomPartenaire',
        'Telephone',
        'NiuPartenaire',
        'Email',
        'CodeA',
        'AdressePartenaire',
        'LogoName',
        'LogoPath',
        'type_partenaire_id',
        'statut_id',
    ];

    protected $searchableFields = ['*'];

    public function typePartenaire()
    {
        return $this->belongsTo(TypePartenaire::class);
    }

    public function facturations()
    {
        return $this->hasMany(Facturation::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    public function primeContrats()
    {
        return $this->hasMany(PrimeContrat::class);
    }
}
