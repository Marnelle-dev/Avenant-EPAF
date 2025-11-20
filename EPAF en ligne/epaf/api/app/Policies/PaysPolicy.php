<?php

namespace App\Policies;

use App\Models\Pays;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaysPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the pays can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list allpays');
    }

    /**
     * Determine whether the pays can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Pays  $model
     * @return mixed
     */
    public function view(User $user, Pays $model)
    {
        return $user->hasPermissionTo('view allpays');
    }

    /**
     * Determine whether the pays can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create allpays');
    }

    /**
     * Determine whether the pays can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Pays  $model
     * @return mixed
     */
    public function update(User $user, Pays $model)
    {
        return $user->hasPermissionTo('update allpays');
    }

    /**
     * Determine whether the pays can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Pays  $model
     * @return mixed
     */
    public function delete(User $user, Pays $model)
    {
        return $user->hasPermissionTo('delete allpays');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Pays  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete allpays');
    }

    /**
     * Determine whether the pays can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Pays  $model
     * @return mixed
     */
    public function restore(User $user, Pays $model)
    {
        return false;
    }

    /**
     * Determine whether the pays can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Pays  $model
     * @return mixed
     */
    public function forceDelete(User $user, Pays $model)
    {
        return false;
    }
}
