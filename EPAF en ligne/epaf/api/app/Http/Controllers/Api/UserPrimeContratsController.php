<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PrimeContratResource;
use App\Http\Resources\PrimeContratCollection;

class UserPrimeContratsController extends Controller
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

        $primeContrats = $user
            ->primeContrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new PrimeContratCollection($primeContrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, User $user)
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
            'partenaire_id' => ['required', 'exists:partenaires,id'],
        ]);

        $primeContrat = $user->primeContrats()->create($validated);

        return new PrimeContratResource($primeContrat);
    }
}
