<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enregistrement extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['assure_id'];

    protected $searchableFields = ['*'];

    public function validations()
    {
        return $this->hasMany(Validation::class);
    }

    public function assure()
    {
        return $this->belongsTo(Assure::class);
    }
}
