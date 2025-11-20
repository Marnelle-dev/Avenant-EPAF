<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use SimpleXMLElement;
use App\Models\Contrat;
use App\Models\Assurance;
use App\Models\Partenaire;
use App\Models\Validation;
use App\Models\Commentaire;
use App\Models\PrimeContrat;
use Illuminate\Http\Request;
use App\Models\ContratValidation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ValidationResource;
use App\Http\Resources\ValidationCollection;
use App\Http\Requests\ValidationStoreRequest;
use App\Http\Requests\ValidationUpdateRequest;

class ValidationController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Validation::class);

        $search = $request->get('search', '');

        $validations = Validation::search($search)
            ->latest()
            ->paginate();

        return new ValidationCollection($validations);
    }

    /**
     * @param \App\Http\Requests\ValidationStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
       
        $contrat = $request->contratId;
        $statut = $request->mystatus;
        //$Npolice = $request->NoPolice;
        $comment = $request->comm;
        if($comment == ""){

        $jour = Carbon::now()->format('dmy');
        //$user = Auth::user()->partenaire_id;
        $assureur = Contrat::where('id', $request->contratId)->pluck('partenaire_id')->first();
        $code = Partenaire::where('id', $assureur)->pluck('CodeA')->first();
        $lastcode = Contrat::where('partenaire_id', $assureur)->orderBy('NoPolice', 'desc')->pluck('NoPolice')->first();
       
         $Numero = substr($lastcode, 3, 6);
        if($lastcode ==''){
            $NoPolice = $code.'100001'.$jour;
        }else{
            $extractNumber = preg_replace('/[^0-9]/','',$Numero);
            $Nnumero = $extractNumber + 1;
            $NoPolice = $code.$Nnumero.$jour;
        }

        Contrat::where('id', $contrat)
            ->update([
           'statut_id' => 10,
           'NoPolice' => $NoPolice,
        ]);

        $visas = new ContratValidation();
        //$visas->statut_id     = $request->statutId;
        $visas->contrat_id    = $request->contratId;
        $visas->user_id     = Auth::user()->id;
        $visas->save();

        $resultats = PrimeContrat::join('contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')
        ->join('assures', 'assures.id', '=', 'contrats.assure_id')
        ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
        ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
        ->where('prime_contrats.contrat_id', $contrat)
        ->where('prime_contrats.statut_id','=', 16)
        ->select('contrats.NoPolice as NoPolice','contrats.NumeroCert as NoCertificat', 'contrats.updated_at as Date',
        'prime_contrats.Montant as Valeur','prime_contrats.PrimeTotale as Prime','prime_contrats.Taux as Taux',
        'contrats.NIUAssure as NIU','contrats.NomAssure as RaisonSociale','partenaires.NomPartenaire as Assureur','marchandises.Designation as Intitule',)
        ->get();

      //dd($resultats);

/*       foreach ($resultats as $resultat) {
        // Enregistrement dans la première base de données
        $assurance = new Assurance();
        $assurance->setConnection('sqlsrv'); // Spécifiez la connexion SQL Server 1
        $assurance->NoPolice        = $resultat->NoPolice;
        $assurance->Prime           = $resultat->Prime;
        $assurance->Date            = date_create_from_format('Y-m-d', $resultat->Date);
        $assurance->Raisaonsociale  = $resultat->Raisaonsociale;
        $assurance->AssureNIU       = $resultat->AssureNIU;
        //$assurance->Assureur        = $resultat->Assureur;
        $assurance->save();

        // Enregistrement dans la deuxième base de données
        $assurance = new Assurance();
        $assurance->setConnection('sqlsrv2'); // Spécifiez la connexion SQL Server 2
        $assurance->NoPolice        = $resultat->NoPolice;
        $assurance->Prime           = $resultat->Prime;
        $assurance->Date            = date_create_from_format('Y-m-d', $resultat->Date);
        $assurance->OrdreAssurance  = $resultat->OrdreAssurance;
        $assurance->AssureNIU       = $resultat->AssureNIU;
        //$assurance->Assureur        = $resultat->Assureur;
        $assurance->save();
        // Affichez un message de réussite pour chaque enregistrement
      //  echo "Assurance insérée avec succès pour NoPolice : " . $assurance->NoPolice . "\n";
       // echo "Assurance secondaire insérée avec succès pour NoPolice : " . $assuranceSecondaire->NoPolice . "\n";
      } */
      // Parcours des résultats et enregistrement dans la base de données
        foreach ($resultats as $resultat) {
            $assurance = new Assurance(); // Crée une nouvelle instance du modèle correspondant à la table "Assurences"
            $assurance->setConnection('sqlsrv'); // Spécifiez la connexion SQL Server 1
            $assurance->NoPolice        = $resultat->NoPolice;
            $assurance->NoCertificat    = $resultat->NoCertificat;
            $assurance->RaisonSociale   = $resultat->RaisonSociale;
            $assurance->NIU             = $resultat->NIU;
            $assurance->Assureur        = $resultat->Assureur;
            $assurance->Date            = $resultat->Date;
            $assurance->Valeur          = $resultat->Valeur;
            $assurance->Intitule        = $resultat->Intitule;
            $assurance->Prime           = $resultat->Prime;
            $assurance->save();

            $assurance->setConnection('sqlsrv2'); // Spécifiez la connexion SQL Server 2
            $assurance->NoPolice        = $resultat->NoPolice;
            $assurance->NoCertificat    = $resultat->NoCertificat;
            $assurance->RaisonSociale   = $resultat->RaisonSociale;
            $assurance->NIU             = $resultat->NIU;
            $assurance->Assureur        = $resultat->Assureur;
            $assurance->Date            = $resultat->Date;
            $assurance->Valeur          = $resultat->Valeur;
            $assurance->Intitule        = $resultat->Intitule;
            $assurance->Prime           = $resultat->Prime;
            $assurance->save();

           //echo "Assurance insérée avec succès pour NoPolice : " . $assurance->NoPolice . "\n";
           // $assurance->save(); // Enregistre l'assurance dans la base de données du SEG
        }

        // Créer un élément racine du fichier XML
$xml = new SimpleXMLElement('<Assurances></Assurances>');
// Parcours des résultats et création des éléments d'assurance dans le fichier XML
foreach ($resultats as $resultat) {
    $assurance = $xml->addChild('Assurance');
    $assurance->addChild('NoPolice', $resultat->NoPolice);
    $assurance->addChild('NoCertificat', $resultat->NoCertificat);
    $assurance->addChild('RaisonSociale', $resultat->RaisonSociale);
    $assurance->addChild('NIU', $resultat->NIU);
    $assurance->addChild('Date', $resultat->Date);
    $assurance->addChild('Valeur', $resultat->Valeur);
    $assurance->addChild('Prime', $resultat->Prime);
}

// Convertir le fichier XML en format texte
$xmlString = $xml->asXML();
// Enregistrer le fichier XML sur le disque
$file = 'assurances.xml';
file_put_contents($file, $xmlString);
echo "Fichier XML créé avec succès : " . $file;
       
    }
   
        if($comment == 10){

        Contrat::where('id', $contrat)
            ->update([

            'statut_id'  => $request->statutId,
            ]);
        }elseif($statut == 7){

        Contrat::where('id', $contrat)
            ->update([

           'statut_id'  => $statut,
            ]);
        }
        elseif($comment > 0){

        Contrat::where('id', $contrat)
            ->update([
           'statut_id'  => 11,
            ]);

        $comm = new Commentaire();
        //$comm->statut_id     = $request->statutId;
        $comm->contrat_id    = $request->contratId;
        $comm->comm          = $request->comm;
        $comm->user_id     = Auth::user()->id;
        $comm->save();
        }else{
         Contrat::where('id', $statut)
            ->update([
           'statut_id' => $statut,
        ]);
        }

        return new ValidationResource($statut);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Validation $validation)
    {
        $this->authorize('view', $validation);

        return new ValidationResource($validation);
    }

    /**
     * @param \App\Http\Requests\ValidationUpdateRequest $request
     * @param \App\Models\Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(
        ValidationUpdateRequest $request,
        Validation $validation
    ) {


        $this->authorize('update', $validation);

        $validated = $request->validated();

        $validation->update($validated);

        return new ValidationResource($validation);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Validation $validation)
    {
        $this->authorize('delete', $validation);

        $validation->delete();

        return response()->noContent();
    }
}
