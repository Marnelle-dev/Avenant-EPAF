<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Partenaire;
use Illuminate\Auth\Access\HandlesAuthorization;

class PartenairePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the partenaire can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list partenaires');
    }

    /**
     * Determine whether the partenaire can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Partenaire  $model
     * @return mixed
     */
    public function view(User $user, Partenaire $model)
    {
        return $user->hasPermissionTo('view partenaires');
    }

    /**
     * Determine whether the partenaire can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create partenaires');
    }

    /**
     * Determine whether the partenaire can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Partenaire  $model
     * @return mixed
     */
    public function update(User $user, Partenaire $model)
    {
        return $user->hasPermissionTo('update partenaires');
    }

    /**
     * Determine whether the partenaire can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Partenaire  $model
     * @return mixed
     */
    public function delete(User $user, Partenaire $model)
    {
        return $user->hasPermissionTo('delete partenaires');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Partenaire  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete partenaires');
    }

    /**
     * Determine whether the partenaire can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Partenaire  $model
     * @return mixed
     */
    public function restore(User $user, Partenaire $model)
    {
        return false;
    }

    /**
     * Determine whether the partenaire can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Partenaire  $model
     * @return mixed
     */
    public function forceDelete(User $user, Partenaire $model)
    {
        return false;
    }
}
