<?php

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CertController;
use App\Http\Controllers\Api\PaysController;
use App\Http\Controllers\Api\PortController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\StatController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\EmailController;
use App\Http\Controllers\Api\PosteController;
use App\Http\Controllers\Api\AssureController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\StatutController;
use App\Http\Controllers\Api\VoyageController;
use App\Http\Controllers\Api\ContratController;
use App\Http\Controllers\Api\MassageController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\AeroportController;
use App\Http\Controllers\Api\GarantieController;
use App\Http\Controllers\Api\AdminguotController;
use App\Http\Controllers\Api\CodeCheckController;
use App\Http\Controllers\Api\PartenaireController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\TypeAssureController;
use App\Http\Controllers\Api\ValidationController;
use App\Http\Controllers\Api\AssureUsersController;
use App\Http\Controllers\Api\DepartementController;
use App\Http\Controllers\Api\FacturationController;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\MarchandiseController;
use App\Http\Controllers\Api\StatutUsersController;
use App\Http\Controllers\Api\OrganisationController;
use App\Http\Controllers\Api\PrimeContratController;
use App\Http\Controllers\Api\EpafguotToSEGController;
use App\Http\Controllers\Api\ModuleVoyagesController;
use App\Http\Controllers\Api\ResetPasswordController;
use App\Http\Controllers\Api\StatutAllPaysController;
use App\Http\Controllers\Api\StatutAssuresController;
use App\Http\Controllers\Api\StatutModulesController;
use App\Http\Controllers\Api\AssureContratsController;
use App\Http\Controllers\Api\ContratVoyagesController;
use App\Http\Controllers\Api\EnregistrementController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\InterAssuranceController;
use App\Http\Controllers\Api\StatutContratsController;
use App\Http\Controllers\Api\TypePartenaireController;
use App\Http\Controllers\Api\ContratDocumentController;
use App\Http\Controllers\Api\PartenaireUsersController;
use App\Http\Controllers\Api\RoutesNationaleController;
use App\Http\Controllers\Api\StatutAeroportsController;
use App\Http\Controllers\Api\UserValidationsController;
use App\Http\Controllers\Api\GarantieContratsController;
use App\Http\Controllers\Api\ContratValidationController;
use App\Http\Controllers\Api\StatutPartenairesController;
use App\Http\Controllers\Api\TypeAssureAssuresController;
use App\Http\Controllers\Api\UserPrimeContratsController;
use App\Http\Controllers\Api\DepartementAssuresController;
use App\Http\Controllers\Api\PartenaireContratsController;
use App\Http\Controllers\Api\PositionsTarifaireController;
use App\Http\Controllers\Api\ContratFacturationsController;
use App\Http\Controllers\Api\ContratMarchandisesController;
use App\Http\Controllers\Api\StatutPrimeContratsController;
use App\Http\Controllers\Api\ContratPrimeContratsController;
use App\Http\Controllers\Api\AssureEnregistrementsController;
use App\Http\Controllers\Api\StatutTypePartenairesController;
use App\Http\Controllers\Api\PartenaireFacturationsController;
use App\Http\Controllers\Api\StatutRoutesNationalesController;
use App\Http\Controllers\Api\UserContratValidationsController;
use App\Http\Controllers\Api\ContratContratDocumentsController;
use App\Http\Controllers\Api\PartenairePrimeContratsController;
use App\Http\Controllers\Api\ContratContratValidationsController;
use App\Http\Controllers\Api\EnregistrementValidationsController;
use App\Http\Controllers\Api\TypePartenairePartenairesController;
use App\Http\Controllers\Api\AmendementController;
use App\Http\Controllers\Api\AmendementValidationController;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\HistoriqueAmendementController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::get('/listusagers', [InscriptionController::class, 'listusagers']);
Route::post('/inscription', [InscriptionController::class, 'store']);
Route::apiResource('pays', PaysController::class);
Route::apiResource('departements', DepartementController::class);
Route::apiResource('typepartenaires', TypePartenaireController::class);
Route::apiResource('typeassures', TypeAssureController::class);

Route::get('verifcertificat/{id}', [CertController::class, 'VerifCertificat']);
Route::get('authcertificat', [CertController::class, 'AuthCertificat']);

Route::post('password/email',  ForgotPasswordController::class);
Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('reset-password');

// Routes publiques pour la recherche de contrats (accessible sans authentification)
// Route::get('/amendements/rechercher-contrat/{noPolice}', [AmendementController::class, 'rechercherContrat']);
// Route::get('/contrats/recherche/{noPolice}', [AmendementController::class, 'rechercherContrat']);

Route::middleware('auth:sanctum')
    ->get('/user', function (Request $request) {
        return $request->user();
    })
    ->name('api.user');

Route::name('api.')
    ->middleware('auth:sanctum')
    ->group(function () {

        /*  Route::get('/get-permissions', function () {
    return auth()->check()?auth()->user()->jsPermissions():0;
    }); */

        Route::get('/get-roles', function () {
            $user = Auth::user();
            $roleName = $user->getRoleNames()->first();

            return response()->json([
                'role' => $roleName
            ]);
        });

        // Routes pour la recherche de contrats (protégées par authentification)
        Route::get('/amendements/rechercher-contrat/{noPolice}', [AmendementController::class, 'rechercherContrat']);
        Route::get('/contrats/recherche/{noPolice}', [AmendementController::class, 'rechercherContrat']);


        Route::get('getdevises', [PrimeContratController::class, 'GetDevise']);
        Route::get('tauxchanges', [PrimeContratController::class, 'GetTaux']);
        Route::get('/getintera', [StatController::class, 'GetInter']);
        Route::get('/useractivity', [StatController::class, 'getUserActivity']);

        Route::get('getAssureList', [AssureController::class, 'getAssureList']);

        Route::get('/getuserslist', [UserController::class, 'ToutsUtilisateurs']);
        Route::apiResource('/inscription', InscriptionController::class)->except(['store']);
        Route::put('/partenaireStatus/{partId}', [PartenaireController::class, 'partenaireStatus']);
        Route::put('/assureStatus/{assureId}', [AssureController::class, 'assureStatus']);
        Route::get('getcertificat', [EpafguotToSEGController::class, 'index']);
        Route::get('/assurances', [StatController::class, 'getAssurances']);
        Route::get('getstats', [StatController::class, 'index']);
        Route::post('savelogo', [OrganisationController::class, 'SaveLogo']);
        Route::get('organe', [OrganisationController::class, 'index']);
        Route::get('certificat/{id}', [CertController::class, 'printcert']);
        Route::get('getlogo', [CertController::class, 'logo']);
        Route::get('get_ports', [PaysController::class, 'getPorts']);
        Route::get('get_aeroports', [PaysController::class, 'getAeroports']);
        Route::get('get_fleuves', [PaysController::class, 'getFleuves']);
        Route::get('get_corridors', [PaysController::class, 'getCorridors']);
        Route::get('listpartenaires', [PartenaireController::class, 'listpartenaires']);
        Route::get('assureurs', [PartenaireController::class, 'Assureurs']);
        Route::get('getcouriercontrats', [InterAssuranceController::class, 'getCourtierContrat']);
        Route::get('getaggcontrats', [InterAssuranceController::class, 'getAgentGContrat']);
        Route::put('userslist', [UserController::class, 'UsersList']);
        Route::put('userStatus/{id}', [UserController::class, 'userStatus']);
        Route::put('/changePassword', [MeController::class, 'changePassword']);
        Route::post('partconfirme', [PrimeContratController::class, 'PartConfirme']);
        Route::apiResource('moi', MeController::class);
        Route::apiResource('partenaires', PartenaireController::class);
        Route::apiResource('assures', AssureController::class);
        Route::apiResource('inter-assurances', InterAssuranceController::class);
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);
        Route::apiResource('adminguots', AdminguotController::class);

Route::apiResource('aeroports', AeroportController::class);

// Routes pour les amendements
Route::get('/amendements', [AmendementController::class, 'index']);
Route::get('/amendements/contrats/disponibles', [AmendementController::class, 'contratsDisponibles']);
Route::apiResource('amendements', AmendementController::class);
Route::post('/amendements/{id}/soumettre', [AmendementController::class, 'soumettre']);
Route::post('/amendements/{id}/valider', [AmendementController::class, 'valider']);
Route::post('/amendements/{id}/rejeter', [AmendementController::class, 'rejeter']);
Route::get('/amendements/{id}/telecharger-avis', [AmendementController::class, 'telechargerAvis']);

// Routes pour prorogation et annulation de contrats
Route::post('/contrats/proroger', [AmendementController::class, 'proroger']);
Route::post('/contrats/annuler', [AmendementController::class, 'annuler']);

// Routes pour l'historique des amendements - DÉSACTIVÉES (historique retiré)
// Route::get('/historique-amendements/amendement/{noAmendement}', [HistoriqueAmendementController::class, 'parAmendement']);
// Route::get('/historique-amendements/police/{noPolice}', [HistoriqueAmendementController::class, 'parPolice']);
// Route::get('/historique-amendements/resume/{noAmendement}', [HistoriqueAmendementController::class, 'resumeModifications']);
// Route::get('/historique-amendements/par-type', [HistoriqueAmendementController::class, 'parType']);
// Route::get('/historique-amendements/par-champ', [HistoriqueAmendementController::class, 'parChamp']);

// Routes de test pour diagnostiquer les problèmes
Route::get('/test/health', [TestController::class, 'health']);
Route::get('/test/garanties', [TestController::class, 'testGaranties']);
Route::get('/test/partenaires', [TestController::class, 'testPartenaires']);
Route::get('/test/contrat-relations/{noPolice}', [TestController::class, 'testContratRelations']);
// Routes pour la validation des amendements
Route::get('/amendements-validation', [AmendementValidationController::class, 'index']);
Route::get('/amendements-validation/{id}', [AmendementValidationController::class, 'show']);
Route::post('/amendements-validation/{id}/valider', [AmendementValidationController::class, 'valider']);
Route::post('/amendements-validation/{id}/rejeter', [AmendementValidationController::class, 'rejeter']);

        // Assure Contrats
        Route::get('/assures/{assure}/contrats', [
            AssureContratsController::class,
            'index',
        ])->name('assures.contrats.index');
        Route::post('/assures/{assure}/contrats', [
            AssureContratsController::class,
            'store',
        ])->name('assures.contrats.store');

        // Assure Users
        Route::get('/assures/{assure}/users', [
            AssureUsersController::class,
            'index',
        ])->name('assures.users.index');
        Route::post('/assures/{assure}/users', [
            AssureUsersController::class,
            'store',
        ])->name('assures.users.store');

        // Assure Enregistrements
        Route::get('/assures/{assure}/enregistrements', [
            AssureEnregistrementsController::class,
            'index',
        ])->name('assures.enregistrements.index');
        Route::post('/assures/{assure}/enregistrements', [
            AssureEnregistrementsController::class,
            'store',
        ])->name('assures.enregistrements.store');

        Route::post('contrat', [ContratController::class, 'UpdateContrat']);

        Route::apiResource('contrats', ContratController::class);

        // Contrat Contrat Documents
        Route::get('/contrats/{contrat}/contratdocuments', [
            ContratContratDocumentsController::class,
            'index',
        ])->name('contrats.contratdocuments.index');
        Route::post('/contrats/{contrat}/contrat-documents', [
            ContratContratDocumentsController::class,
            'store',
        ])->name('contrats.contratdocuments.store');

        // Contrat Prime Contrats
        Route::get('/contrats/{contrat}/prime-contrats', [
            ContratPrimeContratsController::class,
            'index',
        ])->name('contrats.primecontrats.index');
        Route::post('/contrats/{contrat}/prime-contrats', [
            ContratPrimeContratsController::class,
            'store',
        ])->name('contrats.primecontrats.store');

        // Contrat Facturations
        Route::get('/contrats/{contrat}/facturations', [
            ContratFacturationsController::class,
            'index',
        ])->name('contrats.facturations.index');
        Route::post('/contrats/{contrat}/facturations', [
            ContratFacturationsController::class,
            'store',
        ])->name('contrats.facturations.store');

        // Contrat Contrat Validations
        Route::get('/contrats/{contrat}/contrat-validations', [
            ContratContratValidationsController::class,
            'index',
        ])->name('contrats.contrat-validations.index');
        Route::post('/contrats/{contrat}/contrat-validations', [
            ContratContratValidationsController::class,
            'store',
        ])->name('contrats.contrat-validations.store');

        // Contrat Marchandises
        Route::get('/contrats/{contrat}/marchandises', [
            ContratMarchandisesController::class,
            'index',
        ])->name('contrats.marchandises.index');
        Route::post('/contrats/{contrat}/marchandises', [
            ContratMarchandisesController::class,
            'store',
        ])->name('contrats.marchandises.store');

        // Contrat Voyages
        Route::get('/contrats/{contrat}/voyages', [
            ContratVoyagesController::class,
            'index',
        ])->name('contrats.voyages.index');
        Route::post('/contrats/{contrat}/voyages', [
            ContratVoyagesController::class,
            'store',
        ])->name('contrats.voyages.store');

        Route::apiResource('contrat-documents', ContratDocumentController::class);

        Route::apiResource(
            'contrat-validations',
            ContratValidationController::class
        );

        // Route::apiResource('departements', DepartementController::class);

        // Departement Assures
        Route::get('/departements/{departement}/assures', [
            DepartementAssuresController::class,
            'index',
        ])->name('departements.assures.index');
        Route::post('/departements/{departement}/assures', [
            DepartementAssuresController::class,
            'store',
        ])->name('departements.assures.store');

        Route::apiResource('emails', EmailController::class);

        Route::apiResource('enregistrements', EnregistrementController::class);

        // Enregistrement Validations
        Route::get('/enregistrements/{enregistrement}/validations', [
            EnregistrementValidationsController::class,
            'index',
        ])->name('enregistrements.validations.index');
        Route::post('/enregistrements/{enregistrement}/validations', [
            EnregistrementValidationsController::class,
            'store',
        ])->name('enregistrements.validations.store');

        Route::apiResource('facturations', FacturationController::class);

        Route::apiResource('garanties', GarantieController::class);

        // Garantie Contrats
        Route::get('/garanties/{garantie}/contrats', [
            GarantieContratsController::class,
            'index',
        ])->name('garanties.contrats.index');
        Route::post('/garanties/{garantie}/contrats', [
            GarantieContratsController::class,
            'store',
        ])->name('garanties.contrats.store');

        Route::apiResource('marchandises', MarchandiseController::class);
        Route::apiResource('messages', MessageController::class);
        Route::apiResource('massages', MassageController::class);

        Route::apiResource('modules', ModuleController::class);

        // Module Voyages
        Route::get('/modules/{module}/voyages', [
            ModuleVoyagesController::class,
            'index',
        ])->name('modules.voyages.index');
        Route::post('/modules/{module}/voyages', [
            ModuleVoyagesController::class,
            'store',
        ])->name('modules.voyages.store');

        Route::apiResource('partenaires', PartenaireController::class);
        Route::get('/partenaires-amendements', [PartenaireController::class, 'pourAmendements']);

        // Partenaire Facturations
        Route::get('/partenaires/{partenaire}/facturations', [
            PartenaireFacturationsController::class,
            'index',
        ])->name('partenaires.facturations.index');
        Route::post('/partenaires/{partenaire}/facturations', [
            PartenaireFacturationsController::class,
            'store',
        ])->name('partenaires.facturations.store');

        // Partenaire Users
        Route::get('/partenaires/{partenaire}/users', [
            PartenaireUsersController::class,
            'index',
        ])->name('partenaires.users.index');
        Route::post('/partenaires/{partenaire}/users', [
            PartenaireUsersController::class,
            'store',
        ])->name('partenaires.users.store');

        // Partenaire Contrats
        Route::get('/partenaires/{partenaire}/contrats', [
            PartenaireContratsController::class,
            'index',
        ])->name('partenaires.contrats.index');
        Route::post('/partenaires/{partenaire}/contrats', [
            PartenaireContratsController::class,
            'store',
        ])->name('partenaires.contrats.store');

        // Partenaire Prime Contrats
        Route::get('/partenaires/{partenaire}/prime-contrats', [
            PartenairePrimeContratsController::class,
            'index',
        ])->name('partenaires.prime-contrats.index');
        Route::post('/partenaires/{partenaire}/prime-contrats', [
            PartenairePrimeContratsController::class,
            'store',
        ])->name('partenaires.prime-contrats.store');

        //  Route::apiResource('pays', PaysController::class);

        Route::apiResource('ports', PortController::class);

        Route::apiResource('postes', PosteController::class);

        Route::apiResource('primecontrats', PrimeContratController::class);

        Route::apiResource(
            'routenationales',
            RoutesNationaleController::class
        );

        Route::apiResource('statuts', StatutController::class);

        // Statut Contrats
        Route::get('/statuts/{statut}/contrats', [
            StatutContratsController::class,
            'index',
        ])->name('statuts.contrats.index');
        Route::post('/statuts/{statut}/contrats', [
            StatutContratsController::class,
            'store',
        ])->name('statuts.contrats.store');

        // Statut Assures
        Route::get('/statuts/{statut}/assures', [
            StatutAssuresController::class,
            'index',
        ])->name('statuts.assures.index');
        Route::post('/statuts/{statut}/assures', [
            StatutAssuresController::class,
            'store',
        ])->name('statuts.assures.store');

        // Statut Partenaires
        Route::get('/statuts/{statut}/partenaires', [
            StatutPartenairesController::class,
            'index',
        ])->name('statuts.partenaires.index');
        Route::post('/statuts/{statut}/partenaires', [
            StatutPartenairesController::class,
            'store',
        ])->name('statuts.partenaires.store');

        // Statut Users
        Route::get('/statuts/{statut}/users', [
            StatutUsersController::class,
            'index',
        ])->name('statuts.users.index');
        Route::post('/statuts/{statut}/users', [
            StatutUsersController::class,
            'store',
        ])->name('statuts.users.store');

        // Statut Prime Contrats
        Route::get('primecotations', [StatutPrimeContratsController::class, 'getPrimeCotation']);
        Route::post('primecotation', [StatutPrimeContratsController::class, 'updatePrimeContrat']);
        Route::get('/statuts/{statut}/prime-contrats', [
            StatutPrimeContratsController::class,
            'index',

        ])->name('statuts.primecontrats.index');
        Route::post('/statuts/{statut}/prime-contrats', [
            StatutPrimeContratsController::class,
            'store',
        ])->name('statuts.primecontrats.store');

        // Statut All Pays
        Route::get('/statuts/{statut}/all-pays', [
            StatutAllPaysController::class,
            'index',
        ])->name('statuts.all-pays.index');
        Route::post('/statuts/{statut}/all-pays', [
            StatutAllPaysController::class,
            'store',
        ])->name('statuts.all-pays.store');

        // Statut Aeroports
        Route::get('/statuts/{statut}/aeroports', [
            StatutAeroportsController::class,
            'index',
        ])->name('statuts.aeroports.index');
        Route::post('/statuts/{statut}/aeroports', [
            StatutAeroportsController::class,
            'store',
        ])->name('statuts.aeroports.store');

        // Statut Routes Nationales
        Route::get('/statuts/{statut}/routenationales', [
            StatutRoutesNationalesController::class,
            'index',
        ])->name('statuts.routenationales.index');
        Route::post('/statuts/{statut}/routes-nationales', [
            StatutRoutesNationalesController::class,
            'store',
        ])->name('statuts.routenationales.store');

        // Statut Modules
        Route::get('/statuts/{statut}/modules', [
            StatutModulesController::class,
            'index',
        ])->name('statuts.modules.index');
        Route::post('/statuts/{statut}/modules', [
            StatutModulesController::class,
            'store',
        ])->name('statuts.modules.store');

        // Statut Type Partenaires
        Route::get('/statuts/{statut}/typepartenaires', [
            StatutTypePartenairesController::class,
            'index',
        ])->name('statuts.typepartenaires.index');
        Route::post('/statuts/{statut}/type-partenaires', [
            StatutTypePartenairesController::class,
            'store',
        ])->name('statuts.typepartenaires.store');

        //  Route::apiResource('typeassures', TypeAssureController::class);

        // TypeAssure Assures
        Route::get('/typeassures/{typeAssure}/assures', [
            TypeAssureAssuresController::class,
            'index',
        ])->name('typeassures.assures.index');
        Route::post('/typeassures/{typeAssure}/assures', [
            TypeAssureAssuresController::class,
            'store',
        ])->name('typeassures.assures.store');

        //Route::apiResource('typepartenaires', TypePartenaireController::class);

        // TypePartenaire Partenaires
        Route::get('/typepartenaires/{typePartenaire}/partenaires', [
            TypePartenairePartenairesController::class,
            'index',
        ])->name('typepartenaires.partenaires.index');
        Route::post('/typepartenaires/{typePartenaire}/partenaires', [
            TypePartenairePartenairesController::class,
            'store',
        ])->name('typepartenaires.partenaires.store');

        Route::apiResource('users', UserController::class);

        // User Validations
        Route::get('/users/{user}/validations', [
            UserValidationsController::class,
            'index',
        ])->name('users.validations.index');
        Route::post('/users/{user}/validations', [
            UserValidationsController::class,
            'store',
        ])->name('users.validations.store');

        // User Contrat Validations
        Route::get('/users/{user}/contratvalidations', [
            UserContratValidationsController::class,
            'index',
        ])->name('users.contratvalidations.index');
        Route::post('/users/{user}/contrat-validations', [
            UserContratValidationsController::class,
            'store',
        ])->name('users.contratvalidations.store');

        // User Prime Contrats
        Route::get('/users/{user}/prime-contrats', [
            UserPrimeContratsController::class,
            'index',
        ])->name('users.primecontrats.index');
        Route::post('/users/{user}/prime-contrats', [
            UserPrimeContratsController::class,
            'store',
        ])->name('users.primecontrats.store');

        Route::apiResource('validations', ValidationController::class);

        Route::apiResource('voyages', VoyageController::class);

        Route::apiResource(
            'positions-tarifaires',
            PositionsTarifaireController::class
        );

        // Amendements (routes protégées)
        Route::post('/amendements', [AmendementController::class, 'store']);
        Route::get('/amendements/{id}', [AmendementController::class, 'show']);
        Route::put('/amendements/{id}', [AmendementController::class, 'update']);
        Route::delete('/amendements/{id}', [AmendementController::class, 'destroy']);
        Route::post('/amendements/{id}/soumettre', [AmendementController::class, 'soumettre']);
        
        // Validation des amendements (routes protégées)
        Route::get('/amendements-validation', [AmendementValidationController::class, 'index']);
        Route::get('/amendements-validation/{id}', [AmendementValidationController::class, 'show']);
        Route::post('/amendements-validation/{id}/valider', [AmendementValidationController::class, 'valider']);
        Route::post('/amendements-validation/{id}/rejeter', [AmendementValidationController::class, 'rejeter']);
    });
