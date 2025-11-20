<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimeAmendement extends Model
{
    use HasFactory;

    protected $fillable = [
        'amendement_id',
        'Montant',
        'Taux',
        'PrimeNette',
        'Accessoires',
        'Taxe',
        'PrimeTotale',
    ];

    public function amendement()
    {
        return $this->belongsTo(Amendement::class);
    }
}

