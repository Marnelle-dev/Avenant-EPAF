<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\FacturationResource;
use App\Http\Resources\FacturationCollection;

class ContratFacturationsController extends Controller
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

        $facturations = $contrat
            ->facturations()
            ->search($search)
            ->latest()
            ->paginate();

        return new FacturationCollection($facturations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', Facturation::class);

        $validated = $request->validate([
            'NumFacturation' => ['required', 'max:255', 'string'],
            'MontantTotalHT' => ['required', 'max:255', 'string'],
            'EtatFacturation' => ['required', 'max:255', 'string'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
        ]);

        $facturation = $contrat->facturations()->create($validated);

        return new FacturationResource($facturation);
    }
}
