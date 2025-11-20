<?php

namespace App\Policies;

use App\Models\User;
use App\Models\RoutesNationale;
use Illuminate\Auth\Access\HandlesAuthorization;

class RoutesNationalePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the routesNationale can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list routesnationales');
    }

    /**
     * Determine whether the routesNationale can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\RoutesNationale  $model
     * @return mixed
     */
    public function view(User $user, RoutesNationale $model)
    {
        return $user->hasPermissionTo('view routesnationales');
    }

    /**
     * Determine whether the routesNationale can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create routesnationales');
    }

    /**
     * Determine whether the routesNationale can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\RoutesNationale  $model
     * @return mixed
     */
    public function update(User $user, RoutesNationale $model)
    {
        return $user->hasPermissionTo('update routesnationales');
    }

    /**
     * Determine whether the routesNationale can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\RoutesNationale  $model
     * @return mixed
     */
    public function delete(User $user, RoutesNationale $model)
    {
        return $user->hasPermissionTo('delete routesnationales');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\RoutesNationale  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete routesnationales');
    }

    /**
     * Determine whether the routesNationale can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\RoutesNationale  $model
     * @return mixed
     */
    public function restore(User $user, RoutesNationale $model)
    {
        return false;
    }

    /**
     * Determine whether the routesNationale can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\RoutesNationale  $model
     * @return mixed
     */
    public function forceDelete(User $user, RoutesNationale $model)
    {
        return false;
    }
}
