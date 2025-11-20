<?php

namespace App\Http\Controllers\Api;

use App\Models\Adminguot;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\AdminguotResource;
use App\Http\Resources\AdminguotCollection;
use App\Http\Requests\AdminguotStoreRequest;
use App\Http\Requests\AdminguotUpdateRequest;

class AdminguotController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Adminguot::class);

        $search = $request->get('search', '');

        $adminguots = Adminguot::search($search)
            ->latest()
            ->paginate();

        return new AdminguotCollection($adminguots);
    }

    /**
     * @param \App\Http\Requests\AdminguotStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdminguotStoreRequest $request)
    {
        $this->authorize('create', Adminguot::class);

        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);

        $adminguot = Adminguot::create($validated);

        return new AdminguotResource($adminguot);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Adminguot $adminguot
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Adminguot $adminguot)
    {
        $this->authorize('view', $adminguot);

        return new AdminguotResource($adminguot);
    }

    /**
     * @param \App\Http\Requests\AdminguotUpdateRequest $request
     * @param \App\Models\Adminguot $adminguot
     * @return \Illuminate\Http\Response
     */
    public function update(
        AdminguotUpdateRequest $request,
        Adminguot $adminguot
    ) {
        $this->authorize('update', $adminguot);

        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $adminguot->update($validated);

        return new AdminguotResource($adminguot);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Adminguot $adminguot
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Adminguot $adminguot)
    {
        $this->authorize('delete', $adminguot);

        $adminguot->delete();

        return response()->noContent();
    }
}
