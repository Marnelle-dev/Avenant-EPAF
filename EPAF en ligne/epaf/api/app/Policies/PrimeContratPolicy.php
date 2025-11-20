<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PrimeContrat;
use Illuminate\Auth\Access\HandlesAuthorization;

class PrimeContratPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the primeContrat can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list primecontrats');
    }

    /**
     * Determine whether the primeContrat can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PrimeContrat  $model
     * @return mixed
     */
    public function view(User $user, PrimeContrat $model)
    {
        return $user->hasPermissionTo('view primecontrats');
    }

    /**
     * Determine whether the primeContrat can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create primecontrats');
    }

    /**
     * Determine whether the primeContrat can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PrimeContrat  $model
     * @return mixed
     */
    public function update(User $user, PrimeContrat $model)
    {
        return $user->hasPermissionTo('update primecontrats');
    }

    /**
     * Determine whether the primeContrat can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PrimeContrat  $model
     * @return mixed
     */
    public function delete(User $user, PrimeContrat $model)
    {
        return $user->hasPermissionTo('delete primecontrats');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PrimeContrat  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete primecontrats');
    }

    /**
     * Determine whether the primeContrat can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PrimeContrat  $model
     * @return mixed
     */
    public function restore(User $user, PrimeContrat $model)
    {
        return false;
    }

    /**
     * Determine whether the primeContrat can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PrimeContrat  $model
     * @return mixed
     */
    public function forceDelete(User $user, PrimeContrat $model)
    {
        return false;
    }
}
