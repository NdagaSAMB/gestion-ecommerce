<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Ajouter les colonnes manquantes à la table categories
try {
    Illuminate\Support\Facades\Schema::table('categories', function ($table) {
        if (!Illuminate\Support\Facades\Schema::hasColumn('categories', 'description')) {
            $table->text('description')->nullable();
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('categories', 'slug')) {
            $table->string('slug')->unique();
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('categories', 'parent_id')) {
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('categories', 'is_active')) {
            $table->boolean('is_active')->default(true);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('categories', 'sort_order')) {
            $table->integer('sort_order')->default(0);
        }
    });
    echo "Colonnes categories ajoutées avec succès\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}

// Créer des catégories de test
try {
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
        ],
        [
            'name' => 'Téléphonie',
            'slug' => 'telephonie',
            'description' => 'Smartphones et accessoires',
            'parent_id' => 1, // Électronique
            'is_active' => 1,
            'sort_order' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'Alimentation',
            'slug' => 'alimentation',
            'description' => 'Produits alimentaires',
            'parent_id' => null,
            'is_active' => 1,
            'sort_order' => 3,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    
    echo "Catégories de test créées avec succès !\n";
} catch (Exception $e) {
    echo "Erreur création catégories: " . $e->getMessage() . "\n";
}
