<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PartenaireResource;
use App\Http\Resources\PartenaireCollection;

class StatutPartenairesController extends Controller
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

        $partenaires = $statut
            ->partenaires()
            ->search($search)
            ->latest()
            ->paginate();

        return new PartenaireCollection($partenaires);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', Partenaire::class);

        $validated = $request->validate([
            'CodePartenaire' => ['required', 'max:255', 'string'],
            'NomPartenaire' => ['required', 'max:255', 'string'],
            'Telephone' => ['required', 'max:255', 'string'],
            'Mobile' => ['required', 'max:255', 'string'],
            'Email' => ['required', 'email'],
            'Etat' => ['required', 'numeric'],
            'LogoName' => ['required', 'max:255', 'string'],
            'LogoPath' => ['required', 'max:255', 'string'],
            'type_partenaire_id' => ['required', 'exists:type_partenaires,id'],
        ]);

        $partenaire = $statut->partenaires()->create($validated);

        return new PartenaireResource($partenaire);
    }
}
