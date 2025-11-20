<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ValidationResource;
use App\Http\Resources\ValidationCollection;

class UserValidationsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, User $user)
    {
        $this->authorize('view', $user);

        $search = $request->get('search', '');

        $validations = $user
            ->validations()
            ->search($search)
            ->latest()
            ->paginate();

        return new ValidationCollection($validations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, User $user)
    {
        $this->authorize('create', Validation::class);

        $validated = $request->validate([
            'enregistrement_id' => ['required', 'exists:enregistrements,id'],
        ]);

        $validation = $user->validations()->create($validated);

        return new ValidationResource($validation);
    }
}
