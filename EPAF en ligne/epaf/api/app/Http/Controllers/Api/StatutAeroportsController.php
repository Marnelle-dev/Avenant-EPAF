<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\AeroportResource;
use App\Http\Resources\AeroportCollection;

class StatutAeroportsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Statut $statut)
    {
        $this->authorize('view', $statut);

        $search = $request->get('search', '');

        $aeroports = $statut
            ->aeroports()
            ->search($search)
            ->latest()
            ->paginate();

        return new AeroportCollection($aeroports);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', Aeroport::class);

        $validated = $request->validate([
            'CodeAeroport' => ['required', 'max:255', 'string'],
            'Pays' => ['required', 'max:255', 'string'],
        ]);

        $aeroport = $statut->aeroports()->create($validated);

        return new AeroportResource($aeroport);
    }
}
