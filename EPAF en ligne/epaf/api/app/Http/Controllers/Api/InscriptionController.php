<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use SimpleXMLElement;
use App\Models\Assure;
use App\Models\Contrat;
use App\Models\Assurance;
use App\Models\PrimeContrat;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ContratCollection;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\InscriptionResource;
use App\Http\Resources\InscriptionCollection;
use App\Http\Requests\InscriptionStoreRequest;
use App\Http\Requests\InscriptionUpdateRequest;

class InscriptionController extends Controller
{

     public function index(Request $request)
    {

        $search = $request->query('search');
        $query = User::join('assures','assures.id','=','users.assure_id')
        ->leftjoin('teams','teams.id','=','users.team_id')
        ->leftjoin('statuts','statuts.id','=','users.statut_id')
        ->select('assures.id as id','statuts.nomstatut','users.name', 'users.username','users.email','teams.Teamdescription','assures.Nom','users.created_at', 'users.statut_id')
        ->whereNotNull('users.assure_id')->latest();
        //dd($query);

            if (!empty($search)) {
            $query->where(function ($q) use ($search) {
            $q->where('users.name', 'like', "%$search%")
              ->orWhere('assures.Nom', 'like', "%$search%")
              ->orWhere('users.email', 'like', "%$search%")
              ->orWhere('users.username', 'like', "%$search%");
        }); 
    }
    $inscriptions = $query->take(10)->get();
    $inscriptions = $query->get();
    return response()->json($inscriptions);
      //return new ContratCollection ($inscriptions);
    }

    
     public function listusagers(Request $request)
    {
        $search = $request->query('search');
        $usager = Assure::where('NIU', '=', $search)
        ->whereRaw("LEFT(NIU, 1) <> 'P'")
        ->get();
        //$usager = $query->get();
       return response()->json($usager);
     // return new ContratCollection ($usager);
}

     /**
     * @param \App\Http\Requests\InscriptionStoreRequest $request
     * @return \Illuminate\Http\Response
     */
     public function store(InscriptionStoreRequest $request)
    {
        if ($request->assuretype == "1") { 

        $user =    User::create([
        'username'     => $request['username'],
        'name'         => $request['name'],
        'email'        => $request['email'],
        'mobile'       => $request['mobile'],
        'statut_id'    => 1,
        'team_id'      => 8,
        'password'     =>bcrypt($request['password']),
        'assure_id'    => $request['usagerId'],
    ]);
    }else{

    $user =    User::create([
        'username'     => $request['username'],
        'name'         => $request['name'],
        'email'        => $request['email'],
        'mobile'       => $request['mobile'],
        'statut_id'    => 1,
        'team_id'      => 3,
        'password'     =>bcrypt($request['password']),
        'assure_id'    => $request['usagerId'],
    ]);
}
    $role = Role::findByName('admin', 'sanctum'); // Remplacez 'admin' par le nom de votre rôle souhaité
    $user->assignRole($role);
    //$user->syncRoles($request->roles ?? ['2']);
    //$user->assignRole(3);

        /* $jour = Carbon::now()->format('dmy');
        $lastcode = Assure::orderBy('CodeAssure', 'desc')->pluck('CodeAssure')->first();
        $Numero = substr($lastcode, 1, 6);
        if($lastcode ==''){
            $CodeAssure = 'A'.'100000'.$jour;
        }else{
            $extractNumber = preg_replace('/[^0-9]/','',$Numero);
            $Nnumero = $extractNumber + 1;
            $CodeAssure = 'A'.$Nnumero.$jour;
        }

        $validated = $request->validated();
        $assure = new Assure();
        $assure->CodeAssure            = $CodeAssure;
        $assure->AssureNom             = $request->AssureNom;
        $assure->AssureRaisonSocial    = $request->AssureRaisonSocial;
        $assure->AssureRCCM            = $request->AssureRCCM;
        $assure->AssureNIU             = $request->AssureNIU;
        $assure->AssureActivite        = $request->AssureActivite;
        $assure->AssureAdresse         = $request->AssureAdresse;
        $assure->AssureBP              = $request->AssureBP;
        $assure->AssureVille           = $request->AssureVille;
        $assure->AssurePays            = $request->AssurePays;
        $assure->type_assure_id        = $request->type_assure_id;
        $assure->departement_id        = $request->departement_id;
        $assure->AssureVille           = $request->AssureVille;
        $assure->statut_id             = 3;
        $assure->save(); */

        $data = [
        'name'      => $request->name,
        'username'  => $request->username,
        'mobile'    => $request->mobile,
        'email'     => $request->email
        ];

       // Mail::to('yndinga@horizon-web.net')->send(new EnrollementPartenaire($data));
    

        return json_decode($user);
    }


    public function show($id)
    {
        $assure = Assure::where('assures.id', $id)
        ->join('statuts', 'statuts.id', '=', 'assures.statut_id')
        ->join('users', 'users.assure_id', '=', 'assures.id')
        ->select('assures.*', 'users.name', 'users.username', 'users.email', 'users.mobile', 'statuts.nomstatut',
        'statuts.nomstatut', 'statuts.statutentite')
        ->first();

       return json_decode($assure);
    }



}
