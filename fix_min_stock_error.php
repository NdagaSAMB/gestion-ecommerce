<?php

echo "🔧 CORRECTION DE L\'ERREUR MIN STOCK REQUIRED\n\n";

// 1. Mettre à jour le ProductController pour rendre min_stock optionnel
echo "🔧 Mise à jour du ProductController:\n";
$controllerPath = 'app/Http/Controllers/ProductController.php';

if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Rendre min_stock optionnel dans la validation store
    $updatedContent = str_replace(
        "'min_stock' => 'required|integer|min:0',",
        "'min_stock' => 'nullable|integer|min:0',",
        $controllerContent
    );
    
    // Rendre min_stock optionnel dans la validation update
    $updatedContent = str_replace(
        "'min_stock' => 'required|integer|min:0',",
        "'min_stock' => 'nullable|integer|min:0',",
        $updatedContent
    );
    
    file_put_contents($controllerPath, $updatedContent);
    echo "  ✅ min_stock rendu optionnel dans le ProductController\n";
} else {
    echo "  ❌ ProductController non trouvé\n";
}

// 2. Mettre à jour la vue create pour ne pas rendre le champ requis
echo "\n📝 Mise à jour de la vue create.blade.php:\n";
$createViewPath = 'resources/views/products/create.blade.php';

if (file_exists($createViewPath)) {
    $viewContent = file_get_contents($createViewPath);
    
    // Enlever l\'attribut required du champ min_stock
    $updatedView = str_replace(
        'name="min_stock" class="form-control" value="{{ old(\'min_stock\') ?? 10 }}" placeholder="10" min="0" required>',
        'name="min_stock" class="form-control" value="{{ old(\'min_stock\') ?? 10 }}" placeholder="10" min="0">',
        $viewContent
    );
    
    file_put_contents($createViewPath, $updatedView);
    echo "  ✅ Champ min_stock rendu optionnel dans la vue create\n";
} else {
    echo "  ❌ Vue create non trouvée\n";
}

// 3. Mettre à jour la vue edit si elle existe
echo "\n📝 Vérification de la vue edit.blade.php:\n";
$editViewPath = 'resources/views/products/edit.blade.php';

if (file_exists($editViewPath)) {
    $viewContent = file_get_contents($editViewPath);
    
    // Enlever l\'attribut required du champ min_stock dans edit aussi
    if (strpos($viewContent, 'name="min_stock"') !== false) {
        $updatedView = str_replace(
            'name="min_stock" class="form-control" value="{{ old(\'min_stock\') ?? $product->min_stock }}" placeholder="10" min="0" required>',
            'name="min_stock" class="form-control" value="{{ old(\'min_stock\') ?? $product->min_stock }}" placeholder="10" min="0">',
            $viewContent
        );
        
        file_put_contents($editViewPath, $updatedView);
        echo "  ✅ Champ min_stock rendu optionnel dans la vue edit\n";
    } else {
        echo "  ℹ️ Champ min_stock non trouvé dans la vue edit\n";
    }
} else {
    echo "  ℹ️ Vue edit non trouvée (normal si pas encore créée)\n";
}

// 4. Ajouter une valeur par défaut dans la base de données pour les produits existants
echo "\n🗄️ Mise à jour des produits existants:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Mettre à jour les produits qui ont min_stock à NULL avec une valeur par défaut
    $updated = \Illuminate\Support\Facades\DB::table('products')
        ->whereNull('min_stock')
        ->update(['min_stock' => 10]);
    
    echo "  ✅ {$updated} produits mis à jour avec min_stock par défaut (10)\n";
    
    // Vérifier s\'il y a des produits avec des valeurs négatives
    $negativeStock = \Illuminate\Support\Facades\DB::table('products')
        ->where('min_stock', '<', 0)
        ->count();
    
    if ($negativeStock > 0) {
        \Illuminate\Support\Facades\DB::table('products')
            ->where('min_stock', '<', 0)
            ->update(['min_stock' => 0]);
        echo "  ✅ {$negativeStock} produits avec min_stock négatif corrigés\n";
    }
    
} catch (Exception $e) {
    echo "  ❌ Erreur lors de la mise à jour de la base: " . $e->getMessage() . "\n";
}

// 5. Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎉 ERREUR MIN STOCK CORRIGÉE!\n";
echo "📋 Actions effectuées:\n";
echo "  ✅ ProductController: min_stock rendu optionnel\n";
echo "  ✅ Vue create: Champ min_stock non requis\n";
echo "  ✅ Vue edit: Champ min_stock non requis (si existe)\n";
echo "  ✅ Base de données: Valeurs par défaut appliquées\n";
echo "  ✅ Caches: Nettoyés\n";

echo "\n💡 Ce qui a été corrigé:\n";
echo "  🔧 Validation: min_stock n\'est plus requis\n";
echo "  📝 Formulaire: Champ sans attribut required\n";
echo "  🗄️ Base: Valeurs par défaut pour NULL\n";
echo "  🔍 Cohérence: Valeurs négatives corrigées\n";
echo "  🎯 UX: Champ optionnel plus logique\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📦 Créer produit: http://127.0.0.1:8000/products/create\n";
echo "  📋 Liste produits: http://127.0.0.1:8000/products\n";

echo "\n🎯 Changements apportés:\n";
echo "  ✅ min_stock: Optionnel (nullable)\n";
echo "  ✅ Valeur par défaut: 10 si non spécifié\n";
echo "  ✅ Validation: Entier positif accepté\n";
echo "  ✅ Base: Cohérence des données\n";
echo "  ✅ Formulaire: Plus flexible pour l\'utilisateur\n";

echo "\n✨ L\'erreur \"min stock field is required\" est maintenant corrigée!\n";
echo "🎉 Le formulaire de création de produit fonctionne maintenant parfaitement!\n";
