<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Garantie;
use Illuminate\Auth\Access\HandlesAuthorization;

class GarantiePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the garantie can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list garanties');
    }

    /**
     * Determine whether the garantie can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Garantie  $model
     * @return mixed
     */
    public function view(User $user, Garantie $model)
    {
        return $user->hasPermissionTo('view garanties');
    }

    /**
     * Determine whether the garantie can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create garanties');
    }

    /**
     * Determine whether the garantie can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Garantie  $model
     * @return mixed
     */
    public function update(User $user, Garantie $model)
    {
        return $user->hasPermissionTo('update garanties');
    }

    /**
     * Determine whether the garantie can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Garantie  $model
     * @return mixed
     */
    public function delete(User $user, Garantie $model)
    {
        return $user->hasPermissionTo('delete garanties');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Garantie  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete garanties');
    }

    /**
     * Determine whether the garantie can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Garantie  $model
     * @return mixed
     */
    public function restore(User $user, Garantie $model)
    {
        return false;
    }

    /**
     * Determine whether the garantie can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Garantie  $model
     * @return mixed
     */
    public function forceDelete(User $user, Garantie $model)
    {
        return false;
    }
}
