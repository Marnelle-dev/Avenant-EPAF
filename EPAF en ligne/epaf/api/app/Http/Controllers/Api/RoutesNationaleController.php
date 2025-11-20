<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\RoutesNationale;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoutesNationaleResource;
use App\Http\Resources\RoutesNationaleCollection;
use App\Http\Requests\RoutesNationaleStoreRequest;
use App\Http\Requests\RoutesNationaleUpdateRequest;

class RoutesNationaleController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
      //  $this->authorize('view-any', RoutesNationale::class);

        $search = $request->get('search', '');

        $routesNationales = RoutesNationale::search($search)
            ->latest()
            ->paginate();

        return new RoutesNationaleCollection($routesNationales);
    }

    /**
     * @param \App\Http\Requests\RoutesNationaleStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(RoutesNationaleStoreRequest $request)
    {
        $this->authorize('create', RoutesNationale::class);

        $validated = $request->validated();

        $routesNationale = RoutesNationale::create($validated);

        return new RoutesNationaleResource($routesNationale);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\RoutesNationale $routesNationale
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, RoutesNationale $routesNationale)
    {
        $this->authorize('view', $routesNationale);

        return new RoutesNationaleResource($routesNationale);
    }

    /**
     * @param \App\Http\Requests\RoutesNationaleUpdateRequest $request
     * @param \App\Models\RoutesNationale $routesNationale
     * @return \Illuminate\Http\Response
     */
    public function update(
        RoutesNationaleUpdateRequest $request,
        RoutesNationale $routesNationale
    ) {
        $this->authorize('update', $routesNationale);

        $validated = $request->validated();

        $routesNationale->update($validated);

        return new RoutesNationaleResource($routesNationale);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\RoutesNationale $routesNationale
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, RoutesNationale $routesNationale)
    {
        $this->authorize('delete', $routesNationale);

        $routesNationale->delete();

        return response()->noContent();
    }
}
