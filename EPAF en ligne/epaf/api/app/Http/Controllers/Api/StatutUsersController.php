<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserCollection;

class StatutUsersController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Statut $statut)
    {
        $this->authorize('view', $statut);

        $search = $request->get('search', '');

        $users = $statut
            ->users()
            ->search($search)
            ->latest()
            ->paginate();

        return new UserCollection($users);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'max:255', 'string'],
            'username' => ['required', 'max:255', 'string'],
            'email' => ['required', 'unique:users,email', 'email'],
            'mobile' => ['required', 'max:255', 'string'],
            'etat' => ['nullable', 'max:255', 'string'],
            'password' => ['required'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'assure_id' => ['required', 'exists:assures,id'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = $statut->users()->create($validated);

        $user->syncRoles($request->roles);

        return new UserResource($user);
    }
}
