<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devise extends Model
{
    use HasFactory;

    protected $table = 'devises';

    protected $fillable = [
        'Code',
        'Nom',
        'ValideDe',
        'Actif'
    ];
}
