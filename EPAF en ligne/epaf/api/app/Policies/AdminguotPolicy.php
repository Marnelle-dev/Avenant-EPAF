<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Adminguot;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdminguotPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the adminguot can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list adminguots');
    }

    /**
     * Determine whether the adminguot can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Adminguot  $model
     * @return mixed
     */
    public function view(User $user, Adminguot $model)
    {
        return $user->hasPermissionTo('view adminguots');
    }

    /**
     * Determine whether the adminguot can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create adminguots');
    }

    /**
     * Determine whether the adminguot can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Adminguot  $model
     * @return mixed
     */
    public function update(User $user, Adminguot $model)
    {
        return $user->hasPermissionTo('update adminguots');
    }

    /**
     * Determine whether the adminguot can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Adminguot  $model
     * @return mixed
     */
    public function delete(User $user, Adminguot $model)
    {
        return $user->hasPermissionTo('delete adminguots');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Adminguot  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete adminguots');
    }

    /**
     * Determine whether the adminguot can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Adminguot  $model
     * @return mixed
     */
    public function restore(User $user, Adminguot $model)
    {
        return false;
    }

    /**
     * Determine whether the adminguot can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Adminguot  $model
     * @return mixed
     */
    public function forceDelete(User $user, Adminguot $model)
    {
        return false;
    }
}
