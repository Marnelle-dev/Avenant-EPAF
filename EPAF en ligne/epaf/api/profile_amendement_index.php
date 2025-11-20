<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\AmendementController;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$userId = (int)($argv[1] ?? 910);

$user = \App\Models\User::find($userId);

if (!$user) {
    echo "Utilisateur {$userId} introuvable.\n";
    exit(1);
}

Auth::login($user);

$controller = app(AmendementController::class);
$request = Request::create('/api/amendements', 'GET');

$start = microtime(true);
$response = $controller->index($request);
$duration = (microtime(true) - $start) * 1000;

echo "Temps d'exécution: " . number_format($duration, 2) . " ms\n";

$payload = $response->getData(true);

echo "Total amendements: " . ($payload['total'] ?? 'n/a') . "\n";
echo "Nombre renvoyé: " . (is_array($payload['data']) ? count($payload['data']) : 0) . "\n";


