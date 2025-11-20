<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Adminguot extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'username',
        'nomprenom',
        'email',
        'mobile',
        'password',
        'etat',
    ];

    protected $searchableFields = ['*'];

    protected $hidden = ['password'];
}
