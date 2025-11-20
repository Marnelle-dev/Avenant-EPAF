<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\ContratDocument;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContratDocumentResource;
use App\Http\Resources\ContratDocumentCollection;
use App\Http\Requests\ContratDocumentStoreRequest;
use App\Http\Requests\ContratDocumentUpdateRequest;

class ContratDocumentController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', ContratDocument::class);

        $search = $request->get('search', '');

        $contratDocuments = ContratDocument::search($search)
            ->latest()
            ->paginate();

        return new ContratDocumentCollection($contratDocuments);
    }

    /**
     * @param \App\Http\Requests\ContratDocumentStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(ContratDocumentStoreRequest $request)
    {
        //dd($request);
        //$this->authorize('create', ContratDocument::class);
           
    $file = $request->file('document');

        if($file) {
        $originalFileName = $file->getClientOriginalName();
        // Obtenez le nom de fichier sans extension
        $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
        // Remplacez les espaces par un tiret (-)
        $fileNameWithoutSpaces = str_replace(' ', '-', $fileNameWithoutExtension);
        // Générez un nom de fichier unique en ajoutant un timestamp au nom de fichier sans extension
        $fileName = $fileNameWithoutSpaces . '_' . time() . '.' . $file->extension();
        $documentPath = $file->storeAs('factures', $fileName, 'public');

        // Mettez à jour le ContratDocument associé au contrat_id
            $contratDocument = ContratDocument::where('contrat_id', $request->contrat_id)->update([
            'NomDocument' => $fileNameWithoutSpaces,
            'DocumentPath' => $documentPath,
            ]);
         }
        

        return response()->json($contratDocument);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\ContratDocument $contratDocument
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, ContratDocument $contratDocument)
    {
        $this->authorize('view', $contratDocument);

        return new ContratDocumentResource($contratDocument);
    }

    /**
     * @param \App\Http\Requests\ContratDocumentUpdateRequest $request
     * @param \App\Models\ContratDocument $contratDocument
     * @return \Illuminate\Http\Response
     */
    public function update(
        ContratDocumentUpdateRequest $request,
        ContratDocument $contratDocument
    ) {
        $this->authorize('update', $contratDocument);

        $validated = $request->validated();

        $contratDocument->update($validated);

        return new ContratDocumentResource($contratDocument);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\ContratDocument $contratDocument
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, ContratDocument $contratDocument)
    {
        $this->authorize('delete', $contratDocument);

        $contratDocument->delete();

        return response()->noContent();
    }
}
