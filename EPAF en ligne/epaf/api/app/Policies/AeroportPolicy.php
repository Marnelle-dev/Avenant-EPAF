<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Aeroport;
use Illuminate\Auth\Access\HandlesAuthorization;

class AeroportPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the aeroport can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list aeroports');
    }

    /**
     * Determine whether the aeroport can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Aeroport  $model
     * @return mixed
     */
    public function view(User $user, Aeroport $model)
    {
        return $user->hasPermissionTo('view aeroports');
    }

    /**
     * Determine whether the aeroport can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create aeroports');
    }

    /**
     * Determine whether the aeroport can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Aeroport  $model
     * @return mixed
     */
    public function update(User $user, Aeroport $model)
    {
        return $user->hasPermissionTo('update aeroports');
    }

    /**
     * Determine whether the aeroport can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Aeroport  $model
     * @return mixed
     */
    public function delete(User $user, Aeroport $model)
    {
        return $user->hasPermissionTo('delete aeroports');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Aeroport  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete aeroports');
    }

    /**
     * Determine whether the aeroport can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Aeroport  $model
     * @return mixed
     */
    public function restore(User $user, Aeroport $model)
    {
        return false;
    }

    /**
     * Determine whether the aeroport can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Aeroport  $model
     * @return mixed
     */
    public function forceDelete(User $user, Aeroport $model)
    {
        return false;
    }
}
