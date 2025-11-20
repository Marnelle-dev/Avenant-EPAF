<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Enregistrement;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnregistrementResource;
use App\Http\Resources\EnregistrementCollection;
use App\Http\Requests\EnregistrementStoreRequest;
use App\Http\Requests\EnregistrementUpdateRequest;

class EnregistrementController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Enregistrement::class);

        $search = $request->get('search', '');

        $enregistrements = Enregistrement::search($search)
            ->latest()
            ->paginate();

        return new EnregistrementCollection($enregistrements);
    }

    /**
     * @param \App\Http\Requests\EnregistrementStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrementStoreRequest $request)
    {
        $this->authorize('create', Enregistrement::class);

        $validated = $request->validated();

        $enregistrement = Enregistrement::create($validated);

        return new EnregistrementResource($enregistrement);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Enregistrement $enregistrement
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Enregistrement $enregistrement)
    {
        $this->authorize('view', $enregistrement);

        return new EnregistrementResource($enregistrement);
    }

    /**
     * @param \App\Http\Requests\EnregistrementUpdateRequest $request
     * @param \App\Models\Enregistrement $enregistrement
     * @return \Illuminate\Http\Response
     */
    public function update(
        EnregistrementUpdateRequest $request,
        Enregistrement $enregistrement
    ) {
        $this->authorize('update', $enregistrement);

        $validated = $request->validated();

        $enregistrement->update($validated);

        return new EnregistrementResource($enregistrement);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Enregistrement $enregistrement
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Enregistrement $enregistrement)
    {
        $this->authorize('delete', $enregistrement);

        $enregistrement->delete();

        return response()->noContent();
    }
}
