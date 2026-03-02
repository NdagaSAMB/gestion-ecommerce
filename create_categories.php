<?php

echo "🏷️ CRÉATION DES CATÉGORIES DEMANDÉES\n\n";

// Catégories à créer
$categories = [
    [
        'name' => 'Chaussures',
        'description' => 'Tous types de chaussures pour hommes, femmes et enfants',
        'is_active' => true,
        'parent_id' => null
    ],
    [
        'name' => 'Accessoires',
        'description' => 'Accessoires de mode et compléments',
        'is_active' => true,
        'parent_id' => null
    ],
    [
        'name' => 'Vêtements',
        'description' => 'Vêtements pour toutes saisons et occasions',
        'is_active' => true,
        'parent_id' => null
    ],
    [
        'name' => 'Décoration Maison',
        'description' => 'Articles pour la décoration intérieure et extérieure',
        'is_active' => true,
        'parent_id' => null
    ],
    [
        'name' => 'Sport',
        'description' => 'Équipements et articles pour le sport et fitness',
        'is_active' => true,
        'parent_id' => null
    ],
    [
        'name' => 'Électronique',
        'description' => 'Appareils électroniques et gadgets',
        'is_active' => true,
        'parent_id' => null
    ]
];

// Sous-catégories pour Chaussures
$chaussures_subcategories = [
    ['name' => 'Basketball', 'parent' => 'Chaussures'],
    ['name' => 'Running', 'parent' => 'Chaussures'],
    ['name' => 'Football', 'parent' => 'Chaussures'],
    ['name' => 'Tennis', 'parent' => 'Chaussures'],
    ['name' => 'Chaussures de ville', 'parent' => 'Chaussures'],
    ['name' => 'Bottes', 'parent' => 'Chaussures'],
    ['name' => 'Sandales', 'parent' => 'Chaussures'],
    ['name' => 'Chaussures de sécurité', 'parent' => 'Chaussures'],
    ['name' => 'Chaussures enfants', 'parent' => 'Chaussures']
];

// Sous-catégories pour Accessoires
$accessoires_subcategories = [
    ['name' => 'Sacs', 'parent' => 'Accessoires'],
    ['name' => 'Ceintures', 'parent' => 'Accessoires'],
    ['name' => 'Montres', 'parent' => 'Accessoires'],
    ['name' => 'Lunettes', 'parent' => 'Accessoires'],
    ['name' => 'Bijoux', 'parent' => 'Accessoires'],
    ['name' => 'Portefeuilles', 'parent' => 'Accessoires'],
    ['name' => 'Écharpes', 'parent' => 'Accessoires'],
    ['name' => 'Gants', 'parent' => 'Accessoires'],
    ['name' => 'Casquettes', 'parent' => 'Accessoires']
];

// Sous-catégories pour Vêtements
$vetements_subcategories = [
    ['name' => 'T-shirts', 'parent' => 'Vêtements'],
    ['name' => 'Pantalons', 'parent' => 'Vêtements'],
    ['name' => 'Robes', 'parent' => 'Vêtements'],
    ['name' => 'Chemises', 'parent' => 'Vêtements'],
    ['name' => 'Vestes', 'parent' => 'Vêtements'],
    ['name' => 'Manteaux', 'parent' => 'Vêtements'],
    ['name' => 'Jeans', 'parent' => 'Vêtements'],
    ['name' => 'Shorts', 'parent' => 'Vêtements'],
    ['name' => 'Vêtements de sport', 'parent' => 'Vêtements'],
    ['name' => 'Sous-vêtements', 'parent' => 'Vêtements']
];

// Sous-catégories pour Décoration Maison
$decoration_subcategories = [
    ['name' => 'Meubles', 'parent' => 'Décoration Maison'],
    ['name' => 'Luminaires', 'parent' => 'Décoration Maison'],
    ['name' => 'Tapis', 'parent' => 'Décoration Maison'],
    ['name' => 'Rideaux', 'parent' => 'Décoration Maison'],
    ['name' => 'Décoration murale', 'parent' => 'Décoration Maison'],
    ['name' => 'Plantes artificielles', 'parent' => 'Décoration Maison'],
    ['name' => 'Accessoires cuisine', 'parent' => 'Décoration Maison'],
    ['name' => 'Textile maison', 'parent' => 'Décoration Maison'],
    ['name' => 'Parfums maison', 'parent' => 'Décoration Maison']
];

// Sous-catégories pour Sport
$sport_subcategories = [
    ['name' => 'Fitness', 'parent' => 'Sport'],
    ['name' => 'Football', 'parent' => 'Sport'],
    ['name' => 'Basketball', 'parent' => 'Sport'],
    ['name' => 'Tennis', 'parent' => 'Sport'],
    ['name' => 'Course', 'parent' => 'Sport'],
    ['name' => 'Natation', 'parent' => 'Sport'],
    ['name' => 'Cyclisme', 'parent' => 'Sport'],
    ['name' => 'Musculation', 'parent' => 'Sport'],
    ['name' => 'Yoga', 'parent' => 'Sport'],
    ['name' => 'Sports d\'eau', 'parent' => 'Sport']
];

// Sous-catégories pour Électronique
$electronique_subcategories = [
    ['name' => 'Smartphones', 'parent' => 'Électronique'],
    ['name' => 'Ordinateurs', 'parent' => 'Électronique'],
    ['name' => 'Tablettes', 'parent' => 'Électronique'],
    ['name' => 'Télévisions', 'parent' => 'Électronique'],
    ['name' => 'Appareils photo', 'parent' => 'Électronique'],
    ['name' => 'Casques audio', 'parent' => 'Électronique'],
    ['name' => 'Enceintes', 'parent' => 'Électronique'],
    ['name' => 'Gaming', 'parent' => 'Électronique'],
    ['name' => 'Accessoires informatiques', 'parent' => 'Électronique'],
    ['name' => 'Smart home', 'parent' => 'Électronique']
];

echo "📋 Insertion des catégories principales:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Insérer les catégories principales
    foreach ($categories as $category) {
        $existingCategory = \Illuminate\Support\Facades\DB::table('categories')
            ->where('name', $category['name'])
            ->first();
        
        if (!$existingCategory) {
            $categoryId = \Illuminate\Support\Facades\DB::table('categories')->insertGetId([
                'name' => $category['name'],
                'description' => $category['description'],
                'is_active' => $category['is_active'],
                'parent_id' => $category['parent_id'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "  ✅ Catégorie créée: {$category['name']} (ID: {$categoryId})\n";
        } else {
            echo "  ℹ️ Catégorie existe déjà: {$category['name']}\n";
        }
    }
    
    // Insérer les sous-catégories
    $allSubcategories = array_merge(
        $chaussures_subcategories,
        $accessoires_subcategories,
        $vetements_subcategories,
        $decoration_subcategories,
        $sport_subcategories,
        $electronique_subcategories
    );
    
    echo "\n📂 Insertion des sous-catégories:\n";
    foreach ($allSubcategories as $subcategory) {
        // Récupérer l'ID de la catégorie parente
        $parentCategory = \Illuminate\Support\Facades\DB::table('categories')
            ->where('name', $subcategory['parent'])
            ->first();
        
        if ($parentCategory) {
            $existingSubcategory = \Illuminate\Support\Facades\DB::table('categories')
                ->where('name', $subcategory['name'])
                ->where('parent_id', $parentCategory->id)
                ->first();
            
            if (!$existingSubcategory) {
                $subcategoryId = \Illuminate\Support\Facades\DB::table('categories')->insertGetId([
                    'name' => $subcategory['name'],
                    'description' => "Sous-catégorie {$subcategory['name']} pour {$subcategory['parent']}",
                    'is_active' => true,
                    'parent_id' => $parentCategory->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                echo "  ✅ Sous-catégorie créée: {$subcategory['name']} (Parent: {$subcategory['parent']}, ID: {$subcategoryId})\n";
            } else {
                echo "  ℹ️ Sous-catégorie existe déjà: {$subcategory['name']}\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "  ❌ Erreur lors de l\'insertion: " . $e->getMessage() . "\n";
}

echo "\n📊 Récapitulatif des catégories créées:\n";
echo "  🏷️ Catégories principales: " . count($categories) . "\n";
echo "  📂 Sous-catégories totales: " . (count($chaussures_subcategories) + count($accessoires_subcategories) + count($vetements_subcategories) + count($decoration_subcategories) + count($sport_subcategories) + count($electronique_subcategories)) . "\n";
echo "  📋 Total catégories: " . (count($categories) + count($allSubcategories)) . "\n";

echo "\n🎯 Détail par catégorie:\n";
echo "  👟 Chaussures: " . count($chaussures_subcategories) . " sous-catégories\n";
echo "  👜 Accessoires: " . count($accessoires_subcategories) . " sous-catégories\n";
echo "  👔 Vêtements: " . count($vetements_subcategories) . " sous-catégories\n";
echo "  🏡 Décoration Maison: " . count($decoration_subcategories) . " sous-catégories\n";
echo "  ⚽ Sport: " . count($sport_subcategories) . " sous-catégories\n";
echo "  📱 Électronique: " . count($electronique_subcategories) . " sous-catégories\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  📦 Ajouter: http://127.0.0.1:8000/products/create\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";

echo "\n💡 Catégories créées:\n";
echo "  ✅ Chaussures: Basket, Running, Football, Tennis, etc.\n";
echo "  ✅ Accessoires: Sacs, Montres, Bijoux, etc.\n";
echo "  ✅ Vêtements: T-shirts, Pantalons, Robes, etc.\n";
echo "  ✅ Décoration: Meubles, Luminaires, Tapis, etc.\n";
echo "  ✅ Sport: Fitness, Football, Tennis, etc.\n";
echo "  ✅ Électronique: Smartphones, Ordinateurs, TV, etc.\n";

echo "\n🎉 Catégorisation terminée avec succès!\n";
