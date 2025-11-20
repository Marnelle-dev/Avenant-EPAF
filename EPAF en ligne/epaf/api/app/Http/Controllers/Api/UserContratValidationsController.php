<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratValidationResource;
use App\Http\Resources\ContratValidationCollection;

class UserContratValidationsController extends Controller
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

        $contratValidations = $user
            ->contratValidations()
            ->search($search)
            ->latest()
            ->paginate();

        return new ContratValidationCollection($contratValidations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, User $user)
    {
        $this->authorize('create', ContratValidation::class);

        $validated = $request->validate([
            'contrat_id' => ['required', 'exists:contrats,id'],
        ]);

        $contratValidation = $user->contratValidations()->create($validated);

        return new ContratValidationResource($contratValidation);
    }
}
