<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TypePartenaire extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['Description', 'statut_id'];

    protected $searchableFields = ['*'];

    protected $table = 'type_partenaires';

    public function partenaires()
    {
        return $this->hasMany(Partenaire::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}
