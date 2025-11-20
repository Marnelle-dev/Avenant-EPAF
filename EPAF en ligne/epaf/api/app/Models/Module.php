<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['CodeModule', 'Description', 'statut_id'];

    protected $searchableFields = ['*'];

    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}
