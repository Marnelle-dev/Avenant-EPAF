<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\StatutResource;
use App\Http\Resources\StatutCollection;
use App\Http\Requests\StatutStoreRequest;
use App\Http\Requests\StatutUpdateRequest;

class StatutController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Statut::class);

        $search = $request->get('search', '');

        $statuts = Statut::search($search)
            ->latest()
            ->paginate();

        return new StatutCollection($statuts);
    }

    /**
     * @param \App\Http\Requests\StatutStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StatutStoreRequest $request)
    {
        $this->authorize('create', Statut::class);

        $validated = $request->validated();

        $statut = Statut::create($validated);

        return new StatutResource($statut);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Statut $statut)
    {
        $this->authorize('view', $statut);

        return new StatutResource($statut);
    }

    /**
     * @param \App\Http\Requests\StatutUpdateRequest $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function update(StatutUpdateRequest $request, Statut $statut)
    {
        $this->authorize('update', $statut);

        $validated = $request->validated();

        $statut->update($validated);

        return new StatutResource($statut);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Statut $statut)
    {
        $this->authorize('delete', $statut);

        $statut->delete();

        return response()->noContent();
    }
}
