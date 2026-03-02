<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Vérifier les catégories existantes
$categories = Illuminate\Support\Facades\DB::table('categories')->get();

echo "Catégories dans la base de données:\n";
foreach ($categories as $category) {
    echo "- ID: {$category->id}, Nom: {$category->name}, Parent: " . ($category->parent_id ?? 'NULL') . ", Actif: {$category->is_active}\n";
}

if ($categories->isEmpty()) {
    echo "\nAucune catégorie trouvée. Création de catégories de test...\n";
    
    // Créer quelques catégories de test
    Illuminate\Support\Facades\DB::table('categories')->insert([
        [
            'name' => 'Électronique',
            'slug' => 'electronique',
            'description' => 'Produits électroniques',
            'parent_id' => null,
            'is_active' => 1,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'Vêtements',
            'slug' => 'vetements',
            'description' => 'Vêtements et accessoires',
            'parent_id' => null,
            'is_active' => 1,
            'sort_order' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'Informatique',
            'slug' => 'informatique',
            'description' => 'Matériel informatique',
            'parent_id' => 1, // Électronique
            'is_active' => 1,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    
    echo "Catégories de test créées avec succès !\n";
}
