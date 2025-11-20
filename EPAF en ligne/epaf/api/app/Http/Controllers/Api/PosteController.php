<?php

namespace App\Http\Controllers\Api;

use App\Models\Poste;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PosteResource;
use App\Http\Resources\PosteCollection;
use App\Http\Requests\PosteStoreRequest;
use App\Http\Requests\PosteUpdateRequest;

class PosteController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Poste::class);

        $search = $request->get('search', '');

        $postes = Poste::search($search)
            ->latest()
            ->paginate();

        return new PosteCollection($postes);
    }

    /**
     * @param \App\Http\Requests\PosteStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PosteStoreRequest $request)
    {
        $this->authorize('create', Poste::class);

        $validated = $request->validated();

        $poste = Poste::create($validated);

        return new PosteResource($poste);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Poste $poste
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Poste $poste)
    {
        $this->authorize('view', $poste);

        return new PosteResource($poste);
    }

    /**
     * @param \App\Http\Requests\PosteUpdateRequest $request
     * @param \App\Models\Poste $poste
     * @return \Illuminate\Http\Response
     */
    public function update(PosteUpdateRequest $request, Poste $poste)
    {
        $this->authorize('update', $poste);

        $validated = $request->validated();

        $poste->update($validated);

        return new PosteResource($poste);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Poste $poste
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Poste $poste)
    {
        $this->authorize('delete', $poste);

        $poste->delete();

        return response()->noContent();
    }
}
