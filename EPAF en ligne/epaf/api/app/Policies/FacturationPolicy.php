<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Facturation;
use Illuminate\Auth\Access\HandlesAuthorization;

class FacturationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the facturation can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list facturations');
    }

    /**
     * Determine whether the facturation can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Facturation  $model
     * @return mixed
     */
    public function view(User $user, Facturation $model)
    {
        return $user->hasPermissionTo('view facturations');
    }

    /**
     * Determine whether the facturation can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create facturations');
    }

    /**
     * Determine whether the facturation can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Facturation  $model
     * @return mixed
     */
    public function update(User $user, Facturation $model)
    {
        return $user->hasPermissionTo('update facturations');
    }

    /**
     * Determine whether the facturation can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Facturation  $model
     * @return mixed
     */
    public function delete(User $user, Facturation $model)
    {
        return $user->hasPermissionTo('delete facturations');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Facturation  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete facturations');
    }

    /**
     * Determine whether the facturation can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Facturation  $model
     * @return mixed
     */
    public function restore(User $user, Facturation $model)
    {
        return false;
    }

    /**
     * Determine whether the facturation can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Facturation  $model
     * @return mixed
     */
    public function forceDelete(User $user, Facturation $model)
    {
        return false;
    }
}
