<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Enregistrement;
use Illuminate\Auth\Access\HandlesAuthorization;

class EnregistrementPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the enregistrement can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list enregistrements');
    }

    /**
     * Determine whether the enregistrement can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Enregistrement  $model
     * @return mixed
     */
    public function view(User $user, Enregistrement $model)
    {
        return $user->hasPermissionTo('view enregistrements');
    }

    /**
     * Determine whether the enregistrement can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create enregistrements');
    }

    /**
     * Determine whether the enregistrement can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Enregistrement  $model
     * @return mixed
     */
    public function update(User $user, Enregistrement $model)
    {
        return $user->hasPermissionTo('update enregistrements');
    }

    /**
     * Determine whether the enregistrement can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Enregistrement  $model
     * @return mixed
     */
    public function delete(User $user, Enregistrement $model)
    {
        return $user->hasPermissionTo('delete enregistrements');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Enregistrement  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete enregistrements');
    }

    /**
     * Determine whether the enregistrement can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Enregistrement  $model
     * @return mixed
     */
    public function restore(User $user, Enregistrement $model)
    {
        return false;
    }

    /**
     * Determine whether the enregistrement can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Enregistrement  $model
     * @return mixed
     */
    public function forceDelete(User $user, Enregistrement $model)
    {
        return false;
    }
}
