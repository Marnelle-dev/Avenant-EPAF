<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PrimeContratResource;
use App\Http\Resources\PrimeContratCollection;

class ContratPrimeContratsController extends Controller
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

        $primeContrats = $contrat
            ->primeContrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new PrimeContratCollection($primeContrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', PrimeContrat::class);

        $validated = $request->validate([
            'Taux' => ['nullable', 'max:255', 'string'],
            'Montant' => ['required', 'numeric'],
            'Accessoires' => ['nullable', 'numeric'],
            'statut_id' => ['required', 'exists:statuts,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $primeContrat = $contrat->primeContrats()->create($validated);

        return new PrimeContratResource($primeContrat);
    }
}
