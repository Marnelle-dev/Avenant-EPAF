<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContratValidation extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['contrat_id', 'user_id'];

    protected $searchableFields = ['*'];

    protected $table = 'contrat_validations';

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
