<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🔍 Diagnostic de la création de produits\n\n";

// 1. Vérifier les routes
echo "🛣️  Vérification des routes:\n";
try {
    $routes = app('router')->getRoutes();
    $productRoutes = [];
    
    foreach ($routes as $route) {
        if (str_contains($route->uri, 'products')) {
            $productRoutes[] = [
                'method' => implode('|', $route->methods),
                'uri' => $route->uri,
                'name' => $route->getName(),
                'action' => $route->getActionName()
            ];
        }
    }
    
    foreach ($productRoutes as $route) {
        echo "  ✅ {$route['method']} {$route['uri']} -> {$route['action']}\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur routes: " . $e->getMessage() . "\n";
}

// 2. Vérifier le contrôleur
echo "\n🎮 Vérification du ProductController:\n";
try {
    $controller = new \App\Http\Controllers\ProductController();
    
    // Test de la méthode create
    if (method_exists($controller, 'create')) {
        echo "  ✅ Méthode create() existe\n";
    } else {
        echo "  ❌ Méthode create() manquante\n";
    }
    
    // Test de la méthode store
    if (method_exists($controller, 'store')) {
        echo "  ✅ Méthode store() existe\n";
    } else {
        echo "  ❌ Méthode store() manquante\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur contrôleur: " . $e->getMessage() . "\n";
}

// 3. Vérifier les catégories
echo "\n📂 Vérification des catégories:\n";
try {
    $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
    echo "  ✅ " . $categories->count() . " catégories trouvées\n";
    
    if ($categories->count() > 0) {
        echo "  📋 Catégories disponibles:\n";
        foreach ($categories as $category) {
            echo "    - {$category->name} (ID: {$category->id})\n";
        }
    } else {
        echo "  ⚠️  Aucune catégorie active trouvée\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur catégories: " . $e->getMessage() . "\n";
}

// 4. Vérifier la vue create
echo "\n📄 Vérification de la vue create:\n";
$viewPath = 'resources/views/products/create.blade.php';
if (file_exists($viewPath)) {
    echo "  ✅ Vue create.blade.php existe\n";
    
    // Vérifier la syntaxe Blade
    $content = file_get_contents($viewPath);
    
    // Vérifier les éléments essentiels
    $requiredElements = [
        '@csrf' => 'Token CSRF',
        'method="POST"' => 'Méthode POST',
        'action="{{ route(\'products.store\') }}"' => 'Route store',
        'name="name"' => 'Champ name',
        'name="price"' => 'Champ price',
        'name="stock"' => 'Champ stock'
    ];
    
    foreach ($requiredElements as $element => $description) {
        if (str_contains($content, $element)) {
            echo "  ✅ $description\n";
        } else {
            echo "  ❌ $description manquant\n";
        }
    }
} else {
    echo "  ❌ Vue create.blade.php manquante\n";
}

// 5. Vérifier les permissions de stockage
echo "\n💾 Vérification du stockage:\n";
$storagePaths = [
    'storage/app/public/products',
    'public/storage',
    'public/products'
];

foreach ($storagePaths as $path) {
    if (is_dir($path)) {
        if (is_writable($path)) {
            echo "  ✅ $path (accessible en écriture)\n";
        } else {
            echo "  ❌ $path (non accessible en écriture)\n";
        }
    } else {
        echo "  ⚠️  $path (n'existe pas)\n";
    }
}

// 6. Test de validation
echo "\n✅ Test de validation des données:\n";
$testData = [
    'name' => 'Test Product',
    'description' => 'Test Description',
    'price' => 1000,
    'cost_price' => 800,
    'stock' => 10,
    'min_stock' => 2,
    'sku' => 'TEST-001',
    'category_id' => 1,
    'is_active' => true
];

try {
    $request = new \Illuminate\Http\Request();
    $request->merge($testData);
    
    $controller = new \App\Http\Controllers\ProductController();
    
    // Simuler la validation
    $validator = \Illuminate\Support\Facades\Validator::make($testData, [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'cost_price' => 'nullable|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'min_stock' => 'required|integer|min:0',
        'sku' => 'required|string|unique:products',
        'category_id' => 'nullable|exists:categories,id',
        'is_active' => 'boolean'
    ]);
    
    if ($validator->fails()) {
        echo "  ❌ Erreurs de validation:\n";
        foreach ($validator->errors()->all() as $error) {
            echo "    - $error\n";
        }
    } else {
        echo "  ✅ Validation réussie\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur validation: " . $e->getMessage() . "\n";
}

echo "\n🎯 Diagnostic terminé!\n";
echo "📋 Actions recommandées:\n";
echo "  1. Vérifier que toutes les catégories sont actives\n";
echo "  2. S'assurer que les dossiers de stockage sont accessibles\n";
echo "  3. Tester avec des données simples\n";
echo "  4. Vérifier les logs Laravel: storage/logs/laravel.log\n";
echo "  5. Accéder directement: http://127.0.0.1:8000/products/create\n";
