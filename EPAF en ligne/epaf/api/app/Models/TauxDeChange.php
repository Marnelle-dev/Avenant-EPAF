<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TauxDeChange extends Model
{
    use HasFactory;

    protected $table = 'tauxdechanges';

    protected $fillable = [
        'Devise',
        'TauxDeChange',
        'ValideDe'
    ];

}
