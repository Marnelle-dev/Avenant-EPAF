<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\VoyageResource;
use App\Http\Resources\VoyageCollection;

class ContratVoyagesController extends Controller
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

        $voyages = $contrat
            ->voyages()
            ->search($search)
            ->latest()
            ->paginate();

        return new VoyageCollection($voyages);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', Voyage::class);

        $validated = $request->validate([
            'TypeVoyage' => ['required', 'max:255', 'string'],
            'LieuSejour' => ['required', 'max:255', 'string'],
            'DureeSejour' => ['required', 'max:255', 'string'],
            'NomTransporteur' => ['required', 'max:255', 'string'],
            'NomNavire' => ['required', 'max:255', 'string'],
            'TypeNavire' => ['required', 'max:255', 'string'],
            'TypeTransport' => ['required', 'max:255', 'string'],
            'LieuChargement' => ['required', 'max:255', 'string'],
            'LieuDechargement' => ['required', 'max:255', 'string'],
            'module_id' => ['required', 'exists:modules,id'],
        ]);

        $voyage = $contrat->voyages()->create($validated);

        return new VoyageResource($voyage);
    }
}
