<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commentaire extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['comm', 'contrat_id', 'user_id'];

    protected $searchableFields = ['*'];

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
