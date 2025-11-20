<?php

namespace App\Http\Controllers\Api;

use App\Models\Devise;
use App\Models\Contrat;
use App\Models\Garantie;
use App\Models\Marchandise;
use App\Models\PrimeContrat;
use App\Models\TauxDeChange;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\MarchandiseResource;
use App\Http\Resources\MarchandiseCollection;
use App\Http\Requests\MarchandiseStoreRequest;
use App\Http\Requests\MarchandiseUpdateRequest;

class MarchandiseController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Marchandise::class);

        $search = $request->get('search', '');

        $marchandises = Marchandise::search($search)
            ->latest()
            ->paginate();

        return new MarchandiseCollection($marchandises);
    }

    /**
     * @param \App\Http\Requests\MarchandiseStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(MarchandiseStoreRequest $request)
    {
        $this->authorize('create', Marchandise::class);

        $validated = $request->validated();

        $marchandise = Marchandise::create($validated);

        return new MarchandiseResource($marchandise);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Marchandise $marchandise
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Marchandise $marchandise)
    {
        $this->authorize('view', $marchandise);

        return new MarchandiseResource($marchandise);
    }

    /**
     * @param \App\Http\Requests\MarchandiseUpdateRequest $request
     * @param \App\Models\Marchandise $marchandise
     * @return \Illuminate\Http\Response
     */
    public function update(MarchandiseUpdateRequest $request, $id) {

         $tauxchange = TauxDeChange::where('Devise', $request->Unite)->value('TauxDeChange');
         $monnaie = Devise::where('id', $request->Unite)->value('Code');
         //dd($monnaie);
         $valeurfcfa = $request->ValeurDevise * $tauxchange; 
        
            $marchandise = Marchandise::where('contrat_id', $id)->update([
            "Designation"                => $request->Designation,
            "Nature"                     => $request->Nature,
            "Specifictes"                => $request->Specifictes,
            "Conditionnement"            => $request->Conditionnement,
            "DescriptionConditionnement" => $request->DescriptionConditionnement,
            "ValeurFCFA"                 => $valeurfcfa,
            "ValeurDevise"               => $request->ValeurDevise,
            "Unite"                      => $monnaie,
            "poids"                      => $request->poids,
            "NumeroBL"                   => $request->NumeroBL,
            "Marque"                     => $request->Marque,
            "contrat_id"                 => $request->contrat_id,
        ]);

        Contrat::where('id', $request->contrat_id)->update([
        'ValeurAssurance'   => $valeurfcfa, 
       ]);

        $this->updatePrime($request, $marchandise);
       // $this->updateContrat($request, $marchandise);

        return response()->json($marchandise);
       
    }

    private function updatePrime($request, $marchandise)
    {
       $tauxchange = TauxDeChange::where('Devise', $request->Unite)->value('TauxDeChange');
       $valeurfcfa = $request->ValeurDevise * $tauxchange;
       $taux = floatval(Garantie::where('id', $request->input('garantie_id'))->value('Taux'));
       $Accessoires = floatval(Garantie::where('id', $request->input('garantie_id'))->value('Accessoires'));
       $valeur = $request->input('Valeur'); // valeur soumise dans le formulaire
        $prime = ($valeurfcfa * $taux); // calcul de la prime
        
        if ($prime < 10000 && $taux == 0.002) {
            $prime = 10000; // Remplacer $prime par 10000
        }elseif ($prime < 17500 && $taux == 0.0035){
        $prime = 17500; 
        }

        $taxe = ($Accessoires + $prime) * 0.15; // calcul de la taxe
        $total = $prime + $taxe + $Accessoires; // calcul du total

        PrimeContrat::where('contrat_id', $request->contrat_id)->update([
        'Montant'       => $valeurfcfa,
        'Taux'          => $taux,
        'PrimeNette'    => $prime,
        'Accessoires'   => $Accessoires,
        'Taxe'          => $taxe,
        'PrimeTotale'   => $total,
        'partenaire_id' => $request['partenaire_id'],
        'statut_id'     => 16,
        'user_id'       => Auth::user()->id,
        'contrat_id'    => $request->contrat_id,
        ]);

    }
    private function updateContrat($request, $marchandise)
    {
        Contrat::where('id', $request->contrat_id)->update([
        'Duree'             => $request->Duree,
        'DateDebut'         => $request->DateDebut,
        'DateFin'           => $request->DateFin,
        'TypeContrat'       => $request->TypeContrat,
        'garantie_id'       => $request->garantie_id,
        'ValeurAssurance'   => $request->ValeurAssurance, 
        'user_id'           => Auth::user()->id,
    ]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Marchandise $marchandise
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Marchandise $marchandise)
    {
        $this->authorize('delete', $marchandise);

        $marchandise->delete();

        return response()->noContent();
    }
}
