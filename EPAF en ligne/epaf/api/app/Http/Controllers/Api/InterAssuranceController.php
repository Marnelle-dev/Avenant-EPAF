<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\InterAssurance;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ContratCollection;
use App\Http\Resources\InterAssuranceResource;
use App\Http\Resources\InterAssuranceCollection;
use App\Http\Requests\InterAssuranceStoreRequest;
use App\Http\Requests\InterAssuranceUpdateRequest;

class InterAssuranceController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', InterAssurance::class);
        $partenaire = Auth::user()->partenaire_id;

        if(Auth::user()->team_id == 4){

        $interAssurances = InterAssurance::where('intermediaire', $partenaire)
             ->join('partenaires','partenaires.id','=', 'inter_assurances.partenaire_id')
             ->where('partenaires.statut_id','=', 1)
            ->get();
        }else{
             $interAssurances = Partenaire::where('type_partenaire_id','=', 2)
              ->where('statut_id','=', 1)
            ->get();
        }
        return new InterAssuranceCollection($interAssurances);
    }

    public function getCourtierContrat(Request $request){
     
      if(Auth::user()->team_id == 2){
        $perPage = 10;
        $search = $request->get('search', '');
       $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->select('contrats.id', 'contrats.NoPolice', 'contrats.NumeroCert', 'contrats.NomAssure', 'partenaires.NomPartenaire',
        'intermediaire.NomPartenaire as intermediaire', 'contrats.NIUAssure', 'contrats.ValeurAssurance', 'assures.Nom',
        'contrats.statut_id', 'contrats.created_at', 'statuts.nomStatut', 'intermediaire.type_partenaire_id as type',)
        ->where('intermediaire.type_partenaire_id', 5)
        ->where('contrats.partenaire_id', Auth::user()->partenaire_id)
        ->whereNotNull('contrats.intermediaire')
    ->latest();

     if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('intermediaire', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
       
            }else{

                $perPage = 10;
                $search = $request->get('search', '');
            $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
            ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
            ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
            ->select('contrats.id', 'contrats.NoPolice', 'contrats.NumeroCert', 'contrats.NomAssure', 'partenaires.NomPartenaire',
                'intermediaire.NomPartenaire as intermediaire', 'contrats.NIUAssure', 'contrats.ValeurAssurance', 'assures.Nom',
                'contrats.statut_id', 'contrats.created_at', 'statuts.nomStatut', 'intermediaire.type_partenaire_id as type',)
                ->where('intermediaire.type_partenaire_id', 5)
               // ->where('contrats.partenaire_id', Auth::user()->partenaire_id)
                ->whereNotNull('contrats.intermediaire')
            ->latest();

            if (!empty($search)) {

                    $query->where(function ($q) use ($search) {
                    $q->where('NoPolice', 'like', "%$search%")
                    ->orWhere('intermediaire', 'like', "%$search%")
                    ->orWhere('NomAssure', 'like', "%$search%");
                }); 
                }

                $contrats = $query->paginate($perPage);
                 return new ContratCollection($contrats);
            }
                 
}   

    public function getAgentGContrat(Request $request){
    
    if(Auth::user()->team_id == 2){
            
        $perPage = 10;
        $search = $request->get('search', '');
       $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
            ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
            ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
            ->select('contrats.id', 'contrats.NoPolice', 'contrats.NumeroCert', 'contrats.NomAssure', 'partenaires.NomPartenaire',
        'intermediaire.NomPartenaire as intermediaire', 'contrats.NIUAssure', 'contrats.ValeurAssurance', 'assures.Nom',
        'contrats.statut_id', 'contrats.created_at', 'statuts.nomStatut', 'intermediaire.type_partenaire_id as type',)
        ->where('intermediaire.type_partenaire_id', 4)
        ->where('contrats.partenaire_id', Auth::user()->partenaire_id)
        ->whereNotNull('contrats.intermediaire')
    ->latest();

     if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('intermediaire', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
      
        }else{
            
        $perPage = 10;
        $search = $request->get('search', '');
       $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
    ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
    ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
    ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
    ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
    ->select('contrats.id', 'contrats.NoPolice', 'contrats.NumeroCert', 'contrats.NomAssure', 'partenaires.NomPartenaire',
        'intermediaire.NomPartenaire as intermediaire', 'contrats.NIUAssure', 'contrats.ValeurAssurance', 'assures.Nom',
        'contrats.statut_id', 'contrats.created_at', 'statuts.nomStatut', 'intermediaire.type_partenaire_id as type',)
        ->where('intermediaire.type_partenaire_id', 4)
        //->where('contrats.partenaire_id', Auth::user()->partenaire_id)
        ->whereNotNull('contrats.intermediaire')
    ->latest();

     if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('intermediaire', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
      
        }

    }

    public function store(
        InterAssuranceStoreRequest $request
    ): InterAssuranceResource {
        $this->authorize('create', InterAssurance::class);

        $validated = $request->validated();

        $interAssurance = InterAssurance::create($validated);

        return new InterAssuranceResource($interAssurance);
    }

    public function show(
        Request $request,
        InterAssurance $interAssurance
    ): InterAssuranceResource {
        $this->authorize('view', $interAssurance);

        return new InterAssuranceResource($interAssurance);
    }

    public function update(
        InterAssuranceUpdateRequest $request,
        InterAssurance $interAssurance
    ): InterAssuranceResource {
        $this->authorize('update', $interAssurance);

        $validated = $request->validated();

        $interAssurance->update($validated);

        return new InterAssuranceResource($interAssurance);
    }

    public function destroy(
        Request $request,
        InterAssurance $interAssurance
    ): Response {
        $this->authorize('delete', $interAssurance);

        $interAssurance->delete();

        return response()->noContent();
    }
}
