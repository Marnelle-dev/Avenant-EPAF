<?php

namespace App\Http\Controllers\Api;

use App\Models\Contrat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Assurance;

class EpafguotToSEGController extends Controller
{
    public function index(){

         $assurances = Assurance::all()
                   ->paginate();
                    return response()->json($assurances);

    }
}
