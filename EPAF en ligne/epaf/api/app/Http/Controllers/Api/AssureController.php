<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Assure;
use App\Models\Statut;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\AssureResource;
use App\Http\Resources\AssureCollection;
use App\Http\Requests\AssureStoreRequest;
use App\Http\Requests\AssureUpdateRequest;

class AssureController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Assure::class);

        $search = $request->query('search');
        $query = Assure::with('statut')->latest();
            if (!empty($search)) {
            $query->where(function ($q) use ($search) {
            $q->where('Nom', 'like', "%$search%")
              ->orWhere('NIU', 'like', "%$search%")
              ->orWhere('Type', 'like', "%$search%")
              ->orWhere('Mobile', 'like', "%$search%");
        }); 
        }
        $assures = $query->limit(10)->get();
        $assures = $query->get();
        // $assures = Assure::with('statut')->latest()->paginate();

            return new AssureCollection($assures);
        }

    public function getAssureList(Request $request) {
      
        $user = Auth::user()->assure_id;
        $assure = Assure::where('id', $user)->value('type_assure_id');

       if($assure == 3){
        $search = $request->query('search');
            $query = Assure::latest();
                if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                $q->where('Nom', 'like', "%$search%")
                ->orWhere('NIU', 'like', "%$search%");   
            }); 
            }
            $assures = $query->limit(5)->get();
            $assures = $query->get();

    }else{

        $search = $request->query('search');
        $query = Assure::where('id', $user)->latest();
            if (!empty($search)) {
            $query->where(function ($q) use ($search) {
            $q->where('Nom', 'like', "%$search%")
              ->orWhere('NIU', 'like', "%$search%");   
        }); 
        }
        $assures = $query->limit(1)->get();
        $assures = $query->get();

    }

    return response()->json(['data' => $assures]);
       
       /*  $search = $request->query('search');
       $assures = Assure::where('Nom', 'like', "%${search}%")
       ->get();
       return new AssureCollection($assures); */
    }

    /**
     * @param \App\Http\Requests\AssureStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(AssureStoreRequest $request)
    {
        $this->authorize('create', Assure::class);

        //$validated = $request->validated();

       //$assure = Assure::create($validated);

        /* $jour = Carbon::now()->format('dmy');
        $lastcode = Assure::orderBy('CodeAssure', 'desc')->pluck('CodeAssure')->first();
        $Numero = substr($lastcode, 1, 6);
        if($lastcode ==''){
            $CodeAssure = 'A'.'100000'.$jour;
        }else{
            $extractNumber = preg_replace('/[^0-9]/','',$Numero);
            $Nnumero = $extractNumber + 1;
            $CodeAssure = 'A'.$Nnumero.$jour;
        } */

        $validated = $request->validated();
        $assure = new Assure();
        $assure->Type                  = $request->Type;
        $assure->Nom                   = $request->Nom;
        $assure->RaisonSociale         = $request->RaisonSociale;
        $assure->NoRC                  = $request->NoRC;
        $assure->NIU                   = $request->NIU;
        $assure->Ville                 = $request->Ville;
        $assure->Adresse               = $request->Adresse;
        $assure->Mobile                = $request->Mobile;
        $assure->Telephone             = $request->Telephone;
        $assure->Profession            = $request->Profession;
        $assure->Email                 = $request->Email;
        $assure->Pays                  = 53;
        $assure->departement_id        = $request->departement_id;
        $assure->type_assure_id        = 1;
        $assure->statut_id             = 1;
        $assure->save();

    /* if (isset($assure->id)) {
        $user =    User::create([
        'username'         => $request['username'],
        'name'             => $request['name'],
        'email'            => $request['email'],
        'mobile'           => $request['mobile'],
        'statut_id'        => 1,
        'team_id'  => $request['tyte_assure_id'],
        'password'         =>bcrypt($request['password']),
        "type_assure_id"     => $assure->id
    ]);
    //$users->syncRoles($request->roles ?? ['2']);
    $user->assignRole(3);

        $data = [
        'name'      => $request->name,
        'username'  => $request->username,
        'mobile'    => $request->mobile,
        'email'     => $request->email
        ];

       // Mail::to('yndinga@horizon-web.net')->send(new EnrollementPartenaire($data));
    } */

        return new AssureResource($assure);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
  
        $assure = Assure::where('assures.id', $id)
        ->leftjoin('statuts', 'statuts.id', '=', 'assures.statut_id')
        ->leftjoin('users', 'users.assure_id', '=', 'assures.id')
        ->select('assures.*', 'users.name', 'users.username', 'users.email', 'users.mobile', 'statuts.nomstatut',
        'statuts.nomstatut', 'statuts.statutentite')
        ->first();
       return new AssureResource($assure);
    }

    /**
     * @param \App\Http\Requests\AssureUpdateRequest $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function update(AssureUpdateRequest $request, Assure $assure)
    {
       // $this->authorize('update', $assure);

        $validated = $request->validated();

        $assure->update($validated);

        return new AssureResource($assure);
    }

    public function assureStatus(Request $request, $assureId)
    {
        $assure = Assure::findOrFail($assureId);
        $statusId = $assure->statut_id === 1 ? 2 : 1; // Inversion de l'ID du statut
        $assure->statut_id = $statusId;
        $assure->save();

        return response()->json(['statusId' => $assure->statut_id]);
    }




    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Assure $assure
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Assure $assure)
    {
        $this->authorize('delete', $assure);

        $assure->delete();

        return response()->noContent();
    }
}
