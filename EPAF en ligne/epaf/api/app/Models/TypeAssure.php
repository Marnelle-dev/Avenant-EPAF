<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TypeAssure extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['Description'];

    protected $searchableFields = ['*'];

    protected $table = 'type_assures';

    public function assures()
    {
        return $this->hasMany(Assure::class);
    }
}
