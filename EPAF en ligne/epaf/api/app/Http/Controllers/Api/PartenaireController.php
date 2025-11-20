<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PartenaireResource;
use App\Http\Resources\PartenaireCollection;
use App\Http\Requests\PartenaireStoreRequest;
use App\Http\Requests\PartenaireUpdateRequest;
use App\Models\InterAssurance;

class PartenaireController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $part = Auth::user()->partenaire_id;
        $assure = Auth::user()->assure_id;
        $group = Auth::user()->team_id;

        if ($group == 1) {
            $search = $request->query('search');
            $query = Partenaire::with('statut')->with('typePartenaire')->orderBy('created_at', 'desc');
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('NomPartenaire', 'like', "%$search%")
                        ->orWhere('Mobile', 'like', "%$search%");
                });
            }
            $partenaires = $query->limit(10)->get();
            $partenaires = $query->get();

            return new PartenaireCollection($partenaires);
        } elseif ($group == 2) {

            $partenaires = Partenaire::latest()
                ->paginate();
            return new PartenaireCollection($partenaires);
        } elseif ($group == 8) {

            $data = [
                'partenaires' => Partenaire::where('type_partenaire_id', 2)->where('statut_id', 1)->get(),
                'agents' => Partenaire::where('type_partenaire_id', 4)->where('statut_id', 1)->get(),
                'courtiers' => Partenaire::where('type_partenaire_id', 5)->where('statut_id', 1)->get(),
            ];
            return new PartenaireCollection($data);
        } elseif ($group == 3) {
            $data = [
                'partenaires' => Partenaire::where('type_partenaire_id', 2)->where('statut_id', 1)->get(),
                'agents' => Partenaire::where('type_partenaire_id', 4)->where('statut_id', 1)->get(),
                'courtiers' => Partenaire::where('type_partenaire_id', 5)->where('statut_id', 1)->get(),
            ];
            return new PartenaireCollection($data);
        } elseif ($group == 4) {

            $partenaires = Partenaire::where('type_partenaire_id', 2)
                ->latest()
                ->paginate();
            return new PartenaireCollection($partenaires);
        } elseif ($group == 5) {
            $partenaires = Partenaire::where('type_partenaire_id', 2)
                ->latest()
                ->paginate();
            return new PartenaireCollection($partenaires);
        } else {
            $search = $request->get('search', '');
            $partenaires = Partenaire::search($search)
                ->latest()
                ->paginate();
            return new PartenaireCollection($partenaires);
        }
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function Assureurs()
    {
        $assureurs = Partenaire::where('type_partenaire_id', 2)->get();
        return new PartenaireCollection($assureurs);
    }

    /**
     * Endpoint simple pour les amendements - retourne tous les partenaires actifs
     */
    public function pourAmendements()
    {
        try {
            $partenaires = Partenaire::where('statut_id', 1)
                ->orderBy('NomPartenaire')
                ->get(['id', 'NomPartenaire', 'CodePartenaire']);

            return response()->json([
                'success' => true,
                'data' => $partenaires
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des partenaires: ' . $e->getMessage()
            ], 500);
        }
    }
    public function ListPartenaires(Request $request)
    {

        $search = $request->query('search');
        $query = Partenaire::whereNot('id', 1)->with('statut')->with('typePartenaire')->latest();
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('NomPartenaire', 'like', "%$search%")
                    ->orWhere('Mobile', 'like', "%$search%");
            });
        }
        $partenaires = $query->limit(10)->get();
        $partenaires = $query->get();
        return response()->json($partenaires);
        //return new PartenaireCollection($partenaires);
    }

    /**
     * @param \App\Http\Requests\PartenaireStoreRequest $request
     * @return \Illuminate\Http\Response
     */


    public function store(PartenaireStoreRequest $request)
    {
        /* $this->authorize('create', Partenaire::class);

        $validated = $request->validated();

        $partenaire = Partenaire::create($validated);

        return new PartenaireResource($partenaire); */

        $jour = Carbon::now()->format('dmy');
        $lastcode = Partenaire::orderBy('CodePartenaire', 'desc')->pluck('CodePartenaire')->first();
        $Numero = substr($lastcode, 1, 6);
        if ($lastcode == '') {
            $CodePartenaire = 'P' . '100001' . $jour;
        } else {
            $extractNumber = preg_replace('/[^0-9]/', '', $Numero);
            $Nnumero = $extractNumber + 1;
            $CodePartenaire = 'P' . $Nnumero . $jour;
        }

        $validated = $request->validated();
        $partenaire = new Partenaire();
        $partenaire->CodePartenaire        = $CodePartenaire;
        $partenaire->NomPartenaire         = $request->NomPartenaire;
        $partenaire->Telephone             = $request->Telephone;
        $partenaire->NiuPartenaire         = $request->NiuPartenaire;
        $partenaire->AdressePartenaire     = $request->AdressePartenaire;
        $partenaire->Email                 = $request->Email;
        $partenaire->CodeA                 = $request->CodeA;
        $partenaire->type_partenaire_id    = $request->type_partenaire_id;
        $partenaire->statut_id             = 1;
        $partenaire->save();

        if (isset($partenaire->id)) {
            $users =    User::create([
                'username'         => $request['username'],
                'name'             => $request['name'],
                'email'            => $request['email'],
                'mobile'           => $request['mobile'],
                'statut_id'        => 2,
                'team_id'  => $request['type_partenaire_id'],
                'password'         => bcrypt($request['password']),
                "partenaire_id"    => $partenaire->id
            ]);
            $users->syncRoles($request->roles ?? ['3']);


            if ($request->filled('intermediaire')) {

                InterAssurance::create([
                    "intermediaire"    => $request['assurance'],
                    "partenaire_id"    => $partenaire->id
                ]);
            }

            $data = [
                'name'      => $request->name,
                'username'  => $request->username,
                'mobile'    => $request->mobile,
                'email'     => $request->email
            ];

            // Mail::to('yndinga@horizon-web.net')->send(new EnrollementPartenaire($data));
        }

        return new PartenaireResource($partenaire);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // $this->authorize('view', $partenaire);
        $partenaire = Partenaire::where('partenaires.id', $id)
            ->leftjoin('statuts', 'statuts.id', '=', 'partenaires.statut_id')
            ->leftjoin('users', 'users.partenaire_id', '=', 'partenaires.id')
            ->select(
                'partenaires.*',
                'users.name',
                'users.username',
                'users.email',
                'users.mobile',
                'statuts.nomstatut',
                'statuts.nomstatut',
                'statuts.statutentite'
            )
            ->first();

        return new PartenaireResource($partenaire);
    }

    public function partenaireStatus(Request $request, $partId)
    {
        $partenaire = Partenaire::findOrFail($partId);
        $statusId = $partenaire->statut_id === 1 ? 2 : 1; // Inversion de l'ID du statut
        $partenaire->statut_id = $statusId;
        $partenaire->save();

        return response()->json(['statusId' => $partenaire->statut_id]);
    }

    /**
     * @param \App\Http\Requests\PartenaireUpdateRequest $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function update(
        PartenaireUpdateRequest $request,
        Partenaire $partenaire
    ) {
        // $this->authorize('update', $partenaire);
        //dd($request);
        $validated = $request->validated();

        $partenaire->update($validated);

        return new PartenaireResource($partenaire);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Partenaire $partenaire
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Partenaire $partenaire)
    {
        // $this->authorize('delete', $partenaire);

        $partenaire->delete();

        return response()->noContent();
    }
}
