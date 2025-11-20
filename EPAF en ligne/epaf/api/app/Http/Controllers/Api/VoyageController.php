<?php

namespace App\Http\Controllers\Api;

use App\Models\Voyage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\VoyageResource;
use App\Http\Resources\VoyageCollection;
use App\Http\Requests\VoyageStoreRequest;
use App\Http\Requests\VoyageUpdateRequest;

class VoyageController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Voyage::class);

        $search = $request->get('search', '');

        $voyages = Voyage::search($search)
            ->latest()
            ->paginate();

        return new VoyageCollection($voyages);
    }

    /**
     * @param \App\Http\Requests\VoyageStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(VoyageStoreRequest $request)
    {
        $this->authorize('create', Voyage::class);

        $validated = $request->validated();

        $voyage = Voyage::create($validated);

        return new VoyageResource($voyage);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Voyage $voyage
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Voyage $voyage)
    {
        $this->authorize('view', $voyage);

        return new VoyageResource($voyage);
    }

    /**
     * @param \App\Http\Requests\VoyageUpdateRequest $request
     * @param \App\Models\Voyage $voyage
     * @return \Illuminate\Http\Response
     */
    public function update(VoyageUpdateRequest $request, $id)
    {

        $voyage = Voyage::where('contrat_id', $id)->update([
            "LieuSejour"        => $request->LieuSejour,
            "DureeSejour"       => $request->DureeSejour,
            "NomTransporteur"   => $request->NomTransporteur,
            "NomNavire"         => $request->NomNavire,
            "TypeNavire"        => $request->TypeNavire,
            "Paysdepart"        => $request->Paysdepart,
            "LieuChargement"    => $request->LieuChargement,
            "LieuDechargement"  => $request->LieuDechargement,
            "module_id"         => $request->module_id,
            "contrat_id"        => $request->contrat_id,
        ]);
    
        return response()->json($voyage);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Voyage $voyage
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Voyage $voyage)
    {
        $this->authorize('delete', $voyage);

        $voyage->delete();

        return response()->noContent();
    }
}
