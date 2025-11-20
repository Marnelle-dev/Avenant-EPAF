<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Amendement;

$last = Amendement::select('id', 'ValeurDevise', 'data_avant', 'data_apres')
    ->latest()
    ->first();

if (!$last) {
    echo "Aucun amendement trouvé.\n";
    exit;
}

echo "Amendement #{$last->id}\n";
echo "ValeurDevise (raw) : {$last->ValeurDevise}\n\n";
echo "data_avant :\n";
print_r($last->data_avant);
echo "\n";
echo "data_apres :\n";
print_r($last->data_apres);
echo "\n";

