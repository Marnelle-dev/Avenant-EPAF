<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Poste;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the poste can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list postes');
    }

    /**
     * Determine whether the poste can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Poste  $model
     * @return mixed
     */
    public function view(User $user, Poste $model)
    {
        return $user->hasPermissionTo('view postes');
    }

    /**
     * Determine whether the poste can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create postes');
    }

    /**
     * Determine whether the poste can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Poste  $model
     * @return mixed
     */
    public function update(User $user, Poste $model)
    {
        return $user->hasPermissionTo('update postes');
    }

    /**
     * Determine whether the poste can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Poste  $model
     * @return mixed
     */
    public function delete(User $user, Poste $model)
    {
        return $user->hasPermissionTo('delete postes');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Poste  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete postes');
    }

    /**
     * Determine whether the poste can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Poste  $model
     * @return mixed
     */
    public function restore(User $user, Poste $model)
    {
        return false;
    }

    /**
     * Determine whether the poste can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Poste  $model
     * @return mixed
     */
    public function forceDelete(User $user, Poste $model)
    {
        return false;
    }
}
