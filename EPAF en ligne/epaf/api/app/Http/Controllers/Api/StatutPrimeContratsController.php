<?php

namespace App\Http\Controllers\Api;

use App\Models\Statut;
use App\Models\Contrat;
use App\Models\Garantie;
use App\Models\PrimeContrat;
use App\Models\TauxDeChange;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PrimeContratResource;
use App\Http\Resources\PrimeContratCollection;

class StatutPrimeContratsController extends Controller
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

        $primeContrats = $statut
            ->primeContrats()
            ->search($search)
            ->latest()
            ->paginate();

        return new PrimeContratCollection($primeContrats);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Statut $statut
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Statut $statut)
    {
        $this->authorize('create', PrimeContrat::class);

        $validated = $request->validate([
            'Taux' => ['nullable', 'max:255', 'string'],
            'Montant' => ['required', 'numeric'],
            'PrimeNette' => ['nullable', 'numeric'],
            'Accessoires' => ['nullable', 'numeric'],
            'Taxe' => ['nullable', 'numeric'],
            'contrat_id' => ['required', 'exists:contrats,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $primeContrat = $statut->primeContrats()->create($validated);

        return new PrimeContratResource($primeContrat);
    }

    public function getPrimeCotation(Request $request){
        $cotations = Contrat::join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->select('contrats.NumeroCert','assures.Nom','contrats.id as contrat','contrats.NomAssure',
            'contrats.garantie_id as garantie','garanties.NomGarantie','garanties.Taux AS tauxprime',
            'prime_contrats.Taux','prime_contrats.Montant','prime_contrats.updated_at')
            ->whereNull('prime_contrats.Taux')
            ->orderBy('prime_contrats.updated_at', 'desc')->get();
        return new PrimeContratResource($cotations);
        
    }

    public function updatePrimeContrat (Request $request){

       $taux = floatval(Garantie::where('id', $request->input('garantie'))->value('Taux'));
       $Accessoires = floatval(Garantie::where('id', $request->input('garantie'))->value('Accessoires'));
       $valeur = $request->input('Montant'); // valeur soumise dans le formulaire
        
       $prime = ($valeur * $taux); // calcul de la prime
       
        if ($prime < 10000 && $taux == 0.002) {
            $prime = 10000; // Remplacer $prime par 10000

        }elseif ($prime < 17500 && $taux == 0.0035){
        $prime = 17500; 
        }
        
        $taxe = ($Accessoires + $prime) * 0.15; // calcul de la taxe
        $total = $prime + $taxe + $Accessoires; // calcul du total
       
       $cotation = PrimeContrat::where('contrat_id', $request->contrat)->update([
        'Taux'          => $taux,
        'PrimeNette'    => $prime,
        'Accessoires'   => $Accessoires,
        'Taxe'          => $taxe,
        'PrimeTotale'   => $total,
        'statut_id'     => 16,
    ]);
     return response()->json($cotation);
    }
}
