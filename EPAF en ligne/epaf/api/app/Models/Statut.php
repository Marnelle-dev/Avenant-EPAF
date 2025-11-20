<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Statut extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['nomstatut', 'statutentite'];

    protected $searchableFields = ['*'];

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    public function assures()
    {
        return $this->hasMany(Assure::class);
    }

    public function partenaires()
    {
        return $this->hasMany(Partenaire::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

   /*  public function primeContrats()
    {
        return $this->hasMany(PrimeContrat::class);
    } */

    public function allPays()
    {
        return $this->hasMany(Pays::class);
    }

    public function aeroports()
    {
        return $this->hasMany(Aeroport::class);
    }

    public function routesNationales()
    {
        return $this->hasMany(RoutesNationale::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function typePartenaires()
    {
        return $this->hasMany(TypePartenaire::class);
    }
}
