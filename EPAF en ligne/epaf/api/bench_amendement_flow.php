<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Amendement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AmendementController;

function logSection(string $title)
{
    echo "\n==== {$title} ====\n";
}

function timer(callable $callback, string $label)
{
    $start = microtime(true);
    try {
        $result = $callback();
        $durationMs = (microtime(true) - $start) * 1000;
        echo sprintf("%s -> %.2f ms\n", $label, $durationMs);
        return $result;
    } catch (\Throwable $e) {
        $durationMs = (microtime(true) - $start) * 1000;
        echo sprintf("%s -> %.2f ms (ERREUR)\n", $label, $durationMs);
        throw $e;
    }
}

// Contexte utilisateur : garantissons un utilisateur connecté pour les contrôleurs
Auth::loginUsingId(910); // à adapter si nécessaire

$controller = new AmendementController();
$noPolice = 'NSC116059150925';

logSection('Recherche du contrat');
$contratResponse = timer(function () use ($controller, $noPolice) {
    $request = Request::create("/api/amendements/rechercher-contrat/{$noPolice}", 'GET');
    return $controller->rechercherContrat($noPolice);
}, 'rechercherContrat');

$contratData = $contratResponse->getData(true);
if (!($contratData['success'] ?? false)) {
    echo "Contrat introuvable ou accès refusé.\n";
    exit(1);
}

$contrat = $contratData['contrat'];

logSection('Création de l\'amendement (modification)');
$storePayload = [
    'NoPolice' => $contrat['NoPolice'],
    'motif' => 'Test performance',
    'NIU' => $contrat['NIUAssure'] ?? $contrat['assure']['NIU'] ?? '0000000000000000',
    'partenaire_id' => $contrat['partenaire_id'],
    'Designation' => $contrat['marchandises'][0]['Designation'] ?? 'N/A',
    'Nature' => $contrat['marchandises'][0]['Nature'] ?? 'N/A',
    'Conditionnement' => $contrat['marchandises'][0]['Conditionnement'] ?? 'N/A',
    'NumeroBL' => $contrat['marchandises'][0]['NumeroBL'] ?? null,
    'ValeurDevise' => $contrat['ValeurAssurance'],
    'Unite' => $contrat['Devise'] ?? 'XAF',
    'poids' => $contrat['marchandises'][0]['poids'] ?? 0,
    'Marque' => $contrat['marchandises'][0]['Marque'] ?? 'N/A',
    'DescriptionConditionnement' => $contrat['marchandises'][0]['DescriptionConditionnement'] ?? 'N/A',
    'garantie_id' => $contrat['garantie_id'],
    'DateDebut' => $contrat['DateDebut'],
    'DateFin' => $contrat['DateFin'],
];

$storeResponse = timer(function () use ($controller, $storePayload) {
    $request = Request::create('/api/amendements', 'POST', $storePayload);
    return $controller->store($request);
}, 'store');

$storeData = $storeResponse->getData(true);
if (!($storeData['success'] ?? false)) {
    echo "Création impossible : " . json_encode($storeData) . "\n";
    exit(1);
}

$amendementId = $storeData['amendement']['id'];

logSection("Soumission de l'amendement #{$amendementId}");
timer(function () use ($controller, $amendementId) {
    $request = Request::create("/api/amendements/{$amendementId}/soumettre", 'POST');
    return $controller->soumettre($amendementId);
}, 'soumettre');

logSection("Validation de l'amendement #{$amendementId}");
timer(function () use ($controller, $amendementId) {
    $request = Request::create("/api/amendements/{$amendementId}/valider", 'POST');
    return $controller->valider($amendementId);
}, 'valider');

// Nettoyage (optionnel) : remettre l'amendement en état initial pour ne pas polluer
logSection("Nettoyage : suppression de l'amendement #{$amendementId}");
timer(function () use ($amendementId) {
    Amendement::where('id', $amendementId)->delete();
}, 'delete');

echo "\nBench terminé.\n";

