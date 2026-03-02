<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Ajouter les colonnes manquantes à la table order_items
try {
    Illuminate\Support\Facades\Schema::table('order_items', function ($table) {
        if (!Illuminate\Support\Facades\Schema::hasColumn('order_items', 'price')) {
            $table->decimal('price', 10, 2)->default(0);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('order_items', 'total')) {
            $table->decimal('total', 10, 2)->default(0);
        }
    });
    echo "Colonnes order_items ajoutées avec succès\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}

// Vérifier la structure actuelle
$columns = Illuminate\Support\Facades\Schema::getColumnListing('order_items');
echo "\nColonnes actuelles de la table order_items:\n";
foreach ($columns as $column) {
    echo "- $column\n";
}
