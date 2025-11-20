<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\MarchandiseResource;
use App\Http\Resources\MarchandiseCollection;

class ContratMarchandisesController extends Controller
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

        $marchandises = $contrat
            ->marchandises()
            ->search($search)
            ->latest()
            ->paginate();

        return new MarchandiseCollection($marchandises);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', Marchandise::class);

        $validated = $request->validate([
            'Designation' => ['required', 'max:255', 'string'],
            'Nature' => ['required', 'max:255', 'string'],
            'Specifictes' => ['required', 'max:255', 'string'],
            'Conditionnement' => ['required', 'max:255', 'string'],
            'DescriptionConditionnement' => ['required', 'max:255', 'string'],
            'Valeur' => ['required', 'numeric'],
            'poids' => ['required', 'max:255', 'string'],
            'NumeroBL' => ['required', 'max:255', 'string'],
            'Marque' => ['required', 'max:255', 'string'],
        ]);

        $marchandise = $contrat->marchandises()->create($validated);

        return new MarchandiseResource($marchandise);
    }
}
