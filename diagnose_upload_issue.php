<?php

echo "🔍 Diagnostic du problème d'upload d'image\n\n";

// 1. Vérifier le contrôleur ProductController
echo "🎮 Vérification du ProductController (méthode store):\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$controllerPath = 'app/Http/Controllers/ProductController.php';
if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Vérifier la méthode store
    if (preg_match('/public function store\((.*?)\n    \}/s', $controllerContent, $matches)) {
        $storeMethod = $matches[0];
        echo "  ✅ Méthode store trouvée\n";
        
        // Vérifier si l'upload d'image est géré
        if (strpos($storeMethod, '$request->hasFile') !== false) {
            echo "  ✅ Upload d'image: Géré\n";
        } else {
            echo "  ❌ Upload d'image: Non géré\n";
        }
        
        if (strpos($storeMethod, 'store') !== false) {
            echo "  ✅ Stockage image: Géré\n";
        } else {
            echo "  ❌ Stockage image: Non géré\n";
        }
        
        if (strpos($storeMethod, 'public') !== false) {
            echo "  ✅ Disque public: Utilisé\n";
        } else {
            echo "  ❌ Disque public: Non utilisé\n";
        }
    }
} else {
    echo "  ❌ ProductController non trouvé\n";
}

// 2. Vérifier les produits récemment créés
echo "\n📦 Produits récents:\n";
try {
    $recentProducts = Illuminate\Support\Facades\DB::table('products')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();
    
    foreach ($recentProducts as $product) {
        echo "  🆔 ID: {$product->id} - {$product->name}\n";
        echo "    🖼️  Image: " . ($product->image ?: 'Aucune') . "\n";
        
        if ($product->image && !str_starts_with($product->image, 'http')) {
            $storagePath = storage_path('app/public/' . $product->image);
            $publicPath = public_path('storage/' . $product->image);
            
            echo "    📂 Storage: " . (file_exists($storagePath) ? '✅ Existe' : '❌ Manquant') . "\n";
            echo "    📂 Public: " . (file_exists($publicPath) ? '✅ Existe' : '❌ Manquant') . "\n";
            
            if (file_exists($storagePath)) {
                echo "    📊 Taille: " . filesize($storagePath) . " octets\n";
            }
        }
        echo "\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur: " . $e->getMessage() . "\n";
}

// 3. Vérifier la configuration des disques
echo "📁 Configuration des disques:\n";
$configPath = 'config/filesystems.php';
if (file_exists($configPath)) {
    $configContent = file_get_contents($configPath);
    
    if (strpos($configContent, 'public') !== false) {
        echo "  ✅ Disque public: Configuré\n";
    } else {
        echo "  ❌ Disque public: Non configuré\n";
    }
    
    if (strpos($configContent, 'storage/app/public') !== false) {
        echo "  ✅ Chemin storage: Correct\n";
    } else {
        echo "  ❌ Chemin storage: Incorrect\n";
    }
} else {
    echo "  ❌ Config filesystems non trouvée\n";
}

// 4. Vérifier les permissions des dossiers
echo "\n📋 Permissions des dossiers:\n";
$paths = [
    'storage/app/public/products',
    'public/storage/products',
    'storage/app/public',
    'public/storage'
];

foreach ($paths as $path) {
    if (is_dir($path)) {
        echo "  📁 $path: " . (is_writable($path) ? '✅ Écriture OK' : '❌ Écriture KO') . "\n";
    } else {
        echo "  ❌ $path: Dossier manquant\n";
    }
}

// 5. Créer un test d'upload simulé
echo "\n🧪 Test d'upload simulé:\n";
try {
    // Créer une image test
    $testImageContent = file_get_contents('https://picsum.photos/seed/upload-test/300/300.jpg');
    if ($testImageContent) {
        $testPath = storage_path('app/public/products/test_upload_' . time() . '.jpg');
        if (file_put_contents($testPath, $testImageContent)) {
            echo "  ✅ Image test créée: " . basename($testPath) . "\n";
            
            // Mettre à jour le dernier produit avec cette image
            $lastProduct = Illuminate\Support\Facades\DB::table('products')
                ->orderBy('id', 'desc')
                ->first();
            
            if ($lastProduct) {
                $imageName = 'products/' . basename($testPath);
                Illuminate\Support\Facades\DB::table('products')
                    ->where('id', $lastProduct->id)
                    ->update(['image' => $imageName]);
                
                echo "  ✅ Produit {$lastProduct->id} mis à jour avec: $imageName\n";
                echo "  🌐 URL: " . asset('storage/' . $imageName) . "\n";
            }
        } else {
            echo "  ❌ Erreur création image test\n";
        }
    } else {
        echo "  ❌ Erreur téléchargement image test\n";
    }
} catch (Exception $e) {
    echo "  ❌ Erreur test: " . $e->getMessage() . "\n";
}

// 6. Vérifier le lien symbolique
echo "\n🔗 Vérification du lien symbolique:\n";
if (is_link('public/storage')) {
    echo "  ✅ Lien symbolique: Existe\n";
    $target = readlink('public/storage');
    echo "  🎯 Cible: $target\n";
    
    if (is_dir('public/storage')) {
        echo "  ✅ Dossier accessible\n";
    } else {
        echo "  ❌ Dossier inaccessible\n";
    }
} else {
    echo "  ❌ Lien symbolique: Manquant\n";
}

echo "\n🎯 Diagnostic terminé!\n";
echo "📋 Solutions possibles:\n";
echo "  1. Vérifiez que ProductController gère bien l'upload\n";
echo "  2. Assurez-vous que le disque 'public' est configuré\n";
echo "  3. Vérifiez les permissions des dossiers\n";
echo "  4. Testez avec une image de petite taille\n";

echo "\n🌐 Testez l'affichage:\n";
echo "  Produits: http://127.0.0.1:8000/products\n";
echo "  Création: http://127.0.0.1:8000/products/create\n";
