<?php

namespace App\Http\Controllers\Api;

use App\Models\Port;
use Illuminate\Http\Request;
use App\Http\Resources\PortResource;
use App\Http\Controllers\Controller;
use App\Http\Resources\PortCollection;
use App\Http\Requests\PortStoreRequest;
use App\Http\Requests\PortUpdateRequest;

class PortController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Port::class);



        $ports = Port::paginate(8900);

        return new PortCollection($ports);
    }

    /**
     * @param \App\Http\Requests\PortStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PortStoreRequest $request)
    {
        $this->authorize('create', Port::class);

        $validated = $request->validated();

        $port = Port::create($validated);

        return new PortResource($port);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Port $port
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Port $port)
    {
        $this->authorize('view', $port);

        return new PortResource($port);
    }

    /**
     * @param \App\Http\Requests\PortUpdateRequest $request
     * @param \App\Models\Port $port
     * @return \Illuminate\Http\Response
     */
    public function update(PortUpdateRequest $request, Port $port)
    {
        $this->authorize('update', $port);

        $validated = $request->validated();

        $port->update($validated);

        return new PortResource($port);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Port $port
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Port $port)
    {
        $this->authorize('delete', $port);

        $port->delete();

        return response()->noContent();
    }
}
