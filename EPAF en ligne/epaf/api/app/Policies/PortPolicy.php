<?php

namespace App\Policies;

use App\Models\Port;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PortPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the port can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list ports');
    }

    /**
     * Determine whether the port can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Port  $model
     * @return mixed
     */
    public function view(User $user, Port $model)
    {
        return $user->hasPermissionTo('view ports');
    }

    /**
     * Determine whether the port can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create ports');
    }

    /**
     * Determine whether the port can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Port  $model
     * @return mixed
     */
    public function update(User $user, Port $model)
    {
        return $user->hasPermissionTo('update ports');
    }

    /**
     * Determine whether the port can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Port  $model
     * @return mixed
     */
    public function delete(User $user, Port $model)
    {
        return $user->hasPermissionTo('delete ports');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Port  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete ports');
    }

    /**
     * Determine whether the port can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Port  $model
     * @return mixed
     */
    public function restore(User $user, Port $model)
    {
        return false;
    }

    /**
     * Determine whether the port can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Port  $model
     * @return mixed
     */
    public function forceDelete(User $user, Port $model)
    {
        return false;
    }
}
