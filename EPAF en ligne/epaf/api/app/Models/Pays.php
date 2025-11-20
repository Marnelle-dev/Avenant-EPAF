<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pays extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['Code','Nom'];

    protected $searchableFields = ['*'];

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}
