<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\Api\AmendementController;
use App\Models\Amendement;
use App\Models\Contrat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Auth::loginUsingId(910); // utilisateur assuré pour les tests

$noPolice = 'NSC116059150925';
$controller = new AmendementController();

$contrat = Contrat::with(['garantie', 'partenaire', 'marchandises'])
    ->where('NoPolice', $noPolice)
    ->first();

if (!$contrat) {
    echo "Contrat {$noPolice} introuvable.\n";
    exit;
}

echo "Contrat {$noPolice} trouvé. ValeurAssurance actuelle: {$contrat->ValeurAssurance}\n";

$nouvelleValeur = $contrat->ValeurAssurance + 12345; // modification volontaire

$payload = [
    'NoPolice' => $contrat->NoPolice,
    'motif' => 'Test modification ValeurDevise',
    'NIU' => $contrat->NIUAssure ?? '0000000000000000',
    'partenaire_id' => $contrat->partenaire_id,
    'Designation' => $contrat->marchandises[0]->Designation ?? 'N/A',
    'Nature' => $contrat->marchandises[0]->Nature ?? 'N/A',
    'Conditionnement' => $contrat->marchandises[0]->Conditionnement ?? 'N/A',
    'NumeroBL' => $contrat->marchandises[0]->NumeroBL ?? null,
    'ValeurDevise' => $nouvelleValeur,
    'Unite' => $contrat->Devise ?? 'XAF',
    'poids' => $contrat->marchandises[0]->poids ?? 0,
    'Marque' => $contrat->marchandises[0]->Marque ?? 'N/A',
    'DescriptionConditionnement' => $contrat->marchandises[0]->DescriptionConditionnement ?? 'N/A',
    'garantie_id' => $contrat->garantie_id,
    'DateDebut' => $contrat->DateDebut,
    'DateFin' => $contrat->DateFin,
];

echo "Création d'un amendement avec ValeurDevise = {$nouvelleValeur}\n";

$request = Request::create('/api/amendements', 'POST', $payload);
$response = $controller->store($request);
$data = $response->getData(true);

if (!($data['success'] ?? false)) {
    echo "Erreur lors de la création : " . json_encode($data) . "\n";
    exit;
}

$amendementId = $data['amendement']['id'];
echo "Amendement #{$amendementId} créé.\n";

$amendement = Amendement::find($amendementId);

echo "\nComparaison ValeurAssurance :\n";
echo "Avant : " . ($amendement->data_avant['contrat']['ValeurAssurance'] ?? 'n/a') . "\n";
echo "Après : " . ($amendement->data_apres['contrat']['ValeurAssurance'] ?? 'n/a') . "\n";

// Nettoyage
$amendement->delete();
echo "\nAmendement de test supprimé.\n";

