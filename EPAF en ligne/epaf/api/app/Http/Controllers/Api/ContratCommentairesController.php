<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CommentaireResource;
use App\Http\Resources\CommentaireCollection;

class ContratCommentairesController extends Controller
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

        $commentaires = $contrat
            ->commentaires()
            ->search($search)
            ->latest()
            ->paginate();

        return new CommentaireCollection($commentaires);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Contrat $contrat)
    {
        $this->authorize('create', Commentaire::class);

        $validated = $request->validate([
            'comm' => ['required', 'max:255', 'string'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $commentaire = $contrat->commentaires()->create($validated);

        return new CommentaireResource($commentaire);
    }
}
