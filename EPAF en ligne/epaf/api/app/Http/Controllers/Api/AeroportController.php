<?php

namespace App\Http\Controllers\Api;

use App\Models\Aeroport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\AeroportResource;
use App\Http\Resources\AeroportCollection;
use App\Http\Requests\AeroportStoreRequest;
use App\Http\Requests\AeroportUpdateRequest;

class AeroportController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Aeroport::class);

       // $search = $request->get('search', '');

        $aeroports = Aeroport::paginate(8999);

        return new AeroportCollection($aeroports);
    }

    /**
     * @param \App\Http\Requests\AeroportStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(AeroportStoreRequest $request)
    {
        $this->authorize('create', Aeroport::class);

        $validated = $request->validated();

        $aeroport = Aeroport::create($validated);

        return new AeroportResource($aeroport);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Aeroport $aeroport
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Aeroport $aeroport)
    {
        $this->authorize('view', $aeroport);

        return new AeroportResource($aeroport);
    }

    /**
     * @param \App\Http\Requests\AeroportUpdateRequest $request
     * @param \App\Models\Aeroport $aeroport
     * @return \Illuminate\Http\Response
     */
    public function update(AeroportUpdateRequest $request, Aeroport $aeroport)
    {
       // $this->authorize('update', $aeroport);

        $validated = $request->validated();

        $aeroport->update($validated);

        return new AeroportResource($aeroport);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Aeroport $aeroport
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Aeroport $aeroport)
    {
        $this->authorize('delete', $aeroport);

        $aeroport->delete();

        return response()->noContent();
    }
}
