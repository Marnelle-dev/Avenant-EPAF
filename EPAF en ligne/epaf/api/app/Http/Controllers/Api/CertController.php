<?php

namespace App\Http\Controllers\Api;

use NumberFormatter;
use App\Models\Contrat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CertController extends Controller
{
    public function printcert($id)
    {
        $primecontrat = Contrat::where('contrats.id', $id)
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
           // ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('contrat_validations','contrat_validations.contrat_id','=', 'contrats.id')
            ->join('users','users.id','=', 'contrat_validations.user_id')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->select('contrats.id','contrats.NoPolice','contrats.NumeroCert','contrats.NomAssure','contrats.statut_id','contrats.updated_at',
            'contrats.DateDebut','contrats.DateFin','prime_contrats.Montant','voyages.LieuChargement','voyages.LieuDechargement',
            'voyages.NomNavire','voyages.TypeNavire','pays.Nom as Pays','marchandises.Designation','marchandises.Nature',
            'marchandises.Specifictes','marchandises.Conditionnement','marchandises.DescriptionConditionnement','marchandises.poids',
            'marchandises.NumeroBL','marchandises.Marque','partenaires.NomPartenaire','partenaires.Telephone','partenaires.AdressePartenaire',
            'partenaires.LogoPath','partenaires.Email', 'prime_contrats.Taux', 'prime_contrats.PrimeNette', 'prime_contrats.Accessoires',
            'prime_contrats.taxe','prime_contrats.PrimeTotale','users.name','contrats.ValeurAssurance as ValeurAssurance')
            ->where('prime_contrats.statut_id', '=', '16')
            ->first();

            $valeur = Contrat::where('id', $id)->pluck('ValeurAssurance')->first();

            $montant = mb_convert_case(numfmt_create('fr_FR', NumberFormatter::SPELLOUT)->format($valeur), MB_CASE_TITLE, 'UTF-8');
            $montantenlettre = $montant . ' Franc CFA';
          
         return response()->json([
                    'primecontrat' => $primecontrat,
                    'montantenlettre'  => $montantenlettre,
                ]);
    }

    public function logo($id){
        $logo = Contrat::join('id', $id)
          ->join('partenaires','partenaires.id','=', 'contrats.partenaires_id')
          ->pluck('partenaire.LogoPath')->get();

         return json_decode($logo);
    }


        public function VerifCertificat($id)
    {
        $primecontrat = Contrat::where('contrats.id', $id)
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
           // ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('contrat_validations','contrat_validations.contrat_id','=', 'contrats.id')
            ->join('users','users.id','=', 'contrat_validations.user_id')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays', 'pays.id', '=', 'voyages.Paysdepart')
            ->leftjoin('ports', 'ports.id', '=', 'voyages.LieuChargement')
            ->leftjoin('fleuves', 'fleuves.id', '=', 'voyages.LieuChargement')
            ->leftjoin('aeroports', 'aeroports.id', '=', 'voyages.LieuChargement')
            ->select('contrats.id','contrats.NoPolice','contrats.NumeroCert','contrats.NomAssure','contrats.statut_id','contrats.updated_at',
            'contrats.DateDebut','contrats.DateFin','prime_contrats.Montant','voyages.LieuChargement','voyages.LieuDechargement',
            'voyages.NomNavire','voyages.TypeNavire','pays.Nom as Pays','marchandises.Designation','marchandises.Nature',
            'marchandises.Specifictes','marchandises.Conditionnement','marchandises.DescriptionConditionnement','marchandises.poids',
            'marchandises.NumeroBL','marchandises.Marque','partenaires.NomPartenaire','partenaires.Telephone','partenaires.AdressePartenaire',
            'partenaires.LogoPath','partenaires.Email', 'prime_contrats.Taux', 'prime_contrats.PrimeNette', 'prime_contrats.Accessoires',
            'prime_contrats.taxe','prime_contrats.PrimeTotale','users.name','contrats.ValeurAssurance as ValeurAssurance')
            ->where('prime_contrats.statut_id', '=', '16')
            ->first();

            $valeur = Contrat::where('id', $id)->pluck('ValeurAssurance')->first();

            $montant = mb_convert_case(numfmt_create('fr_FR', NumberFormatter::SPELLOUT)->format($valeur), MB_CASE_TITLE, 'UTF-8');
            $montantenlettre = $montant . ' Franc CFA';
          
         return response()->json([
                    'primecontrat' => $primecontrat,
                    'montantenlettre'  => $montantenlettre,
                ]);
    }

        public function AuthCertificat(Request $request)
        {

        $search = $request->query('search');
        
          $query = Contrat::where('contrats.statut_id', '=', '10')
            ->join('voyages','voyages.contrat_id','=', 'contrats.id')
            ->join('marchandises','marchandises.contrat_id','=', 'contrats.id')
            ->leftJoin('partenaires', 'partenaires.id', '=', 'contrats.partenaire_id')
           // ->join('contrat_documents', 'contrat_documents.contrat_id', '=', 'contrats.id')
            ->join('assures','assures.id','=', 'contrats.assure_id')
            ->join('contrat_validations','contrat_validations.contrat_id','=', 'contrats.id')
            ->join('users','users.id','=', 'contrat_validations.user_id')
            ->join('garanties','garanties.id','=', 'contrats.garantie_id')
            ->join('prime_contrats','prime_contrats.contrat_id','=', 'contrats.id')
            ->leftjoin('pays','pays.id','=','voyages.Paysdepart')
            ->leftjoin('ports','ports.id','=','voyages.LieuChargement')
            ->leftjoin('fleuves','fleuves.id','=','voyages.LieuChargement')
            ->leftjoin('aeroports','aeroports.id','=','voyages.LieuChargement')
            ->select('contrats.id','contrats.NoPolice','contrats.NumeroCert','contrats.NomAssure','contrats.statut_id','contrats.updated_at',
            'contrats.DateDebut','contrats.DateFin','contrats.ValeurAssurance','voyages.LieuChargement','voyages.LieuDechargement',
            'voyages.NomNavire','voyages.TypeNavire','pays.Nom as Pays','marchandises.Designation','marchandises.Nature',
            'marchandises.Specifictes','marchandises.Conditionnement','marchandises.DescriptionConditionnement','marchandises.poids',
            'marchandises.NumeroBL','marchandises.Marque','partenaires.NomPartenaire','partenaires.Telephone','partenaires.AdressePartenaire',
            'partenaires.LogoPath','partenaires.Email', 'prime_contrats.Taux', 'prime_contrats.PrimeNette', 'prime_contrats.Accessoires',
            'prime_contrats.taxe','prime_contrats.PrimeTotale','contrats.statut_id')
            ->where('prime_contrats.statut_id', '=', '16');  
            if ($search !== null) {
                $query->where(function ($q) use ($search) {
                    $q->where('NoPolice', '=', $search)
                    ->orWhere('NumeroCert','=', $search);
                });
            }
            $certificat = $query->first();


            if($certificat) {
            return response()->json(['message' => 'Certificat trouvé', 'certificat' => $certificat]);
            } else {
              return response()->json(['message' => 'Certificat non trouvé']);
            }
    }
}
