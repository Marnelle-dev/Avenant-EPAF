<?php

namespace App\Http\Controllers\Api;

use App\Models\Assure;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratResource;
use App\Http\Resources\ContratCollection;

class AssureContratsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Assure $assure)
    {
        $this->authorize('view', $assure);

        $search = $request->get('search', '');

        $contrats = $assure
            ->contrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new ContratCollection($contrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Assure $assure)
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
            'ValeurAssurance' => ['required', 'max:255', 'string'],
            'statut_id' => ['required', 'exists:statuts,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'garantie_id' => ['required', 'exists:garanties,id'],
        ]);

        $contrat = $assure->contrats()->create($validated);

        return new ContratResource($contrat);
    }
}
