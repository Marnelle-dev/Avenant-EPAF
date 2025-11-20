<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistoriqueAmendement extends Model
{
    use HasFactory;

    protected $table = 'amendements_historique';

    protected $fillable = [
        'NoPolice',
        'NoAmendement',
        'champ_modifie',
        'valeur_avant',
        'valeur_apres',
        'type_modification',
        'user_id',
        'commentaire'
    ];

    protected $casts = [
        'valeur_avant' => 'string',
        'valeur_apres' => 'string',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function amendement()
    {
        return $this->belongsTo(Amendement::class, 'NoAmendement', 'NoAmendement');
    }

    // Scopes pour faciliter les requêtes
    public function scopeParAmendement($query, $noAmendement)
    {
        return $query->where('NoAmendement', $noAmendement);
    }

    public function scopeParPolice($query, $noPolice)
    {
        return $query->where('NoPolice', $noPolice);
    }

    public function scopeParChamp($query, $champ)
    {
        return $query->where('champ_modifie', $champ);
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type_modification', $type);
    }

    // Méthodes utilitaires
    public static function enregistrerModification($data)
    {
        return static::create($data);
    }

    public static function obtenirHistoriqueAmendement($noAmendement)
    {
        return static::where('NoAmendement', $noAmendement)
            ->orderBy('created_at', 'desc')
            ->with('user:id,name')
            ->get();
    }

    public static function obtenirHistoriquePolice($noPolice)
    {
        return static::where('NoPolice', $noPolice)
            ->orderBy('created_at', 'desc')
            ->with('user:id,name')
            ->get();
    }
}
