<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Assurance extends Model
{
    public $timestamps = false;
    use HasFactory;

   // protected $connection = 'sqlsrv';
   //protected $connection = 'sqlsrv2';
    protected $table = 'Assurances';

    protected $fillable = [
        'NoPolice',
        'NoCertificat',
        'RaisonSociale',
        'mandataireNIU',
        'mandataireNom',
        'Intitule',
        'LieuDechargement',
        'LieuChargement',
        'Module',
        'NIU',
        'Assureur',
        'Date',
        'Valeur',
        'Prime'
    ];

     public function save(array $options = [])
    {
        DB::connection('mysql')->table($this->getTable())->insert($this->attributes);
        
      /*   DB::connection('sqlsrv')->table($this->getTable())->insert($this->attributes);

        DB::connection('sqlsrv2')->table($this->getTable())->insert($this->attributes); */
    } 
}
