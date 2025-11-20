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
use Illuminate\Support\Facades\Hash;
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

        $user = Auth::user();
        // Vérifier le mot de passe de l'utilisateur
        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json(['error' => 'Mot de passe incorrect. Veuillez réessayer.'], 401);
        }
        
        $contrat = $request->contratId;
        $statut = $request->mystatus;
        //$Npolice = $request->NoPolice;
        $comment = $request->comm;
        if ($comment == "") {

            $jour = Carbon::now()->format('dmy');
            //$user = Auth::user()->partenaire_id;
            $assureur = Contrat::where('id', $request->contratId)->pluck('partenaire_id')->first();
            $code = Partenaire::where('id', $assureur)->pluck('CodeA')->first();
            $lastcode = Contrat::where('partenaire_id', $assureur)->orderBy('NoPolice', 'desc')->pluck('NoPolice')->first();

            $Numero = substr($lastcode, 3, 6);
            if ($lastcode == '') {
                $NoPolice = $code . '100001' . $jour;
            } else {
                $extractNumber = preg_replace('/[^0-9]/', '', $Numero);
                $Nnumero = $extractNumber + 1;
                $NoPolice = $code . $Nnumero . $jour;
            }

            Contrat::where('id', $contrat)
                ->whereNull('NoPolice')
                ->update([
                    'statut_id' => 10,
                    'NoPolice' => $NoPolice,
                ]);

            $visas = new ContratValidation();
            //$visas->statut_id     = $request->statutId;
            $visas->contrat_id = $request->contratId;
            $visas->user_id = Auth::user()->id;
            $visas->save();

            Contrat::where('id', $contrat)
                   ->whereNotNull('NoPolice')
                    ->update([
                'statut_id' => 10,
            ]);

            $resultats = PrimeContrat::join('contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')
                ->join('assures', 'assures.id', '=', 'contrats.assure_id')
                ->join('marchandises', 'marchandises.contrat_id', '=', 'contrats.id')
                ->join('voyages', 'voyages.contrat_id', '=', 'contrats.id')
                ->join('modules', 'modules.id', '=', 'voyages.module_id')
                ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
                ->where('prime_contrats.contrat_id', $contrat)
                ->where('prime_contrats.statut_id', '=', 16)
                ->select(
                    'contrats.NoPolice as NoPolice',
                    'contrats.NumeroCert as NoCertificat',
                    'contrats.updated_at as Date',
                    'prime_contrats.Montant as Valeur',
                    'prime_contrats.PrimeTotale as Prime',
                    'prime_contrats.Taux as Taux',
                    'contrats.NIUAssure as NIU',
                    'contrats.NomAssure as RaisonSociale',
                    'partenaires.NomPartenaire as Assureur',
                    'marchandises.Designation as Intitule',
                    'assures.Nom as mandataireNom',
                    'assures.NIU as mandataireNIU',
                    'voyages.LieuChargement',
                    'voyages.LieuDechargement',
                    'modules.Description as Module'
                )
                ->get();

            foreach ($resultats as $resultat) {
                $existeDeja = Assurance::where('NoCertificat', $resultat->NoCertificat)->exists();
                if (!$existeDeja) {
                    $assurance = new Assurance(); // Crée une nouvelle instance du modèle correspondant à la table "Assurences"
                    // $assurance->setConnection('sqlsrv'); // Spécifiez la connexion SQL Server 1
                    $assurance->NoPolice = $resultat->NoPolice;
                    $assurance->NoCertificat = $resultat->NoCertificat;
                    $assurance->RaisonSociale = $resultat->RaisonSociale;
                    $assurance->NIU = $resultat->NIU;
                    $assurance->Assureur = $resultat->Assureur;
                    $assurance->Date = $resultat->Date;
                    $assurance->Valeur = $resultat->Valeur;
                    $assurance->Intitule = $resultat->Intitule;
                    $assurance->mandataireNIU = $resultat->mandataireNIU;
                    $assurance->mandataireNom = $resultat->mandataireNom;
                    $assurance->Prime = $resultat->Prime;
                    $assurance->LieuChargement = $resultat->LieuChargement;
                    $assurance->LieuDechargement = $resultat->LieuDechargement;
                    $assurance->Module = $resultat->Module;
                    $assurance->save();
                }
                /*       echo "Assurance insérée avec succès pour NoPolice : " . $assurance->NoPolice . "\n";
                  else {
                     echo "Le NoCertificat existe déjà pour NoCertificat : " . $resultat->NoCertificat . "\n";
                 }  */

                // dd($resultats);
                //echo "Assurance insérée avec succès pour NoPolice : " . $assurance->NoPolice . "\n";
                // $assurance->save(); // Enregistre l'assurance dans la base de données du SEG
            }
           
        return response()->json($resultats);

        }
        if($comment > 0) {

                Contrat::where('id', $contrat)
                    ->update([
                        'statut_id' => 11,
                    ]);

                $comm = new Commentaire();
                //$comm->statut_id     = $request->statutId;
                $comm->contrat_id = $request->contratId;
                $comm->comm = $request->comm;
                $comm->user_id = Auth::user()->id;
                $comm->save();
            }
        return response()->json($comm);
        //return new ValidationResource($resultats);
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
