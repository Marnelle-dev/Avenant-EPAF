<?php

namespace App\Http\Controllers\Api;

use App\Models\TypeAssure;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\TypeAssureResource;
use App\Http\Resources\TypeAssureCollection;
use App\Http\Requests\TypeAssureStoreRequest;
use App\Http\Requests\TypeAssureUpdateRequest;

class TypeAssureController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //$this->authorize('view-any', TypeAssure::class);

        $search = $request->get('search', '');

        $typeAssures = TypeAssure::search($search)
            ->latest()
            ->paginate();

        return new TypeAssureCollection($typeAssures);
    }

    /**
     * @param \App\Http\Requests\TypeAssureStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(TypeAssureStoreRequest $request)
    {
        $this->authorize('create', TypeAssure::class);

        $validated = $request->validated();

        $typeAssure = TypeAssure::create($validated);

        return new TypeAssureResource($typeAssure);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\TypeAssure $typeAssure
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, TypeAssure $typeAssure)
    {
        $this->authorize('view', $typeAssure);

        return new TypeAssureResource($typeAssure);
    }

    /**
     * @param \App\Http\Requests\TypeAssureUpdateRequest $request
     * @param \App\Models\TypeAssure $typeAssure
     * @return \Illuminate\Http\Response
     */
    public function update(
        TypeAssureUpdateRequest $request,
        TypeAssure $typeAssure
    ) {
        $this->authorize('update', $typeAssure);

        $validated = $request->validated();

        $typeAssure->update($validated);

        return new TypeAssureResource($typeAssure);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\TypeAssure $typeAssure
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, TypeAssure $typeAssure)
    {
        $this->authorize('delete', $typeAssure);

        $typeAssure->delete();

        return response()->noContent();
    }
}
