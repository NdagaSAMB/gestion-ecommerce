<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Ajouter les colonnes manquantes à la table stock_movements
try {
    Illuminate\Support\Facades\Schema::table('stock_movements', function ($table) {
        if (!Illuminate\Support\Facades\Schema::hasColumn('stock_movements', 'order_id')) {
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
        }
    });
    echo "Colonne order_id ajoutée à stock_movements avec succès\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}

// Vérifier la structure actuelle
$columns = Illuminate\Support\Facades\Schema::getColumnListing('stock_movements');
echo "\nColonnes actuelles de la table stock_movements:\n";
foreach ($columns as $column) {
    echo "- $column\n";
}
