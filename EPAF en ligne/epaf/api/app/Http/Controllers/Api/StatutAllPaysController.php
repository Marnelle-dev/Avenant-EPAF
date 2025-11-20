<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Resources\PaysResource;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaysCollection;

class StatutAllPaysController extends Controller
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

        $allPays = $statut
            ->allPays()
            ->search($search)
            ->latest()
            ->paginate();

        return new PaysCollection($allPays);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', Pays::class);

        $validated = $request->validate([
            'NomPays' => ['required', 'max:255', 'string'],
        ]);

        $pays = $statut->allPays()->create($validated);

        return new PaysResource($pays);
    }
}
