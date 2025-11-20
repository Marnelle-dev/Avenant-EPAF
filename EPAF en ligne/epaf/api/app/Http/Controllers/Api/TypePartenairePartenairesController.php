<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\TypePartenaire;
use App\Http\Controllers\Controller;
use App\Http\Resources\PartenaireResource;
use App\Http\Resources\PartenaireCollection;

class TypePartenairePartenairesController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\TypePartenaire $typePartenaire
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, TypePartenaire $typePartenaire)
    {
        $this->authorize('view', $typePartenaire);

        $search = $request->get('search', '');

        $partenaires = $typePartenaire
            ->partenaires()
            ->search($search)
            ->latest()
            ->paginate();

        return new PartenaireCollection($partenaires);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\TypePartenaire $typePartenaire
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, TypePartenaire $typePartenaire)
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
            'statut_id' => ['required', 'exists:statuts,id'],
        ]);

        $partenaire = $typePartenaire->partenaires()->create($validated);

        return new PartenaireResource($partenaire);
    }
}
