<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    use HasFactory;

     protected $fillable = [
        'email', 'token',
    ];

    // Si vous souhaitez utiliser une date d'expiration pour le token, vous pouvez également ajouter un champ `created_at`
    protected $dates = ['created_at'];
}
