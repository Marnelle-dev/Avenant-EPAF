<?php

namespace App\Http\Controllers\Api;

use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\FacturationResource;
use App\Http\Resources\FacturationCollection;

class PartenaireFacturationsController extends Controller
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

        $facturations = $partenaire
            ->facturations()
            ->search($search)
            ->latest()
            ->paginate();

        return new FacturationCollection($facturations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Partenaire $partenaire)
    {
        $this->authorize('create', Facturation::class);

        $validated = $request->validate([
            'NumFacturation' => ['required', 'max:255', 'string'],
            'MontantTotalHT' => ['required', 'max:255', 'string'],
            'EtatFacturation' => ['required', 'max:255', 'string'],
            'contrat_id' => ['required', 'exists:contrats,id'],
        ]);

        $facturation = $partenaire->facturations()->create($validated);

        return new FacturationResource($facturation);
    }
}
