<?php

namespace App\Http\Controllers\Api;

use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PrimeContratResource;
use App\Http\Resources\PrimeContratCollection;

class PartenairePrimeContratsController extends Controller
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

        $primeContrats = $partenaire
            ->primeContrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new PrimeContratCollection($primeContrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Partenaire $partenaire)
    {
        $this->authorize('create', PrimeContrat::class);

        $validated = $request->validate([
            'Taux' => ['nullable', 'max:255', 'string'],
            'Montant' => ['required', 'numeric'],
            'PrimeNette' => ['nullable', 'numeric'],
            'Accessoires' => ['nullable', 'numeric'],
            'Taxe' => ['nullable', 'numeric'],
            'contrat_id' => ['required', 'exists:contrats,id'],
            'statut_id' => ['required', 'exists:statuts,id'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $primeContrat = $partenaire->primeContrats()->create($validated);

        return new PrimeContratResource($primeContrat);
    }
}
