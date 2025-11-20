<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TypeAssure;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeAssurePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the typeAssure can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list typeassures');
    }

    /**
     * Determine whether the typeAssure can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypeAssure  $model
     * @return mixed
     */
    public function view(User $user, TypeAssure $model)
    {
        return $user->hasPermissionTo('view typeassures');
    }

    /**
     * Determine whether the typeAssure can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create typeassures');
    }

    /**
     * Determine whether the typeAssure can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypeAssure  $model
     * @return mixed
     */
    public function update(User $user, TypeAssure $model)
    {
        return $user->hasPermissionTo('update typeassures');
    }

    /**
     * Determine whether the typeAssure can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypeAssure  $model
     * @return mixed
     */
    public function delete(User $user, TypeAssure $model)
    {
        return $user->hasPermissionTo('delete typeassures');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypeAssure  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete typeassures');
    }

    /**
     * Determine whether the typeAssure can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypeAssure  $model
     * @return mixed
     */
    public function restore(User $user, TypeAssure $model)
    {
        return false;
    }

    /**
     * Determine whether the typeAssure can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypeAssure  $model
     * @return mixed
     */
    public function forceDelete(User $user, TypeAssure $model)
    {
        return false;
    }
}
