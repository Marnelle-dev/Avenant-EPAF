<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Validation;
use Illuminate\Auth\Access\HandlesAuthorization;

class ValidationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the validation can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list validations');
    }

    /**
     * Determine whether the validation can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Validation  $model
     * @return mixed
     */
    public function view(User $user, Validation $model)
    {
        return $user->hasPermissionTo('view validations');
    }

    /**
     * Determine whether the validation can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create validations');
    }

    /**
     * Determine whether the validation can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Validation  $model
     * @return mixed
     */
    public function update(User $user, Validation $model)
    {
        return $user->hasPermissionTo('update validations');
    }

    /**
     * Determine whether the validation can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Validation  $model
     * @return mixed
     */
    public function delete(User $user, Validation $model)
    {
        return $user->hasPermissionTo('delete validations');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Validation  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete validations');
    }

    /**
     * Determine whether the validation can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Validation  $model
     * @return mixed
     */
    public function restore(User $user, Validation $model)
    {
        return false;
    }

    /**
     * Determine whether the validation can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Validation  $model
     * @return mixed
     */
    public function forceDelete(User $user, Validation $model)
    {
        return false;
    }
}
