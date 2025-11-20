<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ContratDocument;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContratDocumentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the contratDocument can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list contratdocuments');
    }

    /**
     * Determine whether the contratDocument can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratDocument  $model
     * @return mixed
     */
    public function view(User $user, ContratDocument $model)
    {
        return $user->hasPermissionTo('view contratdocuments');
    }

    /**
     * Determine whether the contratDocument can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create contratdocuments');
    }

    /**
     * Determine whether the contratDocument can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratDocument  $model
     * @return mixed
     */
    public function update(User $user, ContratDocument $model)
    {
        return $user->hasPermissionTo('update contratdocuments');
    }

    /**
     * Determine whether the contratDocument can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratDocument  $model
     * @return mixed
     */
    public function delete(User $user, ContratDocument $model)
    {
        return $user->hasPermissionTo('delete contratdocuments');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratDocument  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete contratdocuments');
    }

    /**
     * Determine whether the contratDocument can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratDocument  $model
     * @return mixed
     */
    public function restore(User $user, ContratDocument $model)
    {
        return false;
    }

    /**
     * Determine whether the contratDocument can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ContratDocument  $model
     * @return mixed
     */
    public function forceDelete(User $user, ContratDocument $model)
    {
        return false;
    }
}
