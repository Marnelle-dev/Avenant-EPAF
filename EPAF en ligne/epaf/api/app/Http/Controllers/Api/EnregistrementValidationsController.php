<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Enregistrement;
use App\Http\Controllers\Controller;
use App\Http\Resources\ValidationResource;
use App\Http\Resources\ValidationCollection;

class EnregistrementValidationsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Enregistrement $enregistrement
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Enregistrement $enregistrement)
    {
        $this->authorize('view', $enregistrement);

        $search = $request->get('search', '');

        $validations = $enregistrement
            ->validations()
            ->search($search)
            ->latest()
            ->paginate();

        return new ValidationCollection($validations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Enregistrement $enregistrement
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Enregistrement $enregistrement)
    {
        $this->authorize('create', Validation::class);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $validation = $enregistrement->validations()->create($validated);

        return new ValidationResource($validation);
    }
}
