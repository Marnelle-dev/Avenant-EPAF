<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoutesNationale extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['CodeRoute', 'Description', 'statut_id'];

    protected $searchableFields = ['*'];

    protected $table = 'routes_nationales';

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}
