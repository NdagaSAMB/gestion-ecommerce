<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Vérifier les produits existants
$products = Illuminate\Support\Facades\DB::table('products')->get();

echo "Produits dans la base de données:\n";
foreach ($products as $product) {
    echo "- ID: {$product->id}, Nom: {$product->name}, Stock: {$product->stock}, Actif: {$product->is_active}\n";
}

if ($products->isEmpty()) {
    echo "\nAucun produit trouvé. Création de produits de test...\n";
    
    // Créer quelques produits de test
    Illuminate\Support\Facades\DB::table('products')->insert([
        [
            'name' => 'Laptop Pro 15"',
            'description' => 'Ordinateur portable haute performance',
            'price' => 1299.99,
            'cost_price' => 899.99,
            'stock' => 25,
            'min_stock' => 5,
            'sku' => 'LP-PRO-15',
            'category_id' => 3, // Informatique
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'iPhone 15 Pro',
            'description' => 'Smartphone dernière génération',
            'price' => 1199.99,
            'cost_price' => 799.99,
            'stock' => 15,
            'min_stock' => 3,
            'sku' => 'IP-15-PRO',
            'category_id' => 4, // Téléphonie
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'T-shirt Premium',
            'description' => 'T-shirt en coton bio',
            'price' => 29.99,
            'cost_price' => 12.99,
            'stock' => 100,
            'min_stock' => 20,
            'sku' => 'TS-PREM-001',
            'category_id' => 2, // Vêtements
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'Casque Bluetooth',
            'description' => 'Casque sans fil haute qualité',
            'price' => 89.99,
            'cost_price' => 45.99,
            'stock' => 8,
            'min_stock' => 2,
            'sku' => 'CB-001',
            'category_id' => 4, // Téléphonie
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'Pain artisanal',
            'description' => 'Pain fait maison bio',
            'price' => 4.99,
            'cost_price' => 2.50,
            'stock' => 30,
            'min_stock' => 5,
            'sku' => 'PA-ART-001',
            'category_id' => 5, // Alimentation
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    
    echo "Produits de test créés avec succès !\n";
}
