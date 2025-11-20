<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratValidationResource;
use App\Http\Resources\ContratValidationCollection;

class ContratContratValidationsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Contrat $contrat)
    {
        $this->authorize('view', $contrat);

        $search = $request->get('search', '');

        $contratValidations = $contrat
            ->contratValidations()
            ->search($search)
            ->latest()
            ->paginate();

        return new ContratValidationCollection($contratValidations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', ContratValidation::class);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $contratValidation = $contrat->contratValidations()->create($validated);

        return new ContratValidationResource($contratValidation);
    }
}
