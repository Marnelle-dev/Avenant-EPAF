<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasRoles;
    use Notifiable;
    use HasFactory;
    use Searchable;
    use CanResetPassword;
    use HasApiTokens;
    use HasProfilePhoto;
    use TwoFactorAuthenticatable;
    //protected $guard_name = ['sanctum', 'web'];
   // protected $guard_name = 'sanctum';
   protected array $guard_name = ['api', 'web', 'sanctum'];
    protected $fillable = [
        'name',
        'username',
        'email',
        'mobile',
        'etat',
        'password',
        'partenaire_id',
        'assure_id',
        'statut_id',
        'profile_photo_path',
        'team_id'
    ];

    protected $searchableFields = ['*'];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'two_factor_confirmed_at' => 'datetime',
    ];

    public function validations()
    {
        return $this->hasMany(Validation::class);
    }

    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class);
    }

     public function team()
    {
        return $this->belongsTo(TypePartenaire::class, 'team_id');
    }

    public function contratValidations()
    {
        return $this->hasMany(ContratValidation::class);
    }

    public function assure()
    {
        return $this->belongsTo(Assure::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }

    public function primeContrats()
    {
        return $this->hasMany(PrimeContrat::class);
    }

    public function isSuperAdmin()
    {
        return $this->hasRole('super-admin');
    }



}
