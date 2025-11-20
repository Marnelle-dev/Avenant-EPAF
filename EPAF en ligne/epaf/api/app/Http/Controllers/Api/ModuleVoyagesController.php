<?php

namespace App\Http\Controllers\Api;

use App\Models\Module;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\VoyageResource;
use App\Http\Resources\VoyageCollection;

class ModuleVoyagesController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Module $module
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Module $module)
    {
        $this->authorize('view', $module);

        $search = $request->get('search', '');

        $voyages = $module
            ->voyages()
            ->search($search)
            ->latest()
            ->paginate();

        return new VoyageCollection($voyages);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Module $module
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Module $module)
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
            'contrat_id' => ['required', 'exists:contrats,id'],
        ]);

        $voyage = $module->voyages()->create($validated);

        return new VoyageResource($voyage);
    }
}
