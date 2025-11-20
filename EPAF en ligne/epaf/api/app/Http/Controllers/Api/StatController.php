<?php

namespace App\Http\Controllers\Api;

use Log;
use App\Models\User;
use App\Models\Contrat;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Models\ConnexionStat;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class StatController extends Controller
{
    public function index(){
      $mois = [
    1 => 'Janvier',
    2 => 'Février',
    3 => 'Mars',
    4 => 'Avril',
    5 => 'Mai',
    6 => 'Juin',
    7 => 'Juillet',
    8 => 'Août',
    9 => 'Septembre',
    10 => 'Octobre',
    11 => 'Novembre',
    12 => 'Décembre'
];
        $team = Auth::user()->team_id;
        $connecte = Auth::user()->assure_id;
        $partconnect = Auth::user()->partenaire_id;
        $nombreTotalContratsSignes = Contrat::where('statut_id', 10)->count();

        if($team == 1){
        $data = [
        'stats' => Contrat::groupBy('statut_id', 'statuts.nomstatut')
        ->whereNotIn('statut_id', [11, 9])
        ->selectRaw('statut_id, statuts.nomstatut, count(*) as count')
        ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
        
        ->get(),
        'users' => User::count(),
        'certificats' => Contrat::where('statut_id', 10)->count(),
        'nombres' => Contrat::count(),
        'nbrsessions' => ConnexionStat::all(),
        'parts' => Contrat::join('partenaires', 'contrats.partenaire_id', '=', 'partenaires.id')
        ->groupBy('contrats.partenaire_id')
        ->selectRaw('
            partenaires.id,
            partenaires.NomPartenaire as partenaire,
            SUM(CASE WHEN contrats.statut_id = 10 THEN 1 ELSE 0 END) as contrats_signes,
            SUM(CASE WHEN contrats.statut_id NOT IN (10) THEN 1 ELSE 0 END) as contrats_non_signes,
            ROUND((SUM(CASE WHEN contrats.statut_id = 10 THEN 1 ELSE 0 END) / :nombreTotalContratsSignes) * 100, 2) as pourcentage
            ', ['nombreTotalContratsSignes' => $nombreTotalContratsSignes])

        ->get(),

        'onligne' => User::where('last_activity', '>', now()->subMinutes(2))->get(),
        'connect' => User::where('last_activity', '>', now()->subMinutes(2))->count(),

    'contrats'=> Contrat::select(
       DB::raw('MONTH(updated_at) as mois'),
       DB::raw('YEAR(updated_at) as annee'),
       'statut_id',
       DB::raw('COUNT(*) as total_contrats')
   )
   ->where('statut_id', 10)
   ->groupBy('mois', 'annee', 'statut_id')
   ->orderByRaw('mois DESC')
   ->orderBy('annee', 'desc')
   ->get()
   ->map(function ($item) use ($mois) {
       $item['mois'] = $mois[$item['mois']];
       return $item;
   }),
      'contrats'=> Contrat::select(
       DB::raw('MONTH(updated_at) as mois'),
       DB::raw('YEAR(updated_at) as annee'),
       'statut_id',
       DB::raw('COUNT(*) as total_contrats')
   )
   ->where('statut_id', 10)
   ->groupBy('mois', 'annee', 'statut_id')
   ->orderByRaw('mois DESC')
   ->orderBy('annee', 'desc')
   ->get()
   ->map(function ($item) use ($mois) {
       $item['mois'] = $mois[$item['mois']];
       return $item;
   }),
     
         ];
        return response()->json($data);
        }elseif($team == 2){
     $data = [
        'stats' => Contrat::groupBy('statut_id', 'statuts.nomstatut')
        ->selectRaw('statut_id, statuts.nomstatut, count(*) as count')
        ->where('partenaire_id', $partconnect)
        ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
        ->get(),
        'users' => User::where('partenaire_id', $partconnect)->count(),
        'certificats' => Contrat::where('partenaire_id', $partconnect)->where('statut_id', 10)->count(),
        'nombres' => Contrat::where('partenaire_id', $partconnect)->count(),
         ];

    return response()->json($data);
    }elseif($team == 3){
      $data = [
        'stats' => Contrat::groupBy('statut_id', 'statuts.nomstatut')
        ->selectRaw('statut_id, statuts.nomstatut, count(*) as count')
       
        ->where('assure_id', $connecte)
        ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
        ->get(),
        'users' => User::where('assure_id', $connecte)->count(),
        'certificats' => Contrat::where('assure_id', $connecte)->where('statut_id', 10)->count(),
        'nombres' => Contrat::where('assure_id', $connecte)->count(),
         ];

    return response()->json($data);
    }elseif($team == 8){
      $data = [
        'stats' => Contrat::groupBy('statut_id', 'statuts.nomstatut')
        ->selectRaw('statut_id, statuts.nomstatut, count(*) as count')
        ->where('assure_id', $connecte)
        ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
        ->get(),
        'users' => User::where('assure_id', $connecte)->count(),
        'certificats' => Contrat::where('assure_id', $connecte)->where('statut_id', 10)->count(),
        'nombres' => Contrat::where('assure_id', $connecte)->count(),
         ];

    return response()->json($data);
    }elseif($team == 4||5){
      $data = [
        'stats' => Contrat::groupBy('statut_id', 'statuts.nomstatut')
        ->selectRaw('statut_id, statuts.nomstatut, count(*) as count')
        ->where('intermediaire', $partconnect)
        ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
        ->whereNotIn('statuts.id', [11, 9])
        ->get(),
        'users' => User::where('partenaire_id', $partconnect)->count(),
        'certificats' => Contrat::where('intermediaire', $partconnect)->where('statut_id', 10)->count(),
        'nombres' => Contrat::where('intermediaire', $partconnect)->count(),
         ];

    return response()->json($data);
    }else{
      $data = [
        'stats' => Contrat::groupBy('statut_id', 'statuts.nomstatut')
        ->selectRaw('statut_id, statuts.nomstatut, count(*) as count')
        ->where('assure_id', $connecte)
        ->join('statuts', 'statuts.id', '=', 'contrats.statut_id')
        ->whereNotIn('statuts.id', [11, 9])
        ->get(),
        'users' => User::where('assure_id', $partconnect)->count(),
        'certificats' => Contrat::where('assure_id', $partconnect)->where('statut_id', 10)->count(),
        'nombres' => Contrat::where('partenaire_id', $partconnect)->count(),

        
         ];

    return response()->json($data);

        }
    }

   public function getUserActivity(Request $request)
    {
        if(Auth::user()->team_id == 1){
        // Récupère l'ID de l'utilisateur connecté (si authentifié)
        $userId = Auth::check() ? Auth::user()->id : null;

        // Récupère l'activité de l'utilisateur (s'il est connecté)
        $userActivity = $userId ? Cache::get('user-is-online-' . $userId, null) : null;

        // Récupère le nombre total d'utilisateurs connectés depuis le cache
        $totalUsersOnline = Cache::get('total-users-online', 0);

        return response()->json([
            'user_id' => $userId,
            'activity_date' => $userActivity ? now()->toDateTimeString() : null,
            'total_users_online' => $totalUsersOnline,
        ]);

      }
      
    }


    public function getAssurances(Request $request)
    { 
        $inter = $request->input('inter');
        $assureur = $request->input('assureur');
       // $partenaire = Partenaire::where('id', $user)->value('id');
        if(Auth::user()->team_id == 1){
        $dateDebut = $request->input('dateDebut');
        $dateFin = $request->input('dateFin');
        $statut = $request->input('statut');  
        $query = Contrat::join('assures', 'assures.id', '=', 'contrats.assure_id')
        ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
          ->leftjoin('partenaires as interm', 'interm.id', '=', 'contrats.intermediaire')
          ->join('prime_contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')  
          ->whereBetween('contrats.updated_at', [$dateDebut, $dateFin])
          ->where('contrats.statut_id', '=', $statut)
          ->select('prime_contrats.Taux', 'prime_contrats.PrimeTotale', 'contrats.ValeurAssurance', 'contrats.NoPolice',
              'contrats.NomAssure as Assure','contrats.updated_at as Validation','assures.Nom as Mandataire', 'partenaires.NomPartenaire as Assureur', 'assures.Mobile', 'assures.Telephone',
              'assures.Ville', 'assures.Email','assures.Adresse', 'interm.NomPartenaire as intermediaire')
              ->orderBy('contrats.created_at', 'desc');
          if ($assureur) {
              $query->where('contrats.partenaire_id', $assureur);
            }
        $assurances = $query->get();
        return response()->json($assurances);
        } elseif(Auth::user()->team_id == 2) {
      
      $user = Auth::user()->partenaire_id;
      $dateDebut = $request->input('dateDebut');
      $dateFin = $request->input('dateFin');
      $statut = $request->input('statut');     
      //$query = Contrat::whereBetween('contrats.updated_at', [$dateDebut, $dateFin])
      $query = Contrat::where('contrats.partenaire_id', $user)
          ->join('assures', 'assures.id', '=', 'contrats.assure_id')
          ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
          ->leftjoin('partenaires as interm', 'interm.id', '=', 'contrats.intermediaire')
          ->join('prime_contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')  
          ->whereBetween('contrats.updated_at', [$dateDebut, $dateFin]) 
          ->where('contrats.statut_id', '=', $statut)
          ->select('prime_contrats.Taux', 'prime_contrats.PrimeTotale', 'contrats.ValeurAssurance', 'contrats.NoPolice',
              'contrats.NomAssure as Assure','contrats.updated_at as Validation','assures.Nom as Mandataire', 'partenaires.NomPartenaire as Assureur', 'assures.Mobile', 'assures.Telephone',
              'assures.Ville', 'assures.Email','assures.Adresse', 'interm.NomPartenaire as intermediaire')
              ->orderBy('contrats.created_at', 'desc');

           if ($inter) {
          // Si une valeur d'intermédiaire est sélectionnée, ajoutez une condition pour la filtrer
                $query->where('contrats.intermediaire', $inter);
            }
        $assurances = $query->get();
        return response()->json($assurances);
      }else{
      
      $user = Auth::user()->partenaire_id;
      $dateDebut = $request->input('dateDebut');
      $dateFin = $request->input('dateFin');
      $statut = $request->input('statut');     
      //$query = Contrat::whereBetween('contrats.updated_at', [$dateDebut, $dateFin])
      $query = Contrat::where('contrats.intermediaire', $user)
          ->join('assures', 'assures.id', '=', 'contrats.assure_id')
          ->join('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
          ->leftjoin('partenaires as interm', 'interm.id', '=', 'contrats.intermediaire')
          ->join('prime_contrats', 'prime_contrats.contrat_id', '=', 'contrats.id')  
          ->whereBetween('contrats.updated_at', [$dateDebut, $dateFin]) 
          ->where('contrats.statut_id', '=', $statut)
          ->select('prime_contrats.Taux', 'prime_contrats.PrimeTotale', 'contrats.ValeurAssurance', 'contrats.NoPolice',
              'contrats.NomAssure as Assure','contrats.updated_at as Validation','assures.Nom as Mandataire', 'partenaires.NomPartenaire as Assureur', 'assures.Mobile', 'assures.Telephone',
              'assures.Ville', 'assures.Email','assures.Adresse', 'interm.NomPartenaire as intermediaire')
              ->orderBy('contrats.created_at', 'desc');

          /*  if ($inter) {
          // Si une valeur d'intermédiaire est sélectionnée, ajoutez une condition pour la filtrer
                $query->where('contrats.intermediaire', $inter);
            } */
        $assurances = $query->get();
        return response()->json($assurances);
      }
    }

    public function GetInter(Request $request)
    { 
      if(Auth::user()->team_id == 1){
      $intermediaires = Partenaire::whereNotNull('CodeA')->get();
       return response()->json($intermediaires);
      }else{
      $intermediaires = Partenaire::whereNull('CodeA')->get();
       return response()->json($intermediaires);
      }
    }


}


