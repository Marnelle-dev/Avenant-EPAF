<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Facturation extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'NumFacturation',
        'MontantTotalHT',
        'EtatFacturation',
        'contrat_id',
        'partenaire_id',
    ];

    protected $searchableFields = ['*'];

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }

    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class);
    }
}
