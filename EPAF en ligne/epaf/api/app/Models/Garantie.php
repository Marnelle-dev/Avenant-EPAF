<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Garantie extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'NomGarantie','Taux','Accessoires','Actif'
    ];

    protected $searchableFields = ['*'];

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }
}
