<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Marchandise extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'Designation',
        'Nature',
        'Specifictes',
        'Conditionnement',
        'DescriptionConditionnement',
        'contrat_id',
        'ValeurDevise',
        'ValeurFCFA',
        'Unite',
        'poids',
        'NumeroBL',
        'Marque',
    ];

    protected $searchableFields = ['*'];

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }
}
