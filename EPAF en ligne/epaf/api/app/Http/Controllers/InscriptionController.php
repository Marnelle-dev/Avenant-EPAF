<?php

namespace App\Http\Controllers\Api;

use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\InscriptionResource;
use App\Http\Resources\InscriptionCollection;
use App\Http\Requests\InscriptionStoreRequest;
use App\Http\Requests\InscriptionUpdateRequest;

class InscriptionController extends Controller
{
    public function index(Request $request): InscriptionCollection
    {
        $this->authorize('view-any', Inscription::class);

        $search = $request->get('search', '');

        $inscriptions = Inscription::search($search)
            ->latest()
            ->paginate();

        return new InscriptionCollection($inscriptions);
    }

    public function store(InscriptionStoreRequest $request): InscriptionResource
    {
        $this->authorize('create', Inscription::class);

        $validated = $request->validated();

        $inscription = Inscription::create($validated);

        return new InscriptionResource($inscription);
    }

    public function show(
        Request $request,
        Inscription $inscription
    ): InscriptionResource {
        $this->authorize('view', $inscription);

        return new InscriptionResource($inscription);
    }

    public function update(
        InscriptionUpdateRequest $request,
        Inscription $inscription
    ): InscriptionResource {
        $this->authorize('update', $inscription);

        $validated = $request->validated();

        $inscription->update($validated);

        return new InscriptionResource($inscription);
    }

    public function destroy(
        Request $request,
        Inscription $inscription
    ): Response {
        $this->authorize('delete', $inscription);

        $inscription->delete();

        return response()->noContent();
    }
}
