<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InterAssurance extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['partenaire_id','intermediaire'];

    protected $searchableFields = ['*'];

    protected $table = 'inter_assurances';

    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
