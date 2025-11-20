<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ContratValidation;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContratValidationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the contratValidation can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list contratvalidations');
    }

    /**
     * Determine whether the contratValidation can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratValidation  $model
     * @return mixed
     */
    public function view(User $user, ContratValidation $model)
    {
        return $user->hasPermissionTo('view contratvalidations');
    }

    /**
     * Determine whether the contratValidation can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create contratvalidations');
    }

    /**
     * Determine whether the contratValidation can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratValidation  $model
     * @return mixed
     */
    public function update(User $user, ContratValidation $model)
    {
        return $user->hasPermissionTo('update contratvalidations');
    }

    /**
     * Determine whether the contratValidation can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratValidation  $model
     * @return mixed
     */
    public function delete(User $user, ContratValidation $model)
    {
        return $user->hasPermissionTo('delete contratvalidations');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratValidation  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete contratvalidations');
    }

    /**
     * Determine whether the contratValidation can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratValidation  $model
     * @return mixed
     */
    public function restore(User $user, ContratValidation $model)
    {
        return false;
    }

    /**
     * Determine whether the contratValidation can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratValidation  $model
     * @return mixed
     */
    public function forceDelete(User $user, ContratValidation $model)
    {
        return false;
    }
}
