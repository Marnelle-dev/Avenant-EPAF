<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\PositionsTarifaire;
use App\Http\Controllers\Controller;
use App\Http\Resources\PositionsTarifaireResource;
use App\Http\Resources\PositionsTarifaireCollection;
use App\Http\Requests\PositionsTarifaireStoreRequest;
use App\Http\Requests\PositionsTarifaireUpdateRequest;

class PositionsTarifaireController extends Controller
{
    public function index(Request $request): PositionsTarifaireCollection
    {
       // $this->authorize('view-any', PositionsTarifaire::class);

        $search = $request->get('search', '');

        $positionsTarifaires = PositionsTarifaire::search($search)
            ->latest()
            ->paginate();

        return new PositionsTarifaireCollection($positionsTarifaires);
    }

    public function store(
        PositionsTarifaireStoreRequest $request
    ): PositionsTarifaireResource {
        $this->authorize('create', PositionsTarifaire::class);

        $validated = $request->validated();

        $positionsTarifaire = PositionsTarifaire::create($validated);

        return new PositionsTarifaireResource($positionsTarifaire);
    }

    public function show(
        Request $request,
        PositionsTarifaire $positionsTarifaire
    ): PositionsTarifaireResource {
        $this->authorize('view', $positionsTarifaire);

        return new PositionsTarifaireResource($positionsTarifaire);
    }

    public function update(
        PositionsTarifaireUpdateRequest $request,
        PositionsTarifaire $positionsTarifaire
    ): PositionsTarifaireResource {
        $this->authorize('update', $positionsTarifaire);

        $validated = $request->validated();

        $positionsTarifaire->update($validated);

        return new PositionsTarifaireResource($positionsTarifaire);
    }

    public function destroy(
        Request $request,
        PositionsTarifaire $positionsTarifaire
    ): Response {
        $this->authorize('delete', $positionsTarifaire);

        $positionsTarifaire->delete();

        return response()->noContent();
    }
}
