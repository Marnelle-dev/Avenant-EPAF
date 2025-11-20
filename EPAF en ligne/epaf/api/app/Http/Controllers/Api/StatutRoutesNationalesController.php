<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoutesNationaleResource;
use App\Http\Resources\RoutesNationaleCollection;

class StatutRoutesNationalesController extends Controller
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

        $routesNationales = $statut
            ->routesNationales()
            ->search($search)
            ->latest()
            ->paginate();

        return new RoutesNationaleCollection($routesNationales);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', RoutesNationale::class);

        $validated = $request->validate([
            'CodeRoute' => ['required', 'max:255', 'string'],
            'Description' => ['required', 'max:255', 'string'],
        ]);

        $routesNationale = $statut->routesNationales()->create($validated);

        return new RoutesNationaleResource($routesNationale);
    }
}
