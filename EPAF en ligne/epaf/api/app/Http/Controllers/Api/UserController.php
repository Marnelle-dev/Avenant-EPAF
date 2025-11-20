<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserCollection;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;

class UserController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //$this->authorize('view-any', User::class);
        $pconnect = Auth::user()->partenaire_id;
        $aconnect = Auth::user()->assure_id;
        $team = Auth::user()->team_id;

        if($team == 1){  //Gestion de la plate forme

        $roles = Role::whereIn('id',['2'])->get();
        $users = User::where('partenaire_id', $pconnect)
        ->where('team_id', $team)
        ->with('team')
        ->with('statut')
        ->latest()
        ->paginate();
        $responseData = new \stdClass();
        $responseData->users = $users;
        $responseData->roles = $roles;

        return response()->json($responseData);

        }elseif ($team == 2){ //Compagnies d'assurance

            $roles = Role::whereIn('id',['4'])->get();
            $users = User::where('partenaire_id', $pconnect)
            ->where('team_id', $team)
            ->with('team')
            ->with('statut')
            ->latest()
            ->paginate();
            $responseData = new \stdClass();
            $responseData->users = $users;
            $responseData->roles = $roles;

        return response()->json($responseData);

        }elseif($team == 8){ // Importateurs (assurés)

         $roles = Role::whereIn('id',["6"])->get();
            $users = User::where('assure_id', $aconnect)
            ->where('team_id', $team)
            ->with('team')
            ->with('statut')
            ->latest()
            ->paginate();
            $responseData = new \stdClass();
            $responseData->users = $users;
            $responseData->roles = $roles;

        return response()->json($responseData);

        }elseif ($team == 4){ //Agent général

             $roles = Role::whereIn('id',["7"])->get();
            $users = User::where('partenaire_id', $pconnect)
            ->where('team_id', $team)
            ->with('team')
            ->with('statut')
            ->latest()
            ->paginate();
            $responseData = new \stdClass();
            $responseData->users = $users;
            $responseData->roles = $roles;

        return response()->json($responseData);


        }elseif($team == 3){ //Transitaires

            $roles = Role::whereIn('id',["6"])->get();
            $users = User::where('assure_id','=', $aconnect)
            ->where('team_id', $team)
            ->with('team')
            ->with('statut')
            ->latest()
            ->paginate();
            $responseData = new \stdClass();
            $responseData->users = $users;
            $responseData->roles = $roles;

        return response()->json($responseData);

            }elseif($team == 5){ //Courier d'assurance

            $roles = Role::whereIn('id',["8"])->get();
            $users = User::where('partenaire_id', $pconnect)
            ->where('team_id', $team)
            ->with('team')
            ->with('statut')
            ->latest()
            ->paginate();
            $responseData = new \stdClass();
            $responseData->users = $users;
            $responseData->roles = $roles;

        return response()->json($responseData);

        }else{ //Autres partenaire technique de la plate forme

            return view('Pages/users/index', [
                'roles' => Role::whereIn('id', 8)->get(),
                'users' => User::where('organisation_id', $aconnect)->where('team_id', $team)->with(['roles' => function($q){
                    $q->select('name');
                }])->paginate()
            ]);

        }

    }

    public function ToutsUtilisateurs(Request $request){
            $perPage = 10;
            $search = $request->query('search');
            $query = User::join('statuts', 'users.statut_id', '=', 'statuts.id')
             //->join('assures', 'users.assure_id', '=', 'assures.id')
           // ->join('partenaires', 'users.partenaire_id', '=', 'partenaires.id')
            ->join('teams', 'users.team_id', '=', 'teams.id')
            ->select('users.id','users.name','users.username','users.email','users.statut_id','users.created_at',
            'users.mobile','teams.Teamdescription','statuts.nomstatut')
            ->latest();

            if (!empty($search)) {
            $query->where(function ($q) use ($search) {
            $q->where('username', 'like', "%$search%")
              ->orWhere('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%")
              ->orWhere('nomstatut', 'like', "%$search%");
        }); 
        }
                   
        $users = $query->paginate($perPage);
         return new UserResource($users);  
    }

    /**
     * @param \App\Http\Requests\UserStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserStoreRequest  $request)
    {
        $this->authorize('create', User::class);

        $pconnect = Auth::user()->partenaire_id;
        $aconnect = Auth::user()->assure_id;
        $team = Auth::user()->team_id;
/*      $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated); */

        $user =    User::create([
        'username'         => $request['username'],
        'name'             => $request['name'],
        'email'            => $request['email'],
        'mobile'           => $request['mobile'],
        'statut_id'        => 1,
        'etat'             => 1,
        'team_id'          => $team,
        'password'         =>bcrypt($request['password']),
        "partenaire_id"    => $pconnect,
        "assure_id"        => $aconnect,
    ]);
    $user->syncRoles($request->roles);

        return new UserResource($user);
    }

public function UsersList(Request $request)
{
    $user = User::leftjoin('assures','assures.id','=','users.assure_id')
            ->leftjoin('partenaires','partenaires.id','=','users.partenaire_id');
    return response()->json(['user' =>  $user]);
}

public function getOnlineUsers()
{
  $onligne = User::where('last_activity', '>', now()->subMinutes(2))->get();
     $nombre = $onligne->count();

        return response()->json([
            'nombre' => $nombre,
            'onligne' => $onligne,
        ]);
}

public function UserStatus(Request $request, $user)
{
    $user = User::findOrFail($user);
    $statusId = $user->statut_id === 1 ? 2 : 1; // Inversion de l'ID du statut
    $user->statut_id = $statusId;
    $user->save();
    return response()->json(['UserId' => $user->id, 'statusId' => $statusId]);
}

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, User $user)
    {
        $this->authorize('view', $user);

        return new UserResource($user);
    }




    /**
     * @param \App\Http\Requests\UserUpdateRequest $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        $user->syncRoles($request->roles);

        return new UserResource($user);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return response()->noContent();
    }
}
