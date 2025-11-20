<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PositionsTarifaire extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'Code',
        'Description',
        'Cetegorie',
        'UniteStatistique',
        'Etat',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'positions_tarifaires';
}
