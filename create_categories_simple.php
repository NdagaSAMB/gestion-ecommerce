<?php

echo "🏷️ CRÉATION DES CATÉGORIES (VERSION SIMPLE)\n\n";

// Catégories principales
$categories = [
    'Chaussures',
    'Accessoires', 
    'Vêtements',
    'Décoration Maison',
    'Sport',
    'Électronique'
];

// Sous-catégories
$subcategories = [
    // Chaussures
    ['name' => 'Basketball', 'parent' => 'Chaussures'],
    ['name' => 'Running', 'parent' => 'Chaussures'],
    ['name' => 'Football', 'parent' => 'Chaussures'],
    ['name' => 'Tennis', 'parent' => 'Chaussures'],
    ['name' => 'Chaussures de ville', 'parent' => 'Chaussures'],
    ['name' => 'Bottes', 'parent' => 'Chaussures'],
    ['name' => 'Sandales', 'parent' => 'Chaussures'],
    ['name' => 'Chaussures de sécurité', 'parent' => 'Chaussures'],
    ['name' => 'Chaussures enfants', 'parent' => 'Chaussures'],
    
    // Accessoires
    ['name' => 'Sacs', 'parent' => 'Accessoires'],
    ['name' => 'Ceintures', 'parent' => 'Accessoires'],
    ['name' => 'Montres', 'parent' => 'Accessoires'],
    ['name' => 'Lunettes', 'parent' => 'Accessoires'],
    ['name' => 'Bijoux', 'parent' => 'Accessoires'],
    ['name' => 'Portefeuilles', 'parent' => 'Accessoires'],
    ['name' => 'Écharpes', 'parent' => 'Accessoires'],
    ['name' => 'Gants', 'parent' => 'Accessoires'],
    ['name' => 'Casquettes', 'parent' => 'Accessoires'],
    
    // Vêtements
    ['name' => 'T-shirts', 'parent' => 'Vêtements'],
    ['name' => 'Pantalons', 'parent' => 'Vêtements'],
    ['name' => 'Robes', 'parent' => 'Vêtements'],
    ['name' => 'Chemises', 'parent' => 'Vêtements'],
    ['name' => 'Vestes', 'parent' => 'Vêtements'],
    ['name' => 'Manteaux', 'parent' => 'Vêtements'],
    ['name' => 'Jeans', 'parent' => 'Vêtements'],
    ['name' => 'Shorts', 'parent' => 'Vêtements'],
    ['name' => 'Vêtements de sport', 'parent' => 'Vêtements'],
    ['name' => 'Sous-vêtements', 'parent' => 'Vêtements'],
    
    // Décoration Maison
    ['name' => 'Meubles', 'parent' => 'Décoration Maison'],
    ['name' => 'Luminaires', 'parent' => 'Décoration Maison'],
    ['name' => 'Tapis', 'parent' => 'Décoration Maison'],
    ['name' => 'Rideaux', 'parent' => 'Décoration Maison'],
    ['name' => 'Décoration murale', 'parent' => 'Décoration Maison'],
    ['name' => 'Plantes artificielles', 'parent' => 'Décoration Maison'],
    ['name' => 'Accessoires cuisine', 'parent' => 'Décoration Maison'],
    ['name' => 'Textile maison', 'parent' => 'Décoration Maison'],
    ['name' => 'Parfums maison', 'parent' => 'Décoration Maison'],
    
    // Sport
    ['name' => 'Fitness', 'parent' => 'Sport'],
    ['name' => 'Football', 'parent' => 'Sport'],
    ['name' => 'Basketball', 'parent' => 'Sport'],
    ['name' => 'Tennis', 'parent' => 'Sport'],
    ['name' => 'Course', 'parent' => 'Sport'],
    ['name' => 'Natation', 'parent' => 'Sport'],
    ['name' => 'Cyclisme', 'parent' => 'Sport'],
    ['name' => 'Musculation', 'parent' => 'Sport'],
    ['name' => 'Yoga', 'parent' => 'Sport'],
    ['name' => 'Sports d\'eau', 'parent' => 'Sport'],
    
    // Électronique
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

echo "📋 Insertion des catégories:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // D'abord insérer les catégories principales
    $parentIds = [];
    foreach ($categories as $category) {
        $existing = \Illuminate\Support\Facades\DB::table('categories')
            ->where('name', $category)
            ->first();
        
        if (!$existing) {
            $id = \Illuminate\Support\Facades\DB::table('categories')->insertGetId([
                'name' => $category,
                'slug' => strtolower(str_replace(' ', '-', $category)),
                'is_active' => 1,
                'parent_id' => null,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $parentIds[$category] = $id;
            echo "  ✅ Catégorie créée: {$category} (ID: {$id})\n";
        } else {
            $parentIds[$category] = $existing->id;
            echo "  ℹ️ Catégorie existe déjà: {$category} (ID: {$existing->id})\n";
        }
    }
    
    // Ensuite insérer les sous-catégories
    echo "\n📂 Insertion des sous-catégories:\n";
    foreach ($subcategories as $subcategory) {
        $name = $subcategory['name'];
        $parentName = $subcategory['parent'];
        
        if (isset($parentIds[$parentName])) {
            $existing = \Illuminate\Support\Facades\DB::table('categories')
                ->where('name', $name)
                ->where('parent_id', $parentIds[$parentName])
                ->first();
            
            if (!$existing) {
                $id = \Illuminate\Support\Facades\DB::table('categories')->insertGetId([
                    'name' => $name,
                    'slug' => strtolower(str_replace(' ', '-', $name)),
                    'is_active' => 1,
                    'parent_id' => $parentIds[$parentName],
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                echo "  ✅ Sous-catégorie créée: {$name} (Parent: {$parentName}, ID: {$id})\n";
            } else {
                echo "  ℹ️ Sous-catégorie existe déjà: {$name}\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "  ❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n📊 Récapitulatif:\n";
echo "  🏷️ Catégories principales: " . count($categories) . "\n";
echo "  📂 Sous-catégories: " . count($subcategories) . "\n";
echo "  📋 Total: " . (count($categories) + count($subcategories)) . "\n";

echo "\n🎯 Détail par catégorie:\n";
echo "  👟 Chaussures: 9 sous-catégories\n";
echo "  👜 Accessoires: 10 sous-catégories\n";
echo "  👔 Vêtements: 10 sous-catégories\n";
echo "  🏡 Décoration Maison: 9 sous-catégories\n";
echo "  ⚽ Sport: 9 sous-catégories\n";
echo "  📱 Électronique: 10 sous-catégories\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  📦 Ajouter: http://127.0.0.1:8000/products/create\n";

echo "\n🎉 Catégorisation terminée!\n";
