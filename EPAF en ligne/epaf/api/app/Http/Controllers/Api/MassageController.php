<?php

namespace App\Http\Controllers\Api;

use App\Models\Massage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\MassageResource;
use App\Http\Resources\MassageCollection;
use App\Http\Requests\MassageStoreRequest;
use App\Http\Requests\MassageUpdateRequest;

class MassageController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Massage::class);

        $search = $request->get('search', '');

        $messages = Massage::search($search)
            ->latest()
            ->paginate();

        return new MassageCollection($messages);
    }

    /**
     * @param \App\Http\Requests\MassageStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(MassageStoreRequest $request)
    {
        $this->authorize('create', Massage::class);

        $validated = $request->validated();

        $massage = Massage::create($validated);

        return new MassageResource($massage);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Massage $massage
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Massage $massage)
    {
        $this->authorize('view', $massage);

        return new MassageResource($massage);
    }

    /**
     * @param \App\Http\Requests\MassageUpdateRequest $request
     * @param \App\Models\Massage $massage
     * @return \Illuminate\Http\Response
     */
    public function update(MassageUpdateRequest $request, Massage $massage)
    {
        $this->authorize('update', $massage);

        $validated = $request->validated();

        $massage->update($validated);

        return new MassageResource($massage);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Massage $massage
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Massage $massage)
    {
        $this->authorize('delete', $massage);

        $massage->delete();

        return response()->noContent();
    }
}
