<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\TypePartenaire;
use App\Http\Controllers\Controller;
use App\Http\Resources\TypePartenaireResource;
use App\Http\Resources\TypePartenaireCollection;
use App\Http\Requests\TypePartenaireStoreRequest;
use App\Http\Requests\TypePartenaireUpdateRequest;

class TypePartenaireController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       //$this->authorize('view-any', TypePartenaire::class);

        $search = $request->get('search', '');

        $typePartenaires = TypePartenaire::search($search)
            ->latest()
            ->paginate();

        return new TypePartenaireCollection($typePartenaires);
    }

    /**
     * @param \App\Http\Requests\TypePartenaireStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(TypePartenaireStoreRequest $request)
    {
        $this->authorize('create', TypePartenaire::class);

        $validated = $request->validated();

        $typePartenaire = TypePartenaire::create($validated);

        return new TypePartenaireResource($typePartenaire);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\TypePartenaire $typePartenaire
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, TypePartenaire $typePartenaire)
    {
        $this->authorize('view', $typePartenaire);

        return new TypePartenaireResource($typePartenaire);
    }

    /**
     * @param \App\Http\Requests\TypePartenaireUpdateRequest $request
     * @param \App\Models\TypePartenaire $typePartenaire
     * @return \Illuminate\Http\Response
     */
    public function update(
        TypePartenaireUpdateRequest $request,
        TypePartenaire $typePartenaire
    ) {
        $this->authorize('update', $typePartenaire);

        $validated = $request->validated();

        $typePartenaire->update($validated);

        return new TypePartenaireResource($typePartenaire);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\TypePartenaire $typePartenaire
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, TypePartenaire $typePartenaire)
    {
        $this->authorize('delete', $typePartenaire);

        $typePartenaire->delete();

        return response()->noContent();
    }
}
