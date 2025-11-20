<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Statut;
use Illuminate\Auth\Access\HandlesAuthorization;

class StatutPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the statut can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list statuts');
    }

    /**
     * Determine whether the statut can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Statut  $model
     * @return mixed
     */
    public function view(User $user, Statut $model)
    {
        return $user->hasPermissionTo('view statuts');
    }

    /**
     * Determine whether the statut can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create statuts');
    }

    /**
     * Determine whether the statut can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Statut  $model
     * @return mixed
     */
    public function update(User $user, Statut $model)
    {
        return $user->hasPermissionTo('update statuts');
    }

    /**
     * Determine whether the statut can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Statut  $model
     * @return mixed
     */
    public function delete(User $user, Statut $model)
    {
        return $user->hasPermissionTo('delete statuts');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Statut  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete statuts');
    }

    /**
     * Determine whether the statut can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Statut  $model
     * @return mixed
     */
    public function restore(User $user, Statut $model)
    {
        return false;
    }

    /**
     * Determine whether the statut can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Statut  $model
     * @return mixed
     */
    public function forceDelete(User $user, Statut $model)
    {
        return false;
    }
}
