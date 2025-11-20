<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ModuleResource;
use App\Http\Resources\ModuleCollection;

class StatutModulesController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Statut $statut)
    {
        $this->authorize('view', $statut);

        $search = $request->get('search', '');

        $modules = $statut
            ->modules()
            ->search($search)
            ->latest()
            ->paginate();

        return new ModuleCollection($modules);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', Module::class);

        $validated = $request->validate([
            'CodeModule' => ['required', 'max:255', 'string'],
            'Description' => ['required', 'max:255', 'string'],
        ]);

        $module = $statut->modules()->create($validated);

        return new ModuleResource($module);
    }
}
