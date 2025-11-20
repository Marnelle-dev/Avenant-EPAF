<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Amendement;
use App\Models\Contrat;

$amendement = Amendement::latest()->first();

if (!$amendement) {
    echo "Aucun amendement trouvé.\n";
    exit;
}

$contrat = Contrat::where('NoPolice', $amendement->NoPolice)->first();

echo "Dernier amendement: #{$amendement->id}\n";
echo "Police: {$amendement->NoPolice}\n";
echo "ValeurDevise amendement: {$amendement->ValeurDevise}\n";

if ($contrat) {
    echo "Contrat ValeurAssurance: {$contrat->ValeurAssurance}\n";
} else {
    echo "Contrat introuvable.\n";
}

