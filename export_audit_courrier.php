<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(
    Illuminate\Contracts\Console\Kernel::class
);

$kernel->bootstrap();

$tables = [
    'courriers',
    'arrives',
    'departs',
    'internes',
    'directions',
    'employees',
    'imputations',
    'directionscourriers',
    'employeescourriers',
    'courrierarrivesusers',
    'courrierarrivesemployes',
    'courriersimputations',
    'directionsimputations',
    'employeesimputations',
    'usersimputations',
];

$fichier = storage_path('app/audit_structures_courrier.txt');

$contenu = '';

foreach ($tables as $table) {
    $contenu .= "\n\n========================================\n";
    $contenu .= "TABLE : {$table}\n";
    $contenu .= "========================================\n";

    try {
        $resultat = Illuminate\Support\Facades\DB::select(
            "SHOW CREATE TABLE `{$table}`"
        );

        if (!empty($resultat)) {
            $contenu .= $resultat[0]->{'Create Table'} . "\n";
        }
    } catch (\Throwable $e) {
        $contenu .= "TABLE ABSENTE OU ERREUR : "
            . $e->getMessage() . "\n";
    }
}

file_put_contents($fichier, $contenu);

echo "Audit SQL exporté : {$fichier}\n";
echo "Taille : " . filesize($fichier) . " octets\n";
