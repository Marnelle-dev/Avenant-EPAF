<?php

namespace App\Http\Controllers\Api;

use App\Models\Garantie;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\GarantieResource;
use App\Http\Resources\GarantieCollection;
use App\Http\Requests\GarantieStoreRequest;
use App\Http\Requests\GarantieUpdateRequest;

class GarantieController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Garantie::class);

        $search = $request->get('search', '');

        $garanties = Garantie::search($search)
            ->where('Actif', 1)
            ->latest()
            ->paginate();

        return new GarantieCollection($garanties);
    }

    /**
     * @param \App\Http\Requests\GarantieStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(GarantieStoreRequest $request)
    {
        $this->authorize('create', Garantie::class);

        $validated = $request->validated();

        $garantie = Garantie::create($validated);

        return new GarantieResource($garantie);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Garantie $garantie
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Garantie $garantie)
    {
        $this->authorize('view', $garantie);

        return new GarantieResource($garantie);
    }

    /**
     * @param \App\Http\Requests\GarantieUpdateRequest $request
     * @param \App\Models\Garantie $garantie
     * @return \Illuminate\Http\Response
     */
    public function update(GarantieUpdateRequest $request, Garantie $garantie)
    {
        $this->authorize('update', $garantie);

        $validated = $request->validated();

        $garantie->update($validated);

        return new GarantieResource($garantie);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Garantie $garantie
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Garantie $garantie)
    {
        $this->authorize('delete', $garantie);

        $garantie->delete();

        return response()->noContent();
    }
}
