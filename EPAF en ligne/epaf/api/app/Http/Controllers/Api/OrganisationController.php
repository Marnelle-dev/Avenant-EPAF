<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use App\Models\Partenaire;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\PartenaireCollection;
use App\Models\Assure;

class OrganisationController extends Controller
{
    public function index(){
        //$this->authorize('view-any', Partenaire::class);
        if(Auth::user()->team_id == 1){

             $organe = Partenaire::where('id', Auth::user()->partenaire_id)
            ->get();

        return new PartenaireCollection($organe);

        }elseif(Auth::user()->team_id == 2){
             $organe = Partenaire::where('id', Auth::user()->partenaire_id)
            ->get();

        return new PartenaireCollection($organe);
        }elseif(Auth::user()->team_id == 8){
            $organe = Assure::where('id', Auth::user()->assure_id)
            ->get();

        return new PartenaireCollection($organe);
        }
    }

    public function SaveLogo(Request $request){

        // Valider les données soumises dans la requête
     $validatedData = $request->validate([
         'logo' => 'nullable|image|mimes:base64;bmp;jpeg,png,gif|max:5120',
     ]);
    $part = Auth::user()->partenaire_id;
    // Récupérer l'enregistrement à mettre à jour en utilisant la clause WHERE
    $partenaire = Partenaire::where('id', $part)->firstOrFail();
    if ($request->hasFile('logo')) {

        $file = $request->file('logo');

        $path = str::random(20).".".$request->logo->extension();

        $path = $request->file('logo')->storeAs('logos', $path,'public');

    }

    // Enregistrer les modifications apportées à la table
    $partenaire->save();

    // Retourner une réponse JSON
    return json_decode($partenaire);

    }
}
