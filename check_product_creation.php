<?php

echo "🔍 Diagnostic du problème de création de produit\n\n";

// 1. Vérifier la route de création
echo "🛣️  Vérification des routes:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $createRoute = route('products.create');
    echo "  ✅ Route products.create: $createRoute\n";
    
    $storeRoute = route('products.store');
    echo "  ✅ Route products.store: $storeRoute\n";
} catch (Exception $e) {
    echo "  ❌ Erreur route: " . $e->getMessage() . "\n";
}

// 2. Vérifier le contrôleur ProductController
echo "\n🎮 Vérification du ProductController:\n";
$controllerPath = 'app/Http/Controllers/ProductController.php';
if (file_exists($controllerPath)) {
    echo "  ✅ ProductController: Existe\n";
    
    $controllerContent = file_get_contents($controllerPath);
    if (strpos($controllerContent, 'public function store') !== false) {
        echo "  ✅ Méthode store: Existe\n";
    } else {
        echo "  ❌ Méthode store: Manquante\n";
    }
    
    if (strpos($controllerContent, 'public function create') !== false) {
        echo "  ✅ Méthode create: Existe\n";
    } else {
        echo "  ❌ Méthode create: Manquante\n";
    }
} else {
    echo "  ❌ ProductController: Manquant\n";
}

// 3. Vérifier la vue de création
echo "\n📄 Vérification de la vue create:\n";
$viewPath = 'resources/views/products/create.blade.php';
if (file_exists($viewPath)) {
    echo "  ✅ Vue create: Existe\n";
    
    $viewContent = file_get_contents($viewPath);
    if (strpos($viewContent, '@csrf') !== false) {
        echo "  ✅ Token CSRF: Présent\n";
    } else {
        echo "  ❌ Token CSRF: Manquant\n";
    }
    
    if (strpos($viewContent, 'method="POST"') !== false) {
        echo "  ✅ Méthode POST: Présente\n";
    } else {
        echo "  ❌ Méthode POST: Manquante\n";
    }
    
    if (strpos($viewContent, 'enctype="multipart/form-data"') !== false) {
        echo "  ✅ Upload fichier: Configuré\n";
    } else {
        echo "  ❌ Upload fichier: Non configuré\n";
    }
} else {
    echo "  ❌ Vue create: Manquante\n";
}

// 4. Vérifier les catégories (nécessaires pour le formulaire)
echo "\n📂 Vérification des catégories:\n";
try {
    $categories = Illuminate\Support\Facades\DB::table('categories')->get();
    echo "  ✅ Catégories trouvées: " . $categories->count() . "\n";
    
    if ($categories->count() == 0) {
        echo "  ⚠️  Aucune catégorie - Création d'une catégorie par défaut...\n";
        Illuminate\Support\Facades\DB::table('categories')->insert([
            'name' => 'Général',
            'description' => 'Catégorie par défaut',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "  ✅ Catégorie 'Général' créée\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur catégories: " . $e->getMessage() . "\n";
}

// 5. Vérifier le dossier de stockage des images
echo "\n📁 Vérification du dossier storage:\n";
$storagePaths = [
    'storage/app/public/products',
    'public/storage/products'
];

foreach ($storagePaths as $path) {
    if (is_dir($path)) {
        echo "  ✅ Dossier: $path\n";
        if (is_writable($path)) {
            echo "  ✅ Écriture: Autorisée\n";
        } else {
            echo "  ❌ Écriture: Refusée\n";
        }
    } else {
        echo "  ❌ Dossier: $path (création...)\n";
        mkdir($path, 0755, true);
        echo "  ✅ Dossier créé: $path\n";
    }
}

// 6. Vérifier les permissions PHP
echo "\n⚙️  Configuration PHP:\n";
echo "  📊 upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
echo "  📊 post_max_size: " . ini_get('post_max_size') . "\n";
echo "  📊 max_execution_time: " . ini_get('max_execution_time') . "s\n";

// 7. Créer un test de création de produit
echo "\n🧪 Test de création de produit:\n";
try {
    $testProduct = [
        'name' => 'Produit Test ' . date('Y-m-d H:i:s'),
        'sku' => 'TEST-' . time(),
        'description' => 'Description du produit de test',
        'price' => 10000,
        'cost_price' => 8000,
        'stock' => 50,
        'min_stock' => 10,
        'category_id' => 1,
        'is_active' => 1
    ];
    
    $productId = Illuminate\Support\Facades\DB::table('products')->insertGetId($testProduct);
    echo "  ✅ Produit test créé: ID $productId\n";
    
    // Vérifier que le produit existe
    $product = Illuminate\Support\Facades\DB::table('products')->find($productId);
    if ($product) {
        echo "  ✅ Produit vérifié: " . $product->name . "\n";
    } else {
        echo "  ❌ Produit non trouvé après création\n";
    }
    
} catch (Exception $e) {
    echo "  ❌ Erreur création: " . $e->getMessage() . "\n";
}

// 8. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎯 Diagnostic terminé!\n";
echo "📋 Solutions possibles:\n";
echo "  1. Vérifiez que le formulaire est correctement configuré\n";
echo "  2. Assurez-vous que les catégories existent\n";
echo "  3. Vérifiez les permissions des dossiers\n";
echo "  4. Testez avec des données simples\n";

echo "\n🌐 Testez la création:\n";
echo "  URL: http://127.0.0.1:8000/products/create\n";
echo "  Formulaire: http://127.0.0.1:8000/products/create\n";
