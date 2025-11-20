<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TypePartenaire;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypePartenairePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the typePartenaire can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list typepartenaires');
    }

    /**
     * Determine whether the typePartenaire can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypePartenaire  $model
     * @return mixed
     */
    public function view(User $user, TypePartenaire $model)
    {
        return $user->hasPermissionTo('view typepartenaires');
    }

    /**
     * Determine whether the typePartenaire can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create typepartenaires');
    }

    /**
     * Determine whether the typePartenaire can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypePartenaire  $model
     * @return mixed
     */
    public function update(User $user, TypePartenaire $model)
    {
        return $user->hasPermissionTo('update typepartenaires');
    }

    /**
     * Determine whether the typePartenaire can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypePartenaire  $model
     * @return mixed
     */
    public function delete(User $user, TypePartenaire $model)
    {
        return $user->hasPermissionTo('delete typepartenaires');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypePartenaire  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete typepartenaires');
    }

    /**
     * Determine whether the typePartenaire can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypePartenaire  $model
     * @return mixed
     */
    public function restore(User $user, TypePartenaire $model)
    {
        return false;
    }

    /**
     * Determine whether the typePartenaire can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\TypePartenaire  $model
     * @return mixed
     */
    public function forceDelete(User $user, TypePartenaire $model)
    {
        return false;
    }
}
