<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContratDocument extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['NomDocument', 'DocumentPath', 'contrat_id'];

    protected $searchableFields = ['*'];

    protected $table = 'contrat_documents';

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }
}
