<?php

namespace App\Http\Controllers\Api;

use App\Models\Garantie;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratResource;
use App\Http\Resources\ContratCollection;

class GarantieContratsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Garantie $garantie
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Garantie $garantie)
    {
        //$this->authorize('view', $garantie);

        $search = $request->get('search', '');

        $contrats = $garantie
            ->contrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new ContratCollection($contrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Garantie $garantie
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Garantie $garantie)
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
            'statut_id' => ['required', 'exists:statuts,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
        ]);

        $contrat = $garantie->contrats()->create($validated);

        return new ContratResource($contrat);
    }
}
