<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\AssureResource;
use App\Http\Resources\AssureCollection;

class StatutAssuresController extends Controller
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

        $assures = $statut
            ->assures()
            ->search($search)
            ->latest()
            ->paginate();

        return new AssureCollection($assures);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', Assure::class);

        $validated = $request->validate([
            'AssureNom' => ['required', 'max:255', 'string'],
            'AssureRaisonSocial' => ['nullable', 'max:255', 'string'],
            'AssureRCCM' => ['nullable', 'max:255', 'string'],
            'AssureNIU' => ['required', 'max:255', 'string'],
            'AssureActivite' => ['nullable', 'max:255', 'string'],
            'AssureAdresse' => ['required', 'max:255', 'string'],
            'AssureBP' => ['nullable', 'max:255', 'string'],
            'AssureVille' => ['required', 'max:255', 'string'],
            'AssurePays' => ['required', 'max:255', 'string'],
            'type_assure_id' => ['required', 'exists:type_assures,id'],
            'departement_id' => ['required', 'exists:departements,id'],
        ]);

        $assure = $statut->assures()->create($validated);

        return new AssureResource($assure);
    }
}
