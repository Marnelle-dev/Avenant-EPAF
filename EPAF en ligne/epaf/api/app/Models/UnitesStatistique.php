<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitesStatistique extends Model
{
    use HasFactory;
    protected $table = 'devises';

    protected $fillable = [
        'Code',
        'Description',
        'ValideDe',
        'Actif'
    ];
}
