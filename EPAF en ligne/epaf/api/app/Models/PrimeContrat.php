<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PrimeContrat extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'Taux',
        'Montant',
        'PrimeNette',
        'PrimeTotale',
        'Accessoires',
        'Taxe',
        'contrat_id',
        'partenaire_id',
        'user_id',
        'statut_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'prime_contrats';

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }

    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
