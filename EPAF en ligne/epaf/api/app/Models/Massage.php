<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Massage extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['Message', 'Etat','Utilisateur'];

    protected $searchableFields = ['*'];
}
