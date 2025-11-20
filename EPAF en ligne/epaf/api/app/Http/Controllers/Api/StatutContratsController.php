<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratResource;
use App\Http\Resources\ContratCollection;

class StatutContratsController extends Controller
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

        $contrats = $statut
            ->contrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new ContratCollection($contrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', Contrat::class);

        $validated = $request->validate([
            'NumContrat' => ['required', 'max:255', 'string'],
            'NoPolice' => ['required', 'max:255', 'string'],
            'Duree' => ['required', 'max:255', 'string'],
            'DateDebut' => ['required', 'date'],
            'DateFin' => ['required', 'date'],
            'TypeContrat' => ['required', 'max:255', 'string'],
            'DateSouscription' => ['required', 'date'],
            'DateSignature' => ['required', 'date'],
            'assure_id' => ['required', 'exists:assures,id'],
            'ValeurAssurance' => ['required', 'max:255', 'string'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'garantie_id' => ['required', 'exists:garanties,id'],
        ]);

        $contrat = $statut->contrats()->create($validated);

        return new ContratResource($contrat);
    }
}
