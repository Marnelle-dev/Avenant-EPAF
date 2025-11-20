<?php

namespace App\Http\Controllers\Api;

use App\Models\Devise;
use App\Models\Module;
use App\Models\Voyage;
use App\Models\Contrat;
use App\Models\Cotation;
use App\Models\Commentaire;
use App\Models\PrimeContrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PrimeContratResource;
use App\Http\Resources\PrimeContratCollection;
use App\Http\Requests\PrimeContratStoreRequest;
use App\Http\Requests\PrimeContratUpdateRequest;
use App\Models\TauxDeChange;

class PrimeContratController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if(Auth::user()->team_id == 1) { // GUOT GESTION DE LA PLATEFORME
            $perPage = 10;
            $search = $request->get('search', '');

            $query = Contrat::leftjoin('prime_contrats', 'contrats.id', '=', 'prime_contrats.contrat_id')
            ->leftjoin('assures', 'assures.id', '=', 'contrats.assure_id')
            ->leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
            ->select('contrats.id', 'contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure',
                'partenaires.NomPartenaire', 'contrats.ValeurAssurance', 'prime_contrats.Taux',
                'prime_contrats.PrimeTotale', 'contrats.created_at')
            ->where('contrats.statut_id', '!=', 10)
            ->orderByDesc('contrats.created_at')
            ->latest();

            if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('NomPartenaire', 'like', "%$search%")
                ->orWhere('ValeurAssurance', 'like', "%$search%")
                ->orWhere('NumeroCert', 'like', "%$search%")
                ->orWhere('NomAssure', 'like', "%$search%");
            });
            }

            $primeContrats = $query->paginate($perPage);
            
            return new PrimeContratCollection($primeContrats);

        } elseif(Auth::user()->team_id == 2) { //ASSUREUR VALIDATION DES CONTRATS D'ASSURANCE
            $perPage = 10;
            $search = $request->get('search', '');
            $query = PrimeContrat::join('contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')
            ->join('assures', 'contrats.assure_id', '=', 'assures.id')
            ->join('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
            ->where('prime_contrats.partenaire_id', Auth::user()->partenaire_id)
            ->select('contrats.id','contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure', 
            'partenaires.NomPartenaire','contrats.ValeurAssurance','prime_contrats.Taux',
            'prime_contrats.PrimeTotale','contrats.created_at')
            ->orderByDesc('prime_contrats.created_at')
            ->whereNull('contrats.intermediaire')
            ->where('contrats.statut_id', '!=', 10)
            ->latest();

             if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NomPartenaire', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

            $primeContrats = $query->paginate($perPage);

            return new PrimeContratCollection($primeContrats);
        } elseif(Auth::user()->team_id == 4) { // AGENT GENERAUX INTERMEDIAIRE DES ASSUREURS
            $perPage = 10;
            $search = $request->get('search', '');

            $query = Contrat::join('assures', 'assures.id', '=', 'contrats.assure_id')
             ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
             ->leftjoin('prime_contrats', 'contrats.id', '=', 'prime_contrats.contrat_id')
             ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
            ->where('contrats.intermediaire', Auth::user()->partenaire_id)
            ->select('contrats.id','contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure', 
            'partenaires.NomPartenaire','contrats.ValeurAssurance','prime_contrats.Taux',
            'prime_contrats.PrimeTotale','contrats.created_at')
             ->orderByDesc('contrats.created_at')
            ->where('contrats.statut_id', '!=', 10)
            ->latest();

             if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NomPartenaire', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

          $primeContrats = $query->paginate($perPage);
          return new PrimeContratCollection($primeContrats);

        } elseif(Auth::user()->team_id == 5) { // COURTIERS D'ASSURANCE INTERMEDIAIRE DES ASSUREURS
            $perPage = 10;
            $search = $request->get('search', '');
            
             $query = Contrat::join('assures', 'assures.id', '=', 'contrats.assure_id')
             ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
             ->leftjoin('prime_contrats', 'contrats.id', '=', 'prime_contrats.contrat_id')
            ->where('contrats.intermediaire', Auth::user()->partenaire_id)
            ->select('contrats.id','contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure', 
            'partenaires.NomPartenaire','contrats.ValeurAssurance','prime_contrats.Taux',
            'prime_contrats.PrimeTotale','contrats.created_at')
             ->orderByDesc('contrats.created_at')
            ->where('contrats.statut_id', '!=', 10)
            ->latest();

             if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NomPartenaire', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

        $primeContrats = $query->paginate($perPage);
        return new PrimeContratCollection($primeContrats);

        } elseif(Auth::user()->team_id == 3) {
           $perPage = 10;
            $search = $request->get('search', '');

            $query = Contrat::where('assure_id', Auth::user()->assure_id)
            ->leftjoin('prime_contrats', 'contrats.id', '=', 'prime_contrats.contrat_id')
            ->join('assures', 'assures.id', '=', 'contrats.assure_id')
            ->leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
            ->select('contrats.id','contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure', 
            'partenaires.NomPartenaire','contrats.ValeurAssurance','prime_contrats.Taux',
            'prime_contrats.PrimeTotale','contrats.created_at')
            ->whereNotIn('contrats.statut_id', [10])
            ->orderByDesc('contrats.created_at')
           ->latest();

             if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NomPartenaire', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

          $primeContrats = $query->paginate($perPage);
          return new PrimeContratCollection($primeContrats);

        } elseif(Auth::user()->team_id == 8) {
           $perPage = 10;
            $search = $request->get('search', '');

            $query = Contrat::where('assure_id', Auth::user()->assure_id)
            ->leftjoin('prime_contrats', 'contrats.id', '=', 'prime_contrats.contrat_id')
            ->leftjoin('assures', 'assures.id', '=', 'contrats.assure_id')
            ->leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
            ->select('contrats.id','contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure', 
            'partenaires.NomPartenaire','contrats.ValeurAssurance','prime_contrats.Taux',
            'prime_contrats.PrimeTotale','contrats.created_at')
            ->where('contrats.statut_id', '!=', 10)
            ->orderByDesc('contrats.created_at')
            ->latest();

             if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NomPartenaire', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

          $primeContrats = $query->paginate($perPage);
          return new PrimeContratCollection($primeContrats);

        } elseif(Auth::user()->team_id == 7) {
            $perPage = 10;
            $search = $request->get('search', '');

            $query = Contrat::where('assure_id', Auth::user()->assure_id)
            ->join('prime_contrats', 'contrats.id', '=', 'prime_contrats.contrat_id')
            ->join('assures', 'assures.id', '=', 'contrats.assure_id')
            ->join('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
            ->select('contrats.id','contrats.NomAssure', 'assures.Nom', 'contrats.NomAssure', 
            'partenaires.NomPartenaire','contrats.ValeurAssurance','prime_contrats.Taux',
            'prime_contrats.PrimeTotale','contrats.created_at')
            ->where('contrats.statut_id', '!=', 10)
            ->orderByDesc('contrats.created_at')
            ->latest();

             if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NomPartenaire', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

          $primeContrats = $query->paginate($perPage);
            return new PrimeContratCollection($primeContrats);
        }
    }

    /**
     * @param \App\Http\Requests\PrimeContratStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    $request->validate([
        'montant' => 'required|numeric',
        'Taux' => 'required|numeric',
        'Accessoires' => 'required|numeric',
        'partenaireId.*' => 'exists:partenaires,id', // Vérifier si les valeurs dans le tableau partenaireId existent dans la table "partenaires"
    ]);

        $valeur = $request->input('montant'); // valeur soumise dans le formulaire
        $taux = $request->input('Taux'); // taux soumis dans le formulaire
        $prime = ($valeur * $taux); // calcul de la prime

        if ($prime < 10000) {
            $prime = 10000; // Remplacer $prime par 10000
        }

        $accessoires = $request->input('Accessoires'); // accessoires soumis dans le formulaire
        $taxe = ($accessoires + $prime) * 0.15; // calcul de la taxe
        $total = $prime + $taxe + $accessoires; // calcul du total
        $partenaire = $request->input('partenaireId'); 

        PrimeContrat::updateOrCreate(
            ['contrat_id' => $request->contratId],
            [
                'Montant'        => $request['montant'],
                'Taux'           => $request['Taux'],
                'PrimeNette'     => $prime,
                'PrimeTotale'    => $total,
                'Taxe'           => $taxe,
                'Accessoires'    => $request['Accessoires'],
                'partenaire_id'  => $partenaire,
                'statut_id'      => 15,
                'user_id'        => Auth::user()->id,
                'contrat_id'     => $request->contratId,
            ]
        );

           /*  PrimeContrat::create([
                'Montant'        => $request['montant'],
                'Taux'           => $request['Taux'],
                'PrimeNette'     => $prime,
                'PrimeTotale'    => $total,
                'Taxe'           => $taxe,
                'Accessoires'    => $request['Accessoires'],
                'partenaire_id'  => $partenaire,
                'statut_id'      => 15,
                'user_id'        => Auth::user()->id,
                'contrat_id'     => $request->contratId,
            ]); */

        return response()->json();
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\PrimeContrat $primeContrat
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        if(Auth::user()->team_id==1) {

            $data = [

      'primecontrat' => Contrat::where('contrats.id', $id)
                ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
                ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
                ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
                ->join('assures', 'assures.id', '=', 'contrats.assure_id')
                ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
                 ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                //->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
                ->first(),

            'mode' => Voyage::where('voyages.contrat_id', $id)
                        ->join('modules', 'modules.id', '=', 'voyages.module_id')
                        ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                        ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                        ->first(),
                'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
                'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
                'prime' => PrimeContrat::leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
                ->where('prime_contrats.contrat_id', $id)
                ->Orwhere('prime_contrats.statut_id', 15)
                ->where('prime_contrats.statut_id', 16)
                ->select('prime_contrats.*', 'partenaires.NomPartenaire')
            ->get()
             ];
            return new PrimeContratResource($data);

        } elseif(Auth::user()->team_id == 4) {

        $data = [
        'primecontrat' => Contrat::where('contrats.id', $id)
            ->where('intermediaire', Auth::user()->partenaire_id)
            ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
            ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('assures', 'assures.id', '=', 'contrats.assure_id')
            ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement') 
            ->first(),

        'mode' => Voyage::where('voyages.contrat_id', $id)
            ->join('modules', 'modules.id', '=', 'voyages.module_id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->first(),
            'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
            'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
            'prime' => PrimeContrat::where('contrat_id', $id)
        ->leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
        ->get()

];

            return new PrimeContratResource($data);


        } elseif(Auth::user()->team_id == 5) {

            $data = [
                 'primecontrat' => Contrat::where('contrats.id', $id)
                ->where('intermediaire', Auth::user()->partenaire_id)
                ->leftjoin('voyages', 'voyages.contrat_id', '=', 'contrats.id')
                ->leftjoin('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
                ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
                ->leftjoin('assures', 'assures.id', '=', 'contrats.assure_id')
                ->leftjoin('garanties', 'garanties.id', '=', 'contrats.garantie_id')
                ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                ->first(),

            'mode' => Voyage::where('voyages.contrat_id', $id)
                        ->join('modules', 'modules.id', '=', 'voyages.module_id')
                        ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                        ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                        ->first(),
                'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
                'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
                'prime' => PrimeContrat::where('contrat_id', $id)
                //'prime' => PrimeContrat::where('contrat_id', $id)
                ->leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
                ->get()
      
];
            return new PrimeContratResource($data);

        } elseif(Auth::user()->team_id == 2) {

            $data = [
            'primecontrat' => Contrat::where('contrats.id', $id)
                ->leftjoin('voyages', 'voyages.contrat_id', '=', 'contrats.id')
                ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
                ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
                ->join('assures', 'assures.id', '=', 'contrats.assure_id')
                ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
                ->leftjoin('prime_contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')
                ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                ->first(),

            'mode' => Voyage::where('voyages.contrat_id', $id)
                        ->join('modules', 'modules.id', '=', 'voyages.module_id')
                        ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                        ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                        ->first(),
                'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
                'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
];

            return new PrimeContratResource($data);

        } elseif(Auth::user()->team_id == 3 ) {

            $data = [
      'primecontrat' => Contrat::where('contrats.id', $id)
                ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
                ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
                ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
                ->join('assures', 'assures.id', '=', 'contrats.assure_id')
                ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
                ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                //->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
                ->first(),

            'mode' => Voyage::where('voyages.contrat_id', $id)
                        ->join('modules', 'modules.id', '=', 'voyages.module_id')
                        ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                        ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                        ->first(),
                'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
                'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
                'prime' => PrimeContrat::join('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
                ->where('prime_contrats.contrat_id', $id)
                ->Orwhere('prime_contrats.statut_id', 15)
                ->where('prime_contrats.statut_id', 16)

                ->select('prime_contrats.*', 'partenaires.NomPartenaire')
            ->get()

];

            return new PrimeContratResource($data);

        } elseif(Auth::user()->team_id == 8 ) {

            $data = [
      'primecontrat' => Contrat::where('contrats.id', $id)
                ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
                ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
                ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
                ->join('assures', 'assures.id', '=', 'contrats.assure_id')
                ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
                 ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                //->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
                ->first(),

            'mode' => Voyage::where('voyages.contrat_id', $id)
                        ->join('modules', 'modules.id', '=', 'voyages.module_id')
                        ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
                        ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
                        ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
                        ->first(),
                'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
                'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
                'prime' => PrimeContrat::leftjoin('partenaires', 'partenaires.id', '=', 'prime_contrats.partenaire_id')
                ->where('prime_contrats.contrat_id', $id)
                ->Orwhere('prime_contrats.statut_id', 15)
                ->where('prime_contrats.statut_id', 16)
                ->select('prime_contrats.*', 'partenaires.NomPartenaire')
            ->get()

];

            return new PrimeContratResource($data);

        }  else {

            $data = [
      'primecontrat' => Contrat::where('contrats.id', $id)
               ->where('partenaire_id', Auth::user()->partenaire_id)
               ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
               ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
               ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
               ->join('assures', 'assures.id', '=', 'contrats.assure_id')
               ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
               ->join('prime_contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')
               ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
               ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
               ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
               ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
               ->first(),

        'mode' => Voyage::where('voyages.contrat_id', $id)
        ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
        ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
        ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
        ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
        ->join('modules', 'modules.id', '=', 'voyages.module_id')
                       ->first(),
        'comment' => Commentaire::where('commentaires.contrat_id', $id)->first(),
        'statut' => Contrat::where('id', $id)->pluck('statut_id')->first(),
        'prime' => PrimeContrat::where('contrat_id', $id)
        ->first()

     ];

            return new PrimeContratResource($data);
        }
    }

    /**
         * @param \App\Http\Requests\PrimeContratUpdateRequest $request
         * @param \App\Models\PrimeContrat $primeContrat
         * @return \Illuminate\Http\Response
         */
    public function update(Request $request, $id)
    {
        $valeur = $request->input('Valeur'); // valeur soumise dans le formulaire
        $taux = $request->input('Taux'); // taux soumis dans le formulaire
        
        $prime = ($valeur * $taux); // calcul de la prime
         if ($prime < 10000) {
                $prime = 10000; // Remplacer $prime par 10000
            }
            $accessoires = $request->input('Accessoires'); // accessoires soumis dans le formulaire
            $taxe = ($accessoires  + $prime)*0.15; // calcul de la taxe
            $total = $prime + $taxe + $accessoires; // calcul du total
            

        $primeContrat = PrimeContrat::where('contrat_id', $id)
        ->where('partenaire_id', Auth::user()->partenaire_id)
        ->update([
            'Taux'         => $request->Taux,
            'PrimeNette'   => $prime,
            'Taxe'         => $taxe,
            'Accessoires'  => $request->Accessoires,
            'PrimeTotale'  => $total,
            'statut_id'     => 15,
            'part_userId'      => Auth::user()->id
        ]);

        // $primeContrat->update($validated);
        return response()->json($primeContrat);
    }

        public function PartConfirme(Request $request)
        {
            //dd($request);
            $primeContrat = Contrat::where('id', $request->contratId)
                ->update([
                'partenaire_id'  => $request->partenaireId,
                'statut_id'      => $request->statutId,
                ]);
            PrimeContrat::where('contrat_id', $request->contratId)
            //->where('partenaire_id', $request->partenaireId)
            ->update([
               'partenaire_id'  => $request->partenaireId,
               'user_id'      => $request->auserId,
               'statut_id'    => $request->primestatut,
               'part_userId'  => Auth::user()->id
            ]);
            PrimeContrat::where('contrat_id', $request->contratId)
            ->whereNot('partenaire_id', $request->partenaireId)
            ->update([
              'statut_id'  => 17,
        ]);
            // $primeContrat->update($validated);
            return response()->json($primeContrat);
        }

    public function GetDevise(Request $request)
    {
        $devises = Devise::where('Actif', 1)->get();
        
        return json_decode($devises);
    }

    public function GetTaux($id)
    {
       // dd($id);
        $taux = TauxDeChange::where('Devise', $id)->pluck('TauxDeChange')->get();
        
        return json_decode($taux);
    }

    /**
         * @param \Illuminate\Http\Request $request
         * @param \App\Models\PrimeContrat $primeContrat
         * @return \Illuminate\Http\Response
         */
    public function destroy(Request $request, PrimeContrat $primeContrat)
    {
        $this->authorize('delete', $primeContrat);

        $primeContrat->delete();

        return response()->noContent();
    }
}
