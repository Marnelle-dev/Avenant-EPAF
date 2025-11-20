<?php

namespace App\Http\Controllers\Api;

use App\Models\Facturation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\FacturationResource;
use App\Http\Resources\FacturationCollection;
use App\Http\Requests\FacturationStoreRequest;
use App\Http\Requests\FacturationUpdateRequest;

class FacturationController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Facturation::class);

        $search = $request->get('search', '');

        $facturations = Facturation::search($search)
            ->latest()
            ->paginate();

        return new FacturationCollection($facturations);
    }

    /**
     * @param \App\Http\Requests\FacturationStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(FacturationStoreRequest $request)
    {
        $this->authorize('create', Facturation::class);

        $validated = $request->validated();

        $facturation = Facturation::create($validated);

        return new FacturationResource($facturation);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Facturation $facturation
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Facturation $facturation)
    {
        $this->authorize('view', $facturation);

        return new FacturationResource($facturation);
    }

    /**
     * @param \App\Http\Requests\FacturationUpdateRequest $request
     * @param \App\Models\Facturation $facturation
     * @return \Illuminate\Http\Response
     */
    public function update(
        FacturationUpdateRequest $request,
        Facturation $facturation
    ) {
        $this->authorize('update', $facturation);

        $validated = $request->validated();

        $facturation->update($validated);

        return new FacturationResource($facturation);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Facturation $facturation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Facturation $facturation)
    {
        $this->authorize('delete', $facturation);

        $facturation->delete();

        return response()->noContent();
    }
}
