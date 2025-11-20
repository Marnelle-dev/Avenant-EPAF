<?php

namespace App\Http\Controllers\Api;
use DateTime;
use Carbon\Carbon;
use App\Models\Assure;
use App\Models\Devise;
use App\Models\Voyage;
use App\Models\Contrat;
use App\Models\Cotation;
use App\Models\Garantie;
use App\Models\Marchandise;
use App\Models\PrimeContrat;
use App\Models\TauxDeChange;
use Illuminate\Http\Request;
use App\Models\ContratDocument;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ContratResource;
use App\Http\Resources\ContratCollection;
use App\Http\Requests\ContratStoreRequest;
use App\Http\Requests\ContratUpdateRequest;

class ContratController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $this->authorize('view-any', Contrat::class);

        //$connect = Auth::user()->partenaire_id;
        //$connect = Auth::user()->assure_id;

        if(Auth::user()->team_id == 1){
        
        $perPage = 10;
        $search = $request->query('search');
        $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
        ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->select('contrats.id','contrats.NoPolice','contrats.NumeroCert','intermediaire.NomPartenaire as intermediaire',
        'contrats.NomAssure','contrats.NIUAssure', 'assures.Nom', 'contrats.ValeurAssurance', 'contrats.statut_id'
        ,'contrats.created_at','statuts.nomStatut','partenaires.Telephone','marchandises.NumeroBL')
        ->where('contrats.statut_id', '=', 10)
        ->whereNotNull('contrats.partenaire_id')
        ->latest();

            if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);

        } elseif(Auth::user()->team_id == 2){
        $perPage = 10;
        $search = $request->get('search', '');
        $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
        ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->select('contrats.id','contrats.NoPolice','contrats.NumeroCert','intermediaire.NomPartenaire as intermediaire','contrats.NomAssure',
        'partenaires.NomPartenaire','partenaires.Telephone',
         'contrats.NIUAssure', 'contrats.ValeurAssurance','assures.Nom', 'contrats.statut_id','contrats.created_at',
         'statuts.nomStatut','marchandises.NumeroBL')
        ->where('contrats.partenaire_id', Auth::user()->partenaire_id)
        ->whereNull('contrats.intermediaire')
        ->whereNotNull('contrats.partenaire_id')
    ->latest();

     if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

         $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);

        }elseif(Auth::user()->team_id == 7){
        $perPage = 10;
         $search = $request->get('search', '');
        $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->select('contrats.id','contrats.NoPolice','contrats.NumeroCert','contrats.NomAssure',
         'contrats.NIUAssure', 'assures.Nom', 'contrats.ValeurAssurance', 'contrats.statut_id','contrats.created_at',
         'statuts.nomStatut','partenaires.Telephone','marchandises.NumeroBL')
       // ->where('contrats.intermediaire', Auth::user()->partenaire_id)
        ->where('contrats.statut_id', '=', 10)
        ->whereNotNull('contrats.partenaire_id')
    ->latest();
    if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

       // $contrats = $query->take(20)->get();
       // $contrats = $query->get();
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
        }elseif(Auth::user()->team_id == 4){
         $perPage = 10;
         $search = $request->get('search', '');
        $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
        ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->select('contrats.id','contrats.NoPolice', 'contrats.ValeurAssurance','contrats.NumeroCert','contrats.NomAssure',
         'contrats.NIUAssure', 'assures.Nom', 'contrats.statut_id','contrats.created_at',
         'partenaires.Telephone','statuts.nomStatut','contrats.partenaire_id','marchandises.NumeroBL')
        ->where('contrats.intermediaire', Auth::user()->partenaire_id)
        ->whereNotNull('contrats.partenaire_id')
        ->latest();

    if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

        //$contrats = $query->take(10)->get();
        //$contrats = $query->get();
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
        }elseif(Auth::user()->team_id == 5){
        $perPage = 10;
        $search = $request->get('search', '');
        $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
        ->select('contrats.id','contrats.NoPolice', 'contrats.ValeurAssurance','contrats.NumeroCert','contrats.NomAssure','partenaires.Telephone',
         'contrats.NIUAssure', 'assures.Nom', 'contrats.statut_id','contrats.created_at','statuts.nomStatut',
         'contrats.partenaire_id','marchandises.NumeroBL')
        ->whereNotNull('contrats.partenaire_id')
        ->where('contrats.intermediaire', Auth::user()->partenaire_id)
        
    ->latest();
   
    if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

        //$contrats = $query->take(30)->get();
        //$contrats = $query->get();
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
        }elseif(Auth::user()->team_id == 3){
        $perPage = 10;
        $search = $request->query('search');
        $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
        ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
        ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
        ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
        ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
        ->select('contrats.id','contrats.NoPolice', 'contrats.ValeurAssurance','contrats.NumeroCert','contrats.NomAssure',
         'contrats.NIUAssure', 'assures.Nom', 'contrats.statut_id','contrats.created_at','statuts.nomStatut',
         'partenaires.Telephone','marchandises.NumeroBL')
        ->where('contrats.assure_id', Auth::user()->assure_id)
       // ->where('contrats.statut_id', '=', 10)
       ->whereNotNull('contrats.partenaire_id')
    ->latest();
    if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%");
        }); 
        }

        //$contrats = $query->take(10)->get();
        //$contrats = $query->get();
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);

        }elseif(Auth::user()->team_id == 8){
          $perPage = 10;
         $search = $request->get('search', '');
            $query = Contrat::join('assures', 'contrats.assure_id', '=', 'assures.id')
            ->join('statuts', 'contrats.statut_id', '=', 'statuts.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->leftjoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('garanties', 'contrats.garantie_id', '=', 'garanties.id')
            ->select('contrats.id','contrats.NoPolice', 'contrats.ValeurAssurance','contrats.NumeroCert','contrats.NomAssure',
            'contrats.NIUAssure', 'assures.Nom', 'contrats.statut_id','contrats.created_at','statuts.nomStatut',
            'partenaires.Telephone','marchandises.NumeroBL')
            ->where('contrats.assure_id', Auth::user()->assure_id)
            ->whereNotNull('contrats.partenaire_id')
            //->where('contrats.statut_id', '=', 10)  
    ->latest();

    if (!empty($search)) {

            $query->where(function ($q) use ($search) {
            $q->where('NoPolice', 'like', "%$search%")
              ->orWhere('ValeurAssurance', 'like', "%$search%")
              ->orWhere('NumeroCert', 'like', "%$search%")
              ->orWhere('NomAssure', 'like', "%$search%")
              ->orWhere('NumeroBL', 'like', "%$search%");
        }); 
        }

        //$contrats = $query->take(10)->get();
        //$contrats = $query->get();
        $contrats = $query->paginate($perPage);
        return new ContratCollection($contrats);
        }
    }

    /**
     * @param \App\Http\Requests\ContratStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(ContratStoreRequest $request)
    {

        $contrat = $this->createContrat($request);

        $this->createMarchandise($request, $contrat);

        $this->createVoyage($request, $contrat);

        $this->uploadDocument($request, $contrat);

        $this->createPrime($request, $contrat);

        return new ContratResource($contrat);

    }

    private function createContrat($request)
    {

      $tauxchange = TauxDeChange::where('Devise', $request->Unite)->value('TauxDeChange');
      $valeurfcfa = $request->ValeurDevise * $tauxchange;
            // Logique pour créer un Contrat ici  //dd($request->NIU);
        $NomAssure = Assure::where('NIU', $request->NIU)->pluck('Nom')->first();
       // dd($NomAssure);
        $team = Auth::user()->team_id;
        $inter = $request->intermediaire;

        $date = new DateTime();
        $jour = $date->format('dm');
        $lastnum = Contrat::orderBy('NumeroCert', 'desc')->value('NumeroCert');

        if ($lastnum == '') {
            $NumeroCert = '000001' . $jour;
        } else {
            $extractNumber = intval(substr($lastnum, 0, 6)) + 1;
            $NumeroCert = str_pad($extractNumber, 6, '0', STR_PAD_LEFT) . $jour;
        }
 
        $contrat = new Contrat();
        $contrat->NumeroCert        = $NumeroCert;
        $contrat->Duree             = $request->Duree;
        $contrat->DateDebut         = $request->DateDebut;
        $contrat->DateFin           = $request->DateFin;
        $contrat->TypeContrat       = $request->TypeContrat;
        $contrat->assure_id         = Auth::user()->assure_id;
        $contrat->user_id           = Auth::user()->id;
        $contrat->ValeurAssurance   = $valeurfcfa;
        $contrat->garantie_id       = $request->garantie_id;
        $contrat->NomAssure         = $NomAssure;
        $contrat->NIUAssure         = $request->NIU;
        $contrat->partenaire_id     = $request->partenaire_id;
        $contrat->AutresGaranties   = $request->AutresGaranties;
        $contrat->intermediaire     = $request->intermediaire;
        $contrat->statut_id         = 8;
        $contrat->save();
        return $contrat;
        }

        private function createMarchandise($request, $contrat)
        {
            $tauxchange = TauxDeChange::where('Devise', $request->Unite)->value('TauxDeChange');
            $valeurfcfa = $request->ValeurDevise * $tauxchange; 

            $devise = Devise::where('id', $request->Unite)->value('Code');

            if ($contrat->id) {
             // Logique pour créer une Marchandise ici
            Marchandise::create([
            'Designation'                 => $request['Designation'],
            'Nature'                      => $request['Nature'],
            'Specifictes'                 => $request['Specifictes'],
            'Conditionnement'             => $request['Conditionnement'],
            'DescriptionConditionnement'  => $request['DescriptionConditionnement'],
            'ValeurDevise'                => $request['ValeurDevise'],
            'Unite'                       => $devise,
            'ValeurFCFA'                  => $valeurfcfa,
            'poids'                       => $request['poids'],
            'NumeroBL'                    => $request['NumeroBL'],
            'Marque'                      => $request['Marque'],
            "contrat_id"                  => $contrat->id
        ]);
            }
        }

    private function createVoyage($request, $contrat)
    {
    if ($contrat->id) {
        // Logique pour créer un Voyage ici
         Voyage::create([
        'LieuSejour'         => $request['LieuSejour'],
        'DureeSejour'        => $request['DureeSejour'],
        'NomTransporteur'    => $request['NomTransporteur'],
        'NomNavire'          => $request['NomNavire'],
        'TypeNavire'         => $request['TypeNavire'],
        'Paysdepart'         => $request['Paysdepart'],
        'LieuChargement'     => $request['LieuChargement'],
        'LieuDechargement'   => $request['LieuDechargement'],
        'module_id'          => $request['module_id'],
        'contrat_id'         => $contrat->id
        ]);
        } 
    }

    private function uploadDocument($request, $contrat)
    {
        if ($contrat->id && $request->hasFile('document')) {
            // Logique pour téléverser un document ici
            $file = $request->file('document');
        $originalFileName = $file->getClientOriginalName();
        // Obtenez le nom de fichier sans extension
        $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
        // Remplacez les espaces par un tiret (-)
        $fileNameWithoutSpaces = str_replace(' ', '-', $fileNameWithoutExtension);
        // Générez un nom de fichier unique en ajoutant un timestamp au nom de fichier sans extension
        $fileName = $fileNameWithoutSpaces . '_' . time() . '.' . $file->extension();
        $documentPath = $file->storeAs('factures', $fileName, 'public');
        $contratDocument = ContratDocument::create([
            'NomDocument' => $fileNameWithoutSpaces,
            'DocumentPath' => $documentPath,
            'contrat_id' => $contrat->id,
        ]);
        }
    }

    private function createPrime($request, $contrat)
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

    if ($contrat->id) {
        // Logique pour créer un Voyage ici
       // $partenaires = json_decode($request->input('partenaire_id'), true);
        //foreach ($partenaires as $partenaire) {
        PrimeContrat::create([
        'Montant'       => $valeurfcfa,
        'Taux'          => $taux,
        'PrimeNette'    => $prime,
        'Accessoires'   => $Accessoires,
        'Taxe'          => $taxe,
        'PrimeTotale'   => $total,
        'partenaire_id' => $request['partenaire_id'],
        'statut_id'     => 16,
        'user_id'       => Auth::user()->id,
        'contrat_id'    => $contrat->id,
    ]);
   // }
   } 

return new ContratResource($contrat);

}

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function show($id){
        
     $team = Auth::user()->team_id;
    if($team == 8){
    $data = [
    'contrat' => Contrat::where('contrats.id', $id)
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->where('contrats.assure_id', Auth::user()->assure_id)
            ->where('prime_contrats.statut_id', '=', '16')
            ->select('contrats.*','partenaires.NomPartenaire as Partenaire','intermediaire.NomPartenaire as Intermediaire',
                'partenaires.Telephone as TelephoneA','intermediaire.Telephone as TelephoneB','prime_contrats.*','voyages.*','marchandises.*',
                'assures.Nom','assures.Mobile')
            ->first(),

    ];
        }elseif($team == 4){
        $data = [
        'contrat' => Contrat::where('contrats.id', $id)
            ->where('contrats.intermediaire', Auth::user()->partenaire_id)
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->where('prime_contrats.statut_id', '=', '16')
            ->select('contrats.*','partenaires.NomPartenaire as Partenaire','intermediaire.NomPartenaire as Intermediaire',
                'partenaires.Telephone as TelephoneA','intermediaire.Telephone as TelephoneB','prime_contrats.*',
                'assures.Nom','assures.Mobile')
            ->first(),
        ];
    }elseif($team == 5){
      $data = [
      'contrat' => Contrat::where('contrats.id', $id)
            ->where('contrats.intermediaire', Auth::user()->partenaire_id)
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->leftjoin('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->where('prime_contrats.statut_id', '=', '16')
             ->select('contrats.*','partenaires.NomPartenaire as Partenaire','intermediaire.NomPartenaire as Intermediaire',
                'partenaires.Telephone as TelephoneA','intermediaire.Telephone as TelephoneB','prime_contrats.*',
                'assures.Nom','assures.Mobile')
            ->first(),

        ];
    }
    elseif($team == 1){
      $data = [
      'contrat' => Contrat::where('contrats.id', $id)
            ->leftjoin('voyages','voyages.contrat_id','=', 'contrats.id')
            ->leftjoin('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->leftjoin('assures','assures.id','=', 'contrats.assure_id')
            ->leftjoin('garanties','garanties.id','=', 'contrats.garantie_id')
            ->leftjoin('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->where('prime_contrats.statut_id', '=', '16')
             ->select('contrats.*','partenaires.NomPartenaire as Partenaire','intermediaire.NomPartenaire as Intermediaire',
                'partenaires.Telephone as TelephoneA','intermediaire.Telephone as TelephoneB','prime_contrats.*',
                'assures.Nom','assures.Mobile')
            ->first(),

];
    }
    elseif($team == 2){
     $data = [
      'contrat' => Contrat::where('contrats.id', $id)
            ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
            ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('assures', 'assures.id', '=', 'contrats.assure_id')
            ->join('garanties', 'garanties.id', '=', 'contrats.garantie_id')
             ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('prime_contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->where('contrats.partenaire_id', Auth::user()->partenaire_id)
            ->where('prime_contrats.statut_id', '=', '16')
             ->select('contrats.*','partenaires.NomPartenaire as Partenaire','intermediaire.NomPartenaire as Intermediaire',
                'partenaires.Telephone as TelephoneA','intermediaire.Telephone as TelephoneB','prime_contrats.*',
                'assures.Nom','assures.Mobile')
            ->first(),
    ];
    }else{
     $data = [
      'contrat' => Contrat::where('contrats.id', $id)
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
            ->leftJoin('partenaires as intermediaire', 'intermediaire.id', '=', 'contrats.intermediaire')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
              ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->where('prime_contrats.statut_id', '=', '16')
             ->select('contrats.*','partenaires.NomPartenaire as Partenaire','intermediaire.NomPartenaire as Intermediaire',
                'partenaires.Telephone as TelephoneA','intermediaire.Telephone as TelephoneB','prime_contrats.*',
                'assures.Nom','assures.Mobile')
            ->first(),
        
    ];
    }

 return new ContratResource($data);

}

    /**
     * @param \App\Http\Requests\ContratUpdateRequest $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function update(ContratUpdateRequest $request, Contrat $contrat)
    {
    
    $dateDebut = Carbon::parse($request->DateDebut);
    $dateFin = Carbon::parse($request->DateFin);

    $Duree = $dateFin->diffInDays($dateDebut);

    //dd($$request);
     Contrat::where('id', $request->contrat_id)->update([
        'Duree'             => $Duree,
        'DateDebut'         => $request->DateDebut,
        'DateFin'           => $request->DateFin,
        'TypeContrat'       => $request->TypeContrat,
        'garantie_id'       => $request->garantie_id,
        'user_id'           => Auth::user()->id,
    ]);

        return new ContratResource($contrat);
    }

    public function UpdateContrat(Request $request){
        $contratId = $request->contrat_id;
        $status = $request->statut;
        
        $contrat = Contrat::find($contratId);
//dd($contrat);
        if ($contrat) {
            $contrat->update([
                'statut_id' => $status,
            ]);
        } else {
            // Gérer le cas où le contrat n'est pas trouvé
            return response()->json(['message' => 'Contrat non trouvé.'], 404);
        }

        return new ContratResource($contrat);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Contrat $contrat
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Contrat $contrat)
    {
       // $this->authorize('delete', $contrat);

        $contrat->delete();

        return response()->noContent();
    }
}
