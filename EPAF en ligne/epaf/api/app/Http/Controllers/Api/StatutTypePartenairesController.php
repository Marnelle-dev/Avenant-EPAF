<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\TypePartenaireResource;
use App\Http\Resources\TypePartenaireCollection;

class StatutTypePartenairesController extends Controller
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

        $typePartenaires = $statut
            ->typePartenaires()
            ->search($search)
            ->latest()
            ->paginate();

        return new TypePartenaireCollection($typePartenaires);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', TypePartenaire::class);

        $validated = $request->validate([
            'Description' => ['required', 'max:255', 'string'],
        ]);

        $typePartenaire = $statut->typePartenaires()->create($validated);

        return new TypePartenaireResource($typePartenaire);
    }
}
