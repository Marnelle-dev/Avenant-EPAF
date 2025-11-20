<?php

namespace App\Http\Controllers\Api;

use App\Models\Assure;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnregistrementResource;
use App\Http\Resources\EnregistrementCollection;

class AssureEnregistrementsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Assure $assure)
    {
        $this->authorize('view', $assure);

        $search = $request->get('search', '');

        $enregistrements = $assure
            ->enregistrements()
            ->search($search)
            ->latest()
            ->paginate();

        return new EnregistrementCollection($enregistrements);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Assure $assure)
    {
        $this->authorize('create', Enregistrement::class);

        $validated = $request->validate([]);

        $enregistrement = $assure->enregistrements()->create($validated);

        return new EnregistrementResource($enregistrement);
    }
}
