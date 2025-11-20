<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratDocumentResource;
use App\Http\Resources\ContratDocumentCollection;

class ContratContratDocumentsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Contrat $contrat)
    {
        $this->authorize('view', $contrat);

        $search = $request->get('search', '');

        $contratDocuments = $contrat
            ->contratDocuments()
            ->search($search)
            ->latest()
            ->paginate();

        return new ContratDocumentCollection($contratDocuments);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', ContratDocument::class);

        $validated = $request->validate([
            'NomDocument' => ['required', 'max:255', 'string'],
            'DocumentPath' => ['required', 'max:255', 'string'],
        ]);

        $contratDocument = $contrat->contratDocuments()->create($validated);

        return new ContratDocumentResource($contratDocument);
    }
}
