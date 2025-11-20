<?php

namespace App\Http\Controllers\Api;

use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserCollection;

class PartenaireUsersController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Partenaire $partenaire)
    {
        $this->authorize('view', $partenaire);

        $search = $request->get('search', '');

        $users = $partenaire
            ->users()
            ->search($search)
            ->latest()
            ->paginate();

        return new UserCollection($users);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Partenaire $partenaire)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'max:255', 'string'],
            'username' => ['required', 'max:255', 'string'],
            'email' => ['required', 'unique:users,email', 'email'],
            'mobile' => ['required', 'max:255', 'string'],
            'etat' => ['nullable', 'max:255', 'string'],
            'password' => ['required'],
            'assure_id' => ['required', 'exists:assures,id'],
            'statut_id' => ['required', 'exists:statuts,id'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = $partenaire->users()->create($validated);

        $user->syncRoles($request->roles);

        return new UserResource($user);
    }
}
