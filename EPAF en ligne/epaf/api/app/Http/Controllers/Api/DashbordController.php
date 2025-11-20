<?php

namespace App\Http\Controllers\Api;
use App\Models\Dashbord;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\DashbordResource;
use App\Http\Resources\DashbordCollection;
use App\Http\Requests\DashbordStoreRequest;
use App\Http\Requests\DashbordUpdateRequest;

class DashbordController extends Controller
{
    public function index(Request $request): DashbordCollection
    {
        $this->authorize('view-any', Dashbord::class);

        $search = $request->get('search', '');

        $dashbords = Dashbord::search($search)
            ->latest()
            ->paginate();

        return new DashbordCollection($dashbords);
    }

    public function store(DashbordStoreRequest $request): DashbordResource
    {
        $this->authorize('create', Dashbord::class);

        $validated = $request->validated();

        $dashbord = Dashbord::create($validated);

        return new DashbordResource($dashbord);
    }

    public function show(Request $request, Dashbord $dashbord): DashbordResource
    {
        $this->authorize('view', $dashbord);

        return new DashbordResource($dashbord);
    }

    public function update(
        DashbordUpdateRequest $request,
        Dashbord $dashbord
    ): DashbordResource {
        $this->authorize('update', $dashbord);

        $validated = $request->validated();

        $dashbord->update($validated);

        return new DashbordResource($dashbord);
    }

    public function destroy(Request $request, Dashbord $dashbord): Response
    {
        $this->authorize('delete', $dashbord);

        $dashbord->delete();

        return response()->noContent();
    }
}
