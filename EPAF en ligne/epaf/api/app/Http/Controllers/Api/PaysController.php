<?php

namespace App\Http\Controllers\Api;

use App\Models\Pays;
use App\Models\Port;
use App\Models\Fleuve;
use App\Models\Aeroport;
use Illuminate\Http\Request;
use App\Models\RoutesNationale;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaysResource;
use App\Http\Resources\PaysCollection;
use App\Http\Requests\PaysStoreRequest;
use App\Http\Requests\PaysUpdateRequest;
use App\Models\Corridor;

class PaysController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Pays::class);
        $allPays = Pays::paginate(1800);

        return new PaysCollection($allPays);
    }

    public function getPorts(Request $request)
    {
        $ports = Port::where('Pays', $request->Paysdepart)->get();
        return new PaysCollection($ports);
    }

    public function getAeroports(Request $request)
    {
        $aeroports = Aeroport::where('Pays', $request->Paysdepart)->get();
        return new PaysCollection($aeroports);
    }

    public function getFleuves(Request $request)
    {
        $fleuves = Fleuve::where('Pays', $request->Paysdepart)->get();
        return new PaysCollection($fleuves);
    }

     public function getCorridors(Request $request)
    {
        $mesroutes = Corridor::where('Pays', $request->Paysdepart)->get();
        return new PaysCollection($mesroutes);
    }


    /**
     * @param \App\Http\Requests\PaysStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PaysStoreRequest $request)
    {
        $this->authorize('create', Pays::class);

        $validated = $request->validated();

        $pays = Pays::create($validated);

        return new PaysResource($pays);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Pays $pays
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Pays $pays)
    {
        $this->authorize('view', $pays);

        return new PaysResource($pays);
    }

    /**
     * @param \App\Http\Requests\PaysUpdateRequest $request
     * @param \App\Models\Pays $pays
     * @return \Illuminate\Http\Response
     */
    public function update(PaysUpdateRequest $request, Pays $pays)
    {
        $this->authorize('update', $pays);

        $validated = $request->validated();

        $pays->update($validated);

        return new PaysResource($pays);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Pays $pays
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Pays $pays)
    {
        $this->authorize('delete', $pays);

        $pays->delete();

        return response()->noContent();
    }
}
