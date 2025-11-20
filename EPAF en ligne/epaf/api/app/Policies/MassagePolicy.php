<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Massage;
use Illuminate\Auth\Access\HandlesAuthorization;

class MassagePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the massage can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list massages');
    }

    /**
     * Determine whether the massage can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Massage  $model
     * @return mixed
     */
    public function view(User $user, Massage $model)
    {
        return $user->hasPermissionTo('view massages');
    }

    /**
     * Determine whether the massage can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create massages');
    }

    /**
     * Determine whether the massage can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Massage  $model
     * @return mixed
     */
    public function update(User $user, Massage $model)
    {
        return $user->hasPermissionTo('update massages');
    }

    /**
     * Determine whether the massage can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Massage  $model
     * @return mixed
     */
    public function delete(User $user, Massage $model)
    {
        return $user->hasPermissionTo('delete massages');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Massage  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete massages');
    }

    /**
     * Determine whether the massage can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Massage  $model
     * @return mixed
     */
    public function restore(User $user, Massage $model)
    {
        return false;
    }

    /**
     * Determine whether the massage can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Massage  $model
     * @return mixed
     */
    public function forceDelete(User $user, Massage $model)
    {
        return false;
    }
}
