<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Validation extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['user_id', 'enregistrement_id'];

    protected $searchableFields = ['*'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function enregistrement()
    {
        return $this->belongsTo(Enregistrement::class);
    }
}
