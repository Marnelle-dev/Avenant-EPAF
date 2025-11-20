<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Amendement;

$amendement = Amendement::select('id', 'statut_id', 'motif', 'NoPolice')
    ->orderByDesc('id')
    ->first();

if (!$amendement) {
    echo "Aucun amendement trouvé.\n";
    exit;
}

echo "Amendement #" . $amendement->id .
    " - statut_id: " . $amendement->statut_id .
    " - Police: " . $amendement->NoPolice .
    " - Motif: " . $amendement->motif . "\n";

