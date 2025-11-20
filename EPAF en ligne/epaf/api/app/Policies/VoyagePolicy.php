<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Voyage;
use Illuminate\Auth\Access\HandlesAuthorization;

class VoyagePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the voyage can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list voyages');
    }

    /**
     * Determine whether the voyage can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Voyage  $model
     * @return mixed
     */
    public function view(User $user, Voyage $model)
    {
        return $user->hasPermissionTo('view voyages');
    }

    /**
     * Determine whether the voyage can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create voyages');
    }

    /**
     * Determine whether the voyage can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Voyage  $model
     * @return mixed
     */
    public function update(User $user, Voyage $model)
    {
        return $user->hasPermissionTo('update voyages');
    }

    /**
     * Determine whether the voyage can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Voyage  $model
     * @return mixed
     */
    public function delete(User $user, Voyage $model)
    {
        return $user->hasPermissionTo('delete voyages');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Voyage  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete voyages');
    }

    /**
     * Determine whether the voyage can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Voyage  $model
     * @return mixed
     */
    public function restore(User $user, Voyage $model)
    {
        return false;
    }

    /**
     * Determine whether the voyage can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Voyage  $model
     * @return mixed
     */
    public function forceDelete(User $user, Voyage $model)
    {
        return false;
    }
}
