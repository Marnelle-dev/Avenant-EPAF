<?php

namespace App\Http\Controllers\Api;

use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrganisationResource;
use App\Http\Resources\OrganisationCollection;
use App\Http\Requests\OrganisationStoreRequest;
use App\Http\Requests\OrganisationUpdateRequest;

class OrganisationController extends Controller
{
    public function index(Request $request): OrganisationCollection
    {
        $this->authorize('view-any', Organisation::class);

        $search = $request->get('search', '');

        $organisations = Organisation::search($search)
            ->latest()
            ->paginate();

        return new OrganisationCollection($organisations);
    }

    public function store(
        OrganisationStoreRequest $request
    ): OrganisationResource {
        $this->authorize('create', Organisation::class);

        $validated = $request->validated();

        $organisation = Organisation::create($validated);

        return new OrganisationResource($organisation);
    }

    public function show(
        Request $request,
        Organisation $organisation
    ): OrganisationResource {
        $this->authorize('view', $organisation);

        return new OrganisationResource($organisation);
    }

    public function update(
        OrganisationUpdateRequest $request,
        Organisation $organisation
    ): OrganisationResource {
        $this->authorize('update', $organisation);

        $validated = $request->validated();

        $organisation->update($validated);

        return new OrganisationResource($organisation);
    }

    public function destroy(
        Request $request,
        Organisation $organisation
    ): Response {
        $this->authorize('delete', $organisation);

        $organisation->delete();

        return response()->noContent();
    }
}
