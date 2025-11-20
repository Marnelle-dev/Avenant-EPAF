<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voyage extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'LieuSejour',
        'DureeSejour',
        'Paysdepart',
        'NomTransporteur',
        'NomNavire',
        'TypeNavire',
        'LieuChargement',
        'Paysdepart',
        'LieuDechargement',
        'module_id',
        'contrat_id',
    ];

    protected $searchableFields = ['*'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function pays()
    {
        return $this->belongsTo(Pays::class,'Paysdepart');
    }

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }
}
