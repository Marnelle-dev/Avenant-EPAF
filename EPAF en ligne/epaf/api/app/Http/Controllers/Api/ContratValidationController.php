<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\ContratValidation;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratValidationResource;
use App\Http\Resources\ContratValidationCollection;
use App\Http\Requests\ContratValidationStoreRequest;
use App\Http\Requests\ContratValidationUpdateRequest;

class ContratValidationController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', ContratValidation::class);

        $search = $request->get('search', '');

        $contratValidations = ContratValidation::search($search)
            ->latest()
            ->paginate();

        return new ContratValidationCollection($contratValidations);
    }

    /**
     * @param \App\Http\Requests\ContratValidationStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(ContratValidationStoreRequest $request)
    {
        $this->authorize('create', ContratValidation::class);

        $validated = $request->validated();

        $contratValidation = ContratValidation::create($validated);

        return new ContratValidationResource($contratValidation);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\ContratValidation $contratValidation
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, ContratValidation $contratValidation)
    {
        $this->authorize('view', $contratValidation);

        return new ContratValidationResource($contratValidation);
    }

    /**
     * @param \App\Http\Requests\ContratValidationUpdateRequest $request
     * @param \App\Models\ContratValidation $contratValidation
     * @return \Illuminate\Http\Response
     */
    public function update(
        ContratValidationUpdateRequest $request,
        ContratValidation $contratValidation
    ) {
        $this->authorize('update', $contratValidation);

        $validated = $request->validated();

        $contratValidation->update($validated);

        return new ContratValidationResource($contratValidation);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\ContratValidation $contratValidation
     * @return \Illuminate\Http\Response
     */
    public function destroy(
        Request $request,
        ContratValidation $contratValidation
    ) {
        $this->authorize('delete', $contratValidation);

        $contratValidation->delete();

        return response()->noContent();
    }
}
