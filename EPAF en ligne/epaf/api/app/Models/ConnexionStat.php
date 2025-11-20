<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConnexionStat extends Model
{
    use HasFactory;
    use HasFactory;
    use Searchable;

    protected $fillable = ['date', 'connex'];

    protected $searchableFields = ['*'];
}
