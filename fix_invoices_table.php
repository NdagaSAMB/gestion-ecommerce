<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Ajouter la colonne manquante à la table invoices
try {
    Illuminate\Support\Facades\Schema::table('invoices', function ($table) {
        if (!Illuminate\Support\Facades\Schema::hasColumn('invoices', 'notes')) {
            $table->text('notes')->nullable();
        }
    });
    echo "Colonne notes ajoutée à invoices avec succès\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}

// Vérifier la structure actuelle
$columns = Illuminate\Support\Facades\Schema::getColumnListing('invoices');
echo "\nColonnes actuelles de la table invoices:\n";
foreach ($columns as $column) {
    echo "- $column\n";
}
