<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Marchandise;
use Illuminate\Auth\Access\HandlesAuthorization;

class MarchandisePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the marchandise can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list marchandises');
    }

    /**
     * Determine whether the marchandise can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Marchandise  $model
     * @return mixed
     */
    public function view(User $user, Marchandise $model)
    {
        return $user->hasPermissionTo('view marchandises');
    }

    /**
     * Determine whether the marchandise can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create marchandises');
    }

    /**
     * Determine whether the marchandise can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Marchandise  $model
     * @return mixed
     */
    public function update(User $user, Marchandise $model)
    {
        return $user->hasPermissionTo('update marchandises');
    }

    /**
     * Determine whether the marchandise can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Marchandise  $model
     * @return mixed
     */
    public function delete(User $user, Marchandise $model)
    {
        return $user->hasPermissionTo('delete marchandises');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Marchandise  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete marchandises');
    }

    /**
     * Determine whether the marchandise can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Marchandise  $model
     * @return mixed
     */
    public function restore(User $user, Marchandise $model)
    {
        return false;
    }

    /**
     * Determine whether the marchandise can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Marchandise  $model
     * @return mixed
     */
    public function forceDelete(User $user, Marchandise $model)
    {
        return false;
    }
}
